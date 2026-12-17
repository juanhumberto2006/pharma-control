<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Batch;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Patient;
use App\Models\PurchaseOrder;
use App\Models\CashRegister;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => $this->adminDashboard(),
            'farmaceutico' => $this->farmaceuticoDashboard(),
            'cajero' => $this->cajeroDashboard(),
            default => $this->adminDashboard(),
        };
    }

    private function adminDashboard()
    {
        $today = now()->toDateString();

        // Ventas del día
        $todaySales = Sale::whereDate('created_at', $today)
            ->where('status', 'completada')
            ->sum('total');
        $todayCount = Sale::whereDate('created_at', $today)
            ->where('status', 'completada')
            ->count();

        // Alertas críticas
        $expiredBatches = Batch::where('expiration_date', '<', $today)
            ->where('current_stock', '>', 0)
            ->with('product')
            ->get();

        $expiringSoon = Batch::whereBetween('expiration_date', [$today, now()->addDays(30)->toDateString()])
            ->where('current_stock', '>', 0)
            ->with('product')
            ->orderBy('expiration_date', 'asc')
            ->get();

        $lowStockProducts = Product::where('is_active', true)->get()->filter(function ($product) {
            return $product->stock_status === 'critico' || $product->stock_status === 'sin_stock';
        });

        // Actividad reciente
        $recentSales = Sale::with('user', 'details.product')
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Datos para gráfico semanal
        $weeklySales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $weeklySales[] = [
                'date' => $date,
                'label' => ucfirst(now()->subDays($i)->locale(app()->getLocale())->isoFormat('ddd')),
                'total' => (float) Sale::whereDate('created_at', $date)
                    ->where('status', 'completada')
                    ->sum('total'),
            ];
        }

        // Estadísticas generales
        $totalProducts = Product::where('is_active', true)->count();
        $totalBatches = Batch::notExpired()->count();
        $totalPatients = Patient::where('is_active', true)->count();
        $pendingPurchases = PurchaseOrder::where('status', 'pendiente')->count();

        // Ganancias del mes
        $monthStart = now()->startOfMonth()->toDateString();
        $monthSales = Sale::whereBetween('created_at', [$monthStart, $today . ' 23:59:59'])
            ->where('status', 'completada')
            ->sum('total');
        $monthCost = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('batches', 'sale_details.batch_id', '=', 'batches.id')
            ->whereBetween('sales.created_at', [$monthStart, $today . ' 23:59:59'])
            ->where('sales.status', 'completada')
            ->sum(DB::raw('sale_details.quantity * batches.purchase_price'));
        // La ganancia se calcula sin IVA: (subtotal - descuento) - costo de lo vendido
        $monthNetRevenue = Sale::whereBetween('created_at', [$monthStart, $today . ' 23:59:59'])
            ->where('status', 'completada')
            ->sum(DB::raw('subtotal - discount'));
        $monthProfit = $monthNetRevenue - $monthCost;

        return view('dashboard.admin', compact(
            'todaySales', 'todayCount', 'expiredBatches', 'expiringSoon',
            'lowStockProducts', 'recentSales', 'weeklySales',
            'totalProducts', 'totalBatches', 'totalPatients', 'pendingPurchases',
            'monthSales', 'monthProfit'
        ));
    }

    private function farmaceuticoDashboard()
    {
        $today = now()->toDateString();

        // Alertas de inventario
        $expiredBatches = Batch::where('expiration_date', '<', $today)
            ->where('current_stock', '>', 0)
            ->with('product')
            ->limit(10)
            ->get();

        $expiringSoon = Batch::whereBetween('expiration_date', [$today, now()->addDays(30)->toDateString()])
            ->where('current_stock', '>', 0)
            ->with('product')
            ->orderBy('expiration_date', 'asc')
            ->limit(10)
            ->get();

        $lowStockProducts = Product::where('is_active', true)->get()->filter(function ($product) {
            return $product->stock_status === 'critico' || $product->stock_status === 'sin_stock';
        })->take(10);

        // Recetas pendientes
        $pendingPrescriptions = \App\Models\Prescription::where('status', 'activa')
            ->with('patient')
            ->limit(5)
            ->get();

        // Lotes por verificar
        $unverifiedBatches = Batch::where('is_verified', false)
            ->where('current_stock', '>', 0)
            ->with('product')
            ->limit(5)
            ->get();

        // Ventas de hoy
        $todaySales = Sale::whereDate('created_at', $today)
            ->where('status', 'completada')
            ->sum('total');
        $todayCount = Sale::whereDate('created_at', $today)
            ->where('status', 'completada')
            ->count();

        $totalProducts = Product::where('is_active', true)->count();
        $totalBatches = Batch::notExpired()->count();

        return view('dashboard.farmaceutico', compact(
            'expiredBatches', 'expiringSoon', 'lowStockProducts',
            'pendingPrescriptions', 'unverifiedBatches',
            'todaySales', 'todayCount', 'totalProducts', 'totalBatches'
        ));
    }

    private function cajeroDashboard()
    {
        $today = now()->toDateString();

        // Caja actual
        $currentRegister = CashRegister::where('usuario_asignado_id', auth()->id())
            ->where('estado', 'abierta')
            ->first();

        // Mis ventas de hoy
        $myTodaySales = Sale::whereDate('created_at', $today)
            ->where('user_id', auth()->id())
            ->where('status', 'completada')
            ->sum('total');
        $myTodayCount = Sale::whereDate('created_at', $today)
            ->where('user_id', auth()->id())
            ->where('status', 'completada')
            ->count();

        // Mis últimas ventas
        $recentSales = Sale::with('details.product')
            ->where('user_id', auth()->id())
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Productos con stock bajo (para alertar al cliente)
        $lowStockProducts = Product::where('is_active', true)->get()->filter(function ($product) {
            return $product->stock_status === 'critico' || $product->stock_status === 'sin_stock';
        })->take(5);

        return view('dashboard.cajero', compact(
            'currentRegister', 'myTodaySales', 'myTodayCount',
            'recentSales', 'lowStockProducts'
        ));
    }
}
