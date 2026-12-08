<details class="group/position overflow-hidden rounded-xl border border-slate-200 bg-slate-50/70">
    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-4 py-3 marker:hidden [&::-webkit-details-marker]:hidden">
        <span class="min-w-0 flex-1 whitespace-nowrap text-center text-[11px] font-semibold text-[#17365d] sm:text-xs">{{ $jabatan->nama }}</span>
        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-200/80 text-slate-500 transition-transform group-open/position:rotate-180" aria-hidden="true">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 7.5 5 5 5-5"/></svg>
        </span>
    </summary>
    <div class="border-t border-slate-200 bg-white px-4 py-4">
        @if ($jabatan->aparaturAktif->isNotEmpty())
            <div class="flex flex-wrap justify-center gap-6">
                @foreach ($jabatan->aparaturAktif as $pejabat)
                    <article class="organization-person-card flex w-full max-w-[220px] flex-col items-center p-3 text-center">
                        <div class="aspect-[4/5] w-28 rounded-xl border border-slate-200 bg-white p-1 shadow-md">
                            @if ($pejabat->foto_path)
                                <img src="{{ asset('storage/'.ltrim($pejabat->foto_path, '/')) }}" alt="Foto {{ $pejabat->nama_lengkap }}" class="block h-full w-full rounded-lg object-cover">
                            @else
                                <span class="flex h-full w-full items-center justify-center rounded-lg bg-emerald-50 text-4xl font-bold text-emerald-800">{{ strtoupper(substr($pejabat->nama_lengkap, 0, 1)) }}</span>
                            @endif
                        </div>
                        <h3 class="mt-2 break-words text-xs font-bold text-[#17365d]">{{ $pejabat->nama_lengkap }}</h3>
                        @if ($pejabat->nip)
                            <p class="mt-1 break-all font-mono text-[9px] text-slate-500">NIP: {{ $pejabat->nip }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500">Belum ada aparatur aktif pada jabatan ini.</p>
        @endif
        @if ($jabatan->childrenRecursive->isNotEmpty())
            <div class="mt-4 space-y-3 border-l-2 border-emerald-100 pl-3 sm:pl-5">
                @foreach ($jabatan->childrenRecursive as $child)
                    @include('public.partials.organization-position', ['jabatan' => $child, 'depth' => $depth + 1, 'compactPhoto' => $compactPhoto ?? false])
                @endforeach
            </div>
        @endif
    </div>
</details>
