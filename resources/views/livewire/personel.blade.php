<div>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Personel</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">

        {{-- Alert --}}
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check me-1"></i> {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ─── Filter Card ─── --}}
        <div class="card mb-4">
            <div class="card-body">
                <h4 class="card-title mb-3">Filter Personel</h4>
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>NRP / NIP</label>
                        <input type="text" class="form-control"
                               placeholder="Cari NRP..."
                               wire:model.live.debounce.500ms="keywordNrp">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Nama</label>
                        <input type="text" class="form-control"
                               placeholder="Cari nama..."
                               wire:model.live.debounce.500ms="keywordName">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Agama</label>
                        <select class="form-control" wire:model.live.debounce.500ms="keywordReligion">
                            <option value="">Semua</option>
                            @foreach ($religions as $religion)
                                <option value="{{ $religion->id }}">{{ $religion->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Level</label>
                        <select class="form-control" wire:model.live.debounce.500ms="keywordLevelId">
                            <option value="">Semua</option>
                            @foreach ($levels as $level)
                                <option value="{{ $level->id }}">{{ $level->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Department</label>
                        <select class="form-control" wire:model.live.debounce.500ms="keywordDepartment">
                            <option value="">Semua</option>
                            @foreach ($actualDepartments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Data Table Card ─── --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="form-row mb-3">
                    <div class="col">
                        <h4 class="card-title mb-0">
                            Personel
                            <span class="text-muted small">{{ $personels->total() }} personel</span>
                        </h4>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary"
                                data-toggle="modal" data-target="#modal-form">
                            <i class="fa fa-plus"></i> Tambah Personel
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="table-light">
                                <th class="fw-semibold">#</th>
                                <th class="fw-semibold">NRP</th>
                                <th class="fw-semibold">Nama</th>
                                <th class="fw-semibold">Branch</th>
                                <th class="fw-semibold">Pangkat</th>
                                <th class="fw-semibold">Jabatan</th>
                                <th class="fw-semibold">Dept. Jabatan</th>
                                <th class="fw-semibold">Tgl Lahir</th>
                                <th class="fw-semibold">Level</th>
                                <th class="fw-semibold">Agama</th>
                                <th class="fw-semibold">Kawin</th>
                                <th class="fw-semibold">Dept. Aktual</th>
                                <th class="fw-semibold">Status</th>
                                <th class="fw-semibold text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($personels as $key => $personel)
                                <tr wire:key="personel-{{ $personel->id }}">
                                    <td class="text-muted">{{ $key + $personels->firstItem() }}</td>
                                    <td><code class="small">{{ $personel->nrp }}</code></td>
                                    <td><strong>{{ $personel->name }}</strong></td>
                                    <td>{{ $personel->branch->name ?? '-' }}</td>
                                    <td>{{ $personel->rank->name ?? '-' }}</td>
                                    <td>{{ $personel->position->name ?? '-' }}</td>
                                    <td>{{ $positionDepartmentLabel ?? '-' }}</td>
                                    <td><small class="text-muted">{{ \Illuminate\Support\Carbon::parse($personel->date_of_birth)->format('d M Y') }}</small></td>
                                    <td>{{ $personel->position->level->name ?? '-' }}</td>
                                    <td>{{ $personel->religion->name ?? '-' }}</td>
                                    <td>{{ $personel->maritalStatus->status ?? '-' }}</td>
                                    <td>{{ $personel->actual_department->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-success">{{ $personel->is_status }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary"
                                                    wire:click="getOne({{ $personel->id }})"
                                                    data-toggle="modal" data-target="#modal-form"
                                                    title="Edit Personel">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    wire:click="confirmDelete({{ $personel->id }})"
                                                    title="Hapus Personel">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center text-muted py-5">
                                        <i class="fa fa-users fa-2x mb-2 d-block text-secondary"></i>
                                        Belum ada personel.<br>
                                        Klik <strong>Tambah Personel</strong> untuk membuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $personels->links() }}
                </div>
            </div>
        </div>

        {{-- ─── Import / Export Card ─── --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <strong><i class="fa fa-file-excel me-1 text-success"></i>Import / Export Personel</strong>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-2"><i class="fa fa-download me-1 text-info"></i>Import Excel</h6>
                        <a href="/assets/format_file/template_upload_employees.xlsx"
                           class="btn btn-sm btn-outline-info mb-2">
                            <i class="fa fa-file-excel me-1"></i> Download Template
                        </a>
                        <form wire:submit.prevent="importExcel" class="mb-2">
                            <input type="file" wire:model="importFile" class="form-control form-control-sm mb-2"
                                   accept=".xlsx,.xls" required>
                            <button type="submit" class="btn btn-sm btn-success"
                                    wire:loading.attr="disabled" wire:target="importExcel">
                                <span wire:loading.remove wire:target="importExcel">
                                    <i class="fa fa-upload me-1"></i>Import
                                </span>
                                <span wire:loading wire:target="importExcel">
                                    <i class="fa fa-spinner fa-spin me-1"></i>Mengimport...
                                </span>
                            </button>
                        </form>
                        @if (session('message'))
                            <div class="alert alert-info py-2 small">{{ session('message') }}</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-2"><i class="fa fa-share me-1 text-success"></i>Export</h6>
                        <p class="text-muted small mb-0">Fitur export akan tersedia segera.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Modal Add / Edit ─── --}}
    <div wire:ignore.self class="modal fade" id="modal-form" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-{{ $isEdit ? 'edit' : 'plus' }} me-1 text-primary"></i>
                        {{ $isEdit ? 'Edit' : 'Tambah' }} Personel
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="save()">
                    <div class="modal-body">
                        <div class="row">

                            {{-- ── Kolom 1: Foto + Data Pribadi ── --}}
                            <div class="col-md-5">
                                {{-- Foto --}}
                                <div class="form-group mb-3">
                                    <label class="d-block mb-2 fw-bold text-primary">Foto</label>
                                    <div class="form-group">
                                        @if($photo)
                                            <div class="text-center mb-2">
                                                <img src="{{ is_object($photo) ? $photo->temporaryUrl() : asset('storage/' . $photo) }}"
                                                     alt="Preview"
                                                     style="width: 80px; height: 80px; object-fit: cover;"
                                                     class="img-thumbnail rounded">
                                            </div>
                                        @endif
                                        <div class="custom-file my-1">
                                            <input type="file" class="custom-file-input" wire:model="photo"
                                                   id="photo" accept="image/*">
                                            <label class="custom-file-label" for="photo">
                                                @if(is_object($photo))
                                                    {{ $photo->getClientOriginalName() }}
                                                @elseif($photo)
                                                    {{ basename($photo) }}
                                                @else
                                                    Pilih foto
                                                @endif
                                            </label>
                                            <div wire:loading wire:target="photo" class="text-info small mt-1">
                                                <i class="fa fa-spinner fa-spin"></i> Uploading...
                                            </div>
                                        </div>
                                        @error('photo')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Data Pribadi --}}
                                <div class="form-group mb-4">
                                    <label class="d-block mb-2 fw-bold text-primary">Data Pribadi</label>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">NRP <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" wire:model="nrp" placeholder="NRP / NIP">
                                        @error('nrp') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model="name" placeholder="Nama lengkap">
                                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">NIK (16 digit) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control"
                                               wire:model.live.debounce.500ms="nik"
                                               placeholder="16 digit NIK" maxlength="16">
                                        @error('nik') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">No. NPWP</label>
                                        <input type="text" class="form-control"
                                               wire:model="npwp"
                                               placeholder="Nomor NPWP" maxlength="30">
                                        @error('npwp') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">No. BPJS</label>
                                        <input type="text" class="form-control"
                                               wire:model="no_bpjs"
                                               placeholder="Nomor BPJS" maxlength="30">
                                        @error('no_bpjs') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" wire:model="email" placeholder="email@contoh.com">
                                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">Telepon <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" wire:model="phone" placeholder="08xxxxxxxxxx">
                                        @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">Alamat <span class="text-danger">*</span></label>
                                        <textarea class="form-control" wire:model="address" rows="2"
                                                  placeholder="Alamat lengkap"></textarea>
                                        @error('address') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control"
                                               wire:model="place_of_birth" placeholder="Kota lahir">
                                        @error('place_of_birth') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="form-label small fw-semibold">Tgl Lahir <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" wire:model="date_of_birth">
                                        @error('date_of_birth') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label small fw-semibold">Tgl Bergabung <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" wire:model="date_of_joining">
                                        @error('date_of_joining') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- ── Kolom 2: Identitas + Organisasi ── --}}
                            <div class="col-md-7">
                                <div class="form-group mb-4">
                                    <label class="d-block mb-2 fw-bold text-primary">Data Identitas</label>
                                    <div class="row">
                                        <div class="col-sm-6 form-group mb-2">
                                            <label class="form-label small fw-semibold">Agama <span class="text-danger">*</span></label>
                                            <select class="form-control" wire:model="religion_id">
                                                <option value="">Pilih Agama</option>
                                                @foreach ($religions as $religion)
                                                    <option value="{{ $religion->id }}">{{ $religion->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('religion_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-sm-6 form-group mb-2">
                                            <label class="form-label small fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                                            <select class="form-control" wire:model="gender_id">
                                                <option value="">Pilih</option>
                                                @foreach ($genders as $gender)
                                                    <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('gender_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-sm-6 form-group mb-2">
                                            <label class="form-label small fw-semibold">Status Pernikahan <span class="text-danger">*</span></label>
                                            <select class="form-control" wire:model="marital_status">
                                                <option value="">Pilih</option>
                                                @foreach ($maritalStatuses as $ms)
                                                    <option value="{{ $ms->id }}">{{ $ms->status }}</option>
                                                @endforeach
                                            </select>
                                            @error('marital_status') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-sm-6 form-group">
                                            <label class="form-label small fw-semibold">Jumlah Anak</label>
                                            <input type="text" class="form-control"
                                                   wire:model="children" placeholder="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label class="d-block mb-2 fw-bold text-primary">Data Organisasi</label>
                                    <div class="row">
                                        <div class="col-sm-6 form-group mb-2">
                                            <label class="form-label small fw-semibold">Branch <span class="text-danger">*</span></label>
                                            <select class="form-control" wire:model.live="branch_id">
                                                <option value="">Pilih Branch</option>
                                                @foreach ($branches as $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('branch_id') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-sm-6 form-group">
                                            <label class="form-label small fw-semibold">Korps / Divisi</label>
                                            <input type="text" class="form-control"
                                                   wire:model="korps" placeholder="Korps / Divisi">
                                        </div>
                                        <div class="col-sm-6 form-group mb-2">
                                            <label class="form-label small fw-semibold">Pangkat <span class="text-danger">*</span></label>
                                            <select class="form-control"
                                                    wire:key="rank-select-{{ $personelId ?? 'new' }}-{{ $branch_id ?: 'none' }}"
                                                    wire:model="rank"
                                                    wire:loading.attr="disabled"
                                                    wire:target="branch_id">
                                                <option value="">{{ $branch_id ? 'Pilih Pangkat' : 'Pilih Branch dahulu' }}</option>
                                                @foreach ($ranks as $rankItem)
                                                    <option value="{{ $rankItem->id }}" @selected((string) $rank === (string) $rankItem->id)>
                                                        {{ $rankItem->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('rank') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-sm-6 form-group mb-2">
                                            <label class="form-label small fw-semibold">Jabatan <span class="text-danger">*</span></label>
                                            <select class="form-control" wire:model="position">
                                                <option value="">Pilih Jabatan</option>
                                                @foreach ($positions as $pos)
                                                    <option value="{{ $pos->id }}">{{ $pos->name }}{{ $pos->department ? ' - ' . ($pos->department->alias3 ? $pos->department->name . ' - ' . $pos->department->alias3 : $pos->department->name) : '' }}</option>
                                                @endforeach
                                            </select>
                                            @error('position') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-sm-12 form-group">
                                            <label class="form-label small fw-semibold">Departemen Aktual <span class="text-danger">*</span></label>
                                            <select class="form-control" wire:model="actual_department">
                                                <option value="">Pilih Departemen</option>
                                                @foreach ($actualDepartments as $dept)
                                                    <option value="{{ $dept->id }}">
                                                        {{ $dept->alias3 ? $dept->name . ' - ' . $dept->alias3 : $dept->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('actual_department') <span class="text-danger small">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ── Baris Penuh: Dokumen Pendukung (Multi-upload) ── --}}
                            <div class="col-12 mt-2">
                                <hr class="mt-0 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="d-block mb-0 fw-bold text-primary">
                                        <i class="fa fa-folder-open mr-1"></i> Dokumen Pendukung (Opsional)
                                    </label>
                                    <button type="button" class="btn btn-sm btn-outline-primary" wire:click="addDocumentRow">
                                        <i class="fa fa-plus mr-1"></i> Tambah Baris Dokumen
                                    </button>
                                </div>

                                {{-- Daftar dokumen yang sudah tersimpan saat Edit --}}
                                @if ($isEdit && ($savedDocuments->isNotEmpty() || !empty($legacyDocuments)))
                                    <div class="mb-3 p-2 border rounded bg-light">
                                        <div class="small font-weight-bold text-muted mb-2">Dokumen Tersimpan:</div>
                                        <div class="list-group list-group-flush">
                                            @foreach ($legacyDocuments as $legDoc)
                                                <div class="list-group-item d-flex justify-content-between align-items-center py-1 px-2 bg-white border rounded mb-1"
                                                     wire:key="legacy-doc-{{ $legDoc['column'] }}">
                                                    <div class="small text-truncate mr-2">
                                                        <span class="badge badge-info mr-1">{{ $legDoc['label'] }}</span>
                                                        <span class="text-muted">{{ basename($legDoc['path']) }}</span>
                                                    </div>
                                                    <div class="btn-group btn-group-sm flex-shrink-0">
                                                        <a href="{{ asset('storage/' . $legDoc['path']) }}" target="_blank"
                                                           class="btn btn-outline-primary" title="Lihat Dokumen">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-outline-danger"
                                                                wire:click="deleteLegacyDocument('{{ $legDoc['column'] }}')"
                                                                title="Hapus Dokumen">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach

                                            @foreach ($savedDocuments as $savedDoc)
                                                <div class="list-group-item d-flex justify-content-between align-items-center py-1 px-2 bg-white border rounded mb-1"
                                                     wire:key="saved-doc-{{ $savedDoc->id }}">
                                                    <div class="small text-truncate mr-2">
                                                        <span class="badge badge-success mr-1">{{ $savedDoc->document_name }}</span>
                                                        <span class="text-muted">{{ $savedDoc->original_name ?: basename($savedDoc->file_path) }}</span>
                                                    </div>
                                                    <div class="btn-group btn-group-sm flex-shrink-0">
                                                        <a href="{{ asset('storage/' . $savedDoc->file_path) }}" target="_blank"
                                                           class="btn btn-outline-primary" title="Lihat Dokumen">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-outline-danger"
                                                                wire:click="deleteDocument({{ $savedDoc->id }})"
                                                                title="Hapus Dokumen">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Baris upload dokumen baru --}}
                                @foreach ($documentUploads as $index => $docUpload)
                                    <div class="border rounded p-2 mb-2" wire:key="doc-upload-{{ $docUpload['uid'] ?? $index }}">
                                        <div class="form-row align-items-start">
                                            <div class="col-md-4 mb-2 mb-md-0">
                                                <select class="form-control form-control-sm"
                                                        wire:model.live="documentUploads.{{ $index }}.preset">
                                                    <option value="">-- Pilih Nama Dokumen --</option>
                                                    @foreach ($documentPresets as $presetOption)
                                                        <option value="{{ $presetOption }}">{{ $presetOption }}</option>
                                                    @endforeach
                                                    <option value="__custom__">Lainnya (Isi Manual)</option>
                                                </select>
                                                @error("documentUploads.{$index}.preset")
                                                    <span class="text-danger small d-block">{{ $message }}</span>
                                                @enderror

                                                @if (($docUpload['preset'] ?? '') === '__custom__')
                                                    <input type="text" class="form-control form-control-sm mt-1"
                                                           wire:model="documentUploads.{{ $index }}.custom_name"
                                                           placeholder="Tulis nama dokumen..." maxlength="100">
                                                    @error("documentUploads.{$index}.custom_name")
                                                        <span class="text-danger small d-block">{{ $message }}</span>
                                                    @enderror
                                                @endif
                                            </div>

                                            <div class="col-md-7 mb-2 mb-md-0">
                                                <input type="file" class="form-control-file small"
                                                       wire:model="documentUploads.{{ $index }}.file"
                                                       accept=".pdf,.jpg,.jpeg,.png">
                                                <div wire:loading wire:target="documentUploads.{{ $index }}.file" class="text-info small mt-1">
                                                    <i class="fa fa-spinner fa-spin"></i> Mengunggah file...
                                                </div>
                                                @if (!empty($docUpload['file']) && is_object($docUpload['file']))
                                                    <div class="text-success small mt-1">
                                                        <i class="fa fa-check"></i> {{ $docUpload['file']->getClientOriginalName() }}
                                                    </div>
                                                @endif
                                                @error("documentUploads.{$index}.file")
                                                    <span class="text-danger small d-block">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-md-1 text-right">
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        wire:click="removeDocumentRow({{ $index }})"
                                                        title="Hapus Baris">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <small class="text-muted d-block">
                                    Format: PDF / JPG / PNG (maks. 5 MB per file). Bisa tambah beberapa file sekaligus atau bertahap saat edit.
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fa fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">
                                <i class="fa fa-{{ $isEdit ? 'check' : 'save' }}"></i> {{ $isEdit ? 'Update' : 'Simpan' }}
                            </span>
                            <span wire:loading wire:target="save">
                                <i class="fa fa-spinner fa-spin"></i> Memproses...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ─── Modal Delete ─── --}}
    <div wire:ignore.self class="modal fade" id="modal-delete" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-body p-4 text-center">
                    <i class="fa fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                    <h5 class="mb-2">Hapus Personel?</h5>
                    <p class="text-muted small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-times"></i> Batal
                    </button>
                    <button type="button" class="btn btn-danger" wire:click="deletePersonel()">
                        <span wire:loading.remove wire:target="deletePersonel">
                            <i class="fa fa-trash"></i> Hapus
                        </span>
                        <span wire:loading wire:target="deletePersonel">
                            <i class="fa fa-spinner fa-spin"></i> Menghapus...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            $('#modal-form').on('hidden.bs.modal', function () {
                Livewire.dispatch('modalClosed');
            });
            Livewire.on('close-modal', function () {
                $('#modal-form').modal('hide');
                $('#modal-delete').modal('hide');
            });
            Livewire.on('open-modal', function (modalId) {
                $('#' + modalId).modal('show');
            });
        });
    </script>
    @endpush
</div>
