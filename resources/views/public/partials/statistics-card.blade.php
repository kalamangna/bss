<article class="rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)] transition hover:-translate-y-0.5 hover:shadow-md">
    @php
        $iconStyles = [
            'age' => 'bg-[#f1eaff] text-[#7c3aed]',
            'gender' => 'bg-[#e5f2ff] text-[#2563eb]',
            'religion' => 'bg-[#dff8f0] text-[#078f83]',
            'job' => 'bg-[#fff0d9] text-[#d97706]',
            'marital' => 'bg-[#fce7f3] text-[#db2777]',
            'voting' => 'bg-[#e5f2ff] text-[#2878d0]',
            'education' => 'bg-[#f3e8ff] text-[#8b5bd1]',
            'territory' => 'bg-[#e5f2ff] text-[#2563eb]',
            'environment' => 'bg-[#dff8f0] text-[#078f83]',
        ];
    @endphp
    <div class="flex items-center gap-2.5">
        <span class="inline-grid h-10 w-10 shrink-0 place-items-center rounded-full {{ $iconStyles[$icon] ?? 'bg-slate-100 text-slate-600' }}" aria-hidden="true">
            <svg class="h-5 w-5 fill-none stroke-current" viewBox="0 0 20 20" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8">
                @switch($icon)
                    @case('age')
                        <circle cx="10" cy="10" r="7"/><path d="M10 6v4l2.5 2.5M10 3v1"/>
                        @break
                    @case('gender')
                        <circle cx="7.5" cy="7" r="2.5"/><circle cx="13" cy="8" r="2"/><path d="M2.5 16c.3-2.8 2-4.2 5-4.2s4.7 1.4 5 4.2M12 12.3c2.5-.5 4.2.8 4.5 3.7"/>
                        @break
                    @case('religion')
                        <path d="M10 3 4 6v4.5c0 3.1 2.5 5.5 6 7.5 3.5-2 6-4.4 6-7.5V6l-6-3Z"/><path d="M10 6.5v6M7 9.5h6"/>
                        @break
                    @case('job')
                        <rect x="3.5" y="6.5" width="13" height="9.5" rx="1.5"/><path d="M7 6.5V4h6v2.5M3.5 10h13M8 9.5v1.5h4V9.5"/>
                        @break
                    @case('marital')
                        <path d="M10 16.5S3.5 12.8 3.5 8A3.5 3.5 0 0 1 10 6.4 3.5 3.5 0 0 1 16.5 8c0 4.8-6.5 8.5-6.5 8.5Z"/>
                        @break
                    @case('voting')
                        <path d="M4 3.5h12v13H4z"/><path d="m7 10 2 2 4-4"/>
                        @break
                    @case('education')
                        <path d="m2.5 7 7.5-4 7.5 4-7.5 4-7.5-4Z"/><path d="M5.5 9v4c2.8 2.2 6.2 2.2 9 0V9M17.5 7v5"/>
                        @break
                    @case('territory')
                        <path d="M4 16V9M8 16V5M12 16v-4M16 16V7"/>
                        @break
                    @default
                        <path d="M16 8.5c0 4-6 8.5-6 8.5S4 12.5 4 8.5a6 6 0 1 1 12 0Z"/><circle cx="10" cy="8.5" r="2"/>
                @endswitch
            </svg>
        </span>
        <div class="min-w-0">
            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#00a36c]">{{ $category }}</p>
            <h3 class="mt-1 text-lg font-bold leading-tight text-[#17365d]">{{ $title }}</h3>
        </div>
    </div>

    @if ($chart === 'donut')
        @include('public.partials.statistics-donut', ['items' => $items, 'title' => $title, 'unit' => $unit ?? 'penduduk'])
    @else
        <div class="mt-5" role="group" aria-label="Distribusi {{ $title }}">
            @include('public.partials.statistics-bars', ['items' => $items])
        </div>
    @endif
</article>
