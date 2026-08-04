<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StoreProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Store Profile
        StoreProfile::create([
            'name' => 'Grosir Teh Tini',
            'address' => 'Jl. Raya Perempatan No. 42, Bandung, Jawa Barat',
            'phone' => '0812-3456-7890',
            'receipt_header' => "GROSIR TEH TINI\nMurah, Lengkap, & Bersahabat",
            'receipt_footer' => "Terima Kasih Atas Kunjungan Anda!\nBarang yang sudah dibeli tidak dapat ditukar/dikembalikan.",
        ]);

        // 2. Seed Users (Admin & Kasir)
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@tehtini.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir Utama',
            'username' => 'kasir',
            'email' => 'kasir@tehtini.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // 3. Seed Suppliers
        $suppliers = [
            ['code' => 'SUP01', 'name' => 'Indofood Sukses Makmur', 'phone' => '021-123456', 'address' => 'Kawasan Industri Jakarta'],
            ['code' => 'SUP02', 'name' => 'Unilever Indonesia', 'phone' => '021-789101', 'address' => 'BSD City, Tangerang'],
            ['code' => 'SUP03', 'name' => 'Kalbe Farma', 'phone' => '021-112131', 'address' => 'Cikarang, Bekasi'],
            ['code' => 'SUP04', 'name' => 'Mayora Indah', 'phone' => '021-415161', 'address' => 'Tangerang'],
            ['code' => 'SUP05', 'name' => 'Sinar Sosro', 'phone' => '021-718192', 'address' => 'Bekasi, Jawa Barat'],
        ];

        $supplierModels = [];
        foreach ($suppliers as $supData) {
            $supplierModels[$supData['code']] = Supplier::create($supData);
        }

        // 4. Seed Products (matching PDF categories)
        $products = [
            // Kebutuhan Pokok & Sembako (SUP01 / SUP02)
            [
                'code' => 'PRD00001',
                'barcode' => '8998866200011',
                'name' => 'Minyak Goreng Bimoli 2L',
                'hpp' => 32000.00,
                'price' => 36500.00,
                'supplier_code' => 'SUP01',
                'stock' => 150,
            ],
            [
                'code' => 'PRD00002',
                'barcode' => '8999999002213',
                'name' => 'Beras Pandan Wangi 5kg',
                'hpp' => 68000.00,
                'price' => 78000.00,
                'supplier_code' => 'SUP01',
                'stock' => 80,
            ],
            [
                'code' => 'PRD00003',
                'barcode' => '8998866200028',
                'name' => 'Gula Pasir Gulaku 1kg',
                'hpp' => 13500.00,
                'price' => 16000.00,
                'supplier_code' => 'SUP01',
                'stock' => 200,
            ],
            [
                'code' => 'PRD00004',
                'barcode' => '8999999044121',
                'name' => 'Tepung Segitiga Biru 1kg',
                'hpp' => 10500.00,
                'price' => 12500.00,
                'supplier_code' => 'SUP01',
                'stock' => 120,
            ],
            [
                'code' => 'PRD00005',
                'barcode' => '8999999055110',
                'name' => 'Susu Kental Manis Frisian Flag 370g',
                'hpp' => 9800.00,
                'price' => 12000.00,
                'supplier_code' => 'SUP02',
                'stock' => 300,
            ],

            // Makanan Ringan & Minuman (SUP04 / SUP05)
            [
                'code' => 'PRD00006',
                'barcode' => '8992741987654',
                'name' => 'Biskuit Roma Kelapa 300g',
                'hpp' => 8500.00,
                'price' => 10500.00,
                'supplier_code' => 'SUP04',
                'stock' => 100,
            ],
            [
                'code' => 'PRD00007',
                'barcode' => '8992741123456',
                'name' => 'Wafer Beng Beng 20g',
                'hpp' => 1800.00,
                'price' => 2500.00,
                'supplier_code' => 'SUP04',
                'stock' => 500,
            ],
            [
                'code' => 'PRD00008',
                'barcode' => '8991001100223',
                'name' => 'Teh Botol Sosro Kotak 250ml',
                'hpp' => 2400.00,
                'price' => 3500.00,
                'supplier_code' => 'SUP05',
                'stock' => 450,
            ],
            [
                'code' => 'PRD00009',
                'barcode' => '8992761001122',
                'name' => 'Aqua Air Mineral 600ml',
                'hpp' => 2200.00,
                'price' => 3500.00,
                'supplier_code' => 'SUP01',
                'stock' => 600,
            ],
            [
                'code' => 'PRD00010',
                'barcode' => '8991111002233',
                'name' => 'Kopi Kapal Api Mix 10x25g',
                'hpp' => 11000.00,
                'price' => 13500.00,
                'supplier_code' => 'SUP04',
                'stock' => 180,
            ],

            // Obat-obatan (SUP03)
            [
                'code' => 'PRD00011',
                'barcode' => '8992789001111',
                'name' => 'Mixagrip Flu Strip 4 Kaplet',
                'hpp' => 2000.00,
                'price' => 3000.00,
                'supplier_code' => 'SUP03',
                'stock' => 250,
            ],
            [
                'code' => 'PRD00012',
                'barcode' => '8992789002222',
                'name' => 'Promag Strip 12 Tablet',
                'hpp' => 7500.00,
                'price' => 9500.00,
                'supplier_code' => 'SUP03',
                'stock' => 150,
            ],
            [
                'code' => 'PRD00013',
                'barcode' => '8992789003335',
                'name' => 'OBH Combi Batuk 100ml',
                'hpp' => 14500.00,
                'price' => 18000.00,
                'supplier_code' => 'SUP03',
                'stock' => 90,
            ],

            // Perawatan Pribadi (SUP02)
            [
                'code' => 'PRD00014',
                'barcode' => '8999999012345',
                'name' => 'Sabun Mandi Lifebuoy 85g',
                'hpp' => 3100.00,
                'price' => 4500.00,
                'supplier_code' => 'SUP02',
                'stock' => 300,
            ],
            [
                'code' => 'PRD00015',
                'barcode' => '8999999543210',
                'name' => 'Shampoo Clear Menthol 160ml',
                'hpp' => 21000.00,
                'price' => 26500.00,
                'supplier_code' => 'SUP02',
                'stock' => 100,
            ],
            [
                'code' => 'PRD00016',
                'barcode' => '8999999778899',
                'name' => 'Detergen Rinso Cair 750ml',
                'hpp' => 16500.00,
                'price' => 20500.00,
                'supplier_code' => 'SUP02',
                'stock' => 140,
            ],

            // Lain-lain
            [
                'code' => 'PRD00017',
                'barcode' => '8888866100112',
                'name' => 'Baterai ABC Alkaline AA 4 Pcs',
                'hpp' => 12500.00,
                'price' => 16500.00,
                'supplier_code' => 'SUP01',
                'stock' => 75,
            ],
            [
                'code' => 'PRD00018',
                'barcode' => '8997009001222',
                'name' => 'Buku Tulis Sidu 38 Lembar 10 Pcs',
                'hpp' => 29000.00,
                'price' => 35000.00,
                'supplier_code' => 'SUP04',
                'stock' => 60,
            ],
        ];

        foreach ($products as $pData) {
            $supCode = $pData['supplier_code'];
            unset($pData['supplier_code']);
            $pData['supplier_id'] = $supplierModels[$supCode]->id ?? null;
            Product::create($pData);
        }
    }
}
