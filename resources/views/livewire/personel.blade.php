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
                                                <label>LEVEL</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordLevelId">
                                                    <option value="">Select Levels</option>
                                                    @foreach ($levels as $level)
                                                        <option value="{{ $level->id }}">{{ $level->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label>DEPARTMENT</label>
                                                <select class="form-control" wire:model.live.debounce.500ms="keywordDepartment">
                                                    <option value="">Select Department</option>
                                                    @foreach ($actualDepartments as $Departments)
                                                        <option value="{{ $Departments->id }}">{{ $Departments->name }}</option>
                                                    @endforeach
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

                                 {{-- @if (session()->has('message'))
                      <div class="alert alert-{{ session('alert-type', 'success') }} alert-dismissible fade show" role="alert">
                          {{ session('message') }}
                       </div>
                  @endif --}}

                                 <button type="button" class="btn mb-1 btn-rounded btn-secondary" data-toggle="modal" data-target="#modal-form"><span class="btn-icon-left"><i class="fa fa-plus color-secondary"></i> </span>Add</button>
                            </div>

                                <div class="table-responsive">
                                    <table class="table header-border">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>NRP/NIK</th>
                                                <th>NAME</th>
                                                <th>BRANCH</th>
                                                <th>RANK</th>
                                                <th>POSITION</th>
                                                <th>DEPARTMENT</th>
                                                <th>DATE OF BIRTH</th>
                                                <th>LEVEL</th>
                                                <th>RELIGION</th>
                                                <th>MARITAL STATUS</th>
                                                <th>ACTUAL DEPARTMENT</th>
                                                <th>STATUS</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ( $personels as $key => $personel )
                                            <tr>
                                                <td>{{ $key + $personels->firstitem() }}</td>

                                                <td>{{ $personel->nrp }}</td>
                                                <td>{{ $personel->name }}</td>
                                                <td>{{ $personel->branch->name ?? '-' }}</td>
                                                <td>{{ $personel->rank->name ?? '-' }}</td>  {{-- rank nama field di tabel sesuai dengan nama fuction di model personel --}}
                                                <td>{{ $personel->position->name ?? '-' }}</td>
                                                <td>{{ $personel->position->department->name ?? '-'}}</td>
                                                <td>{{ $personel->date_of_birth }}</td>
                                                <td>{{ $personel->position->level->name ?? '-' }}</td>
                                                <td>{{ $personel->religion->name ?? '-' }}</td>
                                                <td>{{ $personel->maritalStatus->status ?? '-' }}</td>
                                                <td>{{ $personel->actual_department->name ??'-' }}</td>
                                                <td>{{ $personel->is_status }}</td>
                                                
                                                <td>
                                                    
                                                     <button type="button" class="btn mb-1 btn-rounded btn-outline-warning" wire:click="getOne({{ $personel->id }})" data-toggle="modal" data-target="#modal-form">Edit</button>

                                                     <button type="button" class="btn mb-1 btn-rounded btn-danger" wire:click="confirmDelete({{ $personel->id }})"  data-toggle="modal" data-target="#modal-delete">Delete</button>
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


            <div class="container-fluid">
            {{-- form Search --}}
            <div class="col-lg-12">
            <div class="card">
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-6">
                                         <h4 class="card-title">Import Form</h4>
                                            <div class="basic-form">
                                                <a href="/assets/format_file/template_upload_employees.xlsx" class="btn btn-link p-0 mb-2" download>Download Format Excel</a>
                                                <form wire:submit.prevent="importExcel" class="mb-3">
                                                    <div class="form-group">
                                                        <label>Import Personel (Excel)</label>
                                                        <input type="file" wire:model="importFile" class="form-control-file" required>
                                                    </div>
                                                    <button type="submit" class="btn btn-success" wire:loading.attr="disabled">Import Excel</button>
                                                    <div wire:loading wire:target="importFile" class="text-info small mt-1">
                                                        <i class="fa fa-spinner fa-spin"></i> Mengambil Berkas...
                                                    </div>
                                                </form>
                                                @if(session('message'))
                                                    <div class="alert alert-info mt-2">{{ session('message') }}</div>
                                                @endif
                                            </div>
                                    </div>
                                    <div class="col-md-6">
                                        export
                                    </div>
                                </div>

                               

                            </div>
                        </div>
            </div>
            {{-- end search --}}
    </div>



{{-- modal add --}}
        <div wire:ignore.self class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-kustom" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Tambah Personel</h5>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">x</button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="save()">
                            <div class="row">
                            <div class="col-md-3">
                           
                            <div class="form-group">
                                <label>PHOTO</label>
                                  {{-- Preview gambar --}}
                                                @if($photo)
                                                    <div class="mt-2">
                                                        <b>Preview:</b><br>
                                                        @if(is_object($photo))
                                                            <img src="{{ $photo->temporaryUrl() }}" alt="Preview" style="max-width: 150px; max-height: 150px;" class="img-thumbnail">
                                                        @else
                                                            <img src="{{ asset('storage/' . $photo) }}" alt="Preview" style="max-width: 150px; max-height: 150px;" class="img-thumbnail">
                                                        @endif
                                                    </div>
                                                @endif
                                 <div>
                                            {{-- <div class="input-group-prepend">
                                                <button class="btn btn-outline-dark" type="button">Button</button>
                                            </div> --}}
                                                <div class="custom-file my-1">
                                                    <input type="file" class="custom-file-input" wire:model="photo" id="photo">
                                                    <label class="custom-file-label" for="photo">
                                                        @if(is_object($photo))
                                                            {{ $photo->getClientOriginalName() }}
                                                        @elseif($photo)
                                                            {{ basename($photo) }}
                                                        @else
                                                            Choose file
                                                        @endif
                                                    </label>
                                                    <div wire:loading wire:target="photo" class="text-info small mt-1">
                                                        <i class="fa fa-spinner fa-spin"></i> Uploading photo...
                                                    </div>
                                                </div>

                                        </div>
                               {{-- <div class="custom-file">
                                                <input type="file" class="custom-file-input" wire:model="photo">
                                                <label class="custom-file-label">Choose file</label>
                                </div>
                                <div class="form-group">
                                            <input type="file" class="form-control-file">
                                        </div> --}}
                                {{-- @error('photo_file')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror --}}
                                @error('photo')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>

                            <div class="form-group">
                                <label>NRP</label>
                                <input type="text" class="form-control" wire:model="nrp" placeholder="Type NRP">
                                @error('nrp')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                             <div class="form-group">
                                <label>NAME</label>
                                <input type="text" class="form-control" wire:model="name" placeholder="Type Name">
                                @error('name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            <div class="form-group">
                                <label>NIK</label>
                                <input type="text" class="form-control" wire:model="nik" placeholder="Type NIK">
                                @error('nik')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                           
                            
                           
                           
                          </div>


                          <div class="col-md-3">
                                    {{-- start kanan --}}
                                     <div class="form-group">
                                <label>EMAIL</label>
                                <input type="text" class="form-control" wire:model="email" placeholder="Type eMail">
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            <div class="form-group">
                                <label>PHONE</label>
                                <input type="text" class="form-control" wire:model="phone" placeholder="Type Phone">
                                @error('phone')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            <div class="form-group">
                                <label>ADDRESS</label>
                                <input type="text" class="form-control" wire:model="address" placeholder="Type Address">
                                @error('address')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            <div class="form-group">
                                <label>PLACE OF BIRTH</label>
                                <input type="text" class="form-control" wire:model="place_of_birth" placeholder="Type Place of Birth">
                                @error('place_of_birth')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            <div class="form-group">
                                <label>DATE OF BIRTH</label>
                                 <input type="date" class="form-control" wire:model="date_of_birth">
                                 @error('date_of_birth')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>

                             
                                    {{-- akhir kanan --}}
                              </div>


                              <div class="col-md-3">
                                    {{-- start kanan --}}
                                     

                                    <div class="form-group">
                                <label>RELIGION</label>
                                <select class="form-control" wire:model="religion_id">
                                    <option value="">Select Religion</option>
                                    @foreach ($religions as $religion)
                                        <option value="{{ $religion->id }}">{{ $religion->name }}</option>
                                    @endforeach
                                </select>
                                @error('religion_id')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>

                             <div class="form-group">
                                <label>GENDER</label>
                                <select class="form-control" wire:model="gender_id">
                                    <option value="">Select Gender</option>
                                    @foreach ($genders as $gender)
                                        <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                                    @endforeach
                                </select>
                                @error('gender_id')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            
                            <div class="form-group">
                                <label>MARITAL STATUS</label>
                                <select class="form-control" wire:model="marital_status">
                                    <option value="">Select Marital Status</option>
                                    @foreach ($maritalStatuses as $maritalStatus)
                                        <option value="{{ $maritalStatus->id }}">{{ $maritalStatus->status }}</option>
                                    @endforeach
                                </select>
                                @error('marital_status')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            <div class="form-group">
                                <label>CHILDREN</label>
                                <input type="text" class="form-control" wire:model="children" placeholder="Type children">
                                @error('children')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                                    {{-- akhir kanan --}}
                              </div>


                             <div class="col-md-3">
                                {{-- start kanan --}}

                                <div class="form-group">
                                <label>BRANCH</label>
                                <select class="form-control" wire:model="branch_id">
                                    <option value="">Select Branch</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>

                            <div class="form-group">
                                <label>KORPS</label>
                               <input type="text" class="form-control" wire:model="korps" placeholder="Type Korps">
                                @error('korps')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>


                                              

                            
                           
                            
                            {{-- <div class="form-group">
                                <label>Photo</label>
                                <input type="text" class="form-control" wire:model="photo" placeholder="Type Photo URL">
                                @error('photo')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div> --}}
                            <div class="form-group">
                                <label>RANK</label>
                                 <select class="form-control" wire:model="rank">
                                        <option value="">Select Rank</option>
                                        @foreach ($ranks as $rank)
                                            <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                                        @endforeach
                                    </select>
                                @error('rank')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            <div class="form-group">
                                <label>POSITION</label>
                                <select class="form-control" wire:model="position">
                                        <option value="">Select Position</option>
                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}">{{ $position->name }}</option>
                                        @endforeach
                                    </select>
                                @error('position')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                           
                            <div class="form-group">
                                        <label>DATE OF JOINING</label>
                                        <input type="date" class="form-control" wire:model="date_of_joining">
                                        @error('date_of_joining')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror 
                                    </div>

                                     <div class="form-group">
                                        <label>ACTUAL DEPARTMENT</label>
                                        <select class="form-control" wire:model="actual_department">
                                            <option value="">Select Actual Department</option>
                                            @foreach ($actualDepartments as $actualDepartment)
                                                <option value="{{ $actualDepartment->id }}">{{ $actualDepartment->alias3 
                                                                ? $actualDepartment->name . '-' . $actualDepartment->alias3 
                                                                : $actualDepartment->name }}

                                            </option>
                                            @endforeach
                                        </select>
                                        @error('actual_department')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror 
                                    </div>

                                {{-- end kanan --}}
                             </div>


                              

                              

                             </div>
                            <div class="modal-footer form-inline justify-content-between">

                                 @if (session()->has('message_modal'))
                      <div class="alert alert-{{ session('alert-type', 'success') }} alert-dismissible fade show" role="alert">
                          {{ session('message_modal') }}
                       </div>
                  @endif

                               @if ($isEdit)
                               <button type="submit" class="btn btn-danger" >Edit</button>
                               @else
                               <button type="submit" class="btn btn-secondary" >Save</button>
                               @endif
                                  </div>
                          </form>
                    </div>
                </div>
            </div>
        </div>
{{-- modal add end --}}


{{-- modal delete --}}
      <div wire:ignore.self class="modal fade" id="modal-delete">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Delete Confirmation</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Are you sure you want to delete this personel?</p>
            </div>
            <div class="modal-footer ">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button wire:click="delete()" type="button" class="btn btn-danger" data-dismiss="modal">Delete</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->

      {{-- modal delete end --}}




@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Modal Form
        $('#modal-form').on('hidden.bs.modal', function () {
            console.log('Modal Form closed manually');
            Livewire.dispatch('modalClosed');
        });
         //  Saat disuruh close-modal oleh Livewire
        Livewire.on('close-modal', () => {
            $('#modal-form').modal('hide');
        });
        // Modal Delete
        $('#modal-delete').on('hidden.bs.modal', function () {
            console.log('Modal Delete closed manually');
            Livewire.dispatch('modalClosed');
        });
    });
</script>
@endpush

</div>
