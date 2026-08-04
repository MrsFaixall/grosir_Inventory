<?php

namespace App\Http\Controllers;

use App\Models\ReturnLog;
use App\Models\ReturnDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnLog::with(['supplier', 'sale', 'user']);

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $returns = $query->orderBy('created_at', 'desc')->get();
        return response()->json($returns);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:to_supplier,from_customer',
            'supplier_id' => 'required_if:type,to_supplier|exists:suppliers,id|nullable',
            'sale_id' => 'required_if:type,from_customer|exists:sales,id|nullable',
            'user_id' => 'required|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0', // Return value per item
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi retur gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            return DB::transaction(function () use ($request) {
                $type = $request->type;
                $totalPrice = 0;
                $detailsData = [];

                foreach ($request->items as $item) {
                    $product = Product::find($item['product_id']);

                    // If returning to supplier, verify we have enough stock to return
                    if ($type === 'to_supplier' && $product->stock < $item['quantity']) {
                        throw new \Exception("Stok produk '{$product->name}' tidak cukup untuk diretur. Tersedia: {$product->stock}");
                    }

                    $subtotal = $item['price'] * $item['quantity'];
                    $totalPrice += $subtotal;

                    $detailsData[] = [
                        'product_id' => $product->id,
                        'product_model' => $product,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $subtotal,
                    ];
                }

                // Generate Return Number: RET-YYYYMMDD-XXXX
                $todayStr = Carbon::today()->format('Ymd');
                $dailyCount = ReturnLog::whereDate('created_at', Carbon::today())->count();
                $seq = str_pad($dailyCount + 1, 4, '0', STR_PAD_LEFT);
                $returnNumber = "RET-{$todayStr}-{$seq}";

                $returnLog = ReturnLog::create([
                    'return_number' => $returnNumber,
                    'type' => $type,
                    'supplier_id' => $type === 'to_supplier' ? $request->supplier_id : null,
                    'sale_id' => $type === 'from_customer' ? $request->sale_id : null,
                    'total_price' => $totalPrice,
                    'user_id' => $request->user_id,
                ]);

                foreach ($detailsData as $detail) {
                    ReturnDetail::create([
                        'return_id' => $returnLog->id,
                        'product_id' => $detail['product_id'],
                        'quantity' => $detail['quantity'],
                        'price' => $detail['price'],
                        'subtotal' => $detail['subtotal'],
                    ]);

                    // Adjust product stock
                    $product = $detail['product_model'];
                    if ($type === 'to_supplier') {
                        $product->stock -= $detail['quantity']; // decrease stock when returning to supplier
                    } else {
                        $product->stock += $detail['quantity']; // increase stock when receiving back from customer
                    }
                    $product->save();
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi retur berhasil disimpan',
                    'return' => $returnLog->load('details.product')
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function show($id)
    {
        $return = ReturnLog::with(['supplier', 'sale', 'user', 'details.product'])->find($id);

        if (!$return) {
            return response()->json([
                'success' => false,
                'message' => 'Retur tidak ditemukan'
            ], 404);
        }

        return response()->json($return);
    }

    public function destroy($id)
    {
        $returnLog = ReturnLog::with('details')->find($id);
        if (!$returnLog) {
            return response()->json([
                'success' => false,
                'message' => 'Retur tidak ditemukan'
            ], 404);
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($returnLog) {
                foreach ($returnLog->details as $detail) {
                    $product = Product::find($detail->product_id);
                    if ($product) {
                        if ($returnLog->type === 'to_supplier') {
                            $product->stock += $detail->quantity; // add stock back
                        } else {
                            $product->stock -= $detail->quantity; // deduct stock
                        }
                        $product->save();
                    }
                }
                $returnLog->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Retur berhasil dihapus dan stok telah disesuaikan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus retur: ' . $e->getMessage()
            ], 500);
        }
    }
}
