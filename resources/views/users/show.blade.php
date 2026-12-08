@extends('layouts.admin')

@section('title', 'Detail User')
@section('page_heading', 'Detail User')

@section('content')
    <div class="admin-glass-page space-y-5">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#17365d]">Detail User</h1>
                <p class="mt-1 text-sm text-slate-500">Informasi akun dan role akses.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Kembali</a>
            </div>
        </header>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold text-[#17365d]">{{ $user->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">Informasi akun pengguna.</p>
            </div>
            <dl class="grid gap-x-8 gap-y-5 px-6 py-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Nama pengguna</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-800">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Username</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $user->username ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Email</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Role</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $user->role?->name ?: 'Belum ditentukan' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Status</dt>
                    <dd class="mt-1 text-sm {{ $user->status ? 'text-emerald-700' : 'text-slate-500' }}">{{ $user->status ? 'Aktif' : 'Nonaktif' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Login terakhir</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $user->last_login?->locale('id')->translatedFormat('d M Y, H:i') ?? 'Belum pernah login' }}</dd>
                </div>
            </dl>
        </section>
    </div>
@endsection
