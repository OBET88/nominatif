<div>
    <h6 class="fw-bold text-dark mb-3">Review Data</h6>
    <p class="text-muted small mb-4">Periksa kembali data Anda sebelum submit.</p>

    <div class="row">
        <!-- Data Pribadi -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fa fa-user me-2"></i>Data Pribadi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><th width="35%">NRP/NIP</th><td>{{ $nrp }}</td></tr>
                        <tr><th>Nama</th><td>{{ $name }}</td></tr>
                        <tr><th>NIK</th><td>{{ $nik }}</td></tr>
                        <tr><th>No. NPWP</th><td>{{ $npwp ?: '-' }}</td></tr>
                        <tr><th>No. BPJS</th><td>{{ $no_bpjs ?: '-' }}</td></tr>
                        <tr><th>Email</th><td>{{ $email }}</td></tr>
                        <tr><th>Telepon</th><td>{{ $phone ?? '-' }}</td></tr>
                        <tr><th>Tempat Lahir</th><td>{{ $place_of_birth }}</td></tr>
                        <tr><th>Tanggal Lahir</th><td>{{ \Carbon\Carbon::parse($date_of_birth)->format('d/m/Y') }}</td></tr>
                        <tr><th>Agama</th><td>{{ $religions->firstWhere('id', $religion_id)?->name ?? '-' }}</td></tr>
                        <tr><th>Jenis Kelamin</th><td>{{ $genders->firstWhere('id', $gender_id)?->name ?? '-' }}</td></tr>
                        <tr><th>Golongan Darah</th><td>{{ $blood_type ?: '-' }}</td></tr>
                        <tr><th>Status Pernikahan</th><td>{{ $maritalStatuses->firstWhere('id', $marital_status)?->status ?? '-' }}</td></tr>
                        <tr><th>Nama Istri</th><td>{{ $spouse_name ?: '-' }}</td></tr>
                        <tr><th>No. Surat Nikah</th><td>{{ $marriage_certificate_number ?: '-' }}</td></tr>
                        <tr><th>Jumlah Anak</th><td>{{ $children }}</td></tr>
                        <tr><th>Nama Ayah</th><td>{{ $father_name ?: '-' }}</td></tr>
                        <tr><th>Nama Ibu</th><td>{{ $mother_name ?: '-' }}</td></tr>
                        <tr><th>Korps</th><td>{{ $korps ?? '-' }}</td></tr>
                        <tr><th>Alamat</th><td>{{ $address ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Data Organisasi -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fa fa-building me-2"></i>Data Organisasi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><th width="35%">Pangkat</th><td>{{ $ranks->firstWhere('id', $rank)?->name ?? '-' }}</td></tr>
                        <tr><th>Nomor KEP Pangkat Terakhir</th><td>{{ $kep_pangkat !== '' ? $kep_pangkat : '—' }}</td></tr>
                        <tr><th>TMT Pangkat Terakhir</th><td>{{ $tmt_pangkat ?: '—' }}</td></tr>
                        <tr><th>Jabatan sementara</th><td>{{ $temporaryPosition ?: '—' }}</td></tr>
                        <tr><th>Nomor KEP Jabatan Terakhir</th><td>{{ $kep_jabatan !== '' ? $kep_jabatan : '—' }}</td></tr>
                        <tr><th>TMT Jabatan Terakhir</th><td>{{ $tmt_jabatan ?: '—' }}</td></tr>
                        <tr><th>Departemen</th><td>{{ $departments->firstWhere('id', $actual_department)?->name ?? '-' }}</td></tr>
                        <tr><th>Cabang</th><td>{{ $branches->firstWhere('id', $branch_id)?->name ?? '-' }}</td></tr>
                        <tr><th>Korps</th><td>{{ $korps ?? '-' }}</td></tr>
                        <tr><th>Tgl Bergabung</th><td>{{ \Carbon\Carbon::parse($date_of_joining)->format('d/m/Y') }}</td></tr>
                        <tr><th>Mode</th><td>
                            @if ($nrpExists)
                                <span class="badge bg-warning text-dark">Edit Existing</span>
                            @else
                                <span class="badge bg-success">Baru</span>
                            @endif
                        </td></tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Upload Preview -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fa fa-file me-2"></i>Dokumen Upload</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            @if ($photo)
                                <img src="{{ $photo->temporaryUrl() }}" alt="Foto" class="img-thumbnail" style="max-width: 100px;">
                                <p class="small mt-1">Foto Profil ✓</p>
                            @elseif($photoFromSession)
                                <img src="{{ asset('storage/' . $photoFromSession) }}" alt="Foto" class="img-thumbnail" style="max-width: 100px;">
                                <p class="small mt-1">Foto Profil ✓ <span class="text-muted small">(dari sesi sebelumnya)</span></p>
                            @else
                                <div class="text-muted"><i class="fa fa-user fa-2x"></i><br>Foto Profil ✗</div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <p class="small mb-1"><strong>Dokumen Pendukung:</strong></p>
                            <ul class="list-unstyled small">
                                <li>
                                    <strong>1. Riwayat Hidup</strong>
                                    @if ($riwayat_hidup)
                                        <span class="text-success">✓ {{ $riwayat_hidup->getClientOriginalName() }} ({{ number_format($riwayat_hidup->getSize()/1024, 1) }} KB)</span>
                                    @elseif(($documentsFromSession['riwayat_hidup'] ?? false))
                                        <span class="text-success">✓ Sudah diupload <span class="text-muted small">(dari sesi sebelumnya)</span></span>
                                    @else
                                        <span class="text-danger">✗ Belum diupload</span>
                                    @endif
                                </li>
                                <li>
                                    <strong>2. KEP</strong>
                                    @if ($kep)
                                        <span class="text-success">✓ {{ $kep->getClientOriginalName() }} ({{ number_format($kep->getSize()/1024, 1) }} KB)</span>
                                    @elseif(($documentsFromSession['kep'] ?? false))
                                        <span class="text-success">✓ Sudah diupload <span class="text-muted small">(dari sesi sebelumnya)</span></span>
                                    @else
                                        <span class="text-muted">(Opsional) Belum diupload</span>
                                    @endif
                                </li>
                                <li>
                                    <strong>3. SKP</strong>
                                    @if ($skp)
                                        <span class="text-success">✓ {{ $skp->getClientOriginalName() }} ({{ number_format($skp->getSize()/1024, 1) }} KB)</span>
                                    @elseif(($documentsFromSession['skp'] ?? false))
                                        <span class="text-success">✓ Sudah diupload <span class="text-muted small">(dari sesi sebelumnya)</span></span>
                                    @else
                                        <span class="text-muted">(Opsional) Belum diupload</span>
                                    @endif
                                </li>
                                <li>
                                    <strong>4. KK</strong>
                                    @if ($kk)
                                        <span class="text-success">✓ {{ $kk->getClientOriginalName() }} ({{ number_format($kk->getSize()/1024, 1) }} KB)</span>
                                    @elseif(($documentsFromSession['kk'] ?? false))
                                        <span class="text-success">✓ Sudah diupload <span class="text-muted small">(dari sesi sebelumnya)</span></span>
                                    @else
                                        <span class="text-muted">(Opsional) Belum diupload</span>
                                    @endif
                                </li>
                                <li>
                                    <strong>5. BPJS</strong>
                                    @if ($bpjs)
                                        <span class="text-success">✓ {{ $bpjs->getClientOriginalName() }} ({{ number_format($bpjs->getSize()/1024, 1) }} KB)</span>
                                    @elseif(($documentsFromSession['bpjs'] ?? false))
                                        <span class="text-success">✓ Sudah diupload <span class="text-muted small">(dari sesi sebelumnya)</span></span>
                                    @else
                                        <span class="text-muted">(Opsional) Belum diupload</span>
                                    @endif
                                </li>
                                <li>
                                    <strong>6. NPWP</strong>
                                    @if ($npwp_doc)
                                        <span class="text-success">✓ {{ $npwp_doc->getClientOriginalName() }} ({{ number_format($npwp_doc->getSize()/1024, 1) }} KB)</span>
                                    @elseif(($documentsFromSession['npwp_doc'] ?? false))
                                        <span class="text-success">✓ Sudah diupload <span class="text-muted small">(dari sesi sebelumnya)</span></span>
                                    @else
                                        <span class="text-muted">(Opsional) Belum diupload</span>
                                    @endif
                                </li>
                                @foreach ($existingSavedDocuments as $savedDoc)
                                    <li>
                                        <strong>• {{ $savedDoc->document_name }}</strong>
                                        <span class="text-success">✓ {{ $savedDoc->original_name ?: basename($savedDoc->file_path) }} <span class="text-muted small">(tersimpan)</span></span>
                                    </li>
                                @endforeach
                                @foreach ($extraDocumentsFromSession as $sDoc)
                                    <li>
                                        <strong>• {{ $sDoc['document_name'] }}</strong>
                                        <span class="text-success">✓ {{ $sDoc['original_name'] ?: basename($sDoc['file_path']) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Konfirmasi -->
    <div class="alert alert-warning">
        <h6 class="fw-bold"><i class="fa fa-exclamation-triangle me-2"></i>Konfirmasi</h6>
        <ul class="mb-0 small">
            @if ($nrpExists && !$canEditExisting)
                <li class="text-danger"><i class="fa fa-lock me-1"></i> <strong>Masa edit sudah berakhir.</strong> Edit hanya via admin sistem.</li>
            @elseif ($nrpExists && $canEditExisting)
                <li class="text-success"><i class="fa fa-edit me-1"></i> <strong>Mode Edit Aktif:</strong> {{ $editInfoMessage }}</li>
                <li>Perubahan akan mengupdate data existing.</li>
            @else
                <li>Data yang disubmit tidak dapat diubah melalui formulir ini</li>
                <li>Perubahan data harus melalui admin sistem</li>
            @endif
            <li>Pastikan semua data sudah benar sebelum submit</li>
        </ul>
    </div>

    <div class="qr-register-actions d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
        <button type="button" class="btn btn-outline-secondary" wire:click="previousStep">
            <i class="fa fa-arrow-left me-1"></i> Kembali
        </button>
        <div class="d-flex flex-wrap gap-2">
            @if ($showStepFiveDownloads)
                <a href="{{ route('kta-k.download', ['token' => $campaign->token, 'nrp' => $nrp]) }}"
                   target="_blank"
                   class="btn btn-outline-primary" title="Download Formulir KTA-K">
                    <i class="fa fa-download me-1"></i> KTA-K
                </a>
                <a href="{{ route('ktp-tni.download', ['token' => $campaign->token, 'nrp' => $nrp]) }}"
                   target="_blank"
                   class="btn btn-outline-primary" title="Download Formulir KTP TNI">
                    <i class="fa fa-download me-1"></i> KTP TNI
                </a>
                <a href="{{ route('form-ronda.download', ['token' => $campaign->token, 'nrp' => $nrp]) }}"
                   target="_blank"
                   class="btn btn-outline-primary" title="Download Form Ronda">
                    <i class="fa fa-download me-1"></i> Form Ronda
                </a>
                <a href="{{ route('fakta-integritas.download', ['token' => $campaign->token, 'nrp' => $nrp]) }}"
                   target="_blank"
                   class="btn btn-outline-primary" title="Download Fakta Integritas">
                    <i class="fa fa-download me-1"></i> Fakta Integritas
                </a>
            @endif
            <button type="button" class="btn btn-success btn-lg" wire:click="submitRegistration" wire:loading.attr="disabled">
                <span wire:loading.remove.delay class="d-inline-flex"><i class="fa fa-check-circle me-2"></i> Submit Registrasi</span>
                <span wire:loading class="d-none" style="display: none;" wire:loading.remove.delay>
                    <i class="fa fa-spinner fa-spin fa-lg me-2"></i> Memproses...
                </span>
            </button>
        </div>
    </div>
</div>
