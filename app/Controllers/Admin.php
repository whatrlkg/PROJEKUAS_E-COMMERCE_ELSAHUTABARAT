<?php
namespace App\Controllers;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\Exceptions\RedirectException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Libraries\OrderCanceler;
use App\Libraries\OrderTimeline;
use App\Libraries\PointLedger;

class Admin extends BaseController
{
    const CATS = ['Roti', 'Kue', 'Pastry', 'Kue Kering'];
    const DAILY = ['Menunggu Pembayaran', 'Dibayar', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
    const CUSTOM = ['Menunggu Pembayaran', 'Dibayar', 'Sedang Dibuat', 'Siap', 'Dikirim', 'Selesai', 'Dibatalkan'];

   
public function initController(
    RequestInterface $request,
    ResponseInterface $response,
    LoggerInterface $logger
) {
    parent::initController($request, $response, $logger);

    $adminId = (int) session('admin_id');

    if ($adminId <= 0 || session('admin_role') !== 'admin') {
        session()->remove([
            'admin_id',
            'admin_name',
            'admin_role',
        ]);

        throw new RedirectException(site_url('admin/login'));
    }

    // Pastikan akun masih ada dan masih memiliki hak admin.
    $admin = (new UserModel())->find($adminId);

    if (!$admin || ($admin['role'] ?? '') !== 'admin') {
        session()->remove([
            'admin_id',
            'admin_name',
            'admin_role',
        ]);

        throw new RedirectException(site_url('admin/login'));
    }
}

   
public function dashboard()
{
    $db = \Config\Database::connect();

    // Statistik produk
    $productModel = new ProductModel();

    $totalProducts = $productModel->countAllResults();

    $lowStock = (new ProductModel())
        ->where('stock <', 5)
        ->orderBy('stock', 'ASC')
        ->findAll(5);

    $outOfStock = (new ProductModel())
        ->where('stock', 0)
        ->countAllResults();

    // Statistik pesanan: gunakan query terpisah.
    $orderModel = new OrderModel();

    $totalOrders = $orderModel->countAllResults();

    $waitingOrders = (new OrderModel())
        ->where('status', 'Menunggu Pembayaran')
        ->countAllResults();

    $processingOrders = (new OrderModel())
        ->whereIn('status', ['Dibayar', 'Diproses', 'Sedang Dibuat', 'Siap'])
        ->countAllResults();

    $completedOrders = (new OrderModel())
        ->where('status', 'Selesai')
        ->countAllResults();

    // Pendapatan tidak menghitung pesanan yang belum dibayar
    // atau dibatalkan.
    $revenueQuery = $db->table('orders')
        ->selectSum('total', 'total_revenue')
        ->whereNotIn('status', [
            'Menunggu Pembayaran',
            'Dibatalkan',
        ])
        ->get()
        ->getRowArray();

    $revenue = (int) ($revenueQuery['total_revenue'] ?? 0);

    // Pesanan terbaru
    $latestOrders = (new OrderModel())
        ->orderBy('id', 'DESC')
        ->findAll(5);

    return view('admin/dashboard', [
        'products'          => $totalProducts,
        'orders'            => $totalOrders,
        'waiting'           => $waitingOrders,
        'processing'        => $processingOrders,
        'completed'         => $completedOrders,
        'revenue'           => $revenue,
        'low'               => $lowStock,
        'outOfStock'        => $outOfStock,
        'latest'            => $latestOrders,
    ]);
}


    public function products() { return view('admin/products', ['items' => (new ProductModel())->orderBy('id', 'DESC')->findAll()]); }

    public function form($id = null)
    {
        return view('admin/form', ['p' => $id ? (new ProductModel())->find($id) : null, 'cats' => self::CATS]);
    }

public function save($id = null)
{
    $model = new ProductModel();

    // Periksa produk jika sedang dalam mode edit.
    $existing = $id ? $model->find($id) : null;

    if ($id && !$existing) {
        return redirect()->to(site_url('admin/produk'))
            ->with('error', 'Produk tidak ditemukan.');
    }

    // Validasi input.
    $rules = [
        'name'        => 'required|max_length[100]',
        'category'    => 'required|in_list[' . implode(',', self::CATS) . ']',
        'price'       => 'required|is_natural',
        'stock'       => 'required|is_natural',
        'description' => 'permit_empty',
        'short_desc'  => 'permit_empty|max_length[255]',
        'label'       => 'permit_empty|max_length[40]',
        'ingredients' => 'permit_empty|max_length[255]',
        'shelf_life'  => 'permit_empty|max_length[100]',
        'storage'     => 'permit_empty|max_length[255]',
        'variants'    => 'permit_empty|max_length[255]',
        'photo'       => 'permit_empty|is_image[photo]|max_size[photo,2048]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('error', implode(' ', $this->validator->getErrors()));
    }

    // Data utama produk.
    $data = [
        'name'        => trim((string) $this->request->getPost('name')),
        'category'    => trim((string) $this->request->getPost('category')),
        'price'       => (int) $this->request->getPost('price'),
        'stock'       => (int) $this->request->getPost('stock'),
        'description' => trim((string) $this->request->getPost('description')),
        'short_desc'  => trim((string) $this->request->getPost('short_desc')),
        'label'       => trim((string) $this->request->getPost('label')),
        'ingredients' => trim((string) $this->request->getPost('ingredients')),
        'shelf_life'  => trim((string) $this->request->getPost('shelf_life')),
        'storage'     => trim((string) $this->request->getPost('storage')),
        'variants'    => trim((string) $this->request->getPost('variants')),
    ];

    // Galeri: maksimal tiga nama file.
    $galleryInput = trim((string) $this->request->getPost('gallery'));
    $gallery = [];

    if ($galleryInput !== '') {
        $lines = preg_split('/\r\n|\r|\n/', $galleryInput);

        foreach ($lines as $line) {
            $fileName = trim($line);

            if ($fileName === '') {
                continue;
            }

            // Hanya menerima nama file, bukan alamat folder atau URL.
            if (
                basename($fileName) !== $fileName ||
                !preg_match('/\.(jpg|jpeg|png|webp)$/i', $fileName)
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Nama file galeri tidak valid.');
            }

            $gallery[] = $fileName;
        }
    }

    $data['gallery'] = json_encode(
        array_slice(array_unique($gallery), 0, 3),
        JSON_UNESCAPED_SLASHES
    );

    $file = $this->request->getFile('photo');
    $newPhotoPath = null;

    try {
        // Upload foto jika admin memilih foto baru.
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $allowedMime = [
                'image/jpeg',
                'image/png',
                'image/webp',
            ];

            if (!in_array($file->getMimeType(), $allowedMime, true)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Format foto harus JPG, PNG, atau WEBP.');
            }

            if ($file->getSizeByUnit('mb') > 2) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Ukuran foto maksimal 2 MB.');
            }

            $uploadPath = FCPATH . 'uploads';

            if (
                !is_dir($uploadPath) &&
                !mkdir($uploadPath, 0775, true) &&
                !is_dir($uploadPath)
            ) {
                throw new \RuntimeException('Folder uploads tidak dapat dibuat.');
            }

            if (!is_writable($uploadPath)) {
                throw new \RuntimeException('Folder uploads tidak dapat ditulis.');
            }

            $fileName = $file->getRandomName();

            if (!$file->move($uploadPath, $fileName)) {
                throw new \RuntimeException('Foto produk gagal diunggah.');
            }

            $newPhotoPath = $uploadPath . DIRECTORY_SEPARATOR . $fileName;
            $data['image'] = $fileName;
        }

        if ($id) {
            $saved = $model->update($id, $data);
        } else {
            // Nilai awal statistik produk baru.
            $data['sold'] = 0;
            $data['rating'] = 0;
            $data['review_count'] = 0;

            $saved = $model->insert($data);
        }

        if (!$saved) {
            throw new \RuntimeException('Data produk gagal disimpan ke database.');
        }

        // Hapus foto sebelumnya setelah penyimpanan berhasil.
        if (
            $newPhotoPath &&
            $existing &&
            !empty($existing['image'])
        ) {
            $oldFileName = basename($existing['image']);
            $oldPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $oldFileName;

            if (
                is_file($oldPath) &&
                realpath($oldPath) !== realpath($newPhotoPath)
            ) {
                unlink($oldPath);
            }
        }

        return redirect()->to(site_url('admin/produk'))
            ->with('ok', 'Produk berhasil disimpan.');

    } catch (\Throwable $e) {
        // Hapus foto baru jika penyimpanan database gagal.
        if ($newPhotoPath && is_file($newPhotoPath)) {
            unlink($newPhotoPath);
        }

        log_message(
            'error',
            'Simpan produk gagal: ' . $e->getMessage()
        );

        return redirect()->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan saat menyimpan produk. Periksa kembali data dan foto produk.');
    }
}


    public function delete($id)
    {
        (new ProductModel())->delete($id);
        return redirect()->to('/admin/produk')->with('ok', 'Produk dihapus');
    }

    public function orders()
    {
        return view('admin/orders', ['orders' => (new OrderModel())->orderBy('id', 'DESC')->findAll(),
            'daily' => self::DAILY, 'custom' => self::CUSTOM]);
    }

