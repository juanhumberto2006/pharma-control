<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\CajaPOSController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WasteRecordController;
use Illuminate\Support\Facades\Route;

// Cambio de idioma (público)
Route::get('/language/{lang}', [LanguageController::class, 'switch'])->name('language.switch');

// Rutas públicas
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/', [LoginController::class, 'home'])->name('home');

    // ==================== ADMIN Y FARMACÉUTICO ====================
    Route::middleware('role:admin,farmaceutico')->group(function () {
        Route::get('/farmaceutico', [DashboardController::class, 'index'])->name('dashboard.farmaceutico');

        // Inventario y lotes
        Route::resource('inventory', InventoryController::class)
            ->parameters(['inventory' => 'product'])
            ->except(['show']);
        Route::resource('batches', BatchController::class)
            ->parameters(['batches' => 'batch'])
            ->only(['index', 'create', 'store', 'destroy']);
        Route::post('/batches/{batch}/verify', [BatchController::class, 'verify'])->name('batches.verify');

        // Pacientes y recetas
        Route::get('/patients/search', [PatientController::class, 'search'])->name('patients.search');
        Route::resource('patients', PatientController::class)->parameters(['patients' => 'patient']);
        Route::resource('prescriptions', PrescriptionController::class)
            ->parameters(['prescriptions' => 'prescription'])
            ->only(['index', 'create', 'store', 'show']);

        // Reportes básicos
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/expirations', [ReportController::class, 'expirations'])->name('reports.expirations');

        // Alertas
        Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
        Route::post('/alerts/{alert}/mark-read', [AlertController::class, 'markAsRead'])->name('alerts.markRead');
        Route::post('/alerts/{alert}/resolve', [AlertController::class, 'resolve'])->name('alerts.resolve');

        // Mermas
        Route::resource('waste-records', WasteRecordController::class)->only(['index', 'create', 'store', 'destroy']);

        // Anulación de ventas
        Route::post('/sales/{sale}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');
    });

    // ==================== SOLO ADMIN ====================
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');

        // Gestión de cajas
        Route::get('/cajas', [CashRegisterController::class, 'index'])->name('cajas.index');
        Route::post('/cajas', [CashRegisterController::class, 'store'])->name('cajas.store');
        Route::post('/cajas/{caja}/asignar', [CashRegisterController::class, 'asignar'])->name('cajas.asignar');
        Route::post('/cajas/{caja}/abrir', [CashRegisterController::class, 'abrir'])->name('cajas.abrir');
        Route::post('/cajas/{caja}/cerrar', [CashRegisterController::class, 'cerrar'])->name('cajas.cerrar');
        Route::get('/cajas/{caja}', [CashRegisterController::class, 'show'])->name('cajas.show');
        Route::delete('/cajas/{caja}', [CashRegisterController::class, 'destroy'])->name('cajas.destroy');

        // Reportes financieros
        Route::get('/reports/profit', [ReportController::class, 'profitAnalysis'])->name('reports.profit');
        Route::get('/reports/abc', [ReportController::class, 'abcAnalysis'])->name('reports.abc');

        // Compras
        Route::resource('purchases', PurchaseOrderController::class)
            ->parameters(['purchases' => 'purchaseOrder'])
            ->only(['index', 'create', 'store', 'show']);
        Route::post('/purchases/{purchaseOrder}/approve', [PurchaseOrderController::class, 'approve'])->name('purchases.approve');
        Route::post('/purchases/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchases.receive');
        Route::post('/purchases/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchases.cancel');

        // Catálogos y usuarios
        Route::resource('suppliers', SupplierController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('users', UserController::class)->parameters(['users' => 'user'])->except(['show']);
        Route::resource('inventory-adjustments', InventoryAdjustmentController::class)
            ->parameters(['inventory-adjustments' => 'adjustment'])
            ->only(['index', 'create', 'store']);

        // Documentación
        Route::get('/documentacion/descargar', [DocumentController::class, 'descargarDocumentacion'])
            ->name('documentacion.descargar');
    });

    // ==================== PUNTO DE VENTA (todos los roles) ====================
    // El controlador verifica que el usuario tenga una caja abierta asignada.
    Route::middleware('role:admin,cajero,farmaceutico')->group(function () {
        Route::get('/mi-caja', [CajaPOSController::class, 'index'])->name('caja.pos');
        Route::get('/mi-caja/buscar', [CajaPOSController::class, 'buscarProducto'])->name('caja.buscar');
        Route::post('/mi-caja/venta', [CajaPOSController::class, 'procesarVenta'])->name('caja.venta');
        Route::get('/mi-caja/ventas', [CajaPOSController::class, 'misVentas'])->name('caja.ventas');
    });

    // Configuración - todos los roles autenticados
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');

    // Ventas (consulta: todos los roles; el controlador limita al cajero a sus propias ventas)
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
});
