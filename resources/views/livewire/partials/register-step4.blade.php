@php
    $docFields = [
        ['key' => 'riwayat_hidup', 'label' => 'Riwayat Hidup', 'required' => true],
        ['key' => 'kep',           'label' => 'KEP',           'required' => false],
        ['key' => 'skp',           'label' => 'SKP',           'required' => false],
        ['key' => 'kk',            'label' => 'KK',            'required' => false],
        ['key' => 'bpjs',          'label' => 'BPJS',          'required' => false],
        ['key' => 'npwp_doc',      'label' => 'NPWP',          'required' => false],
    ];

    $docPreview = function (string $path): array {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $url = asset('storage/' . $path);
        return [
            'type' => in_array($ext, ['jpg','jpeg','png']) ? 'image' : ($ext === 'pdf' ? 'pdf' : 'file'),
            'url'  => $url,
        ];
    };
@endphp

<form wire:submit.prevent="saveUpload" enctype="multipart/form-data">
    <h6 class="fw-bold text-dark mb-3">Upload Dokumen</h6>

    <div class="row">

        {{-- ====== FOTO PROFIL ====== --}}
        <div class="col-md-4 mb-4">
            @php
                $hasStoredPhoto = is_string($photoFromSession)
                    && $photoFromSession !== ''
                    && $photoFromSession !== 'photos/default.png'
                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($photoFromSession);
            @endphp
            <div class="form-group row">
                <label class="col-form-label col-md-4">Foto <span class="text-danger">*</span></label>
                <div class="col-md-8">

                    @if ($hasStoredPhoto)
                        <div class="d-flex align-items-start gap-3 mb-2">
                            <div class="flex-shrink-0">
                                @include('livewire.partials.personel-photo', [
                                    'image' => $photo ?: $photoFromSession,
                                    'photoAlt' => 'Foto',
                                ])
                            </div>
                            <div class="small flex-grow-1" style="min-width:0;">
                                <div class="text-success fw-bold"><i class="fa fa-check-circle me-1"></i>Tersimpan</div>
                                <div class="text-muted text-truncate mt-1" title="{{ is_object($photo) ? $photo->getClientOriginalName() : basename($photoFromSession) }}">
                                    {{ is_object($photo) ? $photo->getClientOriginalName() : basename($photoFromSession) }}
                                </div>
                                <div class="mt-1 d-flex gap-1">
                                    @unless (is_object($photo))
                                        <a href="{{ asset('storage/' . $photoFromSession) }}" target="_blank"
                                           class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.7rem;">
                                            Buka
                                        </a>
                                    @endunless
                                    <label class="btn btn-sm btn-outline-secondary py-0 px-2 m-0"
                                           style="cursor:pointer; font-size:.7rem;">
                                        Ganti
                                        <input type="file" wire:model="photo" class="d-none" accept="image/*">
                                    </label>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="mb-2">
                            @include('livewire.partials.personel-photo', [
                                'image' => $photo,
                                'photoAlt' => 'Foto default',
                            ])
                        </div>
                        <input type="file" class="form-control form-control-sm @error('photo') is-invalid @enderror"
                               wire:model="photo" accept="image/*">
                        @if ($photo)
                            <div class="text-success small mt-1">
                                <i class="fa fa-check me-1"></i>{{ $photo->getClientOriginalName() }}
                            </div>
                        @endif
                    @endif

                    @error('photo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    @unless($hasStoredPhoto)<div class="form-text text-muted small">JPG/PNG, max 2 MB</div>@endunless
                </div>
            </div>
        </div>

        {{-- ====== DOKUMEN ====== --}}
        <div class="col-md-8 mb-4">
            <div class="form-group row">
                <label class="col-form-label col-md-2">Dokumen</label>
                <div class="col-md-10">

                    <div class="row">
                    @foreach ($docFields as $df)
                        @php
                            $sessionPath = $documentsFromSession[$df['key']] ?? false;
                            $curUpload   = match($df['key']) {
                                'riwayat_hidup' => $riwayat_hidup,
                                'kep'           => $kep,
                                'skp'           => $skp,
                                'kk'            => $kk,
                                'bpjs'          => $bpjs,
                                'npwp_doc'      => $npwp_doc,
                                default         => null,
                            };
                        @endphp

                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-2 {{ $sessionPath ? 'bg-success bg-opacity-5' : '' }}"
                                 style="min-width:0;">

                                {{-- Label di atas --}}
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold small text-dark">{{ $df['label'] }}</span>
                                    @if($df['required'])
                                        <span class="badge bg-danger" style="font-size:.65rem; padding:.2rem .4rem;">wajib</span>
                                    @else
                                        <span class="badge bg-secondary" style="font-size:.65rem; padding:.2rem .4rem;">opsional</span>
                                    @endif
                                </div>

                                {{-- Baris: thumbnail + status + tombol --}}
                                <div class="d-flex align-items-center gap-2" style="min-width:0;">

                                    @if ($sessionPath)
                                        @php $prev = $docPreview($sessionPath); @endphp

                                        @if($prev['type'] === 'image')
                                            <img src="{{ $prev['url'] }}" alt="{{ $df['label'] }}"
                                                 class="rounded shadow-sm flex-shrink-0"
                                                 style="width:44px; height:44px; object-fit:cover;"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                 >
                                            <div class="d-none align-items-center justify-content-center
                                                      bg-secondary bg-opacity-10 rounded flex-shrink-0"
                                                 style="width:44px; height:44px; display:none;">
                                                <i class="fa fa-file text-secondary"></i>
                                            </div>
                                        @else
                                            <div class="d-flex flex-column align-items-center justify-content-center
                                                      bg-danger bg-opacity-10 rounded flex-shrink-0"
                                                 style="width:44px; height:44px;">
                                                <i class="fa fa-file-pdf text-danger" style="font-size:1rem;"></i>
                                                <span class="text-danger" style="font-size:.55rem; font-weight:700; line-height:1;">PDF</span>
                                            </div>
                                        @endif

                                        <div class="flex-grow-1" style="min-width:0;">
                                            <div class="text-success small"><i class="fa fa-check me-1"></i>Tersimpan</div>
                                            <div class="text-muted small text-truncate" title="{{ basename($sessionPath) }}">
                                                {{ basename($sessionPath) }}
                                            </div>
                                        </div>

                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <a href="{{ $prev['url'] }}" target="_blank"
                                               class="btn btn-sm btn-outline-primary py-0 px-2" title="Buka file">
                                                Buka
                                            </a>
                                            <label class="btn btn-sm btn-outline-secondary py-0 px-2 m-0"
                                                   style="cursor:pointer;" title="Ganti file">
                                                Ganti
                                                <input type="file" wire:model="{{ $df['key'] }}" class="d-none"
                                                       accept=".pdf,.jpg,.jpeg,.png">
                                            </label>
                                        </div>

                                    @elseif ($curUpload)
                                        @php
                                            $tmpExt = strtolower(pathinfo($curUpload->getClientOriginalName(), PATHINFO_EXTENSION));
                                            $tmpIsImg = in_array($tmpExt, ['jpg','jpeg','png']);
                                            $tmpIsPdf = $tmpExt === 'pdf';
                                        @endphp

                                        @if($tmpIsImg)
                                            <img src="{{ $curUpload->temporaryUrl() }}" alt="Preview"
                                                 class="rounded shadow-sm flex-shrink-0" style="width:44px; height:44px; object-fit:cover;">
                                        @elseif($tmpIsPdf)
                                            <div class="d-flex flex-column align-items-center justify-content-center
                                                      bg-danger bg-opacity-10 rounded flex-shrink-0"
                                                 style="width:44px; height:44px;">
                                                <i class="fa fa-file-pdf text-danger" style="font-size:1rem;"></i>
                                                <span class="text-danger" style="font-size:.55rem; font-weight:700; line-height:1;">PDF</span>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center
                                                      bg-secondary bg-opacity-10 rounded flex-shrink-0"
                                                 style="width:44px; height:44px;">
                                                <i class="fa fa-file text-secondary" style="font-size:1rem;"></i>
                                            </div>
                                        @endif

                                        <div class="flex-grow-1" style="min-width:0;">
                                            <div class="text-success small text-truncate" title="{{ $curUpload->getClientOriginalName() }}">
                                                <i class="fa fa-check me-1"></i>{{ $curUpload->getClientOriginalName() }}
                                            </div>
                                            <div class="text-muted small">{{ number_format($curUpload->getSize() / 1024, 1) }} KB</div>
                                        </div>

                                        <div class="d-flex gap-1 flex-shrink-0">
                                            @if($tmpIsImg)
                                                <a href="{{ $curUpload->temporaryUrl() }}" target="_blank"
                                                   class="btn btn-sm btn-outline-primary py-0 px-2" title="Lihat file">
                                                    Lihat
                                                </a>
                                            @endif
                                            <label class="btn btn-sm btn-outline-secondary py-0 px-2 m-0"
                                                   style="cursor:pointer;" title="Ganti file">
                                                Ganti
                                                <input type="file" wire:model="{{ $df['key'] }}" class="d-none"
                                                       accept=".pdf,.jpg,.jpeg,.png">
                                            </label>
                                        </div>

                                    @else
                                        <div class="d-flex align-items-center justify-content-center
                                                  bg-light rounded flex-shrink-0"
                                             style="width:44px; height:44px;">
                                            <i class="fa fa-cloud-upload text-muted" style="font-size:1.2rem;"></i>
                                        </div>

                                        <div class="flex-grow-1 text-muted small">Belum diupload</div>

                                        <div class="ms-auto flex-shrink-0">
                                            <label class="btn btn-sm btn-outline-primary py-0 px-2 m-0"
                                                   style="cursor:pointer;">
                                                <i class="fa fa-upload me-1"></i>Upload
                                                <input type="file" wire:model="{{ $df['key'] }}" class="d-none"
                                                       accept=".pdf,.jpg,.jpeg,.png">
                                            </label>
                                        </div>
                                    @endif
                                </div>

                                @error($df['key'])
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    @endforeach
                    </div>

                    <div class="text-muted small">
                        <i class="fa fa-info-circle me-1"></i>
                        Format: PDF / JPG / PNG — max 5 MB per file. File yang sudah tersimpan tetap dipakai jika tidak diganti.
                    </div>

                    {{-- ====== DOKUMEN TAMBAHAN FLEKSIBEL ====== --}}
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold small text-dark">
                                <i class="fa fa-folder-plus me-1 text-primary"></i>Dokumen Tambahan / Lainnya (Opsional)
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" wire:click="addExtraDocumentRow">
                                <i class="fa fa-plus me-1"></i>Tambah Baris
                            </button>
                        </div>

                        @if ($existingSavedDocuments->isNotEmpty() || !empty($extraDocumentsFromSession))
                            <div class="mb-2">
                                @foreach ($existingSavedDocuments as $savedDoc)
                                    <div class="d-flex justify-content-between align-items-center border rounded px-2 py-1 mb-1 bg-light"
                                         wire:key="qr-saved-doc-{{ $savedDoc->id }}">
                                        <div class="small text-truncate me-2">
                                            <span class="badge bg-success me-1">{{ $savedDoc->document_name }}</span>
                                            <span class="text-muted">{{ $savedDoc->original_name ?: basename($savedDoc->file_path) }}</span>
                                        </div>
                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <a href="{{ Storage::disk('local')->temporaryUrl($savedDoc->file_path, now()->addMinutes(5)) }}" target="_blank"
                                               class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.75rem;">Buka</a>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:.75rem;"
                                                    wire:click="deleteExistingSavedDocument({{ $savedDoc->id }})">Hapus</button>
                                        </div>
                                    </div>
                                @endforeach

                                @foreach ($extraDocumentsFromSession as $sIdx => $sDoc)
                                    <div class="d-flex justify-content-between align-items-center border rounded px-2 py-1 mb-1 bg-light"
                                         wire:key="qr-session-doc-{{ $sIdx }}">
                                        <div class="small text-truncate me-2">
                                            <span class="badge bg-info me-1">{{ $sDoc['document_name'] }}</span>
                                            <span class="text-muted">{{ $sDoc['original_name'] ?: basename($sDoc['file_path']) }}</span>
                                        </div>
                                        <div class="d-flex gap-1 flex-shrink-0">
                                            <a href="{{ Storage::disk('local')->temporaryUrl($sDoc['file_path'], now()->addMinutes(5)) }}" target="_blank"
                                               class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:.75rem;">Buka</a>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:.75rem;"
                                                    wire:click="removeSessionExtraDocument({{ $sIdx }})">Hapus</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @foreach ($extraDocuments as $index => $extraDoc)
                            <div class="border rounded p-2 mb-2" wire:key="qr-extra-upload-{{ $extraDoc['uid'] ?? $index }}">
                                <div class="row g-2 align-items-start">
                                    <div class="col-md-5">
                                        <select class="form-control form-control-sm"
                                                wire:model.live="extraDocuments.{{ $index }}.preset">
                                            <option value="">-- Pilih Nama Dokumen --</option>
                                            @foreach ($documentPresets as $presetOption)
                                                <option value="{{ $presetOption }}">{{ $presetOption }}</option>
                                            @endforeach
                                            <option value="__custom__">Lainnya (Isi Manual)</option>
                                        </select>
                                        @error("extraDocuments.{$index}.preset")
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror

                                        @if (($extraDoc['preset'] ?? '') === '__custom__')
                                            <input type="text" class="form-control form-control-sm mt-1"
                                                   wire:model="extraDocuments.{{ $index }}.custom_name"
                                                   placeholder="Tulis nama dokumen..." maxlength="100">
                                            @error("extraDocuments.{$index}.custom_name")
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <input type="file" class="form-control form-control-sm"
                                               wire:model="extraDocuments.{{ $index }}.file"
                                               accept=".pdf,.jpg,.jpeg,.png">
                                        <div wire:loading wire:target="extraDocuments.{{ $index }}.file" class="text-info small mt-1">
                                            <i class="fa fa-spinner fa-spin me-1"></i>Mengunggah...
                                        </div>
                                        @if (!empty($extraDoc['file']) && is_object($extraDoc['file']))
                                            <div class="text-success small mt-1">
                                                <i class="fa fa-check me-1"></i>{{ $extraDoc['file']->getClientOriginalName() }}
                                            </div>
                                        @endif
                                        @error("extraDocuments.{$index}.file")
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2"
                                                wire:click="removeExtraDocumentRow({{ $index }})" title="Hapus baris">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ====== NAVIGASI ====== --}}
    <div class="qr-register-actions d-flex justify-content-between align-items-center mt-3">
        <button type="button" class="btn btn-outline-secondary" wire:click="previousStep">
            <i class="fa fa-arrow-left me-1"></i> Kembali
        </button>
        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
            <span wire:loading.remove.delay class="d-inline-flex align-items-center">
                Lanjut <i class="fa fa-arrow-right ms-1"></i>
            </span>
            <span wire:loading class="d-none">
                <i class="fa fa-spinner fa-spin me-1"></i> Memproses...
            </span>
        </button>
    </div>
</form>
