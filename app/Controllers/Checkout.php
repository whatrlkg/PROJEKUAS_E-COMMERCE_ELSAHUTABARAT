<?php

namespace App\Controllers;

use App\Libraries\CartStore;
use App\Models\AddressModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use App\Models\VoucherModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Libraries\PointLedger;
use App\Libraries\OrderTimeline;

class Checkout extends BaseController
{
    const SHIP  = ['instan' => 15000, 'reguler' => 20000];
    const PAY   = ['QRIS', 'GoPay', 'OVO', 'DANA', 'ShopeePay', 'BCA', 'BRI', 'Mandiri', 'BNI'];
    const SLOTS = ['09.00-12.00', '12.00-15.00', '15.00-18.00'];

    public function index()
    {
        $cart = $this->selectedCart();

        if (! $cart) {
            return redirect()->to('/keranjang');
        }

        $user      = (new UserModel())->find(session('user_id'));
        $addresses = (new AddressModel())
            ->where('user_id', $user['id'])
            ->orderBy('is_default', 'DESC')
            ->orderBy('id')
            ->findAll();

        $wanted   = (int) $this->request->getGet('alamat');
        $selected = null;

        foreach ($addresses as $address) {
            if ((int) $address['id'] === $wanted) {
                $selected = $address;
            }
        }

        return view('checkout', [
            'cart'        => $cart,
            'sub'         => $this->subtotal($cart),
            'user'        => $user,
            'addresses'   => $addresses,
            'selected'    => $selected ?? ($addresses[0] ?? null),
            'hasCustom'   => $this->hasCustom($cart),
            'customItems' => array_filter($cart, fn ($item) => $item['type'] === 'custom'),
            'ship'        => self::SHIP,
            'pay'         => self::PAY,
            'slots'       => self::SLOTS,
        ]);
    }

