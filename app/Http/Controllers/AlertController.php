<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $alerts = Alert::with(['product', 'batch'])
            ->when($request->type, fn($q, $type) => $q->where('type', $type))
            ->when($request->level, fn($q, $level) => $q->where('level', $level))
            ->when($request->unread, fn($q) => $q->where('is_read', false))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('alerts.index', compact('alerts'));
    }

    public function markAsRead(Alert $alert)
    {
        $alert->markAsRead();
        return back()->with('success', 'Alerta marcada como leída.');
    }

    public function resolve(Alert $alert)
    {
        $alert->resolve();
        return back()->with('success', 'Alerta resuelta.');
    }

    public function getUnreadCount()
    {
        return Alert::unread()->count();
    }
}
