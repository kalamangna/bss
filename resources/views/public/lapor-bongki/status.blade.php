@extends('layouts.public')

@section('title', 'Cek Status Lapor Bongki')

@section('content')
    <style>
        .lapor-status-field {
            min-height: 3.25rem;
            padding: 0.75rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.75rem;
            background: linear-gradient(180deg, #fff 0%, #f1f5f9 100%);
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 8%), 0 3px 0 #cbd5e1, 0 7px 12px rgb(15 23 42 / 10%);
            transition: border-color 180ms ease, box-shadow 180ms ease, background 180ms ease;
        }

        .lapor-status-field:focus {
            border-color: #009f72;
            background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 6%), 0 3px 0 #cbd5e1, 0 7px 12px rgb(15 23 42 / 10%), 0 0 0 3px rgb(0 159 114 / 16%);
            outline: none;
        }

        .public-dark .lapor-status-field {
            border-color: #475569;
            background: linear-gradient(180deg, #1e293b 0%, #172235 100%);
            box-shadow: inset 0 1px 2px rgb(0 0 0 / 25%), 0 3px 0 #0f172a, 0 7px 12px rgb(0 0 0 / 20%);
            color: #e2e8f0;
        }

        .public-dark .lapor-status-field:focus {
            border-color: #34d399;
            background: linear-gradient(180deg, #1e293b 0%, #172235 100%);
            box-shadow: inset 0 1px 2px rgb(0 0 0 / 20%), 0 3px 0 #0f172a, 0 7px 12px rgb(0 0 0 / 20%), 0 0 0 3px rgb(16 185 129 / 18%);
        }

        .public-site main #lapor-status-submit,
        .public-dark .public-site main #lapor-status-submit {
            border-color: #d1fae5 !important;
            background-color: #fff !important;
            color: #047857 !important;
            box-shadow: 0 1px 2px rgb(15 23 42 / .12) !important;
        }

        .public-site main #lapor-status-submit:hover,
        .public-site main #lapor-status-submit:focus-visible {
            border-color: #00855f !important;
            background-color: #009f72 !important;
            color: #fff !important;
        }

        .public-dark .public-site main #lapor-status-submit {
            border-color: #2f7d5f !important;
            background-color: #123c35 !important;
            color: #a7f3d0 !important;
            box-shadow: 0 8px 18px rgba(16, 185, 129, .12) !important;
        }

        .public-dark .public-site main #lapor-status-submit:hover,
        .public-dark .public-site main #lapor-status-submit:focus-visible {
            border-color: #3b9b74 !important;
            background-color: rgb(0 159 114 / .28) !important;
            color: #d1fae5 !important;
        }
    </style>
    <section class="mx-auto max-w-xl px-5 py-10 sm:px-8 sm:py-16">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-700" aria-hidden="true">⌕</span>
                <p class="public-title-eyebrow mt-3">Lapor Bongki</p>
                <h1 class="public-title mt-3 text-2xl font-black text-[#17365d]">Cek Status Laporan</h1>
                <p class="public-title-description mt-2 text-sm leading-6 text-slate-500">Masukkan kode yang diberikan setelah laporan berhasil dikirim.</p>
            </div>
            <form action="{{ route('public.lapor-bongki.status.check') }}" method="POST" class="mt-7 space-y-4">
                @csrf
                <div>
                    <label for="kode" class="mb-1.5 block text-sm font-semibold text-slate-700">Kode Lapor Bongki</label>
                    <input id="kode" name="kode" value="{{ old('kode') }}" required maxlength="40" autocomplete="off" class="lapor-status-field w-full font-mono text-sm uppercase" placeholder="Contoh: LB-20261027-XXXXXXXXXX" />
                    @error('kode')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <button id="lapor-status-submit" type="submit" class="w-full min-h-13 rounded-xl border px-6 py-3 text-sm font-extrabold shadow-md transition hover:-translate-y-0.5">Cek Status</button>
            </form>
            <div class="mt-5 text-center">
                <a href="{{ route('public.lapor-bongki.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Kembali ke halaman Lapor Bongki</a>
            </div>
        </div>
    </section>
@endsection
