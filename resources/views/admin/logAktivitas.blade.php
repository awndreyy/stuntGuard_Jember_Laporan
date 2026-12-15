@extends('layouts.admin')

@section('title', 'Log Aktivitas Admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Log Aktivitas Admin</h1>
            <p class="text-sm text-slate-500 mt-1">Riwayat perubahan data, login, dan aktivitas pengelolaan sistem.</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.logs.index') }}" class="bg-white border border-slate-200 rounded-xl p-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama admin, deskripsi, atau ID..."
                class="w-full rounded-lg border-slate-300 text-sm focus:border-brand focus:ring-brand"
            >

            <select name="action" class="w-full rounded-lg border-slate-300 text-sm focus:border-brand focus:ring-brand">
                <option value="">Semua Aksi</option>
                @foreach (['create' => 'Create', 'update' => 'Update', 'delete' => 'Delete', 'login' => 'Login', 'logout' => 'Logout'] as $val => $label)
                    <option value="{{ $val }}" @selected(request('action') === $val)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="target_type" class="w-full rounded-lg border-slate-300 text-sm focus:border-brand focus:ring-brand">
                <option value="">Semua Modul</option>
                @foreach (['Balita', 'Pengukuran', 'Mpasi', 'Informasi', 'User', 'Auth'] as $modul)
                    <option value="{{ $modul }}" @selected(request('target_type') === $modul)>{{ $modul }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-brand hover:bg-rose-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    Filter
                </button>
                <a href="{{ route('admin.logs.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Tabel Log --}}
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 font-semibold">
                    <tr>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Admin</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                        <th class="px-4 py-3 text-left">Modul</th>
                        <th class="px-4 py-3 text-left">Deskripsi</th>
                        <th class="px-4 py-3 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        @php
                            $badgeClasses = match($log->action) {
                                'create' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'update' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'delete' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default  => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                {{ $log->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-900">
                                {{ $log->user_name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $badgeClasses }}">
                                    {{ strtoupper($log->action) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                {{ $log->target_type ?? '-' }}
                                @if($log->target_id)
                                    <span class="text-xs text-slate-400">({{ $log->target_id }})</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-700">
                                {{ $log->description }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if ($log->old_values || $log->new_values)
                                    <button
                                        type="button"
                                        onclick="openLogModal(this)"
                                        data-title="{{ $log->description }}"
                                        data-ip="{{ $log->ip_address ?? '-' }}"
                                        data-old='@json($log->old_values)'
                                        data-new='@json($log->new_values)'
                                        class="text-xs font-medium text-brand hover:text-rose-700 underline"
                                    >
                                        Lihat Data
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                Belum ada catatan aktivitas admin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.pagination', ['paginator' => $logs, 'label' => 'log aktivitas'])
</div>

{{-- Modal Detail Perubahan Data --}}
<div id="logDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-xl border border-slate-200 max-w-2xl w-full p-6 space-y-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 id="logModalTitle" class="text-lg font-bold text-slate-900">Detail Perubahan</h2>
                <p id="logModalIp" class="text-xs text-slate-500 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeLogModal()" class="text-slate-400 hover:text-slate-700 text-sm font-semibold">
                Tutup
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div>
                <p class="font-semibold text-slate-700 mb-1">Data Sebelumnya (Old)</p>
                <pre id="logModalOld" class="bg-slate-50 border border-slate-200 rounded-lg p-3 overflow-x-auto max-h-64 text-slate-700"></pre>
            </div>
            <div>
                <p class="font-semibold text-slate-700 mb-1">Data Baru (New)</p>
                <pre id="logModalNew" class="bg-rose-50/40 border border-rose-200 rounded-lg p-3 overflow-x-auto max-h-64 text-slate-700"></pre>
            </div>
        </div>
    </div>
</div>

<script>
    function openLogModal(btn) {
        const modal = document.getElementById('logDetailModal');
        const oldData = JSON.parse(btn.getAttribute('data-old') || 'null');
        const newData = JSON.parse(btn.getAttribute('data-new') || 'null');

        document.getElementById('logModalTitle').textContent = btn.getAttribute('data-title');
        document.getElementById('logModalIp').textContent = 'IP Address: ' + btn.getAttribute('data-ip');
        document.getElementById('logModalOld').textContent = oldData ? JSON.stringify(oldData, null, 2) : 'Tidak ada';
        document.getElementById('logModalNew').textContent = newData ? JSON.stringify(newData, null, 2) : 'Tidak ada';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeLogModal() {
        const modal = document.getElementById('logDetailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection