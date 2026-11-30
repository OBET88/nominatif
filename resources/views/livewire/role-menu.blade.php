<div>
<style>
    .rm-role-btn {
        border: 2px solid #e9ecef;
        border-radius: .5rem;
        padding: .75rem 1rem;
        background: #fff;
        text-align: left;
        transition: all .15s ease;
        cursor: pointer;
        width: 100%;
    }
    .rm-role-btn:hover {
        border-color: #c3b8ff;
        background: #f8f7ff;
    }
    .rm-role-btn.active {
        border-color: #6c5ce7;
        background: #f0edff;
    }
    .rm-perm-item {
        display: flex;
        align-items: flex-start;
        gap: .6rem;
        padding: .6rem .75rem;
        border: 1px solid #e9ecef;
        border-radius: .4rem;
        background: #fff;
        cursor: pointer;
        transition: border-color .15s, background .15s;
        height: 100%;
    }
    .rm-perm-item:hover {
        border-color: #6c5ce7;
        background: #f8f7ff;
    }
    .rm-perm-item input[type="checkbox"] {
        width: 1.05rem;
        height: 1.05rem;
        margin-top: .15rem;
        flex-shrink: 0;
        accent-color: #6c5ce7;
        cursor: pointer;
    }
</style>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Role Menu</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row" style="row-gap: 1rem;">
            {{-- KIRI: Daftar Role --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <span style="font-weight: 600; font-size: .95rem; color: #212529;">
                            <i class="fa fa-shield me-2 text-primary"></i> Daftar Role
                        </span>
                        <span class="badge bg-light text-primary border">{{ count($roles) }} role</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column gap-2 mb-3">
                            @forelse($roles as $role)
                                <button type="button"
                                    wire:key="rm-role-{{ $role->id }}"
                                    wire:click="selectRole({{ $role->id }})"
                                    class="rm-role-btn {{ (int) $selectedRoleId === (int) $role->id ? 'active' : '' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong style="font-size: .95rem; color: #212529;">{{ $role->name }}</strong>
                                        <span class="badge bg-light text-dark border" style="font-size: .72rem;">
                                            {{ $role->users_count }} user
                                        </span>
                                    </div>
                                    <div class="mt-1 d-flex justify-content-between align-items-center">
                                        <small class="text-muted">{{ $role->permissions_count }} izin menu aktif</small>
                                        @if((int) $selectedRoleId === (int) $role->id)
                                            <span class="badge bg-primary" style="font-size: .68rem;">Dipilih</span>
                                        @endif
                                    </div>
                                </button>
                            @empty
                                <p class="text-muted mb-0" style="font-size: .85rem;">Belum ada role.</p>
                            @endforelse
                        </div>

                        {{-- Tambah Role Baru --}}
                        <div class="pt-3" style="border-top: 1px solid #f0f0f0;">
                            <label class="form-label mb-1" style="font-size: .8rem; font-weight: 600; color: #495057;">
                                Tambah Role Baru
                            </label>
                            <div class="d-flex gap-2">
                                <input type="text"
                                    class="form-control form-control-sm"
                                    placeholder="Nama role baru..."
                                    wire:model="newRoleName">
                                <button type="button"
                                    class="btn btn-primary btn-sm"
                                    style="white-space: nowrap;"
                                    wire:click="createRole"
                                    wire:loading.attr="disabled">
                                    <i class="fa fa-plus"></i> Tambah
                                </button>
                            </div>
                            @error('newRoleName')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- KANAN: Pengaturan Izin Menu Role --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span style="font-weight: 600; font-size: .95rem; color: #212529;">
                            <i class="fa fa-list-check me-2 text-primary"></i>
                            @if($selectedRole)
                                Atur Akses Menu untuk Role: <span class="text-primary">{{ $selectedRole->name }}</span>
                            @else
                                Atur Akses Menu Role
                            @endif
                        </span>
                        @if($selectedRole)
                            <span class="badge bg-light text-dark border" style="font-size: .78rem;">
                                {{ count($selectedPermissions) }} / {{ $totalPerms }} izin dipilih
                            </span>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        @if($selectedRole)
                            <div wire:key="rm-panel-{{ $selectedRole->id }}">

                                {{-- Info Role & Ubah Nama --}}
                                <div class="p-3 rounded mb-4" style="background: #f8f9fa; border: 1px solid #e9ecef;">
                                    <div class="row align-items-center g-2">
                                        <div class="col-md-6">
                                            <div style="font-size: .85rem; color: #6c757d;">Role terpilih</div>
                                            <strong style="font-size: 1.05rem; color: #212529;">{{ $selectedRole->name }}</strong>
                                            <span class="text-muted ms-2" style="font-size: .82rem;">({{ $selectedRole->users_count }} user)</span>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex gap-2">
                                                <input type="text"
                                                    class="form-control form-control-sm"
                                                    placeholder="Ubah nama role..."
                                                    wire:model="roleNameInput">
                                                <button type="button"
                                                    class="btn btn-outline-secondary btn-sm"
                                                    style="white-space: nowrap;"
                                                    wire:click="renameRole"
                                                    wire:loading.attr="disabled">
                                                    Ubah Nama
                                                </button>
                                            </div>
                                            @error('roleNameInput')
                                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Tombol Aksi Cepat --}}
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <div class="d-flex gap-2">
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm"
                                            wire:click="selectAllPermissions"
                                            wire:loading.attr="disabled">
                                            <i class="fa fa-check-square-o me-1"></i> Pilih Semua
                                        </button>
                                        <button type="button"
                                            class="btn btn-outline-secondary btn-sm"
                                            wire:click="clearAllPermissions"
                                            wire:loading.attr="disabled">
                                            <i class="fa fa-square-o me-1"></i> Kosongkan
                                        </button>
                                    </div>
                                    <button type="button"
                                        class="btn btn-primary btn-sm px-3"
                                        wire:click="savePermissions"
                                        wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="savePermissions">
                                            <i class="fa fa-save me-1"></i> Simpan Izin Menu
                                        </span>
                                        <span wire:loading wire:target="savePermissions">Menyimpan...</span>
                                    </button>
                                </div>

                                {{-- Daftar Checklist Menu per Grup --}}
                                @foreach($groupedMenus as $groupName => $items)
                                    @php
                                        $groupIds = array_column($items, 'id');
                                        $groupIdsJson = json_encode($groupIds);
                                    @endphp
                                    <div class="mb-4" wire:key="rm-group-{{ $selectedRole->id }}-{{ Str::slug($groupName) }}">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-1" style="border-bottom: 1px solid #e9ecef;">
                                            <strong style="font-size: .88rem; color: #495057;">{{ $groupName }}</strong>
                                            <button type="button"
                                                class="btn btn-link btn-sm p-0 text-decoration-none"
                                                style="font-size: .78rem;"
                                                wire:click="toggleGroup({{ $groupIdsJson }})">
                                                Pilih / Batal Grup
                                            </button>
                                        </div>
                                        <div class="row g-2">
                                            @foreach($items as $item)
                                                <div class="col-12 col-md-6">
                                                    <label class="rm-perm-item mb-0"
                                                        for="rm-cb-{{ $selectedRole->id }}-{{ $item['id'] }}"
                                                        wire:key="rm-label-{{ $selectedRole->id }}-{{ $item['id'] }}">
                                                        <input type="checkbox"
                                                            id="rm-cb-{{ $selectedRole->id }}-{{ $item['id'] }}"
                                                            value="{{ (string) $item['id'] }}"
                                                            wire:model.live="selectedPermissions"
                                                            wire:key="rm-cb-{{ $selectedRole->id }}-{{ $item['id'] }}">
                                                        <div style="min-width: 0;">
                                                            <div style="font-size: .86rem; font-weight: 600; color: #212529; line-height: 1.2;">
                                                                {{ $item['label'] }}
                                                            </div>
                                                            <small class="text-muted d-block" style="font-size: .72rem;">
                                                                {{ $item['name'] }}
                                                            </small>
                                                        </div>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Tombol Simpan Bawah --}}
                                <div class="pt-2 border-top d-flex justify-content-end">
                                    <button type="button"
                                        class="btn btn-primary px-4"
                                        wire:click="savePermissions"
                                        wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="savePermissions">
                                            <i class="fa fa-save me-1"></i> Simpan Izin Menu
                                        </span>
                                        <span wire:loading wire:target="savePermissions">Menyimpan...</span>
                                    </button>
                                </div>

                            </div>
                        @else
                            <div class="py-5 text-center text-muted">
                                <i class="fa fa-shield fa-2x mb-2" style="opacity: .35;"></i>
                                <p class="mb-0">Pilih role di sebelah kiri untuk mengatur akses menunya.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
