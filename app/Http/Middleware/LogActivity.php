<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class LogActivity
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            try {
                $route = $request->route();
                $accion = $request->method() . ' ' . ($route ? $route->getName() : $request->path());
                $modulo = $this->determinarModulo($request->path());

                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'accion' => $accion,
                    'modulo' => $modulo,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            } catch (\Throwable $e) {
                logger()->error('Error al registrar actividad: ' . $e->getMessage());
            }
        }

        return $response;
    }

    private function determinarModulo(string $path): string
    {
        if (str_contains($path, 'sale')) return 'ventas';
        if (str_contains($path, 'product')) return 'productos';
        if (str_contains($path, 'batch')) return 'lotes';
        if (str_contains($path, 'purchase')) return 'compras';
        if (str_contains($path, 'user')) return 'usuarios';
        if (str_contains($path, 'waste')) return 'mermas';
        if (str_contains($path, 'supplier')) return 'proveedores';
        return 'sistema';
    }
}
