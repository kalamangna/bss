<section id="statistik" class="scroll-mt-20 border-y border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
        <header class="public-section-heading mb-8 text-center">
            <span class="public-title-eyebrow inline-flex rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-emerald-700">Statistik Kelurahan</span>
            <h2 class="public-title mt-3 text-2xl font-black tracking-tight text-[#17365d] sm:text-3xl">Data Penduduk &amp; Wilayah</h2>
        </header>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @include('public.partials.statistics-card', [
                'title' => 'Klasifikasi usia',
                'category' => 'Komposisi penduduk',
                'icon' => 'age',
                'chart' => 'donut',
                'items' => $statistics['ageGroups'],
            ])
            @include('public.partials.statistics-card', [
                'title' => 'Jenis kelamin',
                'category' => 'Komposisi penduduk',
                'icon' => 'gender',
                'chart' => 'donut',
                'items' => $statistics['gender'],
            ])
            @include('public.partials.statistics-card', [
                'title' => 'Agama',
                'category' => 'Komposisi penduduk',
                'icon' => 'religion',
                'chart' => 'donut',
                'items' => $statistics['religion'],
            ])
            @include('public.partials.statistics-card', [
                'title' => 'Jenis pekerjaan',
                'category' => 'Komposisi penduduk',
                'icon' => 'job',
                'chart' => 'bars',
                'items' => $statistics['employment'],
            ])
            @include('public.partials.statistics-card', [
                'title' => 'Status perkawinan',
                'category' => 'Komposisi penduduk',
                'icon' => 'marital',
                'chart' => 'donut',
                'items' => $statistics['maritalStatus'],
            ])
            @include('public.partials.statistics-card', [
                'title' => 'Wajib pilih (>=17 tahun)',
                'category' => 'Estimasi berdasarkan usia',
                'icon' => 'voting',
                'chart' => 'donut',
                'items' => $statistics['voting'],
            ])
        </div>

        <div class="mt-5 grid gap-5 xl:grid-cols-3">
            @include('public.partials.statistics-card', [
                'title' => 'Pendidikan',
                'category' => 'Komposisi penduduk',
                'icon' => 'education',
                'chart' => 'bars',
                'items' => $statistics['education'],
            ])

            <article class="rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)] transition hover:-translate-y-0.5 hover:shadow-md" data-public-territory-chart>
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#e5f2ff] text-[#2563eb]" aria-hidden="true">
                            <svg class="h-5 w-5 fill-none stroke-current" viewBox="0 0 20 20" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"><path d="M4 16V9M8 16V5M12 16v-4M16 16V7"/></svg>
                        </span>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#00a36c]">Master wilayah aktif</p>
                            <h3 class="mt-1 text-lg font-bold leading-tight text-[#17365d]">RT &amp; RW</h3>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-blue-50 px-2 py-1 text-[10px] font-semibold text-blue-700">{{ $statistics['totalEnvironments'] }} lingkungan</span>
                </div>
                @php($territoryMaximum = max(1, (int) collect($statistics['territoryByEnvironment'])->flatMap(fn ($item) => [$item['rt'], $item['rw']])->max()))
                <div class="mt-5 space-y-4">
                    @forelse ($statistics['territoryByEnvironment'] as $environment)
                        <div class="grid grid-cols-[5.5rem_1fr] items-center gap-3 text-xs">
                            <span class="truncate text-right font-medium text-[#526d89]">{{ $environment['label'] }}</span>
                            <div class="space-y-2">
                                <button type="button" class="flex w-full items-center gap-2 rounded text-left transition hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500" data-territory-row data-territory-kind="rt" aria-pressed="false">
                                    <span class="w-5 text-[10px] font-bold text-emerald-700">RT</span>
                                    <span class="h-2.5 flex-1 overflow-hidden rounded-full bg-[#edf2f7]"><span class="block h-full rounded-full bg-emerald-500" style="width: {{ $environment['rt'] > 0 ? max(2, ($environment['rt'] / $territoryMaximum) * 100) : 0 }}%"></span></span>
                                    <span class="w-5 text-right font-bold text-[#17365d]">{{ $environment['rt'] }}</span>
                                </button>
                                <button type="button" class="flex w-full items-center gap-2 rounded text-left transition hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500" data-territory-row data-territory-kind="rw" aria-pressed="false">
                                    <span class="w-5 text-[10px] font-bold text-blue-700">RW</span>
                                    <span class="h-2.5 flex-1 overflow-hidden rounded-full bg-[#edf2f7]"><span class="block h-full rounded-full bg-blue-500" style="width: {{ $environment['rw'] > 0 ? max(2, ($environment['rw'] / $territoryMaximum) * 100) : 0 }}%"></span></span>
                                    <span class="w-5 text-right font-bold text-[#17365d]">{{ $environment['rw'] }}</span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-[#7a8fa7]">Belum ada data wilayah aktif.</p>
                    @endforelse
                </div>
                <div class="mt-4 flex justify-center gap-3 text-[10px]">
                    <button type="button" class="rounded px-2 py-1 text-[#7a8fa7] transition hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500" data-territory-kind="rt" aria-pressed="false"><span class="mr-1 inline-block h-2 w-2 rounded-full bg-emerald-500"></span>RT</button>
                    <button type="button" class="rounded px-2 py-1 text-[#7a8fa7] transition hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500" data-territory-kind="rw" aria-pressed="false"><span class="mr-1 inline-block h-2 w-2 rounded-full bg-blue-500"></span>RW</button>
                </div>
            </article>

            @include('public.partials.statistics-card', [
                'title' => 'Persebaran penduduk lingkungan',
                'category' => number_format($statistics['totalResidents'], 0, ',', '.').' aktif',
                'icon' => 'environment',
                'chart' => 'bars',
                'items' => $statistics['populationByEnvironment'],
            ])
        </div>
    </div>
</section>
