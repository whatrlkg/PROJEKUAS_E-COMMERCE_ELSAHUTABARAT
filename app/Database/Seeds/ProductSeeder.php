<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Chocolate Fudge Birthday Cake',
                'category' => 'Kue',
                'price' => 170000,
                'stock' => 12,
                'image' => 'chocolate-fudge-cake.jpg',
                'label' => 'Best Seller',
                'short_desc' => 'Kue cokelat premium dengan lapisan ganache.',
                'description' => 'Chocolate Fudge Birthday Cake memiliki sponge cokelat yang lembut dengan lapisan ganache cokelat yang kaya rasa. Cocok untuk ulang tahun dan berbagai perayaan spesial.',
                'ingredients' => 'Tepung terigu, telur, cokelat, gula, butter, susu.',
                'shelf_life' => '2-3 hari',
                'storage' => 'Simpan dalam lemari pendingin.',
                'variants' => '15 cm, 18 cm, 20 cm',
            ],
            [
                'name' => 'Croissant Butter',
                'category' => 'Pastry',
                'price' => 25000,
                'stock' => 30,
                'image' => 'croissant-butter.jpg',
                'label' => 'Favorit',
                'short_desc' => 'Croissant renyah dengan aroma butter.',
                'description' => 'Croissant dengan lapisan pastry yang renyah di luar dan lembut di dalam. Memiliki aroma butter yang khas.',
                'ingredients' => 'Tepung terigu, butter, susu, gula, ragi, garam.',
                'shelf_life' => '1-2 hari',
                'storage' => 'Simpan dalam wadah tertutup.',
                'variants' => '',
            ],
            [
                'name' => 'Roti Sobek Cokelat',
                'category' => 'Roti',
                'price' => 28000,
                'stock' => 20,
                'image' => 'roti-sobek-cokelat.jpg',
                'label' => 'Favorit',
                'short_desc' => 'Roti lembut dengan isian cokelat.',
                'description' => 'Roti sobek dengan tekstur lembut dan isian cokelat yang nikmat untuk camilan keluarga.',
                'ingredients' => 'Tepung terigu, telur, susu, gula, butter, ragi, cokelat.',
                'shelf_life' => '2 hari',
                'storage' => 'Simpan dalam wadah tertutup.',
                'variants' => '',
            ],
            [
                'name' => 'Red Velvet Slice',
                'category' => 'Kue',
                'price' => 35000,
                'stock' => 15,
                'image' => 'red-velvet-slice.jpg',
                'label' => 'Best Seller',
                'short_desc' => 'Red velvet lembut dengan cream cheese.',
                'description' => 'Potongan red velvet dengan tekstur lembut dan lapisan cream cheese frosting yang creamy.',
                'ingredients' => 'Tepung terigu, telur, cokelat, butter, susu, cream cheese.',
                'shelf_life' => '2 hari',
                'storage' => 'Simpan dalam lemari pendingin.',
                'variants' => '',
            ],
            [
                'name' => 'Nastar Premium (Toples)',
                'category' => 'Kue Kering',
                'price' => 85000,
                'stock' => 25,
                'image' => 'nastar-premium.jpg',
                'label' => 'Premium',
                'short_desc' => 'Nastar lembut dengan selai nanas.',
                'description' => 'Nastar dengan tekstur lembut dan isian selai nanas. Dikemas dalam toples praktis.',
                'ingredients' => 'Tepung terigu, butter, telur, gula, selai nanas.',
                'shelf_life' => '3-4 minggu',
                'storage' => 'Simpan dalam toples tertutup di tempat kering.',
                'variants' => 'Toples kecil, Toples besar',
            ],
            [
                'name' => 'Pain au Chocolat',
                'category' => 'Pastry',
                'price' => 27000,
                'stock' => 0,
                'image' => 'pain-au-chocolat.jpg',
                'label' => 'Premium',
                'short_desc' => 'Pastry berlapis dengan isian cokelat.',
                'description' => 'Pastry berlapis dengan tekstur renyah dan isian cokelat yang nikmat.',
                'ingredients' => 'Tepung terigu, butter, cokelat, susu, gula, ragi.',
                'shelf_life' => '1-2 hari',
                'storage' => 'Simpan dalam wadah tertutup.',
                'variants' => '',
            ],
            [
                'name' => 'Roti Tawar Gandum',
                'category' => 'Roti',
                'price' => 22000,
                'stock' => 40,
                'image' => 'roti-tawar-gandum.jpg',
                'label' => 'Daily Fresh',
                'short_desc' => 'Roti gandum lembut untuk sarapan.',
                'description' => 'Roti tawar gandum dengan tekstur lembut untuk sarapan dan bekal sehari-hari.',
                'ingredients' => 'Tepung gandum, tepung terigu, susu, gula, ragi, garam.',
                'shelf_life' => '3 hari',
                'storage' => 'Simpan dalam kemasan tertutup.',
                'variants' => '',
            ],
            [
                'name' => 'Kastengel Keju',
                'category' => 'Kue Kering',
                'price' => 90000,
                'stock' => 18,
                'image' => 'kastengel-keju.jpg',
                'label' => 'Premium',
                'short_desc' => 'Kue kering gurih dengan taburan keju.',
                'description' => 'Kastengel dengan cita rasa gurih dan tekstur renyah serta aroma keju yang khas.',
                'ingredients' => 'Tepung terigu, butter, keju, telur, susu.',
                'shelf_life' => '3-4 minggu',
                'storage' => 'Simpan dalam toples tertutup.',
                'variants' => 'Toples kecil, Toples besar',
            ],
            [
                'name' => 'Brownies Fudgy',
                'category' => 'Kue',
                'price' => 65000,
                'stock' => 15,
                'image' => 'brownies-fudgy.jpg',
                'label' => 'Favorit',
                'short_desc' => 'Brownies cokelat dengan tekstur fudgy.',
                'description' => 'Brownies dengan tekstur padat, lembap, dan rasa cokelat yang intens.',
                'ingredients' => 'Cokelat, tepung terigu, telur, gula, butter.',
                'shelf_life' => '3 hari',
                'storage' => 'Simpan dalam wadah tertutup.',
                'variants' => '',
            ],
            [
                'name' => 'Tiramisu Cake',
                'category' => 'Kue',
                'price' => 45000,
                'stock' => 12,
                'image' => 'tiramisu-cake.jpg',
                'label' => 'Premium',
                'short_desc' => 'Cake lembut dengan krim dan kakao.',
                'description' => 'Tiramisu cake dengan perpaduan cake lembut, krim mascarpone, kopi, dan taburan kakao.',
                'ingredients' => 'Tepung terigu, telur, kopi, mascarpone, gula, kakao.',
                'shelf_life' => '2 hari',
                'storage' => 'Simpan dalam lemari pendingin.',
                'variants' => '',
            ],
            [
                'name' => 'Cinnamon Roll',
                'category' => 'Pastry',
                'price' => 22000,
                'stock' => 20,
                'image' => 'cinnamon-roll.jpg',
                'label' => 'Favorit',
                'short_desc' => 'Pastry gulung kayu manis dengan glaze.',
                'description' => 'Cinnamon roll dengan adonan lembut, isian kayu manis, gula, dan lapisan glaze.',
                'ingredients' => 'Tepung terigu, butter, susu, gula, kayu manis, ragi.',
                'shelf_life' => '2 hari',
                'storage' => 'Simpan dalam wadah tertutup.',
                'variants' => '',
            ],
            [
                'name' => 'Sagu Keju Premium',
                'category' => 'Kue Kering',
                'price' => 75000,
                'stock' => 20,
                'image' => 'sagu-keju-premium.jpg',
                'label' => 'Premium',
                'short_desc' => 'Sagu keju renyah dengan aroma keju.',
                'description' => 'Sagu keju dengan tekstur ringan dan renyah serta perpaduan rasa gurih keju.',
                'ingredients' => 'Tepung sagu, keju, butter, telur, gula, santan.',
                'shelf_life' => '3-4 minggu',
                'storage' => 'Simpan dalam toples tertutup di tempat kering.',
                'variants' => 'Toples kecil, Toples besar',
            ],
        ];

        foreach ($products as $product) {
            $existing = $this->db->table('products')
                ->where('name', $product['name'])
                ->get()
                ->getRowArray();

            $data = array_merge($product, [
                'sold' => 0,
                'rating' => 0,
                'review_count' => 0,
                'gallery' => json_encode([]),
            ]);

            if ($existing) {
                // Jangan menghapus foto yang sebelumnya sudah diunggah.
                if (!empty($existing['image'])) {
                    $data['image'] = $existing['image'];
                }

                // Pertahankan statistik penjualan yang sudah ada.
                unset($data['sold'], $data['rating'], $data['review_count']);

                $this->db->table('products')
                    ->where('id', $existing['id'])
                    ->update($data);
            } else {
                $this->db->table('products')->insert($data);
            }
        }
    }
}
