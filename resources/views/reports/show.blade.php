<x-layout>
    <x-slot:title>{{ $report->report_number }} | Detail Laporan SIPMA</x-slot:title>

    <style>
        .btn-kembali-sipma {
            background: #ffffff;
            border: 1.5px solid #0d9488;
            color: #0d9488;
            padding: 9px 22px;
            font-size: 0.95rem;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.2s ease-in-out;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .btn-kembali-sipma:hover {
            background: #0d9488;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
            transform: translateY(-1px);
        }
    </style>

    @php
        $backRoute = in_array($report->status, ['pending', 'dilaporkan']) ? route('reports.inbox') : route('reports.history');
        if (auth()->user()->isKajur()) {
            $backRoute = route('reports.index');
        }
        $returnTo = request()->query('return_to');
        if (is_string($returnTo) && str_starts_with($returnTo, '/') && !str_starts_with($returnTo, '//')) {
            $backRoute = url($returnTo);
        }
        $backRoute .= (str_contains($backRoute, '?') ? '&' : '?') . 'restore_position=1';
    @endphp

    <!-- Tombol Kembali yang Bagus & Rada Besar -->
    <div class="mb-3">
        <a href="{{ $backRoute }}" class="btn-kembali-sipma shadow-sm" id="returnToLastPosition">
            <i class="fas fa-arrow-left mr-2" style="font-size: 1rem;"></i> Kembali
        </a>
    </div>

    <script>
        // Restore the last list URL and scroll position when returning from report detail.
        document.getElementById('returnToLastPosition')?.addEventListener('click', function (event) {
            const requestedTarget = new URL(this.href, window.location.origin);
            const saved = sessionStorage.getItem('sipma-last-list:' + requestedTarget.pathname);
            if (saved) {
                const lastList = JSON.parse(saved);
                if (lastList?.url) {
                    event.preventDefault();
                    const target = new URL(lastList.url, window.location.origin);
                    target.searchParams.set('restore_position', '1');
                    window.location.assign(target);
                }
            } else if (document.referrer && new URL(document.referrer).origin === window.location.origin) {
                event.preventDefault();
                window.history.back();
            }
        });
    </script>

    <!-- Header Banner Teal Modern (Langsung REP-..., Tanpa Tulisan 'KASUS') -->
    <div class="card mb-4 overflow-hidden border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header py-4 px-4 px-md-5 text-white border-0" style="background: linear-gradient(135deg, #134e4a 0%, #0f766e 60%, #0d9488 100%);">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="d-flex align-items-center justify-content-center text-white mr-3 shadow-sm flex-shrink-0" style="width: 48px; height: 48px; border-radius: 12px; background: rgba(255, 255, 255, 0.2);">
                        <i class="fas fa-file-signature fa-lg"></i>
                    </div>
                    <div>
                        <!-- Langsung nomor laporan tanpa tulisan "Kasus:" -->
                        <h4 class="m-0 font-weight-bold text-white" style="letter-spacing: 0.5px; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 1.35rem;">
                            {{ $report->report_number }}
                        </h4>
                        <small class="text-white-50">Rincian data berkas dan informasi pelaporan pelanggaran tata tertib mahasiswa.</small>
                    </div>
                </div>

                <!-- Status Badge di Samping Banner -->
                <div>
                    <span class="report-status-badge {{ $report->status_badge_class }} shadow-sm">
                        <span class="report-status-icon"><i class="fas {{ $report->status_icon }}"></i></span>
                        {{ $report->status_label }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4 border-0" role="alert" style="border-radius: 12px; background: #ecfdf5; border-left: 5px solid #10b981 !important;">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-lg text-success mr-3"></i>
                <div class="text-dark">
                    <span class="font-weight-bold">{{ session('success') }}</span>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4 border-0" role="alert" style="border-radius: 12px; border-left: 5px solid #ef4444 !important;">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg text-danger mr-3"></i>
                <div class="text-dark">
                    <strong>Perhatian:</strong> {{ $errors->first() }}
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Kolom Kiri: Informasi Pelanggaran & Kronologi -->
        <div class="col-lg-8">
            <!-- Informasi Pokok Kejadian (Tampilan Rapi, Dua Kotak di Atas & Detail di Bawah) -->
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border: 1px solid #e2e8f0 !important;">
                <div class="card-header py-3 px-4 bg-white border-bottom">
                    <h6 class="m-0 font-weight-bold" style="color: #0d9488;">
                        <i class="fas fa-clipboard-check mr-2"></i> Informasi Kejadian & Pelapor
                    </h6>
                </div>
                <div class="card-body p-4">
                    <!-- Dua Kotak di Bagian Atas: Waktu Pelaporan & Identitas Pelapor -->
                    <div class="row mb-3">
                        <!-- Kotak 1: Waktu Pelaporan -->
                        <div class="{{ auth()->user()->isKajur() ? 'col-12' : 'col-md-6 mb-3 mb-md-0' }}">
                            <div class="p-3 rounded h-100" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="far fa-clock mr-2 text-teal" style="color: #0d9488; font-size: 0.95rem;"></i>
                                    <span class="text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px; color: #64748b;">Waktu Pelaporan</span>
                                </div>
                                <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                    {{ $report->created_at->format('d F Y – H:i') }} WIB
                                </div>
                            </div>
                        </div>

                        <!-- Kotak 2: Identitas Pelapor -->
                        @unless(auth()->user()->isKajur())
                        <div class="col-md-6">
                            <div class="p-3 rounded h-100" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="far fa-user mr-2 text-teal" style="color: #0d9488; font-size: 0.95rem;"></i>
                                    <span class="text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px; color: #64748b;">Identitas Pelapor</span>
                                </div>
                                <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                    {{ $report->reporter_display_name }}
                                    @if($report->reporter && $report->reporter->nim)
                                        <span class="text-muted font-weight-normal ml-1">({{ $report->reporter->nim }})</span>
                                    @elseif($report->student && $report->reporter_id === $report->student->user_id && $report->student->nim)
                                        <span class="text-muted font-weight-normal ml-1">({{ $report->student->nim }})</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endunless
                    </div>

                    <!-- Informasi Kejadian di Bawah Dua Kotak (Tanpa Pemisah Peluru / Bulet) -->
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0" style="font-size: 0.95rem;">
                            <tbody>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="text-muted font-weight-bold py-2.5 pl-0" style="width: 32%;">
                                        <i class="far fa-calendar-alt mr-2 text-teal" style="color: #0d9488;"></i> Waktu & Tanggal Kejadian
                                    </td>
                                    <td class="font-weight-bold text-dark py-2.5">
                                        : {{ $report->incident_date ? $report->incident_date->format('d F Y') : '-' }}@if($report->incident_time) - {{ date('H:i', strtotime($report->incident_time)) }} WIB @endif
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="text-muted font-weight-bold py-2.5 pl-0">
                                        <i class="fas fa-map-marker-alt mr-2 text-teal" style="color: #0d9488;"></i> Lokasi Kejadian
                                    </td>
                                    <td class="font-weight-bold text-dark py-2.5">
                                        : {{ $report->incident_location }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted font-weight-bold py-2.5 pl-0">
                                        <i class="fas fa-shield-alt mr-2 text-teal" style="color: #0d9488;"></i> Kategori Pelanggaran
                                    </td>
                                    <td class="py-2.5">
                                        : @php
                                            $sevStyle = match($report->severity) {
                                                'Berat'  => 'background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2;',
                                                'Sedang' => 'background: #fffbeb; color: #b45309; border: 1px solid #fef3c7;',
                                                default  => 'background: #ecfdf5; color: #059669; border: 1px solid #d1fae5;',
                                            };
                                        @endphp
                                        <span class="badge px-3 py-1 font-weight-bold" style="{{ $sevStyle }} border-radius: 6px; font-size: 0.88rem;">
                                            {{ $report->severity ?? 'Ringan' }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Kronologi Kejadian (Tanpa Spasi / Indentasi di Awal) -->
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border: 1px solid #e2e8f0 !important;">
                <div class="card-header py-3 px-4 bg-white border-bottom">
                    <h6 class="m-0 font-weight-bold" style="color: #0d9488;">
                        <i class="fas fa-align-left mr-2"></i> Kronologi Kejadian
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="p-3 rounded text-dark" style="white-space: pre-wrap; line-height: 1.7; background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.95rem; border-radius: 12px;">{{ trim($report->chronology) }}</div>
                </div>
            </div>

            <!-- Berkas Lampiran Bukti -->
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border: 1px solid #e2e8f0 !important;">
                <div class="card-header py-3 px-4 bg-white border-bottom">
                    <h6 class="m-0 font-weight-bold" style="color: #0d9488;">
                        <i class="fas fa-paperclip mr-2"></i> Berkas Lampiran Bukti
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($report->evidences->isNotEmpty())
                        @foreach($report->evidences as $evidence)
                        <div class="d-flex align-items-center justify-content-between p-3 rounded mb-2" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; gap: 12px;">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 44px; height: 44px; background: #e6fffa; color: #0d9488; font-size: 1.15rem;">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold text-dark text-break" style="font-size: 0.95rem;">{{ $evidence->original_name }}</div>
                                    <small class="text-muted">Bukti yang diunggah pelapor saat submisi data</small>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('reports.evidence.preview', ['id' => $report->id, 'evidenceId' => $evidence->id]) }}" target="_blank" rel="noopener" class="btn btn-sm font-weight-bold text-white px-3 py-2 shadow-sm" style="background: #0d9488; border-radius: 8px; white-space: nowrap;">
                                    <i class="fas fa-external-link-alt mr-1"></i> Buka / Pratinjau
                                </a>
                            </div>
                        </div>
                        @endforeach
                    @elseif($report->evidence_path)
                        <div class="d-flex align-items-center justify-content-between p-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; gap: 12px;">
                            <div class="font-weight-bold text-dark text-break">{{ $report->evidence_name ?? 'Berkas_Bukti_Pelanggaran' }}</div>
                            <a href="{{ route('reports.evidence.preview', $report->id) }}" target="_blank" rel="noopener" class="btn btn-sm font-weight-bold text-white px-3 py-2 shadow-sm" style="background: #0d9488; border-radius: 8px; white-space: nowrap;">
                                <i class="fas fa-external-link-alt mr-1"></i> Buka / Pratinjau
                            </a>
                        </div>
                    @else
                        <div class="text-muted small font-italic py-2">
                            <i class="fas fa-info-circle mr-1"></i> Tidak ada file lampiran bukti yang diunggah pada laporan ini.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Riwayat Alasan Penolakan jika ditolak -->
            @if($report->status === 'ditolak')
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border-left: 5px solid #ef4444 !important; background: #fff5f5;">
                <div class="card-body p-4">
                    <h6 class="font-weight-bold text-danger mb-2"><i class="fas fa-ban mr-1"></i> Alasan Penolakan oleh Kemahasiswaan:</h6>
                    <div class="p-3 bg-white rounded border border-danger text-dark mb-0">
                        {{ $report->rejection_reason }}
                    </div>
                    @if($report->verifier)
                        <div class="small text-muted mt-2">Ditolak oleh: <strong>{{ $report->verifier->name }}</strong> pada {{ $report->verified_at ? $report->verified_at->format('d M Y H:i') : '' }} WIB</div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Catatan tindak lanjut Ketua Jurusan -->
            @if($report->kajur_notes)
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border-left: 5px solid #10b981 !important; background: #f0fdf4;">
                <div class="card-header py-3 px-4 bg-transparent border-bottom">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-gavel mr-1"></i> Hasil Tindak Lanjut Ketua Jurusan</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-2">
                        <label class="text-muted small font-weight-bold mb-0">Bentuk Sanksi / Tindakan:</label>
                        <h5 class="font-weight-bold text-dark">{{ $report->sanction_type ?? 'Pembinaan' }}</h5>
                    </div>
                    <div class="mb-2">
                        <label class="text-muted small font-weight-bold mb-0">Catatan Tindak Lanjut:</label>
                        <p class="text-dark bg-white p-3 rounded border mb-0">{{ $report->kajur_notes }}</p>
                    </div>
                    <div class="small text-muted mt-3">
                        Ditangani oleh: <strong>{{ $report->handler?->name ?? 'Ketua Jurusan' }}</strong> 
                        pada {{ $report->handled_at ? $report->handled_at->format('d M Y H:i') : '-' }} WIB
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Kolom Kanan: Data Terlapor & Panel Aksi -->
        <div class="col-lg-4">
            
            <!-- Kartu Data Mahasiswa Terlapor (Disertai Semester Terlapor) -->
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border: 1px solid #e2e8f0 !important;">
                <div class="card-header py-3 px-4 bg-white border-bottom d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-dark d-flex align-items-center" style="white-space: nowrap;">
                        <i class="fas fa-user-graduate mr-2" style="color: #0d9488;"></i> Mahasiswa Terlapor
                    </h6>
                    @if(auth()->user()->isKemahasiswaan())
                        <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold px-2.5 py-1" style="border-radius: 6px; font-size: 0.78rem;" data-toggle="modal" data-target="#modalKoreksi">
                            <i class="fas fa-edit mr-1"></i> Koreksi
                        </button>
                    @endif
                </div>
                <div class="card-body text-center p-4">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 68px; height: 68px; font-size: 1.8rem; background: #e6fffa; color: #0d9488; border: 2px solid #ccfbf1;">
                        <i class="fas fa-user"></i>
                    </div>
                    <h5 class="font-weight-bold text-dark mb-1" style="font-size: 1.15rem;">{{ $report->student_name }}</h5>
                    <p class="text-muted small mb-3">NIM: <strong class="text-dark">{{ $report->student_nim }}</strong></p>

                    <!-- Rincian Akademik Mahasiswa Terlapor (Tata Letak Rapi & Sejajar) -->
                    <div class="text-left p-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                        <table class="table table-borderless table-sm mb-0" style="font-size: 0.92rem;">
                            <tbody>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td class="text-muted font-weight-bold py-2.5 pl-0" style="width: 44%;">
                                        <i class="fas fa-book-reader mr-1.5 text-teal" style="color: #0d9488;"></i> Jurusan / Prodi
                                    </td>
                                    <td class="font-weight-bold text-dark py-2.5">
                                        : {{ $report->reported_department ?? $report->target_department ?? '-' }}
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td class="text-muted font-weight-bold py-2.5 pl-0">
                                        <i class="fas fa-university mr-1.5 text-teal" style="color: #0d9488;"></i> Fakultas
                                    </td>
                                    <td class="font-weight-bold text-dark py-2.5">
                                        : {{ \App\Http\Controllers\ReportController::facultyDisplayName($report->faculty_name ?: 'FEBI') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted font-weight-bold py-2.5 pl-0">
                                        <i class="fas fa-graduation-cap mr-1.5 text-teal" style="color: #0d9488;"></i> Semester
                                    </td>
                                    <td class="font-weight-bold text-dark py-2.5">
                                        : @if($report->reported_semester) Semester {{ $report->reported_semester }} @else - @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- PANEL AKSI KEMAHASISWAAN (VERIFIKASI) -->
            @if(auth()->user()->isKemahasiswaan())
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border: 1px solid #e2e8f0 !important;">
                <div class="card-header py-3 px-4 bg-white border-bottom">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-user-check mr-1" style="color: #0d9488;"></i> Panel Verifikasi</h6>
                </div>
                <div class="card-body p-4">
                    @if($report->status === 'ditolak')
                        <div class="alert alert-danger small mb-3" style="border-radius: 8px;">
                            Laporan ini ditolak. Anda masih dapat menyetujuinya kembali; jika tetap ditolak, data akan dihapus otomatis setelah tujuh hari sejak keputusan penolakan.
                        </div>
                    @elseif(in_array($report->status, ['pending', 'dilaporkan']))
                        <p class="small text-muted mb-3" style="line-height: 1.5;">
                            Tinjau laporan ini. Ketika Anda menekan <strong>Setujui &amp; Verifikasi</strong>, laporan otomatis berstatus Terverifikasi.
                        </p>
                    @else
                        <p class="small text-muted mb-3" style="line-height: 1.5;">
                            Status saat ini: <strong>Terverifikasi</strong>. Anda masih dapat menolak laporan ini jika diperlukan.
                        </p>
                    @endif

                    <div class="d-flex align-items-center" style="gap: 10px;">
                        @if(in_array($report->status, ['pending', 'dilaporkan', 'ditolak']))
                        <form action="{{ route('reports.approve', $report->id) }}" method="POST" class="flex-fill m-0">
                            @csrf
                            <input type="hidden" name="target_department" value="{{ $report->target_department ?? $report->reported_department }}">
                            <button type="submit" class="btn btn-block font-weight-bold text-white shadow-sm py-2" style="background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%); border-radius: 10px; font-size: 0.92rem;" onclick="return confirm('Setujui dan verifikasi laporan ini?')">
                                <i class="fas fa-check-circle mr-1"></i> {{ $report->status === 'ditolak' ? 'Setujui Kembali' : 'Setujui & Verifikasi' }}
                            </button>
                        </form>
                        @endif
                        <button type="button" class="btn btn-outline-danger {{ in_array($report->status, ['pending', 'dilaporkan', 'ditolak']) ? 'flex-fill' : 'btn-block' }} font-weight-bold shadow-sm py-2" style="border-radius: 10px; font-size: 0.92rem;" data-toggle="modal" data-target="#modalTolak">
                            <i class="fas fa-times-circle mr-1"></i> {{ $report->status === 'ditolak' ? 'Ubah Alasan Tolak' : 'Tolak' }}
                        </button>
                    </div>
                </div>
            </div>
            @endif

            <!-- PANEL AKSI KAJUR: Pemeriksaan, Penanganan & Riwayat -->
            @if(auth()->user()->isKajur())
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border: 1px solid #ccfbf1 !important;">
                <div class="card-header py-3 px-4 border-bottom" style="background: linear-gradient(135deg, #f0fdfa 0%, #e6fffa 100%);">
                    <h6 class="m-0 font-weight-bold" style="color: #0f766e;">
                        <i class="fas fa-clipboard-check mr-1"></i> Pemeriksaan & Tindak Lanjut Kajur
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($report->status === 'selesai' || $report->handled_at)
                        <div class="alert alert-success border-0 small mb-3" style="background: #ecfdf5; color: #065f46; border-radius: 10px;">
                            <i class="fas fa-check-circle mr-1 text-success"></i> Laporan ini <strong>telah selesai diperiksa & ditangani</strong> serta tersimpan di <strong>Riwayat Laporan</strong>.
                        </div>

                        <div class="mb-2">
                            <label class="text-muted small font-weight-bold mb-0">Bentuk Sanksi / Tindakan:</label>
                            <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">{{ $report->sanction_type ?? 'Pembinaan' }}</div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small font-weight-bold mb-0">Catatan Penanganan:</label>
                            <div class="p-2.5 rounded bg-white border small text-dark mt-1" style="line-height: 1.5;">
                                {{ $report->kajur_notes }}
                            </div>
                        </div>

                        <button type="button" class="btn btn-sm btn-outline-secondary btn-block font-weight-bold py-2" data-toggle="modal" data-target="#modalEditKajurNotes" style="border-radius: 8px;">
                            <i class="fas fa-edit mr-1"></i> Perbarui Catatan Penanganan
                        </button>
                    @else
                        <div class="alert alert-info border-0 small mb-3" style="background: #f0fdfa; color: #0f766e; border-radius: 8px;">
                            <i class="fas fa-info-circle mr-1"></i> Laporan telah diverifikasi oleh Kemahasiswaan. Lakukan pemeriksaan terhadap mahasiswa/kejadian, tentukan tindakan/sanksi, dan <strong>wajib berikan catatan penanganan</strong> sebelum menyimpannya ke riwayat.
                        </div>

                        <form action="{{ route('reports.kajur.handle', $report->id) }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-dark mb-1">
                                    Bentuk Tindakan / Rekomendasi Sanksi <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="sanction_type" value="{{ old('sanction_type') }}" required 
                                    class="form-control form-control-sm" style="border-radius: 8px; height: 38px;" 
                                    placeholder="Tuliskan bentuk tindakan atau sanksi yang diberikan...">
                            </div>

                            <div class="form-group mb-3">
                                <label class="small font-weight-bold text-dark mb-1">
                                    Catatan Hasil Penanganan / Pemeriksaan <span class="text-danger">* (Wajib Diisi)</span>
                                </label>
                                <textarea name="kajur_notes" rows="4" required class="form-control form-control-sm" 
                                    style="border-radius: 8px; font-size: 0.88rem; line-height: 1.5;"
                                    placeholder="Tuliskan kronologi pemeriksaan, hasil pemanggilan mahasiswa, atau tindak lanjut jurusan..."></textarea>
                                <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">
                                
                            </div>

                            <button type="submit" class="btn btn-block font-weight-bold text-white shadow-sm py-2"
                                style="background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%); border-radius: 10px; font-size: 0.92rem;"
                                onclick="return confirm('Simpan hasil penanganan ini dan pindahkan laporan ke Riwayat Laporan?')">
                                <i class="fas fa-save mr-1"></i> Simpan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @endif

            <!-- PANEL READ-ONLY DEKAN & WAKIL REKTOR -->
            @if(auth()->user()->isDekan() || auth()->user()->isWarek() || auth()->user()->isWadek3())
            <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px; border: 1px solid #e2e8f0 !important;">
                <div class="card-header py-3 px-4 bg-white border-bottom">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-eye mr-1" style="color: #0d9488;"></i> Hak Akses Monitoring (Read-Only)</h6>
                </div>
                <div class="card-body p-4">
                    <p class="small text-muted mb-2">
                        Akun <strong>{{ auth()->user()->role_title }}</strong> memiliki wewenang pemantauan eksekutif untuk mengevaluasi kronologi, bukti, serta tindak lanjut dari pimpinan jurusan.
                    </p>
                </div>
            </div>
            @endif

        </div>
    </div>

    <!-- Modal Koreksi Data Pelanggar (Khusus Kemahasiswaan) -->
    @if(auth()->user()->isKemahasiswaan())
    <div class="modal fade" id="modalKoreksi" tabindex="-1" role="dialog" aria-labelledby="modalKoreksiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <form action="{{ route('reports.koreksi', $report->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="_form" value="correction">
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #134e4a 0%, #0d9488 100%);">
                        <h5 class="modal-title font-weight-bold" id="modalKoreksiLabel">
                            <i class="fas fa-edit mr-1"></i> Koreksi Data Mahasiswa Terlapor
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info small mb-4 border-0" style="background: #f0fdfa; color: #0f766e; border-left: 4px solid #0d9488 !important; border-radius: 8px;">
                            <i class="fas fa-info-circle mr-1"></i> Gunakan form ini untuk memperbaiki kesalahan penulisan pada data laporan.
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold text-dark">Nama Terlapor</label>
                                <input type="text" name="reported_name" value="{{ old('reported_name', $report->reported_name) }}" required class="form-control" style="border-radius: 8px;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold text-dark">NIM Terlapor</label>
                                <input type="text" name="reported_nim" value="{{ old('reported_nim', $report->reported_nim) }}" required class="form-control" style="border-radius: 8px;">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold text-dark">Jurusan Terlapor</label>
                                <select name="reported_department" required class="form-control" style="border-radius: 8px;">
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept }}" {{ old('reported_department', $report->reported_department) === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small font-weight-bold text-dark">Kategori Pelanggaran</label>
                                <select name="severity" required class="form-control" style="border-radius: 8px;">
                                    @foreach($severities as $sev)
                                        <option value="{{ $sev }}" {{ old('severity', $report->severity) === $sev ? 'selected' : '' }}>{{ $sev }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="small font-weight-bold text-dark">Lokasi Kejadian</label>
                            <input type="text" name="incident_location" value="{{ old('incident_location', $report->incident_location) }}" required class="form-control" style="border-radius: 8px;">
                        </div>

                        <div class="form-group mb-0">
                            <label class="small font-weight-bold text-dark">Koreksi Kronologi (Jika Diperlukan)</label>
                            <textarea name="chronology" rows="3" class="form-control" style="border-radius: 8px;">{{ old('chronology', $report->chronology) }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary font-weight-bold px-3 py-2" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                        <button type="submit" class="btn font-weight-bold text-white px-3 py-2" style="background: #0d9488; border-radius: 8px;">
                            <i class="fas fa-save mr-1"></i> Simpan Koreksi Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($errors->any() && old('_form') === 'correction')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                    jQuery('#modalKoreksi').modal('show');
                }
            });
        </script>
    @endif

    <!-- Modal Tolak Laporan (Khusus Kemahasiswaan) -->
    <div class="modal fade" id="modalTolak" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form action="{{ route('reports.reject', $report->id) }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h6 class="modal-title font-weight-bold">
                        <i class="fas fa-times-circle mr-1"></i> Tolak Laporan Ini
                    </h6>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">
                        Tuliskan alasan penolakan laporan ini secara objektif dan jelas:
                    </p>
                    <div class="form-group mb-0">
                        <textarea name="rejection_reason" rows="3" required class="form-control" style="border-radius: 8px;" placeholder="Contoh: Bukti tidak memadai atau data terlapor tidak sesuai..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary font-weight-bold px-3 py-2" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger font-weight-bold px-3 py-2" style="border-radius: 8px;">
                        <i class="fas fa-ban mr-1"></i> Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
    <!-- Modal Edit Catatan Penanganan (Khusus Kajur) -->
    @if(auth()->user()->isKajur() && ($report->status === 'selesai' || $report->handled_at))
    <div class="modal fade" id="modalEditKajurNotes" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <form action="{{ route('reports.kajur.handle', $report->id) }}" method="POST">
                    @csrf
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #134e4a 0%, #0d9488 100%);">
                        <h6 class="modal-title font-weight-bold">
                            <i class="fas fa-edit mr-1"></i> Perbarui Catatan Penanganan Kajur
                        </h6>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="form-group mb-3">
                            <label class="small font-weight-bold text-dark mb-1">Bentuk Tindakan / Rekomendasi Sanksi <span class="text-danger">*</span></label>
                            <input type="text" name="sanction_type" value="{{ old('sanction_type', $report->sanction_type) }}" required class="form-control" style="border-radius: 8px;">
                        </div>
                        <div class="form-group mb-3">
                            <label class="small font-weight-bold text-dark mb-1">Catatan Hasil Penanganan <span class="text-danger">* (Wajib Diisi)</span></label>
                            <textarea name="kajur_notes" rows="4" required class="form-control" style="border-radius: 8px;">{{ old('kajur_notes', $report->kajur_notes) }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light px-4 py-3">
                        <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                        <button type="submit" class="btn text-white btn-sm px-4 font-weight-bold" style="background: #0d9488; border-radius: 8px;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</x-layout>
