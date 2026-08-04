<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class ImportInventoryCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import inventory catalog from Salinan inventory.sql file (Bulk Optimized)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = base_path('Salinan inventory.sql');

        if (!file_exists($filePath)) {
            $this->error("File 'Salinan inventory.sql' tidak ditemukan di root folder!");
            return 1;
        }

        $this->info("Memulai proses parsing dan impor produk (Bulk Mode)...");

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            $this->error("Gagal membuka file!");
            return 1;
        }

        // 1. Load existing products and suppliers to memory for super-fast duplicate checks
        $this->info("Memuat data produk & supplier dari Neon ke memori...");
        $existingCodes = Product::pluck('code')->toArray();
        $existingBarcodes = Product::pluck('barcode')->toArray();
        
        $existingCodesMap = array_combine($existingCodes, $existingCodes) ?: [];
        $existingBarcodesMap = array_combine($existingBarcodes, $existingBarcodes) ?: [];

        $suppliers = Supplier::all();
        $suppliersMap = [];
        foreach ($suppliers as $sup) {
            $suppliersMap[$sup->code] = $sup->id;
        }

        $productsToInsert = [];
        $suppliersToInsert = [];
        $suppliersToInsertCodes = [];
        
        $count = 0;
        $duplicateCount = 0;

        $this->info("Membaca data file SQL...");

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);

            // Only parse data rows that start with '('
            if (!str_starts_with($line, '(')) {
                continue;
            }

            // Clean line: remove leading '(' and trailing '),' or ');'
            $cleanLine = preg_replace('/^\(|\),?$|\);?$/', '', $line);

            // Parse using robust built-in CSV parser (handles quotes and escapes)
            $data = str_getcsv($cleanLine, ',', "'", '\\');

            if (count($data) >= 6) {
                $prdcd = trim($data[0]);
                $barcd = trim($data[1]);
                $desc2 = trim($data[2]);
                $hpp = (float)trim($data[3]);
                $price = (float)trim($data[4]);
                $supco = trim($data[5]);

                if ($supco === 'NULL' || $supco === '') {
                    $supco = null;
                }

                $prdcd = substr($prdcd, 0, 8);
                $barcd = substr($barcd, 0, 15);
                $desc2 = substr($desc2, 0, 100);

                // Skip if duplicate in database or duplicate in this file
                if (isset($existingCodesMap[$prdcd]) || isset($existingBarcodesMap[$barcd])) {
                    $duplicateCount++;
                    continue;
                }

                // Add to maps to prevent duplicates inside the sql file itself
                $existingCodesMap[$prdcd] = $prdcd;
                $existingBarcodesMap[$barcd] = $barcd;

                // Handle supplier cache check
                if ($supco) {
                    $supco = substr($supco, 0, 5);
                    if (!isset($suppliersMap[$supco]) && !isset($suppliersToInsertCodes[$supco])) {
                        $suppliersToInsertCodes[$supco] = true;
                        $suppliersToInsert[] = [
                            'code' => $supco,
                            'name' => 'Supplier ' . $supco,
                            'phone' => '021-' . rand(100000, 999999),
                            'address' => 'Alamat Supplier ' . $supco,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    }
                }

                $productsToInsert[] = [
                    'code' => $prdcd,
                    'barcode' => $barcd,
                    'name' => $desc2,
                    'hpp' => $hpp,
                    'price' => $price,
                    'supplier_code_tmp' => $supco,
                    'stock' => rand(20, 150), // Random starting stock for demo
                    'created_at' => now(),
                    'updated_at' => now()
                ];

                $count++;
            }
        }
        fclose($handle);

        $this->info("Selesai membaca file. Ditemukan " . count($productsToInsert) . " produk baru (melewatkan $duplicateCount duplikat).");

        // 2. Insert new suppliers first
        if (count($suppliersToInsert) > 0) {
            $this->info("Menyimpan " . count($suppliersToInsert) . " supplier baru ke database...");
            Supplier::insert($suppliersToInsert);
            
            // Reload suppliers map
            $suppliers = Supplier::all();
            foreach ($suppliers as $sup) {
                $suppliersMap[$sup->code] = $sup->id;
            }
        }

        // 3. Map supplier ids to products
        $finalProductsToInsert = [];
        foreach ($productsToInsert as $p) {
            $supCode = $p['supplier_code_tmp'];
            unset($p['supplier_code_tmp']);
            $p['supplier_id'] = $supCode ? ($suppliersMap[$supCode] ?? null) : null;
            $finalProductsToInsert[] = $p;
        }

        // 4. Bulk insert products in chunks of 500
        $this->info("Menyimpan produk ke database Neon PostgreSQL...");
        $chunks = array_chunk($finalProductsToInsert, 500);
        $inserted = 0;

        try {
            foreach ($chunks as $chunk) {
                DB::transaction(function () use ($chunk, &$inserted, $finalProductsToInsert) {
                    Product::insert($chunk);
                    $inserted += count($chunk);
                });
                $this->info("Berhasil mengimpor $inserted / " . count($finalProductsToInsert) . " produk...");
            }
            
            $this->info("Impor Sukses! Berhasil memasukkan total $inserted produk ke database.");
            return 0;
        } catch (\Exception $e) {
            $this->error("Gagal melakukan impor database: " . $e->getMessage());
            return 1;
        }
    }
}
