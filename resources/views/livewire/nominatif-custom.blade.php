<div>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Nominatif Custom</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        {{-- ─── Card Filter & Checklist Kolom ─── --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Filter &amp; Pilihan Kolom Laporan</h4>
                    <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="resetFilters">
                        <i class="fa fa-undo mr-1"></i> Reset Filter
                    </button>
                </div>

                {{-- Checklist Kolom Tambahan --}}
                <div class="mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                        <label class="font-weight-bold text-primary mb-1">
                            <i class="fa fa-check-square-o mr-1"></i> Kolom Tambahan yang Ditampilkan
                        </label>
                        <div>
                            <button type="button" class="btn btn-xs btn-outline-primary mr-1" wire:click="selectAllColumns">
                                Pilih Semua
                            </button>
                            <button type="button" class="btn btn-xs btn-outline-secondary" wire:click="clearAllColumns">
                                Kosongkan
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($columnOptions as $colKey => $colLabel)
                            <div class="col-6 col-sm-4 col-md-3 mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="col-{{ $colKey }}"
                                           value="{{ $colKey }}"
                                           wire:model.live="selectedColumns">
                                    <label class="custom-control-label" for="col-{{ $colKey }}">
                                        {{ $colLabel }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <hr>

                {{-- Filter Baris 1 --}}
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label class="small font-weight-bold">NRP / NIP</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Cari NRP/NIP..."
                               wire:model.live.debounce.400ms="keywordNrp">
                    </div>
                    <div class="form-group col-md-2">
                        <label class="small font-weight-bold">Nama</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Cari nama..."
                               wire:model.live.debounce.400ms="keywordName">
                    </div>
                    @if (in_array('nik', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2" wire:key="custom-filter-nik">
                            <label class="small font-weight-bold">NIK</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Cari NIK..."
                                   wire:model.live.debounce.400ms="keywordNik">
                        </div>
                    @endif
                    <div class="form-group col-md-2">
                        @include('livewire.partials.nominatif-check-filter', [
                            'label' => 'Departemen',
                            'options' => $allDepartments,
                            'model' => 'keywordDepartmentIds',
                            'selected' => $keywordDepartmentIds,
                            'field' => 'name',
                        ])
                    </div>
                    <div class="form-group col-md-2">
                        @include('livewire.partials.nominatif-check-filter', [
                            'label' => 'Branch / Matra',
                            'options' => $branches,
                            'model' => 'keywordBranchIds',
                            'selected' => $keywordBranchIds,
                            'field' => 'name',
                        ])
                    </div>
                    <div class="form-group col-md-2">
                        @include('livewire.partials.nominatif-check-filter', [
                            'label' => 'Pangkat',
                            'options' => $ranks,
                            'model' => 'keywordRankIds',
                            'selected' => $keywordRankIds,
                            'field' => 'name',
                        ])
                    </div>
                </div>

                {{-- Filter Baris 2 --}}
                <div class="form-row">
                    @if (in_array('religion', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2" wire:key="custom-filter-agama">
                            @include('livewire.partials.nominatif-check-filter', [
                                'label' => 'Agama',
                                'options' => $religions,
                                'model' => 'keywordReligionIds',
                                'selected' => $keywordReligionIds,
                                'field' => 'name',
                            ])
                        </div>
                    @endif
                    @if (in_array('marital_status', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2" wire:key="custom-filter-status-pernikahan">
                            @include('livewire.partials.nominatif-check-filter', [
                                'label' => 'Status Pernikahan',
                                'options' => $maritalStatuses,
                                'model' => 'keywordMaritalStatusIds',
                                'selected' => $keywordMaritalStatusIds,
                                'field' => 'status',
                            ])
                        </div>
                    @endif
                    @if (in_array('gender', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2" wire:key="custom-filter-jenis-kelamin">
                            <label class="small font-weight-bold">Jenis Kelamin</label>
                            <select class="form-control form-control-sm" wire:model.live="keywordGender">
                                <option value="">Semua</option>
                                @foreach ($genders as $gender)
                                    <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    @if (in_array('age', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2" wire:key="custom-filter-umur-thn">
                            <label class="small font-weight-bold">Umur (Thn)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" min="0" class="form-control" placeholder="Min"
                                       wire:model.live.debounce.400ms="keywordAgeMin">
                                <input type="number" min="0" class="form-control" placeholder="Max"
                                       wire:model.live.debounce.400ms="keywordAgeMax">
                            </div>
                        </div>
                    @endif
                    @if (in_array('date_of_joining', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2" wire:key="custom-filter-bergabung-dari">
                            <label class="small font-weight-bold">Bergabung Dari</label>
                            <input type="date" class="form-control form-control-sm"
                                   wire:model.live="keywordJoinFrom">
                        </div>
                    @endif
                    @if (in_array('date_of_joining', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2" wire:key="custom-filter-bergabung-sampai">
                            <label class="small font-weight-bold">Bergabung Sampai</label>
                            <input type="date" class="form-control form-control-sm"
                                   wire:model.live="keywordJoinTo">
                        </div>
                    @endif
                </div>

                <div class="form-row">
                    @if (in_array('npwp', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2 mb-0" wire:key="custom-filter-no-npwp">
                            <label class="small font-weight-bold">No. NPWP</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Cari NPWP..."
                                   wire:model.live.debounce.400ms="keywordNpwp">
                        </div>
                    @endif
                    @if (in_array('no_bpjs', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2 mb-0" wire:key="custom-filter-no-bpjs">
                            <label class="small font-weight-bold">No. BPJS</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Cari BPJS..."
                                   wire:model.live.debounce.400ms="keywordBpjs">
                        </div>
                    @endif
                    @if (in_array('blood_type', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2 mb-0" wire:key="custom-filter-golongan-darah">
                            <label class="small font-weight-bold">Golongan Darah</label>
                            <select class="form-control form-control-sm" wire:model.live="keywordBloodType">
                                <option value="">Semua</option>
                                @foreach (['A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bt)
                                    <option value="{{ $bt }}">{{ $bt }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    @if (in_array('date_of_birth', $orderedSelectedColumns, true))
                        <div class="form-group col-md-2 mb-0" wire:key="custom-filter-bulan-ulang-tahun">
                            <label class="small font-weight-bold">Bulan Ulang Tahun</label>
                            <select class="form-control form-control-sm" wire:model.live="keywordBirthMonth">
                                <option value="">Semua</option>
                                @foreach ([
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                                ] as $monthNum => $monthName)
                                    <option value="{{ $monthNum }}">{{ $monthName }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="form-group col-md-2 mb-0">
                        <label class="small font-weight-bold">Status Jabatan</label>
                        <select class="form-control form-control-sm" wire:model.live="keywordFilter">
                            <option value="">Semua</option>
                            <option value="filled">Terisi</option>
                            <option value="empty">Kosong</option>
                        </select>
                    </div>
                </div>

                {{-- Tombol Export --}}
                <div>
                    <button type="button" wire:click="download" class="btn btn-danger mr-1"
                            wire:loading.attr="disabled" wire:target="download">
                        <span wire:loading.remove wire:target="download">
                            <i class="fa fa-file-pdf-o mr-1"></i> Download PDF
                        </span>
                        <span wire:loading wire:target="download">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Memproses PDF...
                        </span>
                    </button>

                    <button type="button" wire:click="exportExcel" class="btn btn-success"
                            wire:loading.attr="disabled" wire:target="exportExcel">
                        <span wire:loading.remove wire:target="exportExcel">
                            <i class="fa fa-file-excel-o mr-1"></i> Export Excel
                        </span>
                        <span wire:loading wire:target="exportExcel">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Memproses Excel...
                        </span>
                    </button>
                </div>
            </div>
        </div>

        {{-- ─── Card Tabel Nominatif Custom ─── --}}
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Preview Daftar Nominatif</h4>
                <div class="text-center mb-4">
                    <h4 class="font-weight-bold mb-1">DAFTAR NOMINATIF PERSONEL (CUSTOM)</h4>
                    <h6 class="mb-1">PUSAT MISI PEMELIHARAAN PERDAMAIAN TNI</h6>
                    <p class="small text-muted mb-0">Dicetak pada: {{ now()->format('d F Y') }}</p>
                </div>

                @php
                    $extraCount = count($orderedSelectedColumns);
                    $totalCols = 8 + $extraCount;
                    $deptColspan = 6 + $extraCount;
                    $no = 1;
                    $nou = 1;
                    $no2 = 1;
                @endphp

                <div class="table-responsive">
                    <table class="nominatif-custom-table">
                        <thead>
                            <tr>
                                <th class="text-center" colspan="2">Nomor</th>
                                <th rowspan="2" class="text-center">Jabatan</th>
                                <th rowspan="2" class="text-center">Nama</th>
                                <th rowspan="2" class="text-center">Pangkat</th>
                                <th rowspan="2" class="text-center">M/P</th>
                                <th rowspan="2" class="text-center">Matra</th>
                                <th rowspan="2" class="text-center">NRP/NIP</th>
                                @foreach ($orderedSelectedColumns as $colKey)
                                    <th rowspan="2" class="text-center">{{ $columnOptions[$colKey] }}</th>
                                @endforeach
                            </tr>
                            <tr>
                                <th class="text-center">Urut</th>
                                <th class="text-center">Bag</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($departments as $department)
                                @if ($department->alias1)
                                    <tr class="department-row">
                                        <td></td>
                                        <td class="text-center">{{ App\Helpers\NumberHelper::toRoman($nou++) }}</td>
                                        <td colspan="{{ $deptColspan }}">{{ $department->alias1 }}</td>
                                    </tr>
                                @endif

                                @if ($department->alias2)
                                    <tr class="department-row">
                                        <td></td>
                                        <td class="text-center">{{ App\Helpers\NumberHelper::toAlphabet($no2++) }}</td>
                                        <td colspan="{{ $deptColspan }}">{{ $department->alias2 }}</td>
                                    </tr>
                                @endif

                                @if ($department->alias3)
                                    <tr class="department-row">
                                        <td></td>
                                        <td></td>
                                        <td colspan="{{ $deptColspan }}">{{ $department->alias3 }}</td>
                                    </tr>
                                @endif

                                @forelse ($department->position ?? [] as $position)
                                    @php $p = $position->personel; @endphp
                                    <tr>
                                        <td class="text-center">{{ $no++ }}</td>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $position->name }}</td>
                                        <td>{{ $p->name ?? '(Belum diisi personel)' }}</td>
                                        <td>
                                            {{ $p?->rank?->name ?? '-' }}
                                            {{ $p?->korps ?? '' }}
                                        </td>
                                        <td class="text-center">{{ $position->status ?? '-' }}</td>
                                        <td class="text-center">
                                            {{ $p?->branch?->name ?? '-' }}{{ $p?->rank?->category?->name ? ' / ' . $p->rank->category->name : '' }}
                                        </td>
                                        <td>{{ $p->nrp ?? '-' }}</td>
                                        @foreach ($orderedSelectedColumns as $colKey)
                                            <td>{{ \App\Livewire\NominatifCustom::formatColumnValue($p, $colKey) }}</td>
                                        @endforeach
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $totalCols }}" class="text-center text-muted">(Belum diisi jabatan)</td>
                                    </tr>
                                @endforelse
                                <tr>
                                    <td colspan="{{ $totalCols }}"></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $totalCols }}" class="text-center text-muted py-4">
                                        Tidak ada data yang sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .nominatif-custom-table {
            border-collapse: collapse;
            width: 100%;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .nominatif-custom-table th,
        .nominatif-custom-table td {
            border: 1px solid #333;
            padding: 6px 8px;
            vertical-align: middle;
        }
        .nominatif-custom-table thead th {
            background: #f0f0f0;
            font-weight: 700;
        }
        .nominatif-custom-table .department-row {
            background: #e2e6ea;
            font-weight: 700;
        }
    </style>
</div>
