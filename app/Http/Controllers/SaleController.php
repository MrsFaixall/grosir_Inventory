<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\StoreProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with('cashier');

        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $sales = $query->orderBy('created_at', 'desc')->get();
        return response()->json($sales);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cashier_id' => 'required|exists:users,id',
            'payment_amount' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi transaksi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            return DB::transaction(function () use ($request) {
                $cashierId = $request->cashier_id;
                $paymentAmount = $request->payment_amount;
                $items = $request->items;

                $totalPrice = 0;
                $saleDetailsData = [];

                // 1. Validate stock and calculate totals
                foreach ($items as $item) {
                    $product = Product::find($item['product_id']);
                    
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stok produk '{$product->name}' tidak mencukupi. Tersedia: {$product->stock}, Diminta: {$item['quantity']}");
                    }

                    $subtotal = $product->price * $item['quantity'];
                    $totalPrice += $subtotal;

                    $saleDetailsData[] = [
                        'product_id' => $product->id,
                        'product_model' => $product, // pass model reference for stock update later
                        'quantity' => $item['quantity'],
                        'hpp' => $product->hpp,
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ];
                }

                if ($paymentAmount < $totalPrice) {
                    throw new \Exception("Uang pembayaran kurang. Total: Rp " . number_format($totalPrice) . ", Dibayar: Rp " . number_format($paymentAmount));
                }

                $changeAmount = $paymentAmount - $totalPrice;

                // 2. Generate Invoice Number (Format: INV-YYYYMMDD-XXXX)
                $todayStr = Carbon::today()->format('Ymd');
                $dailyCount = Sale::whereDate('created_at', Carbon::today())->count();
                $seq = str_pad($dailyCount + 1, 4, '0', STR_PAD_LEFT);
                $invoiceNumber = "INV-{$todayStr}-{$seq}";

                // 3. Create Sale Header
                $sale = Sale::create([
                    'invoice_number' => $invoiceNumber,
                    'total_price' => $totalPrice,
                    'payment_amount' => $paymentAmount,
                    'change_amount' => $changeAmount,
                    'cashier_id' => $cashierId,
                ]);

                // 4. Create Sale Details & Update Stocks
                foreach ($saleDetailsData as $detail) {
                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $detail['product_id'],
                        'quantity' => $detail['quantity'],
                        'hpp' => $detail['hpp'],
                        'price' => $detail['price'],
                        'subtotal' => $detail['subtotal'],
                    ]);

                    // Deduct stock
                    $productModel = $detail['product_model'];
                    $productModel->stock -= $detail['quantity'];
                    $productModel->save();
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil disimpan',
                    'sale' => $sale->load('details.product')
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function showByInvoice($invoice_number)
    {
        $sale = Sale::with(['cashier', 'details.product'])
            ->where('invoice_number', $invoice_number)
            ->first();

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice tidak ditemukan'
            ], 404);
        }

        $storeProfile = StoreProfile::first();

        return response()->json([
            'success' => true,
            'sale' => $sale,
            'store_profile' => $storeProfile
        ]);
    }
}
