<?php

namespace App\Controllers;

use App\Models\AddressModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Address extends BaseController
{
    private const MAX = 10;

    public function save($id = null)
    {
        $userId = (int) session('user_id');
        $model  = new AddressModel();

        if ($id) {
            $this->own($id);
        }

        $count = $model
            ->where('user_id', $userId)
            ->countAllResults();

        if (! $id && $count >= self::MAX) {
            return $this->fail('Maksimal 10 alamat tersimpan.');
        }

        $latitude  = trim((string) $this->request->getPost('latitude'));
        $longitude = trim((string) $this->request->getPost('longitude'));

        $data = [
            'user_id'     => $userId,
            'label'       => trim((string) $this->request->getPost('label')),
            'recipient'   => trim((string) $this->request->getPost('recipient')),
            'phone'       => $this->normalizePhone(
                (string) $this->request->getPost('phone')
            ),
            'province'    => trim((string) $this->request->getPost('province')),
            'city'        => trim((string) $this->request->getPost('city')),
            'district'    => trim((string) $this->request->getPost('district')),
            'village'     => trim((string) $this->request->getPost('village')),
            'postal_code' => trim((string) $this->request->getPost('postal_code')),
            'address'     => trim((string) $this->request->getPost('address')),
            'note'        => trim((string) $this->request->getPost('note')),
            'latitude'    => $latitude !== '' ? $latitude : null,
            'longitude'   => $longitude !== '' ? $longitude : null,
        ];

        $valid = $this->validateData($data, [
            'label' => [
                'rules' => 'required|in_list[Rumah,Kantor,Lainnya]',
            ],
            'recipient' => [
                'rules' => 'required|max_length[100]',
            ],
            'phone' => [
                'rules' => 'required|regex_match[/^08[0-9]{8,12}$/]',
            ],
            'province' => [
                'rules' => 'required|max_length[100]',
            ],
            'city' => [
                'rules' => 'required|max_length[100]',
            ],
            'district' => [
                'rules' => 'required|max_length[80]',
            ],
            'village' => [
                'rules' => 'required|max_length[100]',
            ],
            'postal_code' => [
                'rules' => 'required|regex_match[/^\d{5}$/]',
            ],
            'address' => [
                'rules' => 'required|max_length[500]',
            ],
            'note' => [
                'rules' => 'permit_empty|max_length[255]',
            ],
        ]);

        if (! $valid) {
            return $this->fail(
                'Data alamat belum lengkap. Periksa kembali nama, nomor HP, wilayah, dan kode pos.'
            );
        }

        // Validasi koordinat peta jika pengguna memilih lokasi.
        if (
            ($latitude !== '' && ! is_numeric($latitude)) ||
            ($longitude !== '' && ! is_numeric($longitude))
        ) {
            return $this->fail('Koordinat lokasi tidak valid.');
        }

        if ($latitude !== '' && ($latitude < -90 || $latitude > 90)) {
            return $this->fail('Latitude lokasi tidak valid.');
        }

        if ($longitude !== '' && ($longitude < -180 || $longitude > 180)) {
            return $this->fail('Longitude lokasi tidak valid.');
        }

        $data['note'] = $data['note'] ?: null;

        if ($id) {
            unset($data['user_id']);
            $model->update($id, $data);
        } else {
            $id = $model->insert($data);
        }

        // Alamat pertama otomatis menjadi alamat utama.
        if ($count === 0 || $this->request->getPost('is_default')) {
            $this->setDefault((int) $id, $userId);
        }

        return $this->done((int) $id, 'Alamat berhasil disimpan.');
    }

    public function makeDefault($id)
    {
        $this->own($id);

        $this->setDefault(
            (int) $id,
            (int) session('user_id')
        );

        return $this->done((int) $id, 'Alamat utama diperbarui.');
    }

    public function delete($id)
    {
        $userId = (int) session('user_id');
        $row    = $this->own($id);
        $model  = new AddressModel();

        $model->delete($id);

        // Jika alamat utama dihapus, alamat lain menggantikannya.
        if ($row['is_default']) {
            $next = $model
                ->where('user_id', $userId)
                ->orderBy('id')
                ->first();

            if ($next) {
                $this->setDefault((int) $next['id'], $userId);
            }
        }

        return $this->done(0, 'Alamat berhasil dihapus.');
    }

    private function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($phone, '62')) {
            $phone = '0' . substr($phone, 2);
        }

        if ($phone !== '' && ! str_starts_with($phone, '0')) {
            $phone = '0' . $phone;
        }

        return $phone;
    }

    private function own($id): array
    {
        $row = (new AddressModel())
            ->where([
                'id'      => $id,
                'user_id' => session('user_id'),
            ])
            ->first();

        return $row ?? throw PageNotFoundException::forPageNotFound();
    }

    private function setDefault(int $id, int $userId): void
    {
        $model = new AddressModel();

        $model
            ->where('user_id', $userId)
            ->set('is_default', 0)
            ->update();

        $model->update($id, ['is_default' => 1]);
    }

    private function target(int $id = 0): string
    {
        if ($this->request->getPost('back') === 'akun') {
            return '/akun?tab=profil';
        }

        return '/checkout' . ($id ? '?alamat=' . $id : '');
    }

    private function fail(string $message)
    {
        return redirect()
            ->to($this->target())
            ->with('error', $message);
    }

    private function done(int $id, string $message)
    {
        return redirect()
            ->to($this->target($id))
            ->with('ok', $message);
    }
}