    /**
     * Cek kode voucher (dipanggil lewat fetch, balasan JSON).
     */
    public function voucher()
    {
        $result = (new VoucherModel())->evaluate(
            (string) $this->request->getPost('code'),
            $this->subtotal($this->selectedCart())
        );

        return $this->response->setJSON($result + ['token' => csrf_hash()]);
    }

public function place()
{
    $cart = $this->selectedCart();
    $r = $this->request;

    $valid = $this->validate([
        'address_id'    => 'required|is_natural_no_zero',
        'shipping'      => 'required|in_list[instan,reguler]',
        'payment'       => 'required|in_list[' . implode(',', self::PAY) . ']',
        'terms'         => 'required',
        'courier_note'  => 'permit_empty|max_length[255]',
        'delivery_slot' => 'permit_empty|in_list[' . implode(',', self::SLOTS) . ']',
    ]);

    if (!$cart || !$valid) {
        return $this->fail('Data checkout belum lengkap.');
    }

    $userId = (int) session('user_id');

    if ($userId <= 0) {
        return redirect()->to('/masuk');
    }

    $db = \Config\Database::connect();

    try {
        $db->transBegin();

        // Kunci akun agar saldo poin tidak berubah selama checkout.
        $user = $db->query(
            'SELECT * FROM users WHERE id = ? FOR UPDATE',
            [$userId]
        )->getRowArray();

        if (!$user) {
            throw new \RuntimeException('Akun pelanggan tidak ditemukan.');
        }

        // Pastikan alamat benar-benar milik pelanggan.
        $address = (new AddressModel())
            ->where('id', (int) $r->getPost('address_id'))
            ->where('user_id', $userId)
            ->first();

        if (!$address) {
            throw new \RuntimeException('Pilih alamat pengiriman yang valid.');
        }

        // Aturan pengiriman.
        $hasCustom = $this->hasCustom($cart);
        $isMedan = stripos((string) ($address['city'] ?? ''), 'medan') !== false;
        $shipKey = $hasCustom ? 'reguler' : $r->getPost('shipping');

        if ($shipKey === 'instan' && !$isMedan) {
            throw new \RuntimeException('Kurir Instan hanya tersedia untuk area Medan.');
        }

        if ($hasCustom && !$r->getPost('delivery_slot')) {
            throw new \RuntimeException('Pilih jam pengiriman custom cake.');
        }

        // Periksa dan kunci stok terbaru.
        $reserve = [];

        foreach ($cart as $item) {
            if (($item['type'] ?? '') !== 'daily') {
                continue;
            }

            $productId = (int) ($item['product_id'] ?? 0);
            $qty = (int) ($item['qty'] ?? 0);

            if ($productId <= 0 || $qty <= 0) {
                throw new \RuntimeException('Data produk dalam keranjang tidak valid.');
            }

            $product = $db->query(
                'SELECT * FROM products WHERE id = ? FOR UPDATE',
                [$productId]
            )->getRowArray();

            if (!$product) {
                throw new \RuntimeException('Salah satu produk tidak ditemukan.');
            }

            if ((int) $product['stock'] < $qty) {
                throw new \RuntimeException(
                    'Stok ' . $item['name'] . ' tidak mencukupi.'
                );
            }

            $reserve[] = [
                'id'  => $productId,
                'qty' => $qty,
            ];
        }

        // Hitung ulang harga dan voucher di server.
        $sub = $this->subtotal($cart);

        $voucher = [
            'discount' => 0,
            'code' => null,
        ];

        $code = trim((string) $r->getPost('voucher'));

        if ($code !== '') {
            $check = (new VoucherModel())->evaluate($code, $sub);

            if (empty($check['ok'])) {
                throw new \RuntimeException(
                    $check['message'] ?? 'Voucher tidak dapat digunakan.'
                );
            }

            $voucher = $check;
        }

        $shipping = self::SHIP[$shipKey];

        $beforePoints = max(
            0,
            $sub - (int) $voucher['discount'] + $shipping
        );

        $points = self::pointsToUse(
            (int) ($user['points'] ?? 0),
            $beforePoints,
            (bool) $r->getPost('use_points')
        );

        // Satu poin bernilai Rp100.
        $total = $beforePoints - ($points * 100);

        $orderNo = null;

        // Pertahankan format nomor pesanan lama dan periksa duplikasi.
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $candidate = 'EB-' . date('ymd') . '-' .
                str_pad(
                    (string) random_int(1, 999),
                    3,
                    '0',
                    STR_PAD_LEFT
                );

            $exists = $db->table('orders')
                ->where('order_no', $candidate)
                ->countAllResults();

            if ($exists === 0) {
                $orderNo = $candidate;
                break;
            }
        }

        if (!$orderNo) {
            throw new \RuntimeException('Nomor pesanan gagal dibuat. Silakan coba lagi.');
        }

        $dates = array_column(
            array_filter(
                $cart,
                fn ($item) => ($item['type'] ?? '') === 'custom'
            ),
            'event_date'
        );

        // Simpan pesanan.
        $orders = new OrderModel();

        $saved = $orders->insert([
            'order_no'         => $orderNo,
            'user_id'          => $userId,
            'recipient'        => $address['recipient'],
            'phone'            => $address['phone'],
            'address'          => $address['address'] . ', ' .
                $address['district'] . ', ' .
                $address['city'] . ' ' .
                $address['postal_code'],
            'courier_note'     => $r->getPost('courier_note') ?: ($address['note'] ?? null),
            'shipping'         => $shipKey,
            'shipping_cost'    => $shipping,
            'voucher_code'     => $voucher['code'],
            'voucher_discount' => $voucher['discount'],
            'points_used'      => $points,
            'points_earned'    => intdiv((int) $total, 10000),
            'total'            => $total,
            'payment'          => $r->getPost('payment'),
            'has_custom'       => (int) $hasCustom,
            'delivery_date'    => $dates ? min($dates) : null,
            'delivery_slot'    => $hasCustom ? $r->getPost('delivery_slot') : null,
            'items'            => json_encode($cart, JSON_UNESCAPED_UNICODE),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        if (!$saved) {
            throw new \RuntimeException('Pesanan gagal disimpan.');
        }

        $orderId = (int) $orders->getInsertID();

        if ($orderId <= 0) {
            throw new \RuntimeException('ID pesanan gagal dibuat.');
        }

        // Kurangi stok dan tambahkan jumlah terjual.
        
foreach ($reserve as $item) {
    $db->query(
        'UPDATE products
         SET stock = stock - ?, sold = sold + ?
         WHERE id = ? AND stock >= ?',
        [
            $item['qty'],
            $item['qty'],
            $item['id'],
            $item['qty'],
        ]
    );

    if ($db->affectedRows() !== 1) {
        throw new \RuntimeException(
            'Stok produk gagal diperbarui. Silakan coba lagi.'
        );
    }
}


        // Kurangi poin hanya melalui PointLedger.
        // Jangan mengurangi saldo secara langsung lagi.
        if ($points > 0) {
            (new PointLedger())->record(
                $userId,
                -$points,
                'Tukar poin untuk pesanan ' . $orderNo,
                $orderNo
            );
        }

        // Catat status awal pesanan.
        (new OrderTimeline())->record(
            $orderId,
            'Menunggu Pembayaran'
        );

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaksi checkout gagal.');
        }

        $db->transCommit();

        // Hapus hanya item yang dibeli dari keranjang.
        $currentCart = session('cart') ?? [];

        session()->set(
            'cart',
            array_diff_key($currentCart, $cart)
        );

        session()->remove('selected');

        return redirect()->to('/bayar/' . $orderNo);

    } catch (\Throwable $e) {
        $db->transRollback();

        log_message(
            'error',
            'Checkout gagal: ' . $e->getMessage()
        );

        return redirect()->back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
}

    public function pay($no)
    {
        return view('pay', ['o' => $this->order($no)]);
    }

public function uploadProof($no)
{
    $order = $this->order($no);

    if (!in_array($order['status'], [
        'Menunggu Pembayaran',
        'Pembayaran Ditolak'
    ], true)) {
        return redirect()->to('/bayar/' . $no)
            ->with('error', 'Pesanan tidak dapat menerima bukti pembayaran saat ini.');
    }

    $file = $this->request->getFile('payment_proof');

    if (!$file || !$file->isValid()) {
        return redirect()->back()
            ->with('error', 'Silakan pilih file bukti transfer yang valid.');
    }

    if ($file->hasMoved()) {
        return redirect()->back()
            ->with('error', 'File bukti transfer sudah diproses.');
    }

    $allowedMime = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    if (!in_array($file->getMimeType(), $allowedMime, true)) {
        return redirect()->back()
            ->with('error', 'Format bukti transfer harus JPG, PNG, atau WEBP.');
    }

    if ($file->getSize() > 2 * 1024 * 1024) {
        return redirect()->back()
            ->with('error', 'Ukuran bukti transfer maksimal 2 MB.');
    }

    $directory = FCPATH . 'uploads/payments';

    if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
        return redirect()->back()
            ->with('error', 'Folder penyimpanan bukti pembayaran gagal dibuat.');
    }

    $newName = $file->getRandomName();

    if (!$file->move($directory, $newName)) {
        return redirect()->back()
            ->with('error', 'Bukti transfer gagal diunggah.');
    }

    $oldProof = $order['payment_proof'] ?? null;

    $updated = (new \App\Models\OrderModel())->update(
        $order['id'],
        [
            'payment_proof'            => $newName,
            'payment_uploaded_at'      => date('Y-m-d H:i:s'),
            'payment_verified_at'      => null,
            'payment_rejection_reason' => null,
            'status'                   => 'Menunggu Verifikasi',
        ]
    );

    if (!$updated) {
        @unlink($directory . DIRECTORY_SEPARATOR . $newName);

        return redirect()->back()
            ->with('error', 'Bukti transfer gagal disimpan ke pesanan.');
    }

    // Hapus bukti lama setelah bukti baru berhasil disimpan.
    if ($oldProof) {
        $oldPath = $directory . DIRECTORY_SEPARATOR . basename($oldProof);

        if (is_file($oldPath)) {
            @unlink($oldPath);
        }
    }

    (new \App\Libraries\OrderTimeline())->record(
        (int) $order['id'],
        'Menunggu Verifikasi'
    );

    return redirect()->to('/bayar/' . $no)
        ->with('success', 'Bukti transfer berhasil dikirim. Silakan tunggu verifikasi admin.');
}

