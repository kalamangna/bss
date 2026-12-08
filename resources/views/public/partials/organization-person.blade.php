<article class="organization-person-card flex w-full max-w-[220px] min-w-0 flex-col items-center text-center">
    <div class="aspect-[4/5] w-28 overflow-hidden rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
        @if ($pejabat->foto_path)
            <img src="{{ asset('storage/'.ltrim($pejabat->foto_path, '/')) }}" alt="Foto {{ $pejabat->nama_lengkap }}" class="block h-full w-full rounded-lg object-cover">
        @else
            <span class="flex h-full w-full items-center justify-center rounded-lg bg-emerald-50 text-4xl font-bold text-emerald-800">{{ strtoupper(substr($pejabat->nama_lengkap, 0, 1)) }}</span>
        @endif
    </div>
    <h4 class="mt-2 break-words text-xs font-bold text-[#17365d]">{{ $pejabat->nama_lengkap }}</h4>
    @if ($pejabat->nip)
        <p class="mt-1 break-all font-mono text-[9px] text-slate-500">NIP: {{ $pejabat->nip }}</p>
    @endif
</article>
