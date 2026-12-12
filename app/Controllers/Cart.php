<?php

namespace App\Controllers;

use App\Libraries\CartStore;
use App\Models\ProductModel;
use App\Models\WishlistModel;

class Cart extends BaseController
{
    /**
     * Simpan keranjang ke session.
     * Jika pengguna login, sinkronkan juga ke database.
     */
    private function persistCart(array $cart): void
    {
        session()->set('cart', $cart);

        $userId = (int) session('user_id');

        if ($userId > 0) {
            (new CartStore())->save($userId, $cart);
        }
    }

    /**
     * Halaman keranjang dan wishlist.
     */
    public function index()
    {
        session()->remove('selected');

        $store = new CartStore();
        $cart  = $store->refresh(session('cart') ?? []);

        $this->persistCart($cart);

        return view('cart', [
            'cart'     => $cart,
            'limits'   => $this->limits($cart),
            'wishlist' => $this->wishlistItems(),
            'tab'      => $this->request->getGet('tab') === 'wishlist'
                ? 'wishlist'
                : 'cart',
        ]);
    }

    /**
     * Tambahkan produk ke keranjang.
     */
    public function add()
    {
        $products = new ProductModel();
        $product  = $products->find($this->request->getPost('product_id'));
        $qty      = max(1, (int) $this->request->getPost('qty'));
        $variant  = trim((string) $this->request->getPost('variant'));

        if (! $product || (int) $product['stock'] < 1) {
            return redirect()->back()->with('error', 'Stok Habis');
        }

        $options = $products->variantList($product);

        if ($options && ! in_array($variant, $options, true)) {
            return redirect()->back()->with('error', 'Pilih ukuran terlebih dahulu');
        }

        $cart = session('cart') ?? [];
        $key  = CartStore::key((int) $product['id'], $variant);

        // Hitung total produk yang sama dari seluruh variasi.
        $inCart = 0;

        foreach ($cart as $item) {
            if ((int) ($item['product_id'] ?? 0) === (int) $product['id']) {
                $inCart += (int) ($item['qty'] ?? 0);
            }
        }

        if ($inCart + $qty > (int) $product['stock']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi');
        }

        $newQty = (int) ($cart[$key]['qty'] ?? 0) + $qty;

        $cart[$key] = $products->cartItem(
            $product,
            $newQty,
            $variant
        );

        $this->persistCart($cart);

        if ($this->request->getPost('buy_now')) {
            session()->set('selected', [$key]);

            return redirect()->to('/checkout');
        }

        return redirect()->back()
            ->with('ok', 'Berhasil ditambahkan ke keranjang')
            ->with('link', ['Lihat Keranjang', site_url('keranjang')]);
    }

    /**
     * Ubah jumlah item melalui fetch.
     */
    public function update($key)
    {
        $cart = session('cart') ?? [];

        if (! isset($cart[$key]) || ($cart[$key]['type'] ?? '') !== 'daily') {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'ok'    => false,
                    'token' => csrf_hash(),
                ]);
        }

        $product = (new ProductModel())->find($cart[$key]['product_id']);
        $stock   = $product ? (int) $product['stock'] : 0;

        // Hitung jumlah variasi lain dari produk yang sama.
        $others = 0;

        foreach ($cart as $otherKey => $item) {
            if (
                $otherKey !== $key
                && (int) ($item['product_id'] ?? 0) === (int) $cart[$key]['product_id']
            ) {
                $others += (int) ($item['qty'] ?? 0);
            }
        }

        $max = max(1, $stock - $others);
        $qty = max(1, min((int) $this->request->getPost('qty'), $max));

        $cart[$key]['qty']   = $qty;
        $cart[$key]['stock'] = $stock;

        $this->persistCart($cart);

        return $this->response->setJSON([
            'ok'    => true,
            'qty'   => $qty,
            'max'   => $max,
            'line'  => $cart[$key]['price'] * $qty,
            'token' => csrf_hash(),
        ]);
    }

    /**
     * Hapus item dari keranjang.
     */
    public function remove($key)
    {
        $cart = session('cart') ?? [];

        unset($cart[$key]);

        $this->persistCart($cart);

        session()->set(
            'selected',
            array_values(array_diff(session('selected') ?? [], [$key]))
        );

        return redirect()->to('/keranjang')
            ->with('ok', 'Item dihapus dari keranjang');
    }

    /**
     * Pilih item untuk checkout.
     */
    public function select()
    {
        $cart = session('cart') ?? [];

        $picked = array_values(array_intersect(
            array_keys($cart),
            (array) $this->request->getPost('selected')
        ));

        if (empty($picked)) {
            return redirect()->to('/keranjang')
                ->with('error', 'Pilih minimal satu item');
        }

        session()->set('selected', $picked);

        return redirect()->to('/checkout');
    }

    /**
     * Hitung batas jumlah tiap item berdasarkan stok.
     */
    private function limits(array $cart): array
    {
        $limits = [];

        foreach ($cart as $key => $item) {
            if (($item['type'] ?? '') !== 'daily') {
                continue;
            }

            $others = 0;

            foreach ($cart as $otherKey => $other) {
                if (
                    $otherKey !== $key
                    && (int) ($other['product_id'] ?? 0) === (int) $item['product_id']
                ) {
                    $others += (int) ($other['qty'] ?? 0);
                }
            }

            $limits[$key] = max(
                1,
                (int) ($item['stock'] ?? 0) - $others
            );
        }

        return $limits;
    }

    /**
     * Ambil wishlist milik member.
     * Wishlist pengunjung tetap kosong.
     */
    private function wishlistItems(): array
    {
        if (! session()->has('user_id')) {
            return [];
        }

        $rows = (new WishlistModel())
            ->select('wishlists.product_id')
            ->join('products', 'products.id = wishlists.product_id', 'inner')
            ->where('wishlists.user_id', session('user_id'))
            ->groupBy('wishlists.product_id')
            ->findAll();

        $ids = array_map(
            'intval',
            array_column($rows, 'product_id')
        );

        if (empty($ids)) {
            return [];
        }

        return (new ProductModel())
            ->whereIn('id', $ids)
            ->findAll();
    }
}
