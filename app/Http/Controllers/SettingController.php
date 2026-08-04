<?php

namespace App\Http\Controllers;

use App\Models\StoreProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function getProfile()
    {
        $profile = StoreProfile::first();
        if (!$profile) {
            $profile = StoreProfile::create([
                'name' => 'Toko Kasir',
                'address' => '',
                'phone' => '',
            ]);
        }
        return response()->json($profile);
    }

    public function updateProfile(Request $request)
    {
        $profile = StoreProfile::first();
        if (!$profile) {
            $profile = new StoreProfile();
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'receipt_header' => 'nullable|string',
            'receipt_footer' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $profile->name = $request->name;
        $profile->phone = $request->phone;
        $profile->address = $request->address;
        $profile->receipt_header = $request->receipt_header;
        $profile->receipt_footer = $request->receipt_footer;
        $profile->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile toko berhasil diperbarui',
            'profile' => $profile
        ]);
    }

    public function backupDatabase()
    {
        try {
            $tables = ['users', 'suppliers', 'products', 'sales', 'sale_details', 'purchases', 'purchase_details', 'returns', 'return_details', 'store_profiles'];
            $sqlDump = "-- Database Backup\n";
            $sqlDump .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
            $sqlDump .= "-- Engine: Laravel Agnostic SQL Backup\n\n";

            foreach ($tables as $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }

                $sqlDump .= "--\n-- Structure for table `$table`\n--\n\n";
                // Let's add basic structure drop/comment
                $sqlDump .= "-- DROP TABLE IF EXISTS `$table`;\n\n";

                // Fetch rows
                $rows = DB::table($table)->get();
                if ($rows->count() > 0) {
                    $sqlDump .= "--\n-- Dumping data for table `$table`\n--\n\n";
                    
                    // We generate insert statements
                    foreach ($rows as $row) {
                        $arrayRow = (array)$row;
                        $columns = array_keys($arrayRow);
                        $escapedColumns = array_map(function($c) { return "`$c`"; }, $columns);
                        
                        $escapedValues = array_map(function($value) {
                            if (is_null($value)) {
                                return "NULL";
                            }
                            if (is_numeric($value)) {
                                return $value;
                            }
                            return "'" . addslashes($value) . "'";
                        }, array_values($arrayRow));

                        $sqlDump .= "INSERT INTO `$table` (" . implode(', ', $escapedColumns) . ") VALUES (" . implode(', ', $escapedValues) . ");\n";
                    }
                    $sqlDump .= "\n";
                }
            }

            $fileName = "backup_inventory_" . date('Ymd_His') . ".sql";

            return response($sqlDump, 200, [
                'Content-Type' => 'application/octet-stream',
                'Content-Disposition' => "attachment; filename=\"$fileName\"",
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat backup database: ' . $e->getMessage()
            ], 500);
        }
    }
}
