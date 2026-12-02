<div>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Jabatan</li>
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
                <h4 class="card-title mb-3">Filter Jabatan</h4>
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label>Kode</label>
                        <input type="text" class="form-control"
                               placeholder="Cari kode..."
                               wire:model.live.debounce.500ms="keywordPositionCode">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Jabatan</label>
                        <input type="text" class="form-control"
                               placeholder="Cari jabatan..."
                               wire:model.live.debounce.500ms="keywordPosition">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Deskripsi</label>
                        <input type="text" class="form-control"
                               placeholder="Cari deskripsi..."
                               wire:model.live.debounce.500ms="keywordDescription">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Departemen</label>
                        <input type="text" class="form-control"
                               placeholder="Cari departemen..."
                               wire:model.live.debounce.500ms="keywordDepartmentId">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Level</label>
                        <select class="form-control" wire:model.live.debounce.500ms="keywordLevel">
                            <option value="">Semua</option>
                            @foreach ($levels as $level)
                                <option value="{{ $level->id }}">{{ $level->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Status</label>
                        <select class="form-control" wire:model.live.debounce.500ms="keywordStatus">
                            <option value="">Semua</option>
                            <option value="-">-</option>
                            <option value="P">Promosi</option>
                            <option value="M">Mantap</option>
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
                            Jabatan
                            <span class="text-muted small">{{ $positions->total() }} jabatan</span>
                        </h4>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary"
                                data-toggle="modal" data-target="#modal-form">
                            <i class="fa fa-plus"></i> Tambah Jabatan
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="table-light">
                                <th class="fw-semibold">#</th>
                                <th class="fw-semibold">Kode</th>
                                <th class="fw-semibold">Jabatan</th>
                                <th class="fw-semibold">Deskripsi</th>
                                <th class="fw-semibold">Departemen</th>
                                <th class="fw-semibold">Level</th>
                                <th class="fw-semibold">Status</th>
                                <th class="fw-semibold text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($positions as $key => $pos)
                                <tr wire:key="position-{{ $pos->id }}">
                                    <td class="text-muted">{{ $key + $positions->firstItem() }}</td>
                                    <td><code class="small">{{ $pos->code }}</code></td>
                                    <td><strong>{{ $pos->name }}</strong></td>
                                    <td class="text-muted small">{{ $pos->description ?? '-' }}</td>
                                    <td>{{ $pos->department->name ?? '-' }}</td>
                                    <td>{{ $pos->level->name ?? '-' }}</td>
                                    <td>
                                        @if($pos->status === 'P')
                                            <span class="badge badge-warning">Promosi</span>
                                        @elseif($pos->status === 'M')
                                            <span class="badge badge-success">Mantap</span>
                                        @else
                                            <span class="badge badge-secondary">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary"
                                                    wire:click="getOne({{ $pos->id }})"
                                                    data-toggle="modal" data-target="#modal-form"
                                                    title="Edit Jabatan">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    wire:click="confirmDelete({{ $pos->id }})"
                                                    title="Hapus Jabatan">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="fa fa-briefcase fa-2x mb-2 d-block text-secondary"></i>
                                        Belum ada data jabatan.<br>
                                        Klik <strong>Tambah Jabatan</strong> untuk membuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $positions->links() }}
                </div>
            </div>
        </div>

        {{-- ─── Import / Export Card ─── --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <strong><i class="fa fa-file-excel me-1 text-success"></i>Import / Export Jabatan</strong>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-2"><i class="fa fa-download me-1 text-info"></i>Import Excel</h6>
                        <a href="/assets/format_file/template_positions.xlsx"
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
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-{{ $isEdit ? 'edit' : 'plus' }} me-1 text-primary"></i>
                        {{ $isEdit ? 'Edit' : 'Tambah' }} Jabatan
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="save()">
                    <div class="modal-body">
                        <div class="form-group mb-2">
                            <label class="form-label small fw-semibold">Kode Jabatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" wire:model="positioncode" placeholder="Kode jabatan">
                            @error('positioncode') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label small fw-semibold">Nama Jabatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" wire:model="position" placeholder="Nama jabatan">
                            @error('position') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <input type="text" class="form-control" wire:model="description" placeholder="Deskripsi singkat">
                            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label small fw-semibold">Departemen <span class="text-danger">*</span></label>
                            <select class="form-control" wire:model="department_id">
                                <option value="">Pilih Departemen</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}{{ $department->alias1 ? ' - ' . $department->alias1 : '' }}{{ $department->alias2 ? ' - ' . $department->alias2 : '' }}{{ $department->alias3 ? ' - ' . $department->alias3 : '' }}</option>
                                @endforeach
                            </select>
                            @error('department_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mb-2">
                            <label class="form-label small fw-semibold">Level</label>
                            <select class="form-control" wire:model="level_id">
                                <option value="">Pilih Level</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}">{{ $level->name }}</option>
                                @endforeach
                            </select>
                            @error('level_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label small fw-semibold">Status</label>
                            <select class="form-control" wire:model="status">
                                <option value="">Pilih Status</option>
                                <option value="-">-</option>
                                <option value="P">Promosi</option>
                                <option value="M">Mantap</option>
                            </select>
                            @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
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
                    <h5 class="mb-2">Hapus Jabatan?</h5>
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
