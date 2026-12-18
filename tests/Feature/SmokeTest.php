<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Recorre todas las pantallas GET con cada rol y verifica que ninguna
 * devuelva un error de servidor.
 */
class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public static function pagesByRole(): array
    {
        $admin = [
            '/admin', '/farmaceutico', '/inventory', '/inventory/create', '/inventory/1/edit',
            '/batches', '/batches/create', '/patients', '/patients/create', '/patients/search?q=a',
            '/prescriptions', '/prescriptions/create', '/reports', '/reports/expirations',
            '/reports/profit', '/reports/abc', '/alerts', '/waste-records', '/waste-records/create',
            '/cajas', '/cajas/1', '/purchases', '/purchases/create', '/suppliers', '/suppliers/create',
            '/suppliers/1/edit', '/categories', '/categories/create', '/categories/1/edit',
            '/users', '/users/create', '/users/1/edit', '/inventory-adjustments',
            '/inventory-adjustments/create', '/settings', '/sales', '/sales/1', '/sales/1/receipt',
            '/mi-caja', '/mi-caja/ventas', '/mi-caja/buscar?q=a', '/',
        ];

        return [
            'admin' => ['admin@pharmacontrol.com', $admin],
            'farmaceutico' => ['sarah.connor@pharmacontrol.com', [
                '/farmaceutico', '/inventory', '/batches', '/patients', '/prescriptions',
                '/reports', '/reports/expirations', '/alerts', '/waste-records', '/settings',
                '/sales', '/mi-caja', '/',
            ]],
            'cajero' => ['maria.cajera@pharmacontrol.com', [
                '/mi-caja', '/mi-caja/ventas', '/mi-caja/buscar?q=a', '/settings', '/sales', '/sales/1', '/sales/1/receipt', '/',
            ]],
        ];
    }

    public function test_all_pages_render_for_every_role(): void
    {
        $failures = [];

        foreach (self::pagesByRole() as $role => [$email, $pages]) {
            $user = User::where('email', $email)->firstOrFail();
            foreach ($pages as $page) {
                $response = $this->actingAs($user)->get($page);
                $status = $response->getStatusCode();
                if ($status >= 400) {
                    $message = $response->exception?->getMessage() ?? '';
                    $failures[] = "[$role] $page => $status " . mb_substr($message, 0, 300);
                }
            }
        }

        $this->assertSame([], $failures, implode("\n", $failures));
    }

    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk();
    }
}
