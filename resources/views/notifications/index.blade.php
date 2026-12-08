@extends('layouts.admin')

@section('title', 'Notifikasi')
@section('page_heading', 'Notifikasi')

@section('content')
    <div class="admin-glass-page space-y-5">
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Notifikasi</h1>
                <p class="mt-1 text-sm text-slate-500">Pemberitahuan aktivitas dan tindak lanjut sistem.</p>
            </div>
            <div class="flex items-center gap-3 rounded-xl border border-white/70 bg-white/70 px-4 py-3 shadow-sm backdrop-blur">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-50 text-emerald-600" aria-hidden="true">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 8.5h18C21 16 18 16 18 9ZM10 21h4"/></svg>
                </span>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Belum dibaca</p>
                    <p class="text-lg font-black leading-tight text-[#293d45]">{{ number_format($unreadCount, 0, ',', '.') }}</p>
                </div>
            </div>
        </header>

        <section class="w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-label="Daftar pemberitahuan">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="text-sm font-bold text-[#17365d]">Semua pemberitahuan</h2>
                    <p class="mt-0.5 text-xs text-slate-500">{{ number_format($notifications->total(), 0, ',', '.') }} pemberitahuan</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($notifications as $notification)
                    <article class="grid gap-3 px-5 py-4 transition hover:bg-slate-50/70 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center {{ $notification->read_at ? 'opacity-65' : '' }}">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $notification->read_at ? 'bg-slate-100 text-slate-400' : 'bg-emerald-50 text-emerald-600' }}" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 8.5h18C21 16 18 16 18 9ZM10 21h4"/></svg>
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm font-bold text-slate-800">{{ $notification->title }}</h3>
                                    @if (!$notification->read_at)
                                        <span class="h-2 w-2 rounded-full bg-rose-500" aria-label="Belum dibaca"></span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm leading-5 text-slate-600">{{ $notification->message }}</p>
                                <time class="mt-2 block text-xs text-slate-400">{{ $notification->created_at->locale('id')->translatedFormat('d F Y, H:i') }}</time>
                                @if ($notification->action_url)
                                    <a href="{{ $notification->action_url }}" class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-teal-700 hover:text-teal-900 hover:underline">
                                        Lihat detail
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.2 4.2a.75.75 0 0 1 1.06 0l5 5a.75.75 0 0 1 0 1.06l-5 5A.75.75 0 1 1 7.2 14.2l4.47-4.47L7.2 5.26a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                        @if (!$notification->read_at)
                            <form action="{{ route('notifications.read', $notification) }}" method="POST" class="sm:pl-4">
                                @csrf
                                <button type="submit" class="inline-flex min-h-9 items-center justify-center rounded-lg bg-emerald-600 px-3 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">Tandai dibaca</button>
                            </form>
                        @endif
                    </article>
                @empty
                    <div class="flex flex-col items-center px-6 py-16 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400" aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 8.5h18C21 16 21 16 18 9ZM10 21h4"/></svg>
                        </span>
                        <p class="mt-4 text-sm font-bold text-slate-700">Belum ada pemberitahuan</p>
                        <p class="mt-1 text-xs text-slate-500">Pemberitahuan aktivitas sistem akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            @if ($notifications->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">{{ $notifications->links() }}</div>
            @endif
        </section>
    </div>
@endsection
