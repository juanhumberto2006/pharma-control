<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\CajaPOSController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\WasteRecordController;
use Illuminate\Support\Facades\Route;

// Language switch (public)
Route::get('/language/{lang}', [LanguageController::class, 'switch'])->name('language.switch');

// Rutas públicas
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/', fn() => redirect()->route('dashboard'));

    // ==================== ADMIN ====================
    Route::middleware('role:admin')->group(function () {
        // Dashboard admin
        Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');

        // Gestión de Cajas
        Route::get('/cajas', [CashRegisterController::class, 'index'])->name('cajas.index');
        Route::post('/cajas', [CashRegisterController::class, 'store'])->name('cajas.store');
        Route::post('/cajas/{caja}/asignar', [CashRegisterController::class, 'asignar'])->name('cajas.asignar');
        Route::post('/cajas/{caja}/abrir', [CashRegisterController::class, 'abrir'])->name('cajas.abrir');
        Route::post('/cajas/{caja}/cerrar', [CashRegisterController::class, 'cerrar'])->name('cajas.cerrar');
        Route::get('/cajas/{caja}', [CashRegisterController::class, 'show'])->name('cajas.show');
        Route::delete('/cajas/{caja}', [CashRegisterController::class, 'destroy'])->name('cajas.destroy');

        // Inventario y Lotes
        Route::resource('inventory', InventoryController::class)->parameters(['inventory' => 'product']);
        Route::resource('batches', BatchController::class)->parameters(['batches' => 'batch']);
        Route::post('/batches/{batch}/verify', [BatchController::class, 'verify'])->name('batches.verify');

        // Pacientes y Recetas
        Route::resource('patients', PatientController::class)->parameters(['patients' => 'patient']);
        Route::get('/patients/search', [PatientController::class, 'search'])->name('patients.search');
        Route::resource('prescriptions', PrescriptionController::class)->parameters(['prescriptions' => 'prescription']);

        // Reportes
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/expirations', [ReportController::class, 'expirations'])->name('reports.expirations');
        Route::get('/reports/profit', [ReportController::class, 'profitAnalysis'])->name('reports.profit');
        Route::get('/reports/abc', [ReportController::class, 'abcAnalysis'])->name('reports.abc');

        // Compras
        Route::resource('purchases', PurchaseOrderController::class)->parameters(['purchases' => 'purchaseOrder']);
        Route::post('/purchases/{purchaseOrder}/approve', [PurchaseOrderController::class, 'approve'])->name('purchases.approve');
        Route::post('/purchases/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchases.receive');
        Route::post('/purchases/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchases.cancel');

        // Otros recursos de admin
        Route::resource('suppliers', SupplierController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('users', UserController::class)->parameters(['users' => 'user']);
        Route::resource('inventory-adjustments', InventoryAdjustmentController::class)->parameters(['inventory-adjustments' => 'adjustment']);

        // Alertas
        Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
        Route::post('/alerts/{alert}/mark-read', [AlertController::class, 'markAsRead'])->name('alerts.markRead');
        Route::post('/alerts/{alert}/resolve', [AlertController::class, 'resolve'])->name('alerts.resolve');

        // Mermas
        Route::resource('waste-records', WasteRecordController::class);
    });

    // ==================== FARMACÉUTICO ====================
    Route::middleware('role:farmaceutico')->group(function () {
        Route::get('/farmaceutico', [DashboardController::class, 'index'])->name('dashboard.farmaceutico');

        // Acceso a inventario y lotes
        Route::resource('inventory', InventoryController::class)->parameters(['inventory' => 'product']);
        Route::resource('batches', BatchController::class)->parameters(['batches' => 'batch']);
        Route::post('/batches/{batch}/verify', [BatchController::class, 'verify'])->name('batches.verify');
        Route::resource('patients', PatientController::class)->parameters(['patients' => 'patient']);
        Route::resource('prescriptions', PrescriptionController::class)->parameters(['prescriptions' => 'prescription']);

        // Reportes
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/expirations', [ReportController::class, 'expirations'])->name('reports.expirations');

        });

// ==================== CAJERO Y FARMACÉUTICO - Punto de venta ====================
    // Ambos roles pueden acceder al POS, el controlador verifica el acceso
    Route::middleware('role:cajero,farmaceutico')->group(function () {
        Route::get('/mi-caja', [CajaPOSController::class, 'index'])->name('caja.pos');
        Route::get('/mi-caja/buscar', [CajaPOSController::class, 'buscarProducto'])->name('caja.buscar');
        Route::post('/mi-caja/venta', [CajaPOSController::class, 'procesarVenta'])->name('caja.venta');
        Route::get('/mi-caja/ventas', [CajaPOSController::class, 'misVentas'])->name('caja.ventas');
    });

    // Configuración - todos los roles autenticados
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');

    // Ver ventas (todos los roles)
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::post('/sales/{sale}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');

    // Documentación
    Route::get('/documentacion/descargar', [DocumentController::class, 'descargarDocumentacion'])
        ->name('documentacion.descargar');
});