        public function paid($no)
    {
        $order = $this->order($no);

        // Hanya pesanan yang menunggu pembayaran yang bisa ditandai dibayar
        if ($order['status'] === 'Menunggu Pembayaran') {
            (new OrderModel())->update($order['id'], ['status' => 'Dibayar']);
            (new OrderTimeline())->record((int) $order['id'], 'Dibayar');
        }

        return redirect()->to('/bayar/' . $no);
    }

    public function track($no)
    {
        $order    = $this->order($no);
        $timeline = new OrderTimeline();
        $times    = $timeline->times((int) $order['id']);

        return view('track', [
            'o'        => $order,
            'items'    => json_decode($order['items'], true) ?: [],
            'steps'    => $timeline->steps($order),
            'times'    => $times,
            'estimate' => $timeline->estimate($order, $times),
        ]);
    }

    public function reorder($no)
    {
        $order    = $this->order($no);
        $products = new ProductModel();
        $cart     = session('cart') ?? [];
        $added    = 0;
        $skipped  = 0;

        foreach (json_decode($order['items'], true) as $item) {
            // Custom cake harus dipesan ulang dengan tanggal acara baru
            if ($item['type'] === 'custom') {
                $skipped++;
                continue;
            }

            $product = $products->find($item['product_id'] ?? 0);

            if (! $product || $product['stock'] < 1) {
                $skipped++;
                continue;
            }

            $variant = (string) ($item['variant'] ?? '');
            $key     = CartStore::key((int) $product['id'], $variant);
            $qty     = min(($cart[$key]['qty'] ?? 0) + (int) $item['qty'], (int) $product['stock']);

            $cart[$key] = $products->cartItem($product, $qty, $variant);
            $added++;
        }

        session()->set('cart', $cart);

        if ($added === 0) {
            return redirect()->to('/custom-cake')
                ->with('error', 'Custom cake perlu dipesan ulang dengan tanggal acara baru');
        }

        $message = $skipped
            ? 'Sebagian item ditambahkan. Custom cake atau produk habis perlu dipesan ulang.'
            : 'Item pesanan ditambahkan ke keranjang';

        return redirect()->to('/keranjang')->with('ok', $message);
    }

