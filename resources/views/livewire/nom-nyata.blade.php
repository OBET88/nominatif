<div>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="/">Dashboard</a> / <a href="/">{{ $headSlot }}</a>
                </li>
            </ol>
        </div>
    </div>

    {{-- Search Form --}}
    <div class="container-fluid">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Search Form</h4>

                    <div class="basic-form">
                        <form>
                            <div class="form-row">

                                {{-- NRP --}}
                                <div class="form-group col-md-2">
                                    <label>NRP/NIP</label>
                                    <input type="text" class="form-control"
                                           placeholder="NRP/NIP"
                                           wire:model.live.debounce.500ms="keywordNrp">
                                </div>

                                {{-- Nama --}}
                                <div class="form-group col-md-2">
                                    <label>Name</label>
                                    <input type="text" class="form-control"
                                           placeholder="Name"
                                           wire:model.live.debounce.500ms="keywordName">
                                </div>

                                {{-- Agama --}}
                                <div class="form-group col-md-2">
                                    <label>Religion</label>
                                    <select class="form-control" wire:model.live.debounce.500ms="keywordReligion">
                                        <option value="">Select Religion</option>
                                        @foreach ($religions as $religion)
                                            <option value="{{ $religion->id }}">{{ $religion->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Pangkat --}}
                                <div class="form-group col-md-2">
                                    <label>Rank</label>
                                    <select class="form-control" wire:model.live.debounce.500ms="keywordRankId">
                                        <option value="">Select Rank</option>
                                        @foreach ($ranks as $rank)
                                            <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Matra --}}
                                <div class="form-group col-md-2">
                                    <label>Branch</label>
                                    <select class="form-control" wire:model.live.debounce.500ms="keywordBranchId">
                                        <option value="">Select Branch</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Department --}}
                                <div class="form-group col-md-2">
                                    <label>Department</label>
                                    <select class="form-control" wire:model.live.debounce.500ms="keywordDepartmentActualId">
                                        <option value="">All Department</option>
                                        @foreach ($actualDepartments as $actualDepartment)
                                            <option value="{{ $actualDepartment->name }}">{{ $actualDepartment->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                        </form>
                    </div>

                    {{-- Tombol Export --}}
                    <button wire:click="download" class="btn btn-danger" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="download">
                            <i class="fa fa-file-pdf"></i> Download PDF Nominatif
                        </span>
                        <span wire:loading wire:target="download">
                            <i class="fa fa-spinner fa-spin"></i> Sedang memproses...
                        </span>
                    </button>

                    <button wire:click="exportExcel" class="btn btn-success" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="exportExcel">
                            <i class="bi bi-file-earmark-excel"></i> Export Excel
                        </span>
                        <span wire:loading wire:target="exportExcel">
                            <i class="fa fa-spinner fa-spin"></i> Sedang memproses...
                        </span>
                    </button>

                </div>
            </div>
        </div>
    </div>

    {{-- Nominatif Table --}}
    <div class="container-fluid mt-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Nominatif View</h4>

                    <div class="basic-form">
                        <table>
                            <tr>
                                <th style="text-align: center" colspan="2">Nomor</th>
                                <th rowspan="2" style="text-align: center">Jabatan</th>
                                <th rowspan="2" style="text-align: center">Nama</th>
                                <th rowspan="2" style="text-align: center">Pangkat</th>
                                <th rowspan="2" style="text-align: center">M/P</th>
                                <th rowspan="2" style="text-align: center">Matra</th>
                                <th rowspan="2" style="text-align: center">NRP/NIP</th>
                                <th rowspan="2" style="text-align: center">Masuk</th>
                            </tr>

                            <tr>
                                <th style="text-align: center">Urut</th>
                                <th style="text-align: center">Bag</th>
                            </tr>

                            @php
                                $no  = 1;
                                $nou = 1;
                                $no2 = 1;
                            @endphp

                            @forelse($departments as $dept)

                                {{-- Alias 1 --}}
                                @if($dept->alias1)
                                    <tr class="department-row">
                                        <td></td>
                                        <td style="text-align: center">{{ App\Helpers\NumberHelper::toRoman($nou++) }}</td>
                                        <td colspan="7">{{ $dept->alias1 }}</td>
                                    </tr>
                                @endif

                                {{-- Alias 2 --}}
                                @if($dept->alias2)
                                    <tr class="department-row">
                                        <td></td>
                                        <td style="text-align: center">{{ App\Helpers\NumberHelper::toAlphabet($no2++) }}</td>
                                        <td colspan="7">{{ $dept->alias2 }}</td>
                                    </tr>
                                @endif

                                {{-- Alias 3 --}}
                                @if($dept->alias3)
                                    <tr class="department-row">
                                        <td></td>
                                        <td></td>
                                        <td colspan="7">{{ $dept->alias3 }}</td>
                                    </tr>
                                @endif

                                {{-- Detail Personel --}}
                                @forelse($dept->personels_actual as $person)
                                    <tr>
                                        <td style="text-align: center">{{ $no++ }}</td>
                                        <td style="text-align: center">{{ $loop->iteration }}</td>

                                        <td>{{ $person->position->name ?? '-' }}</td>
                                        <td>{{ $person->name ?? '(Belum diisi personel)' }}</td>

                                        <td>
                                            {{ $person->rank->name ?? '-' }}
                                            {{ $person->korps ?? '' }}
                                        </td>

                                        <td style="text-align: center">{{ $person->position->status ?? '-' }}</td>

                                        <td style="text-align: center">
                                            {{ $person->branch->name ?? '-' }}
                                            /
                                            {{ $person->rank->category->name ?? '-' }}
                                        </td>

                                        <td>{{ $person->nrp ?? '-' }}</td>
                                        <td>{{ $person->date_of_joining ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">(Belum diisi jabatan)</td>
                                    </tr>
                                @endforelse

                                <tr><td colspan="9"></td></tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">(Belum ada department)</td>
                                </tr>
                            @endforelse

                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        body { font-family: Roboto, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
        .department-row { background: #ddd; font-weight: bold; }
    </style>
</div>
