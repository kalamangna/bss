@extends('layouts.admin')

@section('title', 'Profil Akun')
@section('page_heading', 'Profil Akun')

@section('content')
    <style>
        .profile-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            min-height: calc(100vh - 7rem);
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        .profile-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        .profile-page__header,
        .profile-page__card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        .profile-page__header {
            padding: 1.1rem 1.25rem;
            border-radius: 1.1rem;
        }

        .profile-page__card {
            border-radius: 1.25rem;
        }

        .profile-page__card form {
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        .profile-page__card input:not([type="checkbox"]):not([type="radio"]):not([type="file"]) {
            border-color: #d7c8b3 !important;
            background: #f7f1e7 !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        .profile-page__card input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):hover {
            border-color: #cbb99f !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 6px 12px rgba(67, 48, 31, 0.13) !important;
        }

        .profile-page__card input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus {
            border-color: #a45e37 !important;
            background: #f7f1e7 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.14) !important;
            transform: translateY(-1px);
        }

        .profile-photo-card {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 1.25rem;
            padding: 1.25rem 1.5rem;
            text-align: left;
        }

        .profile-photo-card__details {
            min-width: 0;
            flex: 1;
        }

        .profile-photo-card__identity {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem 0.75rem;
        }

        .profile-photo-card__upload {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: end;
            gap: 0.5rem 0.75rem;
            margin-top: 0.65rem;
        }

        .profile-photo-card__upload-help {
            grid-column: 1 / -1;
        }

        .profile-photo-card__avatar {
            position: relative;
            display: flex;
            width: 9.5rem;
            height: 9.5rem;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.92);
            border-radius: 9999px;
            background: #e0edf0;
            box-shadow: 0 5px 16px rgba(41, 61, 69, 0.2);
            color: #527b91;
            font-size: 1.5rem;
            font-weight: 900;
        }

        .profile-photo-card__status {
            position: absolute;
            right: 0.1rem;
            bottom: 0.55rem;
            width: 1.35rem;
            height: 1.35rem;
            border: 3px solid #fff;
            border-radius: 9999px;
            background: #00b887;
        }

        .profile-photo-picker {
            display: flex;
            min-height: 2.75rem;
            align-items: center;
            gap: 0.75rem;
            border: 1px solid #d7c8b3;
            border-radius: 0.65rem;
            background: #f7f1e7;
            padding: 0.35rem 0.45rem;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1);
            transition: border-color 180ms ease, box-shadow 180ms ease;
        }

        .profile-photo-picker:focus-within {
            border-color: #a45e37;
            box-shadow: 0 0 0 3px rgba(164, 94, 55, 0.13), 0 5px 12px rgba(67, 48, 31, 0.12);
        }

        .profile-photo-picker__button {
            display: inline-flex;
            min-height: 2rem;
            flex: 0 0 auto;
            align-items: center;
            gap: 0.45rem;
            border: 1px solid #d7c8b3;
            border-radius: 0.45rem;
            background: rgba(255, 255, 255, 0.7);
            padding: 0.35rem 0.65rem;
            color: #527b91;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 160ms ease, border-color 160ms ease;
        }

        .profile-photo-picker__button:hover {
            border-color: #cbb99f;
            background: #fff;
        }

        .profile-photo-picker__name {
            min-width: 0;
            overflow: hidden;
            color: #59696d;
            font-size: 0.8rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-page__card input:-webkit-autofill,
        .profile-page__card input:-webkit-autofill:hover,
        .profile-page__card input:-webkit-autofill:focus,
        .profile-page__card input:-webkit-autofill:active,
        .profile-page__card input:autofill,
        .profile-page__card input:autofill:hover,
        .profile-page__card input:autofill:focus {
            background: #f7f1e7 !important;
            background-color: #f7f1e7 !important;
            background-image: none !important;
            -webkit-text-fill-color: #334155 !important;
            -webkit-box-shadow: 0 0 0 1000px #f7f1e7 inset, inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            box-shadow: 0 0 0 1000px #f7f1e7 inset, inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: background-color 9999s ease-out 0s;
        }

        .profile-page__title,
        .profile-page__heading {
            color: #293d45;
        }

        .profile-page__muted {
            color: #59696d;
        }

        .profile-page__eyebrow {
            color: #a45e37;
        }

        body.dark-mode .profile-page {
            border-color: rgba(148, 163, 184, 0.22);
            background: rgba(10, 20, 32, 0.24);
        }

        body.dark-mode .profile-page::before {
            background:
                linear-gradient(115deg, rgba(12, 24, 38, 0.84), rgba(18, 30, 43, 0.74) 52%, rgba(24, 30, 40, 0.82)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            filter: blur(2px) saturate(65%);
        }

        body.dark-mode .profile-page__header,
        body.dark-mode .profile-page__card {
            border-color: rgba(148, 163, 184, 0.24);
            background: rgba(17, 29, 45, 0.76);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        body.dark-mode .profile-page__card form {
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        body.dark-mode .profile-page__title,
        body.dark-mode .profile-page__heading,
        body.dark-mode .profile-page label {
            color: #f1f5f9;
        }

        body.dark-mode .profile-page__muted {
            color: #c1ccd8;
        }

        body.dark-mode .profile-page__eyebrow {
            color: #f0b887;
        }

        body.dark-mode .profile-page__card .border-slate-100 {
            border-color: rgba(148, 163, 184, 0.2);
        }

        body.dark-mode .profile-page__card input:not([type="checkbox"]):not([type="radio"]):not([type="file"]) {
            border-color: #52647d !important;
            background: #202d40 !important;
            color: #f1f5f9 !important;
            -webkit-text-fill-color: #f1f5f9;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.36), 0 5px 12px rgba(0, 0, 0, 0.24) !important;
        }

        body.dark-mode .profile-page__card input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):hover {
            border-color: #7185a0 !important;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.34), 0 7px 15px rgba(0, 0, 0, 0.3) !important;
        }

        body.dark-mode .profile-page__card input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus {
            border-color: #d49a73 !important;
            background: #202d40 !important;
            color: #fff !important;
            -webkit-text-fill-color: #fff;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.28), 0 0 0 3px rgba(212, 154, 115, 0.2), 0 7px 14px rgba(0, 0, 0, 0.3) !important;
        }

        body.dark-mode .profile-page__card input:not([type="checkbox"]):not([type="radio"]):not([type="file"])::placeholder {
            color: #aab6c5 !important;
            -webkit-text-fill-color: #aab6c5;
        }

        body.dark-mode .profile-photo-picker {
            border-color: #52647d;
            background: #202d40;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.36), 0 5px 12px rgba(0, 0, 0, 0.24);
        }

        body.dark-mode .profile-photo-picker:focus-within {
            border-color: #d49a73;
            box-shadow: 0 0 0 3px rgba(212, 154, 115, 0.2), 0 5px 12px rgba(0, 0, 0, 0.28);
        }

        body.dark-mode .profile-photo-picker__button {
            border-color: #52647d;
            background: #2b3a50;
            color: #d7e5ef;
        }

        body.dark-mode .profile-photo-picker__button:hover {
            border-color: #7185a0;
            background: #34465e;
        }

        body.dark-mode .profile-photo-picker__name {
            color: #c1ccd8;
        }

        body.dark-mode .profile-photo-card__avatar {
            border-color: #e2e8f0;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.4);
        }

        body.dark-mode .profile-photo-card__status {
            border-color: #172335;
        }

        body.dark-mode .profile-page__card input:-webkit-autofill,
        body.dark-mode .profile-page__card input:-webkit-autofill:hover,
        body.dark-mode .profile-page__card input:-webkit-autofill:focus,
        body.dark-mode .profile-page__card input:-webkit-autofill:active,
        body.dark-mode .profile-page__card input:autofill,
        body.dark-mode .profile-page__card input:autofill:hover,
        body.dark-mode .profile-page__card input:autofill:focus {
            background: #202d40 !important;
            background-color: #202d40 !important;
            background-image: none !important;
            color: #f1f5f9 !important;
            -webkit-text-fill-color: #f1f5f9 !important;
            -webkit-box-shadow: 0 0 0 1000px #202d40 inset, inset 0 2px 5px rgba(0, 0, 0, 0.36), 0 5px 12px rgba(0, 0, 0, 0.24) !important;
            box-shadow: 0 0 0 1000px #202d40 inset, inset 0 2px 5px rgba(0, 0, 0, 0.36), 0 5px 12px rgba(0, 0, 0, 0.24) !important;
            transition: none !important;
        }

        body.dark-mode .profile-page .profile-page__card input:-webkit-autofill,
        body.dark-mode .profile-page .profile-page__card input:-webkit-autofill:hover,
        body.dark-mode .profile-page .profile-page__card input:-webkit-autofill:focus,
        body.dark-mode .profile-page .profile-page__card input:-webkit-autofill:active,
        body.dark-mode .profile-page .profile-page__card input:autofill,
        body.dark-mode .profile-page .profile-page__card input:autofill:hover,
        body.dark-mode .profile-page .profile-page__card input:autofill:focus {
            appearance: none !important;
            background: #202d40 !important;
            background-color: #202d40 !important;
            background-image: none !important;
            color: #f1f5f9 !important;
            -webkit-text-fill-color: #f1f5f9 !important;
            -webkit-box-shadow: 0 0 0 1000px #202d40 inset !important;
            box-shadow: 0 0 0 1000px #202d40 inset !important;
        }

        body.dark-mode .profile-page .profile-page__card input[name="username"]:-webkit-autofill,
        body.dark-mode .profile-page .profile-page__card input[name="username"]:-webkit-autofill:hover,
        body.dark-mode .profile-page .profile-page__card input[name="username"]:-webkit-autofill:focus,
        body.dark-mode .profile-page .profile-page__card input[name="current_password"]:-webkit-autofill,
        body.dark-mode .profile-page .profile-page__card input[name="current_password"]:-webkit-autofill:hover,
        body.dark-mode .profile-page .profile-page__card input[name="current_password"]:-webkit-autofill:focus,
        body.dark-mode .profile-page .profile-page__card input[name="username"]:autofill,
        body.dark-mode .profile-page .profile-page__card input[name="username"]:autofill:hover,
        body.dark-mode .profile-page .profile-page__card input[name="username"]:autofill:focus,
        body.dark-mode .profile-page .profile-page__card input[name="current_password"]:autofill,
        body.dark-mode .profile-page .profile-page__card input[name="current_password"]:autofill:hover,
        body.dark-mode .profile-page .profile-page__card input[name="current_password"]:autofill:focus {
            appearance: none !important;
            background: #202d40 !important;
            background-color: #202d40 !important;
            background-image: none !important;
            color: #f1f5f9 !important;
            -webkit-text-fill-color: #f1f5f9 !important;
            -webkit-box-shadow: 0 0 0 1000px #202d40 inset !important;
            box-shadow: 0 0 0 1000px #202d40 inset !important;
            transition: none !important;
        }

        @media (max-width: 640px) {
            .profile-page {
                min-height: calc(100vh - 6rem);
                margin: -0.25rem;
                padding: 0.85rem;
                border-radius: 1.1rem;
            }

            .profile-page__header {
                padding: 1rem;
            }

            .profile-photo-card {
                gap: 0.85rem;
                padding: 1rem;
            }

            .profile-photo-card__avatar {
                width: 6rem;
                height: 6rem;
            }

            .profile-photo-card__upload {
                grid-template-columns: minmax(0, 1fr);
            }

            .profile-photo-card__upload-help {
                grid-column: auto;
            }
        }
    </style>

    <div class="profile-page space-y-5">
        <header class="profile-page__header">
            <p class="profile-page__eyebrow text-xs font-bold uppercase tracking-[0.16em]">BSS Bongki</p>
            <h1 class="profile-page__title mt-1 text-2xl font-black leading-tight">Profil Akun</h1>
            <p class="profile-page__muted mt-1 text-sm">Perbarui informasi akun dan kata sandi Anda.</p>
        </header>

        <div class="space-y-5">
            <section class="profile-page__card profile-photo-card">
                <div class="relative">
                    <span id="profile-photo-preview" class="profile-photo-card__avatar" aria-hidden="true">
                        @if ($user->profile_photo_path)
                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="" class="h-full w-full object-cover">
                        @else
                            {{ collect(preg_split('/\s+/', trim($user->name)))->filter()->map(fn (string $part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('') }}
                        @endif
                    </span>
                    <span class="profile-photo-card__status" aria-label="{{ $user->status ? 'Akun aktif' : 'Akun nonaktif' }}" title="{{ $user->status ? 'Akun aktif' : 'Akun nonaktif' }}"></span>
                </div>
                <div class="profile-photo-card__details">
                    <div class="profile-photo-card__identity">
                        <h2 class="profile-page__heading text-lg font-black">{{ $user->name }}</h2>
                        <p class="profile-page__muted text-sm">{{ $user->role?->name === 'SUPER ADMIN' ? 'Administrator BSS' : ($user->role?->name ?? 'Pengguna BSS') }}</p>
                        <span @class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold', 'bg-emerald-100 text-emerald-800' => $user->status, 'bg-slate-200 text-slate-700' => ! $user->status])>
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7 7a1 1 0 0 1-1.4 0l-3-3a1 1 0 1 1 1.4-1.4L9 11.6l6.3-6.3a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
                            {{ $user->status ? 'Akun Aktif' : 'Akun Nonaktif' }}
                        </span>
                    </div>

                    <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="profile-photo-card__upload">
                    @csrf
                    @method('PUT')
                    <label class="block text-left text-sm font-semibold text-slate-700">
                        Ubah foto profil
                        <span class="profile-photo-picker mt-1">
                            <input id="profile-photo-input" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required class="sr-only">
                            <span class="profile-photo-picker__button" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13V3m0 0L6.5 6.5M10 3l3.5 3.5M3 12.5v3A1.5 1.5 0 0 0 4.5 17h11a1.5 1.5 0 0 0 1.5-1.5v-3"/></svg>
                                Pilih foto
                            </span>
                            <span id="profile-photo-file-name" class="profile-photo-picker__name">Belum ada foto dipilih</span>
                        </span>
                    </label>
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#527b91] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#426c82]">Simpan foto</button>
                    <p class="profile-page__muted profile-photo-card__upload-help text-xs">JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    </form>
                </div>
            </section>

            <section class="profile-page__card p-5 sm:p-6">
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid gap-5 lg:grid-cols-3">
                    <label class="block text-sm font-semibold text-slate-700">
                        Nama
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" class="mt-1 block w-full cursor-text rounded-lg border-slate-300 px-3 py-2 text-sm">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">
                        Username
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required maxlength="255" autocomplete="off" spellcheck="false" class="mt-1 block w-full cursor-text rounded-lg border-slate-300 px-3 py-2 text-sm">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">
                        Email
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 text-sm">
                    </label>
                </div>

                <div class="border-t border-slate-100 pt-5">
                    <h3 class="profile-page__heading text-sm font-bold">Ubah kata sandi</h3>
                    <p class="profile-page__muted mt-1 text-xs">Kosongkan jika Anda tidak ingin mengganti kata sandi.</p>
                </div>

                <div class="grid gap-5 lg:grid-cols-3">
                    <label class="block text-sm font-semibold text-slate-700">
                        Kata sandi saat ini
                        <input type="password" name="current_password" autocomplete="current-password" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 text-sm">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">
                        Kata sandi baru
                        <input type="password" name="password" minlength="8" autocomplete="new-password" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 text-sm">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">
                        Konfirmasi kata sandi baru
                        <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 text-sm">
                    </label>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Kembali</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-[#527b91] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#426c82]">Simpan perubahan</button>
                </div>
            </form>
        </section>
        </div>
    </div>
    <script>
        const profilePhotoInput = document.getElementById('profile-photo-input');
        const profilePhotoPreview = document.getElementById('profile-photo-preview');
        const profilePhotoFileName = document.getElementById('profile-photo-file-name');
        let profilePhotoPreviewUrl;

        profilePhotoInput?.addEventListener('change', () => {
            const photo = profilePhotoInput.files?.[0];
            if (!photo) {
                return;
            }

            profilePhotoFileName.textContent = photo.name;
            if (profilePhotoPreviewUrl) {
                URL.revokeObjectURL(profilePhotoPreviewUrl);
            }

            profilePhotoPreviewUrl = URL.createObjectURL(photo);
            profilePhotoPreview.replaceChildren();
            const previewImage = document.createElement('img');
            previewImage.src = profilePhotoPreviewUrl;
            previewImage.alt = '';
            previewImage.className = 'h-full w-full object-cover';
            profilePhotoPreview.append(previewImage);
        });
    </script>
@endsection
