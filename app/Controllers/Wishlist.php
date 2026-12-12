<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\WishlistModel;

class Wishlist extends BaseController
{
    public function toggle()
    {
        if (! session()->has('user_id')) {
            return redirect()->to('/masuk')->with('error', 'Masuk dulu untuk memakai wishlist');
        }

        $model = new WishlistModel();
        $where = [
            'user_id'    => session('user_id'),
            'product_id' => (int) $this->request->getPost('product_id'),
        ];

        $row = $model->where($where)->first();

        if ($row) {
            $model->delete($row['id']);
            $message = 'Dihapus dari wishlist';
        } else {
            $model->insert($where);
            $message = 'Ditambahkan ke wishlist';
        }

        return redirect()->back()->with('ok', $message);
    }
    public function move($productId)
    {
        if (! session()->has('user_id')) {
            return redirect()->to('/masuk');
        }

        $products = new ProductModel();
        $product  = $products->find($productId);

        if (! $product || $product['stock'] < 1) {
            return redirect()->back()->with('error', 'Stok Habis');
        }

        if ($products->variantList($product)) {
            return redirect()->to('produk/' . $product['id'])
                ->with('error', 'Pilih ukuran terlebih dahulu');
        }

        $cart = session('cart') ?? [];
        $key  = 'p' . $product['id'];
        $qty  = min(($cart[$key]['qty'] ?? 0) + 1, $product['stock']);

        $cart[$key] = $products->cartItem($product, $qty);
        session()->set('cart', $cart);

        (new WishlistModel())
            ->where(['user_id' => session('user_id'), 'product_id' => $product['id']])
            ->delete();

        $to = $this->request->getPost('back') === 'akun'
            ? '/akun?tab=wishlist'
            : '/keranjang?tab=wishlist';

        return redirect()->to($to)
            ->with('ok', 'Berhasil dipindah ke keranjang')
            ->with('link', ['Lihat Keranjang', site_url('keranjang')]);
    }

    public function remove($productId)
    {
        if (session()->has('user_id')) {
            (new WishlistModel())
                ->where(['user_id' => session('user_id'), 'product_id' => (int) $productId])
                ->delete();
        }

        $to = $this->request->getPost('back') === 'akun'
            ? '/akun?tab=wishlist'
            : '/keranjang?tab=wishlist';

        return redirect()->to($to)->with('ok', 'Dihapus dari wishlist');
    }
}