    /**
     * Poin yang dipakai: kelipatan 100, tidak melebihi saldo,
     * dan potongannya tidak melebihi total yang harus dibayar.
     */
    public static function pointsToUse(int $balance, int $payable, bool $wanted): int
    {
        if (! $wanted || $balance < 100) {
            return 0;
        }

        return max(0, min(intdiv($balance, 100) * 100, intdiv($payable, 10000) * 100));
    }

    private function selectedCart(): array
    {
        $cart = (new CartStore())->refresh(session('cart') ?? []);
        session()->set('cart', $cart);

        $keys = session('selected');

        return $keys ? array_intersect_key($cart, array_flip($keys)) : $cart;
    }

    private function subtotal(array $cart): int
    {
        return array_sum(array_map(fn ($item) => $item['price'] * $item['qty'], $cart));
    }

    private function hasCustom(array $cart): bool
    {
        return (bool) array_filter($cart, fn ($item) => $item['type'] === 'custom');
    }

    private function fail(string $message)
    {
        return redirect()->back()->withInput()->with('error', $message);
    }

    /**
     * Pesanan hanya bisa dibuka oleh pemiliknya (atau admin).
     */
    private function order($no): array
    {
        $query = (new OrderModel())->where('order_no', $no);

        if (! session()->has('admin_id')) {
            if (! session()->has('user_id')) {
                throw PageNotFoundException::forPageNotFound();
            }

            $query->where('user_id', session('user_id'));
        }

        return $query->first() ?? throw PageNotFoundException::forPageNotFound();
    }
}