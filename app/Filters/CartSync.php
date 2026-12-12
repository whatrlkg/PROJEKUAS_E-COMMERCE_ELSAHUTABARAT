<?php

namespace App\Filters;

use App\Libraries\CartStore;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CartSync implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Tidak dipakai
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $userId = session('user_id');

        // Hanya member yang sedang login
        if (! $userId) {
            return;
        }

        $cart = session('cart') ?? [];
        $hash = md5(json_encode($cart));

        // Tidak ada perubahan, tidak perlu menulis ke database
        if ($hash === session('cart_hash')) {
            return;
        }

        (new CartStore())->save((int) $userId, $cart);
        session()->set('cart_hash', $hash);
    }
}