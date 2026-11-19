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
                                    <form wire:submit.prevent="searching">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Religion</label>
                                                <input type="text" class="form-control" placeholder="Religion" wire:model.defer="keywordReligion">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Description</label>
                                                <input type="text" class="form-control" placeholder="Description" wire:model.defer="keywordDescription">
                                            </div>
                                        </div>

                                        <button class="btn btn-primary" type="submit">Search</button>
                                        <button class="btn btn-secondary" type="button" wire:click="resetSearch">Reset</button>
                                    </form>
                                </div>
                            </div>
                        </div>
            </div>
            {{-- end search --}}
    </div>

        <div class="container-fluid">
            {{-- form Search --}}
            <div class="col-lg-12">
            <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Search Form</h4>
                                <div class="basic-form">
                                    <form>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Religion</label>
                                                <input type="text" class="form-control" placeholder="Religion" wire:model.live.debounce.500ms="keywordReligion">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Description</label>
                                                <input type="text" class="form-control" placeholder="Description" wire:model.iive.debounce.500ms="keywordDescription">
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
                                                <th>Religion</th>
                                                <th style="width:40%">Description</th>
                                                <th>Created</th>
                                               
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ( $religions as $key => $religion )
                                            <tr>
                                                <td>{{ $key + $religions->firstitem() }}</td>
                                                
                                                <td>{{ $religion->name }}</td>
                                                <td>{{ $religion->description }}</td>
                                               
                                                <td>{{ $religion->created_at }}</td>
                                                <td>
                                                    {{-- <span class="label gradient-1 rounded">Paid</span> --}}
                                                   
                                                     {{-- <a wire:click="confirmDelete({{ $religion->id }})" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-default">Delete</a> --}}

                                                     <button type="button" class="btn mb-1 btn-rounded btn-outline-warning" wire:click="getOne({{ $religion->id }})" data-toggle="modal" data-target="#modal-form">Edit</button>

                                                     <button type="button" class="btn mb-1 btn-rounded btn-danger" wire:click="confirmDelete({{ $religion->id }})"  data-toggle="modal" data-target="#modal-delete">Delete</button>
                                                </td>
                                            </tr>

                                            
                                               
                                     @endforeach
                                           
                                        </tbody>
                                    </table>
                                    {{ $religions->links() }}
                                </div>
                            </div>
                        </div>
                    </div>

    </div>
            <!-- #/ container -->

{{-- modal add --}}
        <div wire:ignore.self class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Tambah Jurusan</h5>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">x</button>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="save()">
                            <div class="form-group">
                                <label for="nama_jurusan">Religion</label>
                                <input type="text" class="form-control" id="religionsName" wire:model="religionsName" placeholder="Type Religions">
                                @error('religionsName')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror 
                            </div>
                             <div class="form-group">
                                <label for="nama_jurusan">Description</label>
                                <input type="text" class="form-control" id="description" wire:model="description" placeholder="Type Description">
                                @error('description')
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
              <p>Are you sure you want to delete this religion?</p>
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

{{-- 
      <div wire:ignore.self class="modal fade" id="modal-delete" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalLabel">Delete Confirmation</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <p>Are you sure you want to delete this religion?</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button wire:click="delete()" type="button" class="btn btn-danger">Delete</button>
            </div>
          </div>
        </div>
      </div> --}}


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
