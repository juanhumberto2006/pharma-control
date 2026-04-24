<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Batch;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // Ventas por período
        $sales = Sale::with('user')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completada')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalSales = Sale::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completada')
            ->sum('total');

        $totalTransactions = Sale::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completada')
            ->count();

        // Productos más vendidos
        $topProducts = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('sales.status', 'completada')
            ->select('products.name', DB::raw('SUM(sale_details.quantity) as total_qty'), DB::raw('SUM(sale_details.subtotal) as total_amount'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_qty', 'desc')
            ->limit(10)
            ->get();

        // Alertas sanitarias
        $expiredBatches = Batch::where('expiration_date', '<', now()->toDateString())
            ->where('current_stock', '>', 0)
            ->with('product')
            ->get();

        return view('reports.index', compact(
            'sales', 'totalSales', 'totalTransactions',
            'topProducts', 'expiredBatches', 'startDate', 'endDate'
        ));
    }

    public function expirations(Request $request)
    {
        $days = (int) $request->input('days', 90);
        $targetDate = now()->addDays($days)->toDateString();

        $expiringBatches = Batch::whereBetween('expiration_date', [now()->toDateString(), $targetDate])
            ->where('current_stock', '>', 0)
            ->with(['product.category', 'supplier'])
            ->orderBy('expiration_date', 'asc')
            ->get();

        $expiredBatches = Batch::where('expiration_date', '<', now()->toDateString())
            ->where('current_stock', '>', 0)
            ->with(['product.category', 'supplier'])
            ->orderBy('expiration_date', 'asc')
            ->get();

        return view('reports.expirations', compact('expiringBatches', 'expiredBatches', 'days'));
    }

    public function profitAnalysis(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // Profit by product
        $profitByProduct = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->join('batches', 'sale_details.batch_id', '=', 'batches.id')
            ->whereBetween('sales.created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('sales.status', 'completada')
            ->select(
                'products.name',
                DB::raw('SUM(sale_details.quantity) as total_qty'),
                DB::raw('SUM(sale_details.subtotal) as total_revenue'),
                DB::raw('SUM(sale_details.quantity * batches.purchase_price) as total_cost'),
                DB::raw('SUM(sale_details.subtotal - (sale_details.quantity * batches.purchase_price)) as total_profit')
            )
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_profit', 'desc')
            ->get();

        // Profit by supplier
        $profitBySupplier = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('batches', 'sale_details.batch_id', '=', 'batches.id')
            ->join('suppliers', 'batches.supplier_id', '=', 'suppliers.id')
            ->whereBetween('sales.created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('sales.status', 'completada')
            ->select(
                'suppliers.name',
                DB::raw('SUM(sale_details.quantity) as total_qty'),
                DB::raw('SUM(sale_details.subtotal) as total_revenue'),
                DB::raw('SUM(sale_details.quantity * batches.purchase_price) as total_cost'),
                DB::raw('SUM(sale_details.subtotal - (sale_details.quantity * batches.purchase_price)) as total_profit')
            )
            ->groupBy('suppliers.id', 'suppliers.name')
            ->orderBy('total_profit', 'desc')
            ->get();

        return view('reports.profit', compact('profitByProduct', 'profitBySupplier', 'startDate', 'endDate'));
    }

    public function abcAnalysis(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(90)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $products = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('sales.status', 'completada')
            ->select(
                'products.name',
                DB::raw('SUM(sale_details.quantity) as total_qty'),
                DB::raw('SUM(sale_details.subtotal) as total_amount')
            )
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_amount', 'desc')
            ->get();

        $totalRevenue = $products->sum('total_amount');
        $cumulative = 0;

        $classified = $products->map(function ($item) use ($totalRevenue, &$cumulative) {
            $cumulative += $item->total_amount;
            $percentage = $totalRevenue > 0 ? ($item->total_amount / $totalRevenue) * 100 : 0;
            $cumulativePct = $totalRevenue > 0 ? ($cumulative / $totalRevenue) * 100 : 0;

            if ($cumulativePct <= 80) {
                $abc = 'A';
            } elseif ($cumulativePct <= 95) {
                $abc = 'B';
            } else {
                $abc = 'C';
            }

            return (object) [
                'name' => $item->name,
                'total_qty' => $item->total_qty,
                'total_amount' => $item->total_amount,
                'percentage' => $percentage,
                'cumulative_pct' => $cumulativePct,
                'abc' => $abc,
            ];
        });

        return view('reports.abc', compact('classified', 'startDate', 'endDate'));
    }
}
