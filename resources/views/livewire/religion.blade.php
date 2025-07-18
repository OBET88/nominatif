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
                                 <h4 class="card-title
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
                                                <th>Description</th>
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
                                                    <button type="button" class="label mb-1 btn-warning" wire:click="getOne({{ $religion->id }})" data-toggle="modal" data-target="#modal-form">Edit</button>
                                                </td>
                                            </tr>

                                            
                                                <a wire:click="confirmDelete({{ $religion->id }})" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-default">Delete</a>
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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

@push('scripts')
<script>
    Livewire.on('close-modal', () => {
        $('#modal-form').modal('hide');
    });
</script>
@endpush

</div>
