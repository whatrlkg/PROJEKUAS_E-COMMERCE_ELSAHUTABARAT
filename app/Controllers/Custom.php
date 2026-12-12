<?php

namespace App\Controllers;

class Custom extends BaseController
{
    const EVENTS  = ['Ulang Tahun', 'Pernikahan', 'Acara Kantor', 'Lainnya'];
    const SIZES   = ['15' => ['15 cm', 8, 250000], '20' => ['20 cm', 16, 350000], '25' => ['25 cm', 24, 450000]];
    const FLAVORS = ['Cokelat' => 0, 'Vanila' => 0, 'Red Velvet' => 25000, 'Keju' => 0, 'Tiramisu' => 25000];

    public function index()
    {
        $cart = session('cart') ?? [];
        $key  = $this->request->getGet('ubah');
        $edit = ($key && ($cart[$key]['type'] ?? '') === 'custom')
            ? $cart[$key] + ['key' => $key]
            : null;

        return view('custom', [
            'events'  => self::EVENTS,
            'sizes'   => self::SIZES,
            'flavors' => self::FLAVORS,
            'min'     => date('Y-m-d', strtotime('+3 days')),
            'edit'    => $edit,
        ]);
    }

    public function add()
    {
        $r = $this->request;

        $valid = $this->validate([
            'event_type' => 'required|in_list[' . implode(',', self::EVENTS) . ']',
            'event_date' => 'required|valid_date',
            'size'       => 'required|in_list[15,20,25]',
            'flavor'     => 'required|in_list[' . implode(',', array_keys(self::FLAVORS)) . ']',
            'cake_text'  => 'permit_empty|max_length[30]',
        ]);

        if (! $valid) {
            return redirect()->back()->withInput()->with('error', 'Field wajib diisi');
        }

        if (strtotime($r->getPost('event_date')) < strtotime('+3 days', strtotime('today'))) {
            return redirect()->back()->withInput()->with('error', 'Tanggal acara minimal 3 hari dari sekarang');
        }

        $cart    = session('cart') ?? [];
        $editKey = $r->getPost('edit_key');
        $isEdit  = $editKey && ($cart[$editKey]['type'] ?? '') === 'custom';
        $key     = $isEdit ? $editKey : 'c' . uniqid();

        $size   = self::SIZES[$r->getPost('size')];
        $photos = $this->savePhotos() ?: ($isEdit ? ($cart[$key]['photos'] ?? []) : []);

        $cart[$key] = [
            'type'       => 'custom',
            'name'       => 'Custom Cake ' . $size[0],
            'price'      => $size[2] + self::FLAVORS[$r->getPost('flavor')],
            'qty'        => 1,
            'event_type' => $r->getPost('event_type'),
            'event_date' => $r->getPost('event_date'),
            'size_key'   => $r->getPost('size'),
            'size'       => $size[0],
            'flavor'     => $r->getPost('flavor'),
            'design'     => $r->getPost('design'),
            'cake_text'  => $r->getPost('cake_text'),
            'note'       => $r->getPost('note'),
            'photos'     => $photos,
        ];

        session()->set('cart', $cart);

        if ($r->getPost('go') === 'checkout') {
            session()->set('selected', [$key]);

            return redirect()->to('/checkout');
        }

        return redirect()->to('/keranjang')->with('ok', 'Custom cake masuk keranjang');
    }

    /**
     * Simpan foto referensi (maksimal 3 foto, 2 MB per foto).
     */
    private function savePhotos(): array
    {
        $saved = [];

        foreach (array_slice($this->request->getFileMultiple('photos') ?: [], 0, 3) as $file) {
            $isImage = $file->isValid()
                && ! $file->hasMoved()
                && str_starts_with((string) $file->getMimeType(), 'image/')
                && $file->getSizeByUnit('mb') <= 2;

            if ($isImage) {
                $name = $file->getRandomName();
                $file->move(FCPATH . 'uploads/custom', $name);
                $saved[] = $name;
            }
        }

        return $saved;
    }
}