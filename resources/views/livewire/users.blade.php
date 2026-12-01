<div>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Users</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">

        {{-- Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ─── Filter Card ─── --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h4 class="card-title mb-3">Search Form</h4>
                <div class="form-row">
                    <div class="form-group col-md-8">
                        <label>Cari</label>
                        <input type="text" class="form-control"
                            placeholder="Cari nama, email, username..."
                            wire:model.live.debounce.500ms="search">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Status</label>
                        <select class="form-control"
                            wire:model="filterStatus"
                            wire:change="filterStatusChanged()">
                            <option value="all">Semua</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Data Table Card ─── --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <strong>
                    <i class="fa fa-users me-1 text-primary"></i>Users
                    <span class="text-muted ms-2 small">{{ $totalUsers }} user</span>
                    @if($pendingUsers > 0)
                        <span class="badge bg-danger ms-2">{{ $pendingUsers }} menunggu approval</span>
                    @endif
                </strong>
                <button type="button" class="btn btn-primary btn-sm" wire:click="openCreate()">
                    <i class="fa fa-plus me-1"></i> Tambah User
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="table-light">
                                <th class="fw-semibold" style="width:40px">#</th>
                                <th class="fw-semibold">Nama</th>
                                <th class="fw-semibold">Email</th>
                                <th class="fw-semibold">Username</th>
                                <th class="fw-semibold">Role</th>
                                <th class="fw-semibold">Email</th>
                                <th class="fw-semibold">Status</th>
                                <th class="fw-semibold">Login Terakhir</th>
                                <th class="fw-semibold text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td class="text-muted">{{ (($page - 1) * $perPage + 1) + $loop->index }}</td>
                                    <td>
                                        <strong>{{ $user['name'] }}</strong>
                                        @if($user['role'] === 'admin')
                                            <span class="badge bg-warning text-dark ms-1" style="font-size:0.65rem">
                                                <i class="fa fa-shield me-1"></i>Admin
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $user['email'] }}</td>
                                    <td><code class="small">{{ $user['username'] ?? '-' }}</code></td>
                                    <td>
                                        <span class="badge {{ $user['role'] === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                            {{ ucfirst($user['role']) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($user['email_verified_at'])
                                            <span class="badge bg-success">✓ Terverifikasi</span>
                                            <small class="text-muted d-block">{{ $user['email_verified_at'] }}</small>
                                        @else
                                            <span class="badge bg-danger">✗ Belum</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user['is_active'])
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Nonaktif</span>
                                            <button type="button"
                                                class="btn btn-sm btn-success ms-1"
                                                wire:click="approve({{ $user['id'] }})"
                                                title="Aktifkan user">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        @endif
                                    </td>
                                    <td><small class="text-muted">{{ $user['last_login_at'] ?? 'Belum login' }}</small></td>
                                    <td class="text-end">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            style="width:34px;height:34px;padding:0;display:inline-flex;align-items:center;justify-content:center"
                                            wire:click="openEdit({{ $user['id'] }})" title="Edit">
                                            <i class="fa fa-pencil" style="font-size:13px"></i>
                                        </button>
                                        @if(auth()->id() != $user['id'])
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger ms-1"
                                                style="width:34px;height:34px;padding:0;display:inline-flex;align-items:center;justify-content:center"
                                                wire:click="showDelete({{ $user['id'] }})" title="Hapus">
                                                <i class="fa fa-trash" style="font-size:13px"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">
                                        <i class="fa fa-users fa-2x mb-2 d-block text-secondary"></i>
                                        Belum ada user.<br>
                                        Klik <strong>Tambah User</strong> untuk membuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($totalPages > 1)
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">Hal {{ $page }} dari {{ $totalPages }}</small>
                        <div class="btn-group btn-group-sm">
                            <button wire:click="paginate({{ max(1, $page - 1) }})"
                                class="btn btn-outline-primary" @disabled($page <= 1)>
                                <i class="fa fa-chevron-left"></i>
                            </button>
                            @for($i = 1; $i <= $totalPages; $i++)
                                <button wire:click="paginate({{ $i }})"
                                    class="btn {{ $i === $page ? 'btn-primary' : 'btn-outline-primary' }}">
                                    {{ $i }}
                                </button>
                            @endfor
                            <button wire:click="paginate({{ min($totalPages, $page + 1) }})"
                                class="btn btn-outline-primary" @disabled($page >= $totalPages)>
                                <i class="fa fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Create/Edit Modal --}}
    @if($showModal)
        <div class="modal show" style="display:block;position:fixed;z-index:10500;background-color:rgba(0,0,0,.5);padding:0!important;">
            <div class="modal-dialog modal-lg modal-dialog-centered" style="position:relative">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fa fa-user me-2 text-primary"></i>
                            {{ $editingId ? 'Edit User' : 'Tambah User Baru' }}
                        </h5>
                        <button type="button" wire:click="$set('showModal', false)" class="close">&times;</button>
                    </div>
                    <div class="modal-body">
                        @if($errors->any())
                            <div class="alert alert-danger py-2 small">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" wire:model="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Nama lengkap user">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                                    <input type="email" wire:model="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="email@contoh.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-semibold small">
                                        Password
                                        @if(!$editingId)<span class="text-danger">*</span>@else
                                            <span class="text-muted small">(kosongkan jika tidak diubah)</span>
                                        @endif
                                    </label>
                                    <input type="password" wire:model="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="{{ $editingId ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-semibold small">Konfirmasi Password</label>
                                    <input type="password" wire:model="password_confirmation" class="form-control"
                                        placeholder="Ulangi password">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label fw-semibold small">Role <span class="text-danger">*</span></label>
                                    <div class="mt-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="role" id="roleUser"
                                                wire:model="role" value="user">
                                            <label class="form-check-label" for="roleUser">User</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="role" id="roleAdmin"
                                                wire:model="role" value="admin">
                                            <label class="form-check-label" for="roleAdmin">Admin</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label fw-semibold small">Status</label>
                                    <div class="form-check form-switch mt-2">
                                        <input wire:model="is_active" type="checkbox"
                                            class="form-check-input" role="switch" id="activeToggle">
                                        <label class="form-check-label" for="activeToggle">
                                            {{ $is_active ? 'Aktif' : 'Nonaktif' }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="$set('showModal', false)" class="btn btn-light">
                            <i class="fa fa-times me-1"></i> Batal
                        </button>
                        <button wire:click="save()" wire:loading.attr="disabled" wire:target="save" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            <span wire:loading wire:target="save">
                                <i class="fa fa-spinner fa-spin me-1"></i>
                            </span>
                            {{ $editingId ? 'Simpan Perubahan' : 'Buat User' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if($showDeleteModal)
        <div class="modal show" style="display:block;position:fixed;z-index:10500;background-color:rgba(0,0,0,.5);padding:0!important;">
            <div class="modal-dialog modal-sm modal-dialog-centered" style="position:relative">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-danger"><i class="fa fa-trash me-1"></i> Konfirmasi</h5>
                        <button type="button" wire:click="$set('showDeleteModal', false)" class="close">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">Yakin hapus user ini? Tindakan tidak dapat dibatalkan.</p>
                    </div>
                    <div class="modal-footer">
                        <button wire:click="$set('showDeleteModal', false)" class="btn btn-light">Batal</button>
                        <button wire:click="confirmDelete({{ $editingId }})" class="btn btn-danger">
                            <i class="fa fa-trash me-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
