<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'user']);

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $purchases = $query->orderBy('created_at', 'desc')->get();
        return response()->json($purchases);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'invoice_number' => 'required|string|unique:purchases,invoice_number',
            'supplier_id' => 'required|exists:suppliers,id',
            'user_id' => 'required|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.hpp' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi pembelian gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            return DB::transaction(function () use ($request) {
                $totalPrice = 0;
                $detailsData = [];

                foreach ($request->items as $item) {
                    $subtotal = $item['hpp'] * $item['quantity'];
                    $totalPrice += $subtotal;

                    $detailsData[] = [
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'hpp' => $item['hpp'],
                        'subtotal' => $subtotal,
                    ];
                }

                $purchase = Purchase::create([
                    'invoice_number' => $request->invoice_number,
                    'supplier_id' => $request->supplier_id,
                    'total_price' => $totalPrice,
                    'user_id' => $request->user_id,
                ]);

                foreach ($detailsData as $detail) {
                    PurchaseDetail::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $detail['product_id'],
                        'quantity' => $detail['quantity'],
                        'hpp' => $detail['hpp'],
                        'subtotal' => $detail['subtotal'],
                    ]);

                    // Update stock and HPP in Product master
                    $product = Product::find($detail['product_id']);
                    $product->stock += $detail['quantity'];
                    // Automatically update product's master HPP to latest buying cost
                    $product->hpp = $detail['hpp'];
                    $product->save();
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Pembelian berhasil disimpan',
                    'purchase' => $purchase->load('details.product')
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
        $purchase = Purchase::with(['supplier', 'user', 'details.product'])->find($id);

        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Pembelian tidak ditemukan'
            ], 404);
        }

        return response()->json($purchase);
    }

    public function destroy($id)
    {
        $purchase = Purchase::with('details')->find($id);
        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Pembelian tidak ditemukan'
            ], 404);
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($purchase) {
                // Reverse stock changes
                foreach ($purchase->details as $detail) {
                    $product = Product::find($detail->product_id);
                    if ($product) {
                        $product->stock -= $detail->quantity;
                        $product->save();
                    }
                }
                $purchase->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Pembelian berhasil dihapus dan stok telah disesuaikan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pembelian: ' . $e->getMessage()
            ], 500);
        }
    }
}
