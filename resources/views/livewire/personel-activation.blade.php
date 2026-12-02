<div>
     <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a> / <a href="/">{{ $headSlot }}</a></li>
                        {{-- <li class="breadcrumb-item active"><a href="javascript:void(0)">Home</a></li> --}}
                    </ol>
                </div>
            </div>
            <!-- row -->


        <div class="container-fluid">
            {{-- form Search --}}
            <div class="col-lg-12">
            <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Search Form</h4>
                                <div class="basic-form">
                                    <form >
                                        <div class="form-row">
                                            <div class="form-group col-md-2">
                                                <label>NRP/NIP</label>
                                                <input type="text" class="form-control" placeholder="NRP/NIP" wire:model.live.debounce.500ms="keywordNrp">
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Name</label>
                                                <input type="text" class="form-control" placeholder="Name" wire:model.live.debounce.500ms="keywordName">
                                            </div>
                                             <div class="form-group col-md-2">
                                                <label>Religion</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordReligion">
                                                    <option value="">Select Religion</option>
                                                    @foreach ($religions as $religion)
                                                        <option value="{{ $religion->id }}">{{ $religion->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Level</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordLevelId">
                                                    <option value="">Select Levels</option>
                                                    @foreach ($levels as $level)
                                                        <option value="{{ $level->id }}">{{ $level->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Department</label>
                                                <input type="text" class="form-control" placeholder="Department" wire:model.live.debounce.500ms="keywordDepartment">
                                                {{-- <select class="form-control" wire:model.live.debounce.500ms="keywordDepartment">
                                                    <option value="">Select Department</option>
                                                    @foreach ($actualDepartments as $Departments)
                                                        <option value="{{ $Departments->name }}">{{ $Departments->name }}</option>
                                                    @endforeach
                                                </select> --}}
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>Status</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordStatus">
                                                    <option value="">Select Status</option>
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>
                                        </div>

                                       
                                    </form>
                                </div>
                            </div>
                        </div>
            </div>
            {{-- end search --}}
    </div>


    {{-- alert --}}
     @if (session()->has('message'))
                    <div 
                        x-data="{ show: true }" 
                        x-init="setTimeout(() => show = false, 3000)" 
                        x-show="show" 
                        class="alert alert-success alert-dismissible fade show" 
                        role="alert"
                    >
                        {{ session('message') }}
                    </div>
         @endif
    {{-- end alert --}}


    <div class="container-fluid">
            {{-- -isi content --}}
               <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                            <div class="form-inline justify-content-between">
                                
                                <h4 class="card-title">{{ $headSlot }}</h4> 

                                
                            </div>

                                @if ($selectedPersonel)
                                    <form class="border rounded p-3 mb-3" wire:submit="activate" wire:key="activation-form-{{ $selectedPersonel->id }}">
                                        <h5>Jabatan resmi untuk {{ $selectedPersonel->name }}</h5>
                                        @if ($selectedPersonel->temporary_position)
                                            <p class="mb-2">Jabatan sementara dari QR <strong>{{ $selectedPersonel->temporary_position }}</strong></p>
                                        @endif
                                        <div class="form-group">
                                            <label for="activation-position">Jabatan resmi</label>
                                            <select id="activation-position" class="form-control" wire:model="positionId" required>
                                                <option value="">Pilih jabatan yang tersedia</option>
                                                @foreach ($positions as $position)
                                                    <option value="{{ $position->id }}">{{ $position->name }}{{ $position->department ? ' — ' . $position->department->name : '' }}</option>
                                                @endforeach
                                            </select>
                                            @error('positionId') <div class="text-danger small">{{ $message }}</div> @enderror
                                        </div>
                                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="activate">
                                            {{ $selectedPersonel->is_status === 'active' ? 'Simpan Jabatan' : 'Simpan dan Aktifkan' }}
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" wire:click="resetForm">Batal</button>
                                    </form>
                                @endif
                                <div class="table-responsive">
                                    <table class="table header-border">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>NRP/NIK</th>
                                                <th>NAME</th>
                                                <th>RANK</th>
                                                <th>POSITION</th>
                                                <th>DEPARTMENT</th>
                                                <th>ACTUAL DEPARTMENT</th>
                                                <th>Catatan</th>
                                                <th>STATUS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ( $personels as $key => $personel )
                                            <tr {{ $keywordNrp && $personel->nrp === $keywordNrp ? 'class="table-active"' : '' }}>
                                                <td>{{ $key + $personels->firstitem() }}</td>

                                                <td>{{ $personel->nrp }}</td>
                                                <td>{{ $personel->name }}</td>
                                                <td>{{ $personel->rank->name ?? '-' }}</td>  {{-- rank nama field di tabel sesuai dengan nama fuction di model personel --}}
                                                <td>{{ $personel->position->name ?? '-' }}</td>
                                                <td>{{ $personel->position->department->name ?? '-'}}</td>
                                               
                                                <td>{{ $personel->actual_department->name ??'-' }}</td>
                                                <td class="text-break">
                                                    @if ($personel->temporary_position)
                                                        <strong>Jabatan sementara (QR)</strong>
                                                        <div>{{ $personel->temporary_position }}</div>
                                                    @endif
                                                    @if ($personel->notes)
                                                        <div style="white-space: pre-wrap;">{{ $personel->notes }}</div>
                                                    @elseif (!$personel->temporary_position)
                                                        —
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($personel->is_status === 'active')
                                                        <button type="button" class="btn btn-success btn-sm" wire:click="deactivate({{ $personel->id }})"
                                                                wire:loading.attr="disabled" wire:target="deactivate">
                                                            <i class="fa fa-check" aria-hidden="true"></i> Active
                                                        </button>
                                                        @if ($personel->temporary_position)
                                                            <button type="button" class="btn btn-outline-primary btn-sm mt-1"
                                                                    wire:click="selectActivation({{ $personel->id }})">Sesuaikan Jabatan</button>
                                                        @endif
                                                    @elseif ($personel->is_status === 'inactive')
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                wire:click="selectActivation({{ $personel->id }})">Aktifkan</button>
                                                    @endif
                                                </td>
                                            </tr>

                                            
                                               
                                     @endforeach
                                           
                                        </tbody>
                                    </table>
                                    {{ $personels->links() }}
                                </div>
                            </div>
                        </div>
                    </div>

    </div>
            <!-- #/ container -->


        



</div>
