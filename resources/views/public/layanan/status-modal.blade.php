@php
    $statusResult = session('public_layanan_status');
    $statusModalShouldOpen = request()->boolean('cek_status')
        || $errors->has('nomor_permohonan')
        || $statusResult !== null;
@endphp

<dialog id="status-modal" aria-labelledby="status-modal-title" class="fixed inset-0 m-auto max-h-[calc(100%-2rem)] w-[calc(100%-2rem)] max-w-md overflow-y-auto rounded-2xl bg-transparent p-0 text-left shadow-2xl backdrop:bg-slate-950/55 backdrop:backdrop-blur-sm">
    <div class="rounded-2xl bg-white p-6 shadow-2xl sm:p-7">
        <div class="flex items-start justify-between gap-4">
            <h2 id="status-modal-title" class="text-lg font-extrabold tracking-tight text-[#17365d]">Cek Status Permohonan</h2>
            <button type="button" data-close-status-modal aria-label="Tutup" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-lg font-bold leading-none text-slate-500 transition hover:bg-slate-200">&times;</button>
        </div>

        <p class="mt-4 text-sm leading-5 text-slate-600">Masukkan <strong>Nomor Permohonan</strong> untuk mengecek status permohonan Anda. Contoh: <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs font-bold text-emerald-700">BSS-202610-AB12CD34</code></p>

        <form method="POST" action="{{ route('public.layanan.status.check') }}" class="mt-4">
            @csrf
            <input type="hidden" name="from_home" value="1">
            <label for="status-nomor-permohonan" class="mb-1.5 block text-sm font-bold text-[#17365d]">Nomor Permohonan <span class="text-rose-600">*</span></label>
            <input id="status-nomor-permohonan" name="nomor_permohonan" value="{{ old('nomor_permohonan', request('nomor_permohonan', $statusResult['nomor_permohonan'] ?? '')) }}" required maxlength="50" autocomplete="off" placeholder="Contoh: BSS-202610-AB12CD34" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
            @error('nomor_permohonan')
                <p role="alert" class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>
            @enderror
            <div class="mt-5 grid grid-cols-2 gap-3">
                <button type="button" data-close-status-modal class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Batal</button>
                <button type="submit" class="service-login-color inline-flex items-center justify-center rounded-xl bg-[#009f72] px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-[#00855f]">Cek Status</button>
            </div>
        </form>

        @if ($statusResult)
            @include('public.layanan.status-result', ['result' => $statusResult, 'showNumber' => false])
        @endif
    </div>
</dialog>

<script>
    (() => {
        const dialog = document.getElementById('status-modal');
        if (!(dialog instanceof HTMLDialogElement)) return;

        document.querySelectorAll('[data-open-status-modal]').forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                dialog.showModal();
                dialog.querySelector('input[name="nomor_permohonan"]')?.focus();
            });
        });

        dialog.querySelectorAll('[data-close-status-modal]').forEach((button) => {
            button.addEventListener('click', () => dialog.close());
        });

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });

        if (@json($statusModalShouldOpen)) {
            dialog.showModal();
        }
    })();
</script>
