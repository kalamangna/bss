<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\JenisLayananPublik;
use App\Models\Penduduk;
use App\Models\PermohonanLayanan;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PublicLayananController extends Controller
{
    private const DOCUMENT_LABELS = [
        'keterangan-usaha' => [
            'identity' => 'KTP pemohon',
            'family_card' => 'Kartu Keluarga',
            'supporting' => 'Surat pengantar RT/RW/Kepala Lingkungan',
            'business_location' => 'Foto atau dokumen tempat usaha',
        ],
        'keterangan-kematian' => [
            'identity' => 'KTP pelapor',
            'family_card' => 'Kartu Keluarga almarhum atau almarhumah',
            'supporting' => 'Surat keterangan kematian dari rumah sakit/pihak berwenang',
        ],
        'tidak-mampu' => [
            'identity' => 'KTP pemohon',
            'family_card' => 'Kartu Keluarga',
            'supporting' => 'Surat pengantar RT/RW atau dokumen pendukung',
        ],
    ];

    private const DEFAULT_DOCUMENT_LABELS = [
        'identity' => 'KTP pemohon',
        'family_card' => 'Kartu Keluarga',
        'supporting' => 'Surat pengantar RT/RW/Kelurahan',
    ];

    private const SERVICE_FIELDS = [
        'keterangan-usaha' => [
            ['name' => 'nama_usaha', 'label' => 'Nama usaha', 'type' => 'text', 'required' => true, 'max' => 150, 'placeholder' => 'Contoh: Toko Kelontong Budi'],
            ['name' => 'jenis_usaha', 'label' => 'Jenis usaha', 'type' => 'text', 'required' => true, 'max' => 150, 'placeholder' => 'Contoh: Perdagangan'],
            ['name' => 'alamat_usaha', 'label' => 'Alamat Usaha', 'type' => 'textarea', 'required' => true, 'max' => 255, 'placeholder' => 'Masukkan Alamat Usaha'],
            ['name' => 'lama_usaha', 'label' => 'Lama Usaha', 'type' => 'text', 'required' => true, 'max' => 100, 'placeholder' => 'Contoh: 5 Tahun'],
        ],
        'domisili' => [
            ['name' => 'alamat_asal', 'label' => 'Alamat asal', 'type' => 'textarea', 'required' => true, 'max' => 500],
            ['name' => 'rt', 'label' => 'RT', 'type' => 'text', 'required' => true, 'max' => 5],
            ['name' => 'rw', 'label' => 'RW', 'type' => 'text', 'required' => true, 'max' => 5],
            ['name' => 'status_tempat_tinggal', 'label' => 'Status tempat tinggal', 'type' => 'select', 'required' => true, 'options' => ['Milik Sendiri', 'Kontrak', 'Kos', 'Menumpang']],
            ['name' => 'lama_tinggal', 'label' => 'Lama tinggal', 'type' => 'text', 'required' => true, 'max' => 100],
        ],
        'keterangan-kematian' => [
            ['name' => 'nama_almarhum', 'label' => 'Nama almarhum atau almarhumah', 'type' => 'text', 'required' => true, 'max' => 150],
            ['name' => 'hubungan_pelapor', 'label' => 'Hubungan pelapor dengan almarhum atau almarhumah', 'type' => 'text', 'required' => true, 'max' => 100],
            ['name' => 'hari_meninggal', 'label' => 'Hari meninggal', 'type' => 'text', 'required' => true, 'max' => 30],
            ['name' => 'tanggal_meninggal', 'label' => 'Tanggal meninggal', 'type' => 'date', 'required' => true],
            ['name' => 'jam_meninggal', 'label' => 'Jam meninggal', 'type' => 'time', 'required' => false],
            ['name' => 'tempat_meninggal', 'label' => 'Tempat meninggal', 'type' => 'text', 'required' => true, 'max' => 150],
            ['name' => 'penyebab_kematian', 'label' => 'Penyebab kematian', 'type' => 'text', 'required' => true, 'max' => 255],
        ],
        'orang-yang-sama' => [
            ['name' => 'nama_lain', 'label' => 'Nama pada dokumen lain', 'type' => 'text', 'required' => true, 'max' => 150],
            ['name' => 'jenis_dokumen', 'label' => 'Jenis dokumen yang berbeda', 'type' => 'text', 'required' => true, 'max' => 150],
            ['name' => 'nomor_dokumen', 'label' => 'Nomor dokumen', 'type' => 'text', 'required' => true, 'max' => 100],
            ['name' => 'keterangan_perbedaan', 'label' => 'Keterangan perbedaan identitas', 'type' => 'textarea', 'required' => false, 'max' => 500],
        ],
    ];

    private const SERVICE_VALIDATION_RULES = [
        'keterangan-usaha' => [
            'nama_usaha' => ['required', 'string', 'max:150'],
            'jenis_usaha' => ['required', 'string', 'max:150'],
            'alamat_usaha' => ['required', 'string', 'max:255'],
            'lama_usaha' => ['required', 'string', 'max:100'],
            'tempat_lahir' => ['exclude_unless:warga_kelurahan,0', 'required', 'string', 'max:100'],
            'tanggal_lahir' => ['exclude_unless:warga_kelurahan,0', 'required', 'date'],
            'jenis_kelamin' => ['exclude_unless:warga_kelurahan,0', 'required', 'in:Laki-laki,Perempuan'],
            'pekerjaan' => ['exclude_unless:warga_kelurahan,0', 'required', 'string', 'max:100'],
            'email' => ['exclude_unless:warga_kelurahan,0', 'nullable', 'email', 'max:255'],
        ],
        'domisili' => [
            'alamat_asal' => ['required', 'string', 'max:500'],
            'rt' => ['required', 'string', 'max:5'],
            'rw' => ['required', 'string', 'max:5'],
            'status_tempat_tinggal' => ['required', 'in:Milik Sendiri,Kontrak,Kos,Menumpang'],
            'lama_tinggal' => ['required', 'string', 'max:100'],
        ],
        'keterangan-kematian' => [
            'nama_almarhum' => ['required', 'string', 'max:150'],
            'hubungan_pelapor' => ['required', 'string', 'max:100'],
            'hari_meninggal' => ['required', 'string', 'max:30'],
            'tanggal_meninggal' => ['required', 'date'],
            'jam_meninggal' => ['nullable', 'date_format:H:i'],
            'tempat_meninggal' => ['required', 'string', 'max:150'],
            'penyebab_kematian' => ['required', 'string', 'max:255'],
        ],
        'orang-yang-sama' => [
            'nama_lain' => ['required', 'string', 'max:150'],
            'jenis_dokumen' => ['required', 'string', 'max:150'],
            'nomor_dokumen' => ['required', 'string', 'max:100'],
            'keterangan_perbedaan' => ['nullable', 'string', 'max:500'],
        ],
    ];

    public function lookupNik(Request $request, JenisLayananPublik $layanan)
    {
        abort_unless($layanan->status_aktif && $layanan->slug === 'keterangan-usaha', 404);

        $validated = $request->validate([
            'nik' => ['required', 'regex:/^[0-9]{16}$/D'],
            'tanggal_lahir' => ['required', 'date_format:Y-m-d'],
        ]);

        // Tanggal lahir menjadi faktor kedua agar NIK tidak bisa ditebak untuk membaca data warga.
        $penduduk = Penduduk::query()
            ->where('nik', $validated['nik'])
            ->whereDate('tanggal_lahir', $validated['tanggal_lahir'])
            ->where('status_aktif', true)
            ->whereHas('keluarga', fn ($query) => $query->where('status_aktif', true))
            ->with([
                'keluarga' => fn ($query) => $query->select(['id', 'alamat_lengkap', 'wilayah_id']),
                'keluarga.wilayah:id,lingkungan,rw,rt',
            ])
            ->first([
                'id',
                'keluarga_id',
                'nik',
                'nama_lengkap',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama',
                'pekerjaan_utama',
            ]);

        if (! $penduduk) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found' => true,
            'resident' => [
                'nik' => $penduduk->nik,
                'nama' => $penduduk->nama_lengkap,
                'tempat_lahir' => $penduduk->tempat_lahir,
                'tanggal_lahir' => $penduduk->tanggal_lahir?->format('Y-m-d'),
                'jenis_kelamin' => $penduduk->jenis_kelamin,
                'agama' => $penduduk->agama,
                'pekerjaan' => $penduduk->pekerjaan_utama,
                'alamat' => $penduduk->keluarga?->alamat_lengkap,
                'lingkungan' => $penduduk->keluarga?->wilayah?->lingkungan,
                'rw' => $penduduk->keluarga?->wilayah?->rw,
                'rt' => $penduduk->keluarga?->wilayah?->rt,
            ],
        ]);
    }

    public function create(JenisLayananPublik $layanan): View
    {
        abort_unless($layanan->status_aktif, 404);

        return view('public.layanan.create', [
            'layanan' => $layanan,
            'documentLabels' => $this->documentLabels($layanan),
            'serviceFields' => self::SERVICE_FIELDS[$layanan->slug] ?? [],
        ]);
    }

    public function landing(): View
    {
        return view('public.pelayanan', [
            'layananPublik' => JenisLayananPublik::query()
                ->where('status_aktif', true)
                ->orderBy('urutan')
                ->get(),
        ]);
    }

    public function store(Request $request, JenisLayananPublik $layanan): RedirectResponse
    {
        abort_unless($layanan->status_aktif, 404);

        $documentLabels = $this->documentLabels($layanan);
        $rules = [
            'nama_pemohon' => ['required', 'string', 'max:150'],
            'nik_pemohon' => ['required', 'regex:/^[0-9]{16}$/D'],
            'nomor_telepon' => ['required', 'string', 'max:30'],
            'alamat_pemohon' => ['required', 'string', 'max:1000'],
            'uraian_permohonan' => ['required', 'string', 'max:3000'],
            'dokumen' => ['required', 'array:'.implode(',', array_keys($documentLabels))],
            'persetujuan_data' => ['accepted'],
        ];
        $attributes = [
            'nama_pemohon' => 'nama lengkap',
            'nik_pemohon' => 'NIK',
            'nomor_telepon' => 'nomor telepon',
            'alamat_pemohon' => 'alamat',
            'uraian_permohonan' => 'rincian keperluan',
            'persetujuan_data' => 'persetujuan pemrosesan data',
        ];

        foreach ($documentLabels as $key => $label) {
            $rules['dokumen.'.$key] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'];
            $attributes['dokumen.'.$key] = $label;
        }

        foreach (self::SERVICE_VALIDATION_RULES[$layanan->slug] ?? [] as $field => $fieldRules) {
            $rules[$field] = $fieldRules;
        }
        if ($layanan->slug === 'keterangan-usaha') {
            $rules['nama_usaha'][] = 'not_regex:/^\d+\s*(tahun|bulan|minggu|hari)$/i';
        }

        foreach (self::SERVICE_FIELDS[$layanan->slug] ?? [] as $field) {
            $attributes[$field['name']] = strtolower($field['label']);
        }

        if ($layanan->slug === 'keterangan-usaha') {
            $rules['warga_kelurahan'] = ['required', 'in:0,1'];
            $attributes['warga_kelurahan'] = 'jenis penduduk';
            $attributes += [
                'tempat_lahir' => 'tempat lahir',
                'tanggal_lahir' => 'tanggal lahir',
                'jenis_kelamin' => 'jenis kelamin',
                'pekerjaan' => 'pekerjaan',
                'email' => 'email',
            ];
        }

        $validated = $request->validate($rules, [
            'nama_usaha.not_regex' => 'Nama usaha harus berisi nama usaha, bukan lama usaha.',
        ], $attributes);

        if ($layanan->slug === 'keterangan-usaha' && $validated['warga_kelurahan'] === '1') {
            $pendudukTerdaftar = Penduduk::query()
                ->where('nik', $validated['nik_pemohon'])
                ->where('status_aktif', true)
                ->whereHas('keluarga', fn ($query) => $query->where('status_aktif', true))
                ->exists();

            if (! $pendudukTerdaftar) {
                return back()
                    ->withErrors(['nik_pemohon' => 'NIK belum terverifikasi sebagai penduduk aktif Kelurahan Bongki.'])
                    ->withInput();
            }
        }

        $nomorPermohonan = 'BSS-'.now()->format('Ym').'-'.Str::upper(Str::random(8));
        $kodePelacakan = Str::random(48);
        $storedPaths = [];
        $dokumen = [];
        $directory = 'permohonan/'.now()->format('Y/m').'/'.$nomorPermohonan;

        try {
            foreach (array_keys($documentLabels) as $key) {
                $file = $validated['dokumen'][$key];
                $path = $file->store($directory, 'private_uploads');

                if (! $path) {
                    throw new RuntimeException('Dokumen permohonan gagal disimpan.');
                }

                $storedPaths[] = $path;
                $dokumen[] = [
                    'jenis_dokumen' => $key,
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'mime_type' => $file->getMimeType(),
                    'ukuran_file' => $file->getSize(),
                ];
            }

            $serviceData = array_intersect_key(
                $validated,
                array_flip(array_keys(self::SERVICE_VALIDATION_RULES[$layanan->slug] ?? [])),
            );
            if ($layanan->slug === 'keterangan-usaha') {
                $serviceData['warga_kelurahan'] = $validated['warga_kelurahan'] === '1';
            }

            DB::transaction(function () use ($validated, $layanan, $nomorPermohonan, $kodePelacakan, $dokumen, $serviceData): void {
                $pendudukId = ($validated['warga_kelurahan'] ?? '0') === '1'
                    ? Penduduk::query()
                        ->where('nik', $validated['nik_pemohon'])
                        ->where('status_aktif', true)
                        ->whereHas('keluarga', fn ($query) => $query->where('status_aktif', true))
                        ->value('id')
                    : null;

                $permohonan = PermohonanLayanan::query()->create([
                    'nomor_permohonan' => $nomorPermohonan,
                    'kode_pelacakan_hash' => hash('sha256', $kodePelacakan),
                    'jenis_layanan_id' => $layanan->id,
                    'penduduk_id' => $pendudukId,
                    'nama_pemohon' => $validated['nama_pemohon'],
                    'nik_pemohon' => $validated['nik_pemohon'],
                    'nomor_telepon' => $validated['nomor_telepon'],
                    'alamat_pemohon' => $validated['alamat_pemohon'],
                    'uraian_permohonan' => $validated['uraian_permohonan'],
                    'data_layanan' => $serviceData !== [] ? $serviceData : null,
                    'status' => 'MENUNGGU',
                ]);

                $permohonan->dokumen()->createMany($dokumen);

                $recipientIds = User::query()
                    ->whereHas('role.permissions', fn ($query) => $query->where('permissions.name', 'service-applications.view'))
                    ->whereHas('role.permissions', fn ($query) => $query->where('permissions.name', 'notifications.view'))
                    ->pluck('users.id');

                foreach ($recipientIds as $recipientId) {
                    SystemNotification::query()->create([
                        'user_id' => $recipientId,
                        'title' => 'Permohonan layanan baru',
                        'message' => $permohonan->nomor_permohonan.' - '.$permohonan->nama_pemohon.' mengajukan '.$layanan->nama_layanan.'.',
                        'action_url' => route('permohonan-layanan.show', $permohonan),
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('private_uploads')->delete($storedPaths);

            throw $exception;
        }

        session()->flash('public_layanan_submission', [
            'nomor_permohonan' => $nomorPermohonan,
            'kode_pelacakan' => $kodePelacakan,
            'nama_layanan' => $layanan->nama_layanan,
            'nama_pemohon' => $validated['nama_pemohon'],
            'nik_pemohon' => substr($validated['nik_pemohon'], 0, 6).str_repeat('*', 6).substr($validated['nik_pemohon'], -4),
            'waktu_permohonan' => now()
                ->timezone('Asia/Makassar')
                ->locale('id')
                ->translatedFormat('l, d F Y, H:i').' WITA',
            'status' => 'MENUNGGU',
        ]);

        return to_route('public.layanan.submitted');
    }

    public function submitted(): View|RedirectResponse
    {
        $submission = session()->pull('public_layanan_submission');

        if (! is_array($submission)) {
            return redirect()->to(route('public.home').'#layanan');
        }

        return view('public.layanan.submitted', ['submission' => $submission]);
    }

    public function status(): View
    {
        return view('public.layanan.status');
    }

    public function checkStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_permohonan' => ['required', 'string', 'max:50'],
        ]);

        $permohonan = PermohonanLayanan::query()
            ->with('jenisLayanan:id,nama_layanan')
            ->where('nomor_permohonan', strtoupper(trim($validated['nomor_permohonan'])))
            ->first();

        $destination = $request->input('from_home') === '1'
            ? to_route('public.home', ['cek_status' => 1])
            : to_route('public.layanan.status');

        if (! $permohonan) {
            return $destination->withErrors([
                'nomor_permohonan' => 'Nomor permohonan tidak ditemukan. Periksa kembali nomor yang diberikan saat pengajuan.',
            ])->withInput(['nomor_permohonan' => $validated['nomor_permohonan']]);
        }

        $history = collect([[
            'status' => 'MENUNGGU',
            'label' => 'Permohonan diterima - Menunggu verifikasi',
            'tanggal' => $permohonan->created_at
                ->timezone('Asia/Makassar')
                ->locale('id')
                ->translatedFormat('d F Y, H:i').' WITA',
        ]]);
        $statusLabels = [
            'MENUNGGU' => 'Menunggu',
            'DIPROSES' => 'Diproses',
            'SELESAI' => 'Selesai',
            'DITOLAK' => 'Ditolak',
        ];

        $statusChanges = AuditLog::query()
            ->where('table_name', 'permohonan_layanan')
            ->where('record_id', $permohonan->id)
            ->orderBy('created_at')
            ->get(['new_values', 'created_at'])
            ->filter(fn (AuditLog $log): bool => isset($log->new_values['status']));

        foreach ($statusChanges as $change) {
            $status = $change->new_values['status'];
            $history->push([
                'status' => $status,
                'label' => $statusLabels[$status] ?? $status,
                'tanggal' => $change->created_at
                    ->timezone('Asia/Makassar')
                    ->locale('id')
                    ->translatedFormat('d F Y, H:i').' WITA',
            ]);
        }

        return to_route('public.layanan.status')->with('public_layanan_status', [
            'nomor_permohonan' => $permohonan->nomor_permohonan,
            'nama_layanan' => $permohonan->jenisLayanan->nama_layanan,
            'nama_pemohon' => $permohonan->nama_pemohon,
            'nik_pemohon' => substr($permohonan->nik_pemohon, 0, 6).str_repeat('*', 6).substr($permohonan->nik_pemohon, -4),
            'status' => $permohonan->status,
            'tanggal_pengajuan' => $permohonan->created_at
                ->timezone('Asia/Makassar')
                ->locale('id')
                ->translatedFormat('d F Y, H:i').' WITA',
            'riwayat' => $history->all(),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function documentLabels(JenisLayananPublik $layanan): array
    {
        return self::DOCUMENT_LABELS[$layanan->slug] ?? self::DEFAULT_DOCUMENT_LABELS;
    }
}
