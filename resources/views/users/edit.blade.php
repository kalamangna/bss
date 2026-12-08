@extends('layouts.admin')

@section('title', 'Edit User')
@section('page_heading', 'Edit User')

@section('content')
    <div class="admin-glass-page space-y-5">
        @if (session('success'))
            <div role="status" class="flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span class="font-bold">Berhasil:</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-bold">User belum diperbarui. Ditemukan {{ $errors->count() }} kesalahan:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <p class="mt-2 text-xs text-rose-700">Periksa field yang ditandai, lalu simpan kembali.</p>
            </div>
        @endif

        <header class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-[#17365d]">Edit user</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui akun dan role akses user.</p>
            </div>
            <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center rounded-xl bg-[#a85b32] px-5 py-2.5 text-sm font-bold text-white shadow-[0_6px_18px_rgba(67,48,31,0.2)] transition hover:bg-[#874b2d] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#a45e37] focus-visible:ring-offset-2">Kembali</a>
        </header>

        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-5 rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm ring-1 ring-emerald-950/5 sm:p-6">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block text-sm font-semibold text-slate-700">Nama
                    <input name="name" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                </label>
                <label class="block text-sm font-semibold text-slate-700">Email
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                </label>
                <label class="block text-sm font-semibold text-slate-700">Role
                    <select name="role_id" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                        <option value="">Pilih role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id', $user->role_id) === (string) $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-semibold text-slate-700">Password baru
                    <input type="password" name="password" minlength="8" autocomplete="new-password" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                    <span class="mt-1 block text-xs font-normal text-slate-500">Kosongkan jika password tidak ingin diubah.</span>
                </label>
                <label class="block text-sm font-semibold text-slate-700">Konfirmasi password
                    <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                </label>
                <label class="flex items-center gap-2 self-end pb-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="status" value="1" @checked(old('status', $user->status))>
                    User aktif
                </label>
            </div>

            <div class="flex justify-end border-t border-slate-100 pt-5">
                <button type="submit" class="rounded-xl bg-[#078f83] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#06776e]">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
