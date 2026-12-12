<?php

namespace App\Controllers;

use App\Models\UserModel;

class AdminAuth extends BaseController
{
    /**
     * Menampilkan halaman login admin.
     */
    public function login()
    {
        if (session()->has('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/login');
    }

    /**
     * Memproses autentikasi admin.
     */
    public function attempt()
    {
        $email = strtolower(trim(
            (string) $this->request->getPost('email')
        ));

        $password = (string) $this->request->getPost('password');

        // Validasi input.
        if (
            $email === '' ||
            $password === '' ||
            ! filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return redirect()->back()
                ->with('error', 'Silakan masukkan email dan password yang valid.');
        }

        // Cari akun khusus administrator.
        $userModel = new UserModel();

        $admin = $userModel
            ->where('email', $email)
            ->where('role', 'admin')
            ->first();

        // Verifikasi akun dan password.
        if (
            ! $admin ||
            empty($admin['password']) ||
            ! password_verify($password, $admin['password'])
        ) {
            return redirect()->back()
                ->with('error', 'Email atau password admin salah.');
        }

        // Perbarui ID session setelah autentikasi berhasil.
        session()->regenerate(true);

        // Simpan identitas administrator.
        session()->set([
            'admin_id'   => (int) $admin['id'],
            'admin_name' => $admin['name'],
            'admin_role' => 'admin',
        ]);

        return redirect()->to(site_url('admin'))
            ->with('success', 'Selamat datang, ' . $admin['name'] . '!');
    }

    /**
     * Keluar dari akun administrator.
     */
    public function logout()
    {
        session()->remove([
            'admin_id',
            'admin_name',
            'admin_role',
        ]);

        // Perbarui session setelah logout.
        session()->regenerate(true);

        return redirect()->to(site_url('admin/login'))
            ->with('success', 'Kamu berhasil keluar dari akun admin.');
    }
}
