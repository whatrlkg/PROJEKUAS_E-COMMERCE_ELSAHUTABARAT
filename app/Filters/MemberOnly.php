<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class MemberOnly implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->has('user_id')) {
            return;
        }

        // Permintaan POST tidak bisa diulang, jadi kembali ke keranjang
                $isPost = strtolower($request->getMethod()) === 'post';
        $path   = trim($request->getUri()->getRoutePath(), '/');

        if ($isPost) {
            $path = (str_starts_with($path, 'akun') || str_starts_with($path, 'alamat'))
                ? 'akun?tab=profil'
                : 'keranjang';
        }

        session()->set('return_to', $path);

        return redirect()->to('/masuk')->with('error', 'Masuk dulu untuk melanjutkan');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak dipakai
    }
}