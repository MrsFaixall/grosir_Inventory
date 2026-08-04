<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Purchase;
use App\Models\ReturnLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function salesDetail(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $details = SaleDetail::with(['sale.cashier', 'product'])
            ->whereHas('sale', function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ]);
            })
            ->get()
            ->map(function($detail) {
                return [
                    'date' => $detail->created_at->toDateTimeString(),
                    'invoice_number' => $detail->sale->invoice_number,
                    'product_code' => $detail->product->code ?? 'Deleted',
                    'product_name' => $detail->product->name ?? 'Deleted Product',
                    'quantity' => $detail->quantity,
                    'hpp' => $detail->hpp,
                    'price' => $detail->price,
                    'subtotal' => $detail->subtotal,
                    'cashier' => $detail->sale->cashier->name ?? 'System',
                    'profit' => ($detail->price - $detail->hpp) * $detail->quantity,
                ];
            });

        return response()->json([
            'success' => true,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'data' => $details,
            'summary' => [
                'total_quantity' => $details->sum('quantity'),
                'total_sales' => $details->sum('subtotal'),
                'total_profit' => $details->sum('profit'),
            ]
        ]);
    }

    public function salesTotal(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $sales = Sale::with('cashier')
            ->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->orderBy('created_at', 'asc')
            ->get();

        // Group sales by date
        $grouped = $sales->groupBy(function($sale) {
            return $sale->created_at->toDateString();
        })->map(function($daySales, $date) {
            return [
                'date' => $date,
                'transactions_count' => $daySales->count(),
                'total_amount' => $daySales->sum('total_price'),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'data' => $grouped,
            'totals' => [
                'total_transactions' => $sales->count(),
                'total_amount' => $sales->sum('total_price'),
            ]
        ]);
    }

    public function dailyRecap(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $start = Carbon::parse($date)->startOfDay();
        $end = Carbon::parse($date)->endOfDay();

        // 1. Sales
        $sales = Sale::whereBetween('created_at', [$start, $end])->get();
        $totalSales = $sales->sum('total_price');
        $salesCount = $sales->count();

        // 2. Purchases
        $purchases = Purchase::whereBetween('created_at', [$start, $end])->get();
        $totalPurchases = $purchases->sum('total_price');
        $purchasesCount = $purchases->count();

        // 3. Returns
        $returns = ReturnLog::whereBetween('created_at', [$start, $end])->get();
        $returnsToSupplier = $returns->where('type', 'to_supplier')->sum('total_price');
        $returnsFromCustomer = $returns->where('type', 'from_customer')->sum('total_price');
        $returnsCount = $returns->count();

        // 4. Gross Profit (Sales margin)
        $saleDetails = SaleDetail::whereHas('sale', function($q) use ($start, $end) {
            $q->whereBetween('created_at', [$start, $end]);
        })->get();

        $grossProfit = $saleDetails->sum(function($detail) {
            return ($detail->price - $detail->hpp) * $detail->quantity;
        });

        return response()->json([
            'success' => true,
            'date' => $date,
            'data' => [
                'sales_count' => $salesCount,
                'total_sales' => $totalSales,
                'purchases_count' => $purchasesCount,
                'total_purchases' => $totalPurchases,
                'returns_count' => $returnsCount,
                'returns_to_supplier' => $returnsToSupplier,
                'returns_from_customer' => $returnsFromCustomer,
                'gross_profit' => $grossProfit,
                'net_flow' => $totalSales - $totalPurchases - $returnsToSupplier + $returnsFromCustomer,
            ]
        ]);
    }
}
