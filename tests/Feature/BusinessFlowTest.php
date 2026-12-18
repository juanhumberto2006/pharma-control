<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\CashRegister;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function admin(): User
    {
        return User::where('role', 'admin')->firstOrFail();
    }

    private function cajero(): User
    {
        return User::where('role', 'cajero')->firstOrFail();
    }

    public function test_login_redirects_each_role_and_blocks_inactive_users(): void
    {
        $this->post('/login', ['login' => 'admin@pharmacontrol.com', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->post('/logout');

        $this->post('/login', ['login' => 'PC-00002', 'password' => 'password'])
            ->assertRedirect(route('dashboard.farmaceutico'));
        $this->post('/logout');

        $this->post('/login', ['login' => 'maria.cajera@pharmacontrol.com', 'password' => 'password'])
            ->assertRedirect(route('caja.pos'));
        $this->post('/logout');

        $this->cajero()->update(['is_active' => false]);
        $this->post('/login', ['login' => 'maria.cajera@pharmacontrol.com', 'password' => 'password'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_role_permissions(): void
    {
        $this->actingAs($this->cajero())->get('/inventory')->assertForbidden();
        $this->actingAs($this->cajero())->get('/cajas')->assertForbidden();
        $farm = User::where('role', 'farmaceutico')->first();
        $this->actingAs($farm)->get('/users')->assertForbidden();
        $this->actingAs($farm)->get('/inventory')->assertOk();
        $this->actingAs($this->admin())->get('/inventory')->assertOk();
        $this->actingAs($this->admin())->get('/patients')->assertOk();
    }

    public function test_full_cash_register_and_sale_cycle(): void
    {
        $admin = $this->admin();
        $cajero = $this->cajero();

        // Crear una caja nueva y asignarla al cajero (libera la caja del seeder)
        $this->actingAs($admin)->post('/cajas', ['nombre' => 'Caja 2', 'ubicacion' => 'Entrada'])
            ->assertSessionHas('success');
        $caja = CashRegister::where('nombre', 'Caja 2')->firstOrFail();

        $this->actingAs($admin)->post("/cajas/{$caja->id}/asignar", ['usuario_asignado_id' => $cajero->id])
            ->assertSessionHas('success');
        $this->assertSame($cajero->id, $caja->fresh()->usuario_asignado_id);
        $this->assertNull(CashRegister::where('nombre', 'Caja 1')->value('usuario_asignado_id'));

        // Sin caja abierta, el cajero ve el aviso
        $this->actingAs($cajero)->get('/mi-caja')->assertOk()->assertViewIs('caja.no-asignada');

        $this->actingAs($admin)->post("/cajas/{$caja->id}/abrir", ['monto_inicial' => 100000])
            ->assertSessionHas('success');
        $this->assertSame('abierta', $caja->fresh()->estado);

        $this->actingAs($cajero)->get('/mi-caja')->assertOk()->assertViewIs('caja.pos');

        // Venta
        $batch = Batch::notExpired()->with('product')->firstOrFail();
        $stockBefore = $batch->current_stock;
        $items = json_encode([['product_id' => $batch->product_id, 'batch_id' => $batch->id, 'quantity' => 2]]);

        $this->actingAs($cajero)->post('/mi-caja/venta', ['items' => $items, 'payment_method' => 'efectivo'])
            ->assertRedirect(route('caja.pos'))
            ->assertSessionHas('success');

        $sale = Sale::latest('id')->firstOrFail();
        $this->assertSame($caja->id, $sale->cash_register_id);
        $this->assertSame($stockBefore - 2, $batch->fresh()->current_stock);
        $expectedTotal = round($batch->product->unit_price * 2 * 1.19, 2);
        $this->assertEquals($expectedTotal, (float) $sale->total);
        $this->assertEquals($expectedTotal, (float) $caja->fresh()->total_efectivo);

        // Recibo visible para el cajero
        $this->actingAs($cajero)->get("/sales/{$sale->id}/receipt")->assertOk();

        // Stock insuficiente: no se crea venta
        $tooMany = json_encode([['product_id' => $batch->product_id, 'batch_id' => $batch->id, 'quantity' => 999999]]);
        $count = Sale::count();
        $this->actingAs($cajero)->post('/mi-caja/venta', ['items' => $tooMany, 'payment_method' => 'efectivo'])
            ->assertSessionHas('error');
        $this->assertSame($count, Sale::count());

        // El cajero no puede anular; el admin sí
        $this->actingAs($cajero)->post("/sales/{$sale->id}/cancel")->assertForbidden();
        $this->actingAs($admin)->post("/sales/{$sale->id}/cancel")->assertRedirect(route('sales.show', $sale));
        $this->assertSame('anulada', $sale->fresh()->status);
        $this->assertSame($stockBefore, $batch->fresh()->current_stock);
        $this->assertEquals(0, (float) $caja->fresh()->total_efectivo);

        // Cierre
        $this->actingAs($admin)->post("/cajas/{$caja->id}/cerrar", ['conteo_efectivo_cierre' => 100000])
            ->assertSessionHas('success');
        $caja->refresh();
        $this->assertSame('cerrada', $caja->estado);
        $this->assertEquals(0, (float) $caja->difference);
        $this->assertSame(4, $caja->movements()->count()); // apertura, venta, anulación, cierre

        $this->actingAs($admin)->get("/cajas/{$caja->id}")->assertOk();
    }

    public function test_expired_batch_cannot_be_sold(): void
    {
        $admin = $this->admin();
        $caja = CashRegister::firstOrFail();
        $this->actingAs($admin)->post("/cajas/{$caja->id}/abrir", ['monto_inicial' => 0]);

        $expired = Batch::where('expiration_date', '<', now()->toDateString())->where('current_stock', '>', 0)->firstOrFail();
        $items = json_encode([['product_id' => $expired->product_id, 'batch_id' => $expired->id, 'quantity' => 1]]);

        $this->actingAs($this->cajero())->post('/mi-caja/venta', ['items' => $items, 'payment_method' => 'efectivo'])
            ->assertSessionHas('error');
    }

    public function test_purchase_order_flow_creates_batches(): void
    {
        $admin = $this->admin();
        $product = Product::firstOrFail();

        $this->actingAs($admin)->post('/purchases', [
            'supplier_id' => 1,
            'items' => [['product_id' => $product->id, 'quantity' => 50, 'unit_cost' => 1000]],
        ])->assertSessionHas('success');

        $po = PurchaseOrder::latest('id')->firstOrFail();
        $this->actingAs($admin)->post("/purchases/{$po->id}/approve")->assertSessionHas('success');

        $item = $po->items()->first();
        $this->actingAs($admin)->post("/purchases/{$po->id}/receive", [
            'items' => [[
                'item_id' => $item->id,
                'received_quantity' => 50,
                'batch_number' => 'LOT-TEST-001',
                'expiration_date' => now()->addYear()->toDateString(),
            ]],
        ])->assertSessionHas('success');

        $batch = Batch::where('batch_number', 'LOT-TEST-001')->firstOrFail();
        $this->assertSame($po->id, $batch->purchase_order_id);
        $this->assertSame(50, $batch->current_stock);
        $this->assertSame('recibida', $po->fresh()->status);
    }

    public function test_catalog_crud_and_waste(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/inventory', [
            'name' => 'Producto Test', 'product_code' => 'PT-1', 'category_id' => 1,
            'unit_price' => 1000, 'cost_price' => 500, 'min_stock' => 5, 'max_stock' => 100,
            'requires_prescription' => '1',
        ])->assertRedirect(route('inventory.index'));
        $product = Product::where('product_code', 'PT-1')->firstOrFail();
        $this->assertTrue($product->requires_prescription);

        // Desmarcar la casilla al editar
        $this->actingAs($admin)->put("/inventory/{$product->id}", [
            'name' => 'Producto Test', 'product_code' => 'PT-1', 'category_id' => 1,
            'unit_price' => 1000, 'cost_price' => 500, 'min_stock' => 5, 'max_stock' => 100,
        ])->assertRedirect(route('inventory.index'));
        $this->assertFalse($product->fresh()->requires_prescription);

        $this->actingAs($admin)->post('/batches', [
            'batch_number' => 'LOT-PT-1', 'product_id' => $product->id, 'supplier_id' => 1,
            'quantity' => 20, 'expiration_date' => now()->addYear()->toDateString(), 'purchase_price' => 500,
        ])->assertRedirect(route('batches.index'));
        $batch = Batch::where('batch_number', 'LOT-PT-1')->firstOrFail();

        $this->actingAs($admin)->post('/waste-records', [
            'batch_id' => $batch->id, 'quantity' => 3, 'reason' => 'dannado',
        ])->assertRedirect(route('waste-records.index'));
        $this->assertSame(17, $batch->fresh()->current_stock);

        $this->actingAs($admin)->post('/inventory-adjustments', [
            'product_id' => $product->id, 'new_quantity' => 10, 'reason' => 'conteo_fisico',
        ])->assertRedirect(route('inventory-adjustments.index'));
        $this->assertSame(10, $batch->fresh()->current_stock);

        $this->actingAs($admin)->post('/patients', ['document_id' => 'CC-1', 'name' => 'Paciente'])
            ->assertRedirect(route('patients.index'));
        $this->actingAs($admin)->get('/patients/1/edit')->assertOk();
        $this->actingAs($admin)->post('/prescriptions', [
            'patient_id' => 1, 'doctor_name' => 'Dr. Test', 'prescribed_date' => now()->toDateString(),
        ])->assertRedirect(route('prescriptions.index'));

        $this->actingAs($admin)->post('/users', [
            'name' => 'Nuevo', 'email' => 'nuevo@test.com', 'employee_id' => 'PC-99',
            'password' => 'secret123', 'password_confirmation' => 'secret123', 'role' => 'cajero',
        ])->assertRedirect(route('users.index'));
    }

    public function test_scheduled_alert_commands_run(): void
    {
        $this->artisan('alerts:check-expirations')->assertSuccessful();
        $this->artisan('alerts:check-stock')->assertSuccessful();
        $this->actingAs($this->admin())->get('/alerts')->assertOk();
    }
}
