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
                                                <td> 


                                               {{-- @if ($personel->is_status == 'active')
                                                    <button class="btn btn-success btn-sm btn-rounded" wire:click="deactivate({{ $personel->id }})">
                                                        <i class="fa fa-check"></i> Active
                                                    </button>
                                                @elseif ($personel->is_status == 'inactive')
                                                    <button class="btn btn-danger btn-sm btn-rounded" wire:click="activate({{ $personel->id }})">
                                                        <i class="fa fa-times"></i> Inactive
                                                    </button>
                                                @else
                                                    <button class="btn btn-warning btn-sm btn-rounded">
                                                        <i class="fa fa-question"></i> Unknown
                                                    </button>
                                                @endif --}}


                                             {{-- Tombol Deactivate --}}
@if ($personel->is_status == 'active')
    <button class="btn btn-success btn-sm btn-rounded"
            wire:key="deactivate-{{ $personel->id }}"
            wire:click="deactivate({{ $personel->id }})"
            wire:loading.attr="disabled">

        <span wire:loading.remove wire:target="deactivate({{ $personel->id, $personel->position_id }})">
            <i class="fa fa-check"></i> Active
        </span>

        <span wire:loading wire:target="deactivate({{ $personel->id, $personel->position_id }})">
            <i class="fa fa-spinner fa-spin"></i> Processing...
        </span>
    </button>

{{-- Tombol Activate --}}
@elseif ($personel->is_status == 'inactive')
    <button class="btn btn-danger btn-sm btn-rounded"
            wire:key="activate-{{ $personel->id }}"
            wire:click="activate({{ $personel->id }})"
            wire:loading.attr="disabled">

        <span wire:loading.remove wire:target="activate({{ $personel->id }})">
            <i class="fa fa-times"></i> Inactive
        </span>

        <span wire:loading wire:target="activate({{ $personel->id }})">
            <i class="fa fa-spinner fa-spin"></i> Processing...
        </span>
    </button>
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
