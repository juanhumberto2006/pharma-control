@extends('layouts.app')

@section('title', 'Alertas')

@section('page-title', 'Alertas')

@section('page-subtitle', 'Vencimientos, stock bajo y otros avisos del sistema')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" action="{{ route('alerts.index') }}" class="flex flex-col md:flex-row md:items-end gap-4">
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                <select name="type" id="type" class="rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <option value="">Todos</option>
                    @foreach(['vencimiento' => 'Vencimiento', 'stock_bajo' => 'Stock bajo', 'merma' => 'Merma', 'devolucion' => 'Devolución'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="level" class="block text-sm font-medium text-gray-700 mb-1">Nivel</label>
                <select name="level" id="level" class="rounded-md border border-gray-300 px-3 py-2 text-sm">
                    <option value="">Todos</option>
                    @foreach(['critico' => 'Crítico', 'advertencia' => 'Advertencia', 'info' => 'Información'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('level') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="unread" value="1" @checked(request('unread')) class="rounded border-gray-300">
                Solo no leídas
            </label>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium">
                Filtrar
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nivel</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mensaje</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($alerts as $alert)
                        @php
                            $levelClass = match ($alert->level) {
                                'critico' => 'bg-red-100 text-red-800',
                                'advertencia' => 'bg-yellow-100 text-yellow-800',
                                default => 'bg-blue-100 text-blue-800',
                            };
                            $levelLabel = ['critico' => 'Crítico', 'advertencia' => 'Advertencia', 'info' => 'Info'][$alert->level] ?? $alert->level;
                            $typeLabel = ['vencimiento' => 'Vencimiento', 'stock_bajo' => 'Stock bajo', 'merma' => 'Merma', 'devolucion' => 'Devolución'][$alert->type] ?? $alert->type;
                        @endphp
                        <tr class="{{ $alert->is_read ? '' : 'bg-indigo-50/40' }}">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $alert->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $levelClass }}">{{ $levelLabel }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $typeLabel }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $alert->message }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($alert->resolved_at)
                                    Resuelta {{ $alert->resolved_at->format('d/m/Y') }}
                                @elseif($alert->is_read)
                                    Leída
                                @else
                                    Nueva
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-2">
                                @unless($alert->is_read)
                                    <form method="POST" action="{{ route('alerts.markRead', $alert) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-indigo-600 hover:text-indigo-900">Marcar leída</button>
                                    </form>
                                @endunless
                                @unless($alert->resolved_at)
                                    <form method="POST" action="{{ route('alerts.resolve', $alert) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900">Resolver</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">No hay alertas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $alerts->withQueryString()->links() }}
    </div>
</div>
@endsection
