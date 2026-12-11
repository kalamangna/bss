@extends('layouts.admin')

@section('title', 'User & Role')
@section('page_heading', 'User & Role')

@section('content')
    <div class="admin-glass-page space-y-5">
        @if (session('success'))
            <div role="status" class="flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span class="font-bold">Berhasil:</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-bold">Data user belum tersimpan. Ditemukan {{ $errors->count() }} kesalahan:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <p class="mt-2 text-xs text-red-700">Periksa field yang ditandai, lalu kirim ulang formulir.</p>
            </div>
        @endif

        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">User &amp; Role</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola akun aplikasi dan role akses BSS Bongki.</p>
            </div>
            <button type="button" id="toggle-add-user" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="add-user-card" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M10 4v12M4 10h12"/></svg>
                <span>Tambah user</span>
            </button>
        </header>

        <form id="add-user-card" action="{{ route('users.store') }}" method="POST" @class(['hidden' => ! $errors->any(), 'space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm'])>
            @csrf
            <div>
                <h2 class="text-lg font-bold text-[#17365d]">Tambah user</h2>
                <p class="mt-1 text-sm text-slate-500">Tambahkan akun baru dan tentukan role aksesnya.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium text-slate-700">Nama
                    <input name="name" value="{{ old('name') }}" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium text-slate-700">Email
                    <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium text-slate-700">Role
                    <select name="role_id" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium text-slate-700">Password
                    <span class="relative mt-1 block">
                        <input type="password" name="password" required minlength="8" autocomplete="new-password" class="block w-full border-slate-300 px-3 py-2 pr-11">
                        <button type="button" data-password-toggle aria-label="Tampilkan password" title="Tampilkan password" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-10 items-center justify-center rounded-r-lg text-slate-500 transition hover:text-[#874b2d] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#a45e37]">
                            <svg data-eye-icon class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                            <svg data-eye-off-icon class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16.5 16.5 0 0 1-3.1 3.8M6.2 6.3C3.9 7.8 2.5 12 2.5 12s3.4 6 9.5 6c1 0 1.9-.2 2.7-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </span>
                </label>
                <label class="block text-sm font-medium text-slate-700">Konfirmasi password
                    <span class="relative mt-1 block">
                        <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="block w-full border-slate-300 px-3 py-2 pr-11">
                        <button type="button" data-password-toggle aria-label="Tampilkan konfirmasi password" title="Tampilkan password" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-10 items-center justify-center rounded-r-lg text-slate-500 transition hover:text-[#874b2d] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#a45e37]">
                            <svg data-eye-icon class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                            <svg data-eye-off-icon class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16.5 16.5 0 0 1-3.1 3.8M6.2 6.3C3.9 7.8 2.5 12 2.5 12s3.4 6 9.5 6c1 0 1.9-.2 2.7-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </span>
                </label>
                <label class="flex items-center gap-2 self-end pb-2 text-sm text-slate-700">
                    <input type="checkbox" name="status" value="1" @checked(old('status', true))>
                    User aktif
                </label>
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">Simpan user</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-bold text-[#17365d]">Daftar user</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $users->count() }} akun{{ $search !== '' ? ' ditemukan' : ' terdaftar' }}.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-center">No.</th>
                            <th class="px-4 py-3 text-center">Nama Pengguna</th>
                            <th class="px-4 py-3 text-center">Email</th>
                            <th class="px-4 py-3 text-center">Role</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 text-center text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-center font-medium text-slate-800">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-center text-slate-600">{{ $user->email }}</td>
                                <td class="px-4 py-3 text-center text-slate-600">{{ $user->role?->name ?: 'Belum ditentukan' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-center">
                                    <span @class([
                                        'rounded-full px-2.5 py-1 text-xs font-bold',
                                        'bg-emerald-100 text-emerald-800' => $user->status,
                                        'bg-slate-100 text-slate-600' => ! $user->status,
                                    ])>{{ $user->status ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('users.show', $user) }}" title="Lihat" aria-label="Lihat {{ $user->name }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-700 transition hover:bg-sky-100">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2.5 10s2.7-5 7.5-5 7.5 5 7.5 5-2.7 5-7.5 5-7.5-5-7.5-5Z"/><circle cx="10" cy="10" r="2"/></svg>
                                        </a>
                                        <a href="{{ route('users.edit', $user) }}" title="Edit" aria-label="Edit {{ $user->name }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-700 transition hover:bg-amber-100">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 4.7 12.5 4 16Z"/></svg>
                                        </a>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" data-confirm="Hapus pengguna ini? Pengguna tidak dapat login lagi.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="{{ $user->id === auth()->id() ? 'Akun yang sedang digunakan tidak dapat dihapus' : 'Hapus' }}" aria-label="{{ $user->id === auth()->id() ? 'Akun sendiri tidak dapat dihapus' : 'Hapus '.$user->name }}" @disabled($user->id === auth()->id()) @class([
                                                'inline-flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-700 transition hover:bg-rose-100',
                                                'galeri-action-delete' => $user->id !== auth()->id(),
                                                'cursor-not-allowed opacity-50' => $user->id === auth()->id(),
                                            ])>
                                                <svg class="block h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5.5 7l1 13h11l1-13M9 7V4h6v3"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500">{{ $search !== '' ? 'User tidak ditemukan.' : 'Belum ada user.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
                toggle.addEventListener('click', () => {
                    const input = toggle.parentElement?.querySelector('input');
                    if (!input) {
                        return;
                    }

                    const shouldShow = input.type === 'password';
                    input.type = shouldShow ? 'text' : 'password';
                    toggle.setAttribute('aria-pressed', String(shouldShow));
                    toggle.setAttribute('aria-label', shouldShow ? 'Sembunyikan password' : 'Tampilkan password');
                    toggle.setAttribute('title', shouldShow ? 'Sembunyikan password' : 'Tampilkan password');
                    toggle.querySelector('[data-eye-icon]')?.classList.toggle('hidden', shouldShow);
                    toggle.querySelector('[data-eye-off-icon]')?.classList.toggle('hidden', !shouldShow);
                });
            });

            const toggleButton = document.getElementById('toggle-add-user');
            const addForm = document.getElementById('add-user-card');

            if (!toggleButton || !addForm) {
                return;
            }

            toggleButton.addEventListener('click', () => {
                const isHidden = addForm.classList.toggle('hidden');
                toggleButton.setAttribute('aria-expanded', String(!isHidden));
                if (!isHidden) {
                    addForm.querySelector('input[name="name"]')?.focus();
                }
            });
        });
    </script>
@endsection
