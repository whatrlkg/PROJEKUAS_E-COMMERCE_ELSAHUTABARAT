<?php

namespace App\Controllers;

use App\Libraries\OrderCanceler;
use App\Models\AddressModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class Account extends BaseController
{
    private const TABS = ['ringkasan', 'poin', 'pesanan', 'profil', 'wishlist'];

    public function index()
    {
        $userId = (int) session('user_id');
        $tab    = (string) $this->request->getGet('tab');

        if (! in_array($tab, self::TABS, true)) {
            $tab = 'ringkasan';
        }

        $user = (new UserModel())->find($userId);

        if (! $user) {
            return redirect()->to('/keluar');
        }

        $orders = (new OrderModel())
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll();

        foreach ($orders as &$order) {
            $order['items'] = json_decode($order['items'] ?? '[]', true) ?: [];
        }
        unset($order);

        $activeOrders = array_values(array_filter(
            $orders,
            static fn ($o) => ! in_array($o['status'], ['Selesai', 'Dibatalkan'], true)
        ));

        $data = [
            'user'         => $user,
            'tab'          => $tab,
            'orders'       => $orders,
            'recentOrders' => array_slice($orders, 0, 3),
            'activeOrders' => $activeOrders,
            'history'      => [],
            'addresses'    => [],
            'wishlist'     => [],
        ];

        if (in_array($tab, ['ringkasan', 'poin'], true)) {
            $data['history'] = db_connect()->table('point_logs')
                ->where('user_id', $userId)
                ->orderBy('id', 'DESC')
                ->limit($tab === 'poin' ? 100 : 5)
                ->get()->getResultArray();
        }

        if ($tab === 'profil') {
            $data['addresses'] = (new AddressModel())
                ->where('user_id', $userId)
                ->orderBy('is_default', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll();
        }

        if ($tab === 'wishlist') {
            $data['wishlist'] = db_connect()->table('wishlists w')
                ->select('w.product_id, p.name, p.category, p.price, p.stock, p.image')
                ->join('products p', 'p.id = w.product_id')
                ->where('w.user_id', $userId)
                ->groupBy('w.product_id')
                ->orderBy('MAX(w.id)', 'DESC', false)
                ->get()->getResultArray();
        }

        return view('account', $data);
    }

    public function updateProfile()
    {
        $id   = (int) session('user_id');
        $data = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'phone' => normalize_phone($this->request->getPost('phone')),
        ];

        $rules = [
            'name' => [
                'rules'  => ['required', 'min_length[2]', 'max_length[100]'],
                'errors' => ['required' => 'Nama wajib diisi', 'min_length' => 'Nama terlalu pendek'],
            ],
            'email' => [
                'rules'  => ['required', 'valid_email', 'max_length[100]', "is_unique[users.email,id,{$id}]"],
                'errors' => [
                    'required'    => 'Email wajib diisi',
                    'valid_email' => 'Format email tidak valid',
                    'is_unique'   => 'Email sudah dipakai akun lain',
                ],
            ],
            'phone' => [
                'rules'  => ['required', 'regex_match[/^08[0-9]{8,12}$/]', "is_unique[users.phone,id,{$id}]"],
                'errors' => [
                    'required'    => 'Nomor HP wajib diisi',
                    'regex_match' => 'Nomor HP tidak valid, contoh 081234567890',
                    'is_unique'   => 'Nomor HP sudah dipakai akun lain',
                ],
            ],
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->to('/akun?tab=profil')
                ->withInput()
                ->with('field_errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data profilmu');
        }

        (new UserModel())->update($id, $data);
        session()->set('user_name', $data['name']);

        return redirect()->to('/akun?tab=profil')->with('ok', 'Profil berhasil diperbarui');
    }

    public function updatePassword()
    {
        $valid = $this->validate([
            'current'  => ['rules' => ['required'], 'errors' => ['required' => 'Isi password saat ini']],
            'password' => [
                'rules'  => ['required', 'min_length[8]', 'max_length[72]'],
                'errors' => ['min_length' => 'Minimal 8 karakter', 'max_length' => 'Maksimal 72 karakter'],
            ],
            'confirm'  => [
                'rules'  => ['required', 'matches[password]'],
                'errors' => ['matches' => 'Konfirmasi tidak sama dengan password baru'],
            ],
        ]);

        $back = redirect()->to('/akun?tab=profil')->with('open', 'password-modal');

        if (! $valid) {
            return $back->with('field_errors', $this->validator->getErrors());
        }

        $users = new UserModel();
        $user  = $users->find(session('user_id'));
        $new   = (string) $this->request->getPost('password');

        if (! $user || ! password_verify((string) $this->request->getPost('current'), $user['password'])) {
            return $back->with('field_errors', ['current' => 'Password saat ini salah']);
        }

        if (password_verify($new, $user['password'])) {
            return $back->with('field_errors', ['password' => 'Password baru tidak boleh sama dengan yang lama']);
        }

        $users->update($user['id'], ['password' => password_hash($new, PASSWORD_DEFAULT)]);
        session()->regenerate();

        return redirect()->to('/akun?tab=profil')->with('ok', 'Password berhasil diganti');
    }

    /**
     * Member hanya bisa membatalkan pesanan yang belum dibayar.
     */
    public function cancel($no)
    {
        $order = (new OrderModel())
            ->where(['order_no' => $no, 'user_id' => session('user_id')])
            ->first();

        if (! $order || $order['status'] !== 'Menunggu Pembayaran') {
            return redirect()->to('/akun?tab=pesanan')->with('error', 'Pesanan ini tidak dapat dibatalkan');
        }

        (new OrderCanceler())->cancel($order);

        return redirect()->to('/akun?tab=pesanan')->with('ok', 'Pesanan ' . $no . ' dibatalkan');
    }
}