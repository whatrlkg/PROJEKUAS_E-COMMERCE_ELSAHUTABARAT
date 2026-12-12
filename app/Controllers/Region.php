<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Region extends Controller
{
    public function index(string $level, ?string $code = null)
    {
        $endpoints = [
            'provinces' => 'provinces',
            'regencies' => 'regencies',
            'districts' => 'districts',
            'villages'  => 'villages',
        ];

        if (!isset($endpoints[$level])) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['message' => 'Wilayah tidak ditemukan.']);
        }

        if ($level !== 'provinces' && (!$code || !preg_match('/^[0-9.]+$/', $code))) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['message' => 'Kode wilayah tidak valid.']);
        }

        $url = 'https://wilayah.id/api/' . $endpoints[$level];

        if ($code !== null) {
            $url .= '/' . $code;
        }

        $url .= '.json';

        try {
            $client = \Config\Services::curlrequest([
                'timeout'     => 15,
                'http_errors' => false,
            ]);

            $result = $client->get($url);
            $status = $result->getStatusCode();

            return $this->response
                ->setStatusCode($status)
                ->setContentType('application/json')
                ->setBody($result->getBody());

        } catch (\Throwable $e) {
            log_message('error', 'Gagal mengambil data wilayah: ' . $e->getMessage());

            return $this->response
                ->setStatusCode(502)
                ->setJSON(['message' => 'Gagal mengambil data wilayah dari server.']);
        }
    }
}
