<?php

namespace App\Controllers;

use App\Libraries\CartStore;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return $this->show('masuk');
    }

    public function register()
    {
        return $this->show('daftar');
    }
    public function attempt()
    {
        $identity = trim((string) $this->request->getPost('identity'));
        $users    = new UserModel();

        $users->groupStart()->where('email', strtolower($identity));

        if (! str_contains($identity, '@') && normalize_phone($identity) !== '') {
            $users->orWhere('phone', normalize_phone($identity));
        }

        $user = $users->groupEnd()->first();

        $valid = $user
            && $user['role'] !== 'admin'
            && password_verify((string) $this->request->getPost('password'), $user['password']);

        if (! $valid) {
            return redirect()->to('/masuk')->withInput()->with('error', 'Email / nomor HP atau password salah');
        }

        return $this->enter($user, 'Selamat datang kembali, ' . $user['name']);
    }

    public function store()
    {
        $data = [
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => normalize_phone($this->request->getPost('phone')),
            'password' => (string) $this->request->getPost('password'),
            'confirm'  => (string) $this->request->getPost('confirm'),
            'terms'    => (string) $this->request->getPost('terms'),
        ];

        $valid = $this->validateData($data, [
            'name'     => ['rules' => ['required', 'max_length[100]']],
            'email'    => ['rules' => ['required', 'valid_email', 'max_length[100]', 'is_unique[users.email]']],
            'phone'    => ['rules' => ['required', 'regex_match[/^08[0-9]{8,12}$/]', 'is_unique[users.phone]']],
            'password' => ['rules' => ['required', 'min_length[8]', 'max_length[72]']],
            'confirm'  => ['rules' => ['matches[password]']],
            'terms'    => ['rules' => ['required']],
        ]);

        if (! $valid) {
            $message = $this->validator->hasError('email') || $this->validator->hasError('phone')
                ? 'Email atau nomor HP sudah terdaftar / tidak valid'
                : 'Periksa kembali data pendaftaranmu';

            return redirect()->to('/daftar')->withInput()->with('error', $message);
        }

        $users = new UserModel();
        $id    = $users->insert([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);

        return $this->enter($users->find($id), 'Akun berhasil dibuat');
    }
private function enter(array $user, string $message)
{
    session()->regenerate();

    session()->set([
        'user_id'   => $user['id'],
        'user_name' => $user['name'],
    ]);

    $store = new CartStore();

    // Gabungkan keranjang database dengan keranjang tamu.
    $cart = $store->merge(
        $store->load((int) $user['id']),
        session('cart') ?? []
    );

    // Perbarui data produk dan simpan ke session.
    $cart = $store->refresh($cart);
    session()->set('cart', $cart);

    // Simpan keranjang terbaru ke database member.
    $store->save((int) $user['id'], $cart);

    $to = session()->get('return_to');
    session()->remove('return_to');

    return redirect()->to($to ? '/' . ltrim($to, '/') : '/')
        ->with('ok', $message);
}
   public function logout()
{
    $userId = (int) session('user_id');

    if ($userId > 0) {
        $store = new CartStore();

        // Simpan keranjang terakhir milik akun ke database.
        $cart = $store->refresh(session('cart') ?? []);
        $store->save($userId, $cart);
    }

    // Hapus seluruh session akun, termasuk keranjang akun.
    session()->destroy();

    return redirect()->to('/masuk');
}
    private function show(string $mode)
    {
        if (session()->has('user_id')) {
            return redirect()->to('/');
        }

        return view('auth', ['mode' => $mode]);
    }
}