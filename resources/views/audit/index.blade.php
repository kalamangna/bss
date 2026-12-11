@extends('layouts.admin')
@section('title', 'Audit Log')
@section('page_heading', 'Audit Log')
@section('content')
<div class="admin-glass-page audit-log-page space-y-5">
    <header>
        <h2 class="text-2xl font-bold tracking-tight leading-tight text-[#17365d]">Audit Log</h2>
        <p class="mt-1 text-sm text-slate-500">Riwayat perubahan penting pada sistem.</p>
    </header>

    <section class="overflow-hidden rounded-xl border border-[#dfe7ef] bg-white shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
        <div class="border-b border-[#dfe7ef] px-6 py-5">
            <p class="text-sm text-[#7a8fa7]">Menampilkan {{ $logs->count() }} aktivitas pada halaman ini.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#f7f9fc] text-xs uppercase tracking-wide text-[#7a8fa7]">
                    <tr>
                        <th class="px-6 py-3 text-center">Nomor</th>
                        <th class="px-6 py-3 text-center">Waktu</th>
                        <th class="px-6 py-3 text-center">User</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                        <th class="px-6 py-3 text-center">Tabel dan Data</th>
                        <th class="px-6 py-3 text-center">Perubahan</th>
                        <th class="px-6 py-3 text-center">Request</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#edf1f5]">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap px-6 py-4 text-center text-slate-500">{{ $logs->firstItem() + $loop->index }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-center">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 text-center">{{ $log->user?->name ?: 'Sistem' }}</td>
                            <td class="px-6 py-4 text-center font-semibold">{{ $log->action }}</td>
                            <td class="px-6 py-4 text-center">{{ $log->table_name }} #{{ $log->record_id ?: '-' }}</td>
                            <td class="max-w-sm px-6 py-4 text-center text-xs text-[#7a8fa7]">
                                <details>
                                    <summary class="cursor-pointer font-semibold text-[#008d5d]">Lihat detail</summary>
                                    <pre class="mt-2 max-w-sm overflow-auto whitespace-pre-wrap text-left">{{ json_encode(['old' => $log->old_values, 'new' => $log->new_values], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                </details>
                            </td>
                            <td class="max-w-xs px-6 py-4 text-center text-xs text-[#7a8fa7]">IP: {{ $log->ip_address ?: '-' }}<br>User-agent: {{ $log->user_agent ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-10 text-center text-[#7a8fa7]">Belum ada audit log.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">{{ $logs->links() }}</div>
        @endif
    </section>
</div>
@endsection