public function verifyPayment($id)
{
    $db = \Config\Database::connect();

    try {
        $db->transBegin();

        $order = $db->query(
            'SELECT * FROM orders WHERE id = ? FOR UPDATE',
            [(int) $id]
        )->getRowArray();

        if (!$order) {
            throw new \RuntimeException('Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'Menunggu Verifikasi') {
            throw new \RuntimeException('Pesanan belum menunggu verifikasi pembayaran.');
        }

        if (empty($order['payment_proof'])) {
            throw new \RuntimeException('Bukti transfer belum tersedia.');
        }

        $updated = $db->table('orders')
            ->where('id', (int) $id)
            ->where('status', 'Menunggu Verifikasi')
            ->update([
                'status' => 'Dibayar',
                'payment_verified_at' => date('Y-m-d H:i:s'),
                'payment_rejection_reason' => null,
            ]);

        if (!$updated || $db->affectedRows() !== 1) {
            throw new \RuntimeException('Verifikasi pembayaran gagal disimpan.');
        }

        (new OrderTimeline())->record((int) $id, 'Dibayar');

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaksi verifikasi gagal.');
        }

        $db->transCommit();

        return redirect()->to(site_url('admin/pesanan'))
            ->with('ok', 'Pembayaran ' . $order['order_no'] . ' berhasil diverifikasi.');

    } catch (\Throwable $e) {
        $db->transRollback();

        log_message('error', 'Verifikasi pembayaran gagal: ' . $e->getMessage());

        return redirect()->to(site_url('admin/pesanan'))
            ->with('error', $e->getMessage());
    }
}

