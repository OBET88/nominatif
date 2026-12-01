<div>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Master Rank Menu</li>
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
                <h4 class="card-title mb-3">Filter Master Rank</h4>
                <div class="form-row">
                    <div class="col-md-3">
                        <label>Search</label>
                        <input type="text" class="form-control"
                               placeholder="Cari kode atau nama..."
                               wire:model.live.debounce.500ms="search">
                    </div>
                    <div class="col-md-3">
                        <label>Kategori</label>
                        <select class="form-control"
                                wire:model.live="filterCategoryId">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>
                            <input type="checkbox" class="form-check-input"
                                   wire:model.live="activeOnly">
                            Aktif Hanya
                        </label>
                    </div>
                    @if(auth()->user()?->hasPermission('export-master-rank'))
                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary"
                                wire:click="exportExcel">
                            <i class="fa fa-file-excel me-1"></i> Export Excel
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ─── Data Table Card ─── --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="form-row mb-3">
                    <div class="col">
                        <h4 class="card-title mb-0">
                            Master Rank {{ $ranks->total() }}
                            <span class="text-muted small"> - Pagination: {{ $ranks->currentPage() }} of {{ $ranks->lastPage() }}</span>
                        </h4>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary"
                                data-toggle="modal" data-target="#modal-form">
                            <i class="fa fa-plus"></i> Tambah Pangkat
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="table-light">
                                <th class="fw-semibold">#</th>
                                <th class="fw-semibold">Kode</th>
                                <th class="fw-semibold">Nama Pangkat</th>
                                <th class="fw-semibold">Kategori</th>
                                <th class="fw-semibold">Status</th>
                                <th class="fw-semibold text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ranks as $key => $rank)
                                <tr wire:key="rank-{{ $rank->id }}">
                                    <td class="text-muted">{{ $key + $ranks->firstItem() }}</td>
                                    <td><code class="small">{{ $rank->code }}</code></td>
                                    <td><strong>{{ $rank->name }}</strong></td>
                                    <td>
                                        @if ($rank->category)
                                            {{ $rank->category->name }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($rank->active === 'Y')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary"
                                                    wire:click="getOne({{ $rank->id }})"
                                                    data-toggle="modal" data-target="#modal-form"
                                                    title="Edit Pangkat">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    wire:click="confirmDelete({{ $rank->id }})"
                                                    title="Hapus Pangkat">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="fa fa-briefcase fa-2x mb-2 d-block text-secondary"></i>
                                        Belum ada data pangkat.<br>
                                        Klik <strong>Tambah Pangkat</strong> untuk menambah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $ranks->links() }}
                </div>
            </div>
        </div>

        {{-- ─── Modal Add / Edit ─── --}}
        <div wire:ignore.self class="modal fade" id="modal-form" tabindex="-1" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fa fa-{{ $isEdit ? 'edit' : 'plus' }} me-1 text-primary"></i>
                            {{ $isEdit ? 'Edit' : 'Tambah' }} Pangkat
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form wire:submit.prevent="save()">
                        <div class="modal-body">
                            <div class="form-group mb-2">
                                <label class="form-label small fw-semibold">Kode Pangkat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" wire:model="code" placeholder="Kode pangkat">
                                @error('code') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label small fw-semibold">Nama Pangkat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" wire:model="name" placeholder="Nama pangkat">
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select class="form-control" wire:model="category_id">
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                                <select class="form-control" wire:model="active">
                                    <option value="Y">Aktif</option>
                                    <option value="N">Nonaktif</option>
                                </select>
                                @error('active') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <i class="fa fa-times"></i> Batal
                            </button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save">
                                    <i class="fa fa-{{ $isEdit ? 'check' : 'plus' }}"></i>
                                    {{ $isEdit ? 'Update' : 'Simpan' }}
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
                        <h5 class="mb-2">Hapus Pangkat?</h5>
                        <p class="text-muted small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fa fa-times"></i> Batal
                        </button>
                        <button type="button" class="btn btn-danger" wire:click="delete()">
                            <span wire:loading.remove wire:target="delete">
                                <i class="fa fa-trash"></i> Hapus
                            </span>
                            <span wire:loading wire:target="delete">
                                <i class="fa fa-spinner fa-spin"></i> Menghapus...
                            </span>
                        </button>
                    </div>
                </div>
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