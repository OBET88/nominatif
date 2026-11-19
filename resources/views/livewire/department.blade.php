<div>

            <!-- row -->
            <div class="row page-titles mx-0">
                <div class="col p-md-0">

                </div>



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
                                            <div class="form-group col-md-6">
                                                <label>Code Department</label>
                                                <input type="text" class="form-control" placeholder="Department Code" wire:model.live.debounce.500ms="keywordDepartmentCode">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Department</label>
                                                <input type="text" class="form-control" placeholder="Department" wire:model.live.debounce.500ms="keywordDepartment">
                                            </div>
                                             <div class="form-group col-md-6">
                                                <label>Description</label>
                                                <input type="text" class="form-control" placeholder="Description" wire:model.live.debounce.500ms="keywordDescription">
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
                                 <button type="button" class="btn mb-1 btn-rounded btn-secondary" data-toggle="modal" data-target="#modal-form"><span class="btn-icon-left"><i class="fa fa-plus color-secondary"></i> </span>Add</button>
                            </div>
                                <div class="table-responsive">
                                    <table class="table header-border">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Code</th>
                                                <th>Department</th>
                                                <th>Alias 1</th>
                                                <th>Alias 2</th>
                                                <th>Alias 3</th>
                                                <th>Created</th>                                               
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ( $departments as $key => $department)
                                            <tr>
                                                <td>{{ $key + $departments->firstitem() }}</td>
                                                
                                                <td>{{ $department->code }}</td>
                                                <td>{{ $department->name }}</td>
                                                <td>{{ $department->alias1 }}</td>
                                                <td>{{ $department->alias2 }}</td>
                                                <td>{{ $department->alias3 }}</td>
                                               
                                                <td>{{ $department->created_at }}</td>
                                                <td>
                                                   

                                                     <button type="button" class="btn mb-1 btn-rounded btn-outline-warning" wire:click="getOne({{ $department->id }})" data-toggle="modal" data-target="#modal-form">Edit</button>

                                                     <button type="button" class="btn mb-1 btn-rounded btn-danger" wire:click="confirmDelete({{ $department->id }})"  data-toggle="modal" data-target="#modal-delete">Delete</button>
                                                </td>
                                            </tr>
                                            @empty
    <tr>
        <td colspan="5" class="text-center">No data found.</td>
    </tr>
@endforelse
                                           

                                            
                                               
                                     {{-- @endforeach --}}
                                           
                                        </tbody>
                                    </table>
                                    {{ $departments->links() }}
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
                                <h4 class="card-title">Upload/Download</h4>
                                <div class="basic-form">
                     <a href="/assets/format_file/template_department.xlsx" class="btn btn-link p-0 mb-2" download>Download Format Excel</a>
                    <form wire:submit.prevent="importExcel" class="mb-3" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Import Departments (Excel)</label>
                            <input type="file" wire:model="importFile" class="form-control-file" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm" wire:loading.attr="disabled" wire:target="importExcel">
    <span wire:loading.remove wire:target="importExcel">Import Excel</span>
    <span wire:loading wire:target="importExcel" class="d-none align-items-center justify-content-center gap-2" style="display: none;">
        <i class="fa fa-spinner fa-spin fa-lg"></i>
    </span>
</button>
                        <div wire:loading wire:target="importFile" class="text-info small mt-1">
                            <i class="fa fa-spinner fa-spin"></i> Uploading file...
                        </div>
                    </form>
                    @if(session('success'))
                        <div class="alert alert-success mt-2">{{ session('success') }}</div>
                    @endif
                    @if(session('import_error'))
                        <div class="alert alert-danger mt-2">{{ session('import_error') }}</div>
                    @endif
                                </div>
                            </div>
                        </div>
            </div>
            {{-- end upload download --}}
    </div>

{{-- modal add --}}
        <div wire:ignore.self class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Add Department</h5>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="save()">
                            <div class="form-group">
                                <label for="nama_jurusan">Code Department</label>
                                <input type="text" class="form-control" wire:model="departmentcode" placeholder="Type Department Code">
                                @error('departmentcode')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                             <div class="form-group">
                                <label for="nama_jurusan">Department</label>
                                <input type="text" class="form-control" wire:model="department" placeholder="Type Department">
                                @error('department')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            
                             <div class="form-group">
                                <label for="nama_jurusan">Alias 1</label>
                                <input type="text" class="form-control" id="description" wire:model="alias1" placeholder="Type Description">
                                @error('alias1')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                             <div class="form-group">
                                <label for="nama_jurusan">Alias 2</label>
                                <input type="text" class="form-control" id="description" wire:model="alias2" placeholder="Type Description">
                                @error('alias2')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                             <div class="form-group">
                                <label for="nama_jurusan">Alias 3</label>
                                <input type="text" class="form-control" id="description" wire:model="alias3" placeholder="Type Description">
                                @error('alias3')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                            <div class="modal-footer form-inline justify-content-between">

                                 @if (session()->has('message_modal'))
                      <div class="alert alert-{{ session('alert-type', 'success') }} alert-dismissible fade show" role="alert">
                          {{ session('message_modal') }}
                       </div>
                  @endif
                  

                               @if ($isEdit)
                               <button type="submit" class="btn btn-danger" wire:loading.attr="disabled" wire:target="save">
                                   <span wire:loading.remove wire:target="save">Edit</span>
                                   <span wire:loading wire:target="save" class="d-none align-items-center justify-content-center" style="display: none;">
                                       <i class="fa fa-spinner fa-spin fa-lg"></i>
                                   </span>
                               </button>
                               @else
                               <button type="submit" class="btn btn-secondary" wire:loading.attr="disabled" wire:target="save">
                                   <span wire:loading.remove wire:target="save">Save</span>
                                   <span wire:loading wire:target="save" class="d-none align-items-center justify-content-center" style="display: none;">
                                       <i class="fa fa-spinner fa-spin fa-lg"></i>
                                   </span>
                               </button>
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
              <p>Are you sure you want to delete this Department?</p>
            </div>
            <div class="modal-footer ">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button wire:click="delete()" type="button" class="btn btn-danger" data-dismiss="modal" wire:loading.attr="disabled" wire:target="delete">
    <span wire:loading.remove wire:target="delete">Delete</span>
    <span wire:loading wire:target="delete" class="d-none align-items-center justify-content-center" style="display: none;">
        <i class="fa fa-spinner fa-spin fa-lg"></i>
    </span>
</button>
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