public function rejectPayment($id)
{
    $reason = trim((string) $this->request->getPost('reason'));

    if ($reason === '' || mb_strlen($reason) > 255) {
        return redirect()->to(site_url('admin/pesanan'))
            ->with('error', 'Alasan penolakan wajib diisi, maksimal 255 karakter.');
    }

    $db = \Config\Database::connect();

    try {
        $db->transBegin();

        $order = $db->query(
            'SELECT * FROM orders WHERE id = ? FOR UPDATE',
            [(int) $id]
        )->getRowArray();

        if (!$order) {
            throw new \RuntimeException('Pesanan tidak ditemukan.');
        }

        if (
            $order['status'] !== 'Menunggu Verifikasi' ||
            empty($order['payment_proof'])
        ) {
            throw new \RuntimeException('Pesanan tidak tersedia untuk penolakan pembayaran.');
        }

        $updated = $db->table('orders')
            ->where('id', (int) $id)
            ->where('status', 'Menunggu Verifikasi')
            ->update([
                'status' => 'Pembayaran Ditolak',
                'payment_rejection_reason' => $reason,
                'payment_verified_at' => null,
            ]);

        if (!$updated || $db->affectedRows() !== 1) {
            throw new \RuntimeException('Penolakan pembayaran gagal disimpan.');
        }

        (new OrderTimeline())->record((int) $id, 'Pembayaran Ditolak');

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaksi penolakan gagal.');
        }

        $db->transCommit();

        return redirect()->to(site_url('admin/pesanan'))
            ->with('ok', 'Pembayaran ' . $order['order_no'] . ' ditolak.');

    } catch (\Throwable $e) {
        $db->transRollback();

        log_message('error', 'Penolakan pembayaran gagal: ' . $e->getMessage());

        return redirect()->to(site_url('admin/pesanan'))
            ->with('error', $e->getMessage());
    }
}

public function status($id)
{
    $db = \Config\Database::connect();

    $newStatus = trim((string) $this->request->getPost('status'));

    // Ambil pesanan awal.
    $initialOrder = (new OrderModel())->find($id);

    if (!$initialOrder) {
        return redirect()->back()
            ->with('error', 'Pesanan tidak ditemukan.');
    }
    // Status Dibayar hanya boleh diberikan melalui verifikasi bukti transfer.
if ($newStatus === 'Dibayar') {
    return redirect()->to(site_url('admin/pesanan'))
        ->with('error', 'Gunakan tombol Verifikasi Pembayaran untuk menyetujui pembayaran.');
}

// Pesanan harus sudah diverifikasi sebelum masuk proses produksi.
if (
    empty($initialOrder['payment_verified_at']) ||
    !in_array($initialOrder['status'], [
        'Dibayar',
        'Diproses',
        'Sedang Dibuat',
        'Siap',
        'Dikirim',
    ], true)
) {
    if ($newStatus !== 'Dibatalkan') {
        return redirect()->to(site_url('admin/pesanan'))
            ->with('error', 'Pesanan harus memiliki pembayaran terverifikasi sebelum diproses.');
    }
}

    if ($initialOrder['status'] === 'Dibatalkan') {
        return redirect()->back()
            ->with('error', 'Pesanan yang dibatalkan tidak dapat diubah.');
    }

    if ($initialOrder['status'] === 'Selesai') {
        return redirect()->back()
            ->with('error', 'Pesanan yang sudah selesai tidak dapat diubah kembali.');
    }

    // Tentukan alur status berdasarkan jenis pesanan.
    $statuses = !empty($initialOrder['has_custom'])
        ? self::CUSTOM
        : self::DAILY;

    if (!in_array($newStatus, $statuses, true)) {
       return redirect()->to(site_url('admin/pesanan'))
            ->with('error', 'Status pesanan tidak valid.');
    }

    if ($newStatus === $initialOrder['status']) {
        return redirect()->back()
            ->with('error', 'Status pesanan tidak berubah.');
    }

    // Pembatalan menggunakan mekanisme khusus.
    if ($newStatus === 'Dibatalkan') {
        try {
            (new OrderCanceler())->cancel($initialOrder);

            return redirect()->back()
                ->with('ok', 'Pesanan berhasil dibatalkan.');
        } catch (\Throwable $e) {
            log_message('error', 'Pembatalan pesanan gagal: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Pesanan gagal dibatalkan. Silakan periksa kembali.');
        }
    }

    // Status hanya boleh bergerak maju, tidak boleh mundur.
    $currentIndex = array_search($initialOrder['status'], $statuses, true);
    $newIndex = array_search($newStatus, $statuses, true);

    if (
        $currentIndex === false ||
        $newIndex === false ||
        $newIndex <= $currentIndex
    ) {
        return redirect()->back()
            ->with('error', 'Perubahan status harus mengikuti urutan proses pesanan.');
    }

    $db->transBegin();

    try {
        // Kunci baris pesanan untuk mencegah dua proses mengubah
        // pesanan yang sama secara bersamaan.
        $lockedOrder = $db->query(
            'SELECT * FROM orders WHERE id = ? FOR UPDATE',
            [(int) $id]
        )->getRowArray();

        if (!$lockedOrder) {
            throw new \RuntimeException('Pesanan tidak ditemukan.');
        }

        // Periksa kembali status setelah baris berhasil dikunci.
        if ($lockedOrder['status'] !== $initialOrder['status']) {
            throw new \RuntimeException(
                'Status pesanan sudah berubah. Muat ulang halaman.'
            );
        }

        if (
            $lockedOrder['status'] === 'Selesai' ||
            $lockedOrder['status'] === 'Dibatalkan'
        ) {
            throw new \RuntimeException(
                'Pesanan sudah mencapai status akhir.'
            );
        }

        $courierName = trim(
            (string) $this->request->getPost('courier_name')
        );

        $courierPlate = strtoupper(
            trim((string) $this->request->getPost('courier_plate'))
        );

        $updated = $db->table('orders')
            ->where('id', (int) $id)
            ->where('status', $lockedOrder['status'])
            ->update([
                'status'        => $newStatus,
                'courier_name'  => $courierName !== '' ? $courierName : null,
                'courier_plate' => $courierPlate !== '' ? $courierPlate : null,
            ]);

        if (!$updated || $db->affectedRows() < 1) {
            throw new \RuntimeException('Gagal memperbarui status pesanan.');
        }

        // Catat perubahan status.
        (new OrderTimeline())->record((int) $id, $newStatus);

        // Poin hanya diberikan ketika pesanan pertama kali selesai.
        if (
            $newStatus === 'Selesai' &&
            !empty($lockedOrder['user_id']) &&
            (int) ($lockedOrder['points_earned'] ?? 0) > 0
        ) {
            (new PointLedger())->record(
                (int) $lockedOrder['user_id'],
                (int) $lockedOrder['points_earned'],
                'Poin dari pesanan ' . $lockedOrder['order_no'],
                $lockedOrder['order_no']
            );
        }

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaksi database gagal.');
        }

        $db->transCommit();

        return redirect()->back()->with(
            'ok',
            'Status ' . $lockedOrder['order_no'] .
            ' berhasil diubah menjadi ' . $newStatus . '.'
        );

    } catch (\Throwable $e) {
        $db->transRollback();

        log_message(
            'error',
            'Perubahan status pesanan gagal: ' . $e->getMessage()
        );

        return redirect()->back()->with(
            'error',
            $e->getMessage()
        );
    }
}

    private function creditPoints(array $order): void
    {
        if (! $order['user_id'] || ! $order['points_earned']) {
            return;
        }

        $users = new UserModel();
        $user  = $users->find($order['user_id']);

        if ($user) {
            $users->update($user['id'], ['points' => $user['points'] + $order['points_earned']]);
        }
    }

    private function restore(array $order): void
    {
        $products = new ProductModel();

        foreach (json_decode($order['items'], true) as $item) {
            $product = $item['type'] === 'daily' ? $products->find($item['product_id'] ?? 0) : null;

            if ($product) {
                $products->update($product['id'], [
                    'stock' => $product['stock'] + $item['qty'],
                    'sold'  => max(0, $product['sold'] - $item['qty']),
                ]);
            }
        }

        if ($order['user_id'] && $order['points_used']) {
            $users = new UserModel();
            $user  = $users->find($order['user_id']);

            if ($user) {
                $users->update($user['id'], ['points' => $user['points'] + $order['points_used']]);
            }
        }
    }
}
