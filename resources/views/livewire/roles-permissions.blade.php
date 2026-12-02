<div>
<style>
    .rp-check-item {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .55rem .75rem;
        border: 1px solid #dee2e6;
        border-radius: .375rem;
        background: #fff;
        cursor: pointer;
        transition: border-color .15s, background .15s;
        min-width: 0;
    }
    .rp-check-item:hover {
        border-color: #6c5ce7;
        background: #f8f7ff;
    }
    .rp-check-item input[type="checkbox"] {
        width: 1rem;
        height: 1rem;
        margin: 0;
        flex-shrink: 0;
        accent-color: #6c5ce7;
        cursor: pointer;
    }
    .rp-check-item label {
        font-size: .88rem;
        cursor: pointer;
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
    }
    .rp-role-card {
        border: 2px solid #e9ecef;
        border-radius: .5rem;
        padding: 1rem;
        cursor: pointer;
        transition: all .15s;
        min-width: 0;
        background: #fff;
        text-align: left;
        box-shadow: none;
    }
    .rp-role-card:active { box-shadow: none; }
    .rp-role-card:hover {
        border-color: #c3b8ff;
        background: #f8f7ff;
    }
    .rp-role-card.active {
        border-color: #6c5ce7;
        background: #f0edff;
    }
</style>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Roles &amp; Permissions</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        <div class="row" style="row-gap:1rem;">

            {{-- ─── LEFT: Roles List ─── --}}
            <div class="col-lg-4">

                {{-- Roles --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="font-weight:600;font-size:.9rem;color:#212529;">
                                <i class="fa fa-shield me-2 text-primary"></i> Roles
                            </span>
                            <span class="badge bg-light text-primary border" style="font-size:.72rem;font-weight:500;">
                                {{ count($allRoles) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body py-2">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @forelse($allRoles as $role)
                                <button type="button"
                                    wire:key="role-card-{{ $role->id }}"
                                    class="rp-role-card btn text-start {{ (int)$selectedRoleId === (int)$role->id ? 'active' : '' }}"
                                    style="width:calc(50% - .25rem);{{ (int)$selectedRoleId === (int)$role->id ? '' : 'background:#fff;' }}"
                                    wire:click.stop="selectRole({{ $role->id }})">
                                    <div class="d-flex justify-content-between align-items-center w-100">
                                        <strong style="font-size:.9rem;color:#212529;">{{ $role->name }}</strong>
                                        <span class="badge" style="font-size:.65rem;background:#e9ecef;color:#495057;">
                                            {{ $role->users_count }} user
                                        </span>
                                    </div>
                                    <div class="mt-1 w-100">
                                        <span style="font-size:.75rem;color:#6c757d;">
                                            {{ $role->permissions_count }} izin
                                        </span>
                                    </div>
                                </button>
                            @empty
                                <p class="text-muted py-3 mb-0 w-100" style="font-size:.85rem;">Belum ada role.</p>
                            @endforelse
                        </div>

                        <div class="pt-2" style="border-top:1px solid #f0f0f0;">
                            <div class="d-flex gap-2">
                                <input type="text"
                                    class="form-control"
                                    style="font-size:.85rem;flex:1;min-width:0;"
                                    placeholder="Nama role baru…"
                                    wire:model="newRoleName">
                                <button class="btn btn-primary"
                                    style="font-size:.8rem;padding:.4rem .7rem;white-space:nowrap;flex-shrink:0;"
                                    wire:click="createRole" wire:loading.attr="disabled">
                                    <span wire:loading.remove>+</span>
                                    <span wire:loading>…</span>
                                </button>
                            </div>
                            @error('newRoleName')
                                <small class="text-danger mt-1 d-block" style="font-size:.75rem;">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Permissions --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="font-weight:600;font-size:.9rem;color:#212529;">
                                <i class="fa fa-key me-2 text-success"></i> Permissions
                            </span>
                            <span class="badge bg-light text-success border" style="font-size:.72rem;font-weight:500;">
                                {{ count($allPermissions) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body py-2">
                        @forelse($allPermissions as $perm)
                            <div class="d-flex justify-content-between align-items-center py-2"
                                 style="border-bottom:1px solid #f0f0f0;">
                                <span style="font-size:.88rem;font-weight:500;color:#333;">{{ $perm->name }}</span>
                                <span class="text-muted" style="font-size:.75rem;">{{ $perm->roles_count }} role</span>
                            </div>
                        @empty
                            <p class="text-muted py-3 mb-0" style="font-size:.85rem;">Belum ada permission.</p>
                        @endforelse

                        <div class="mt-2 pt-2" style="border-top:1px solid #f0f0f0;">
                            <div class="d-flex gap-2">
                                <input type="text"
                                    class="form-control"
                                    style="font-size:.85rem;flex:1;min-width:0;"
                                    placeholder="Nama izin baru…"
                                    wire:model="newPermissionName">
                                <button class="btn btn-success"
                                    style="font-size:.8rem;padding:.4rem .7rem;white-space:nowrap;flex-shrink:0;"
                                    wire:click="createPermission" wire:loading.attr="disabled">
                                    <span wire:loading.remove>+</span>
                                    <span wire:loading>…</span>
                                </button>
                            </div>
                            @error('newPermissionName')
                                <small class="text-danger mt-1 d-block" style="font-size:.75rem;">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>

            {{-- ─── RIGHT: Assign Perms to Role ─── --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <span style="font-weight:600;font-size:.9rem;color:#212529;">
                            <i class="fa fa-cog me-2 text-warning"></i> Atur Izin untuk Role
                        </span>
                    </div>
                    <div class="card-body p-4">

                        @if($selectedRoleId && $selectedRole !== null)
                            <div wire:key="role-panel-{{ $selectedRoleId }}">

                            {{-- Role info --}}
                            <div class="mb-4 p-3 rounded" style="background:#f8f9fa;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center"
                                         style="width:4rem;height:4rem;background:#6c5ce7;color:#fff;font-size:1.5rem;font-weight:700;">
                                        <i class="fa fa-shield"></i>
                                    </div>
                                    <div class="flex-grow-1" style="min-width:0;">
                                        <strong style="font-size:1rem;display:block;">Role: {{ $selectedRole->name }}</strong>
                                        <span class="text-muted" style="font-size:.85rem;display:block;">
                                            {{ $selectedRole->users_count }} user memiliki role ini
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Permissions for this role --}}
                            <div class="mb-4">
                                <label class="form-label mb-1" style="font-size:.85rem;font-weight:600;color:#495057;">
                                    <i class="fa fa-key me-1 text-success"></i> Izin untuk role "{{ $selectedRole->name }}"
                                </label>
                                <small class="text-muted d-block mb-3" style="font-size:.75rem;">
                                    Izin yang dicentang akan diberikan ke semua user yang memiliki role ini
                                </small>
                                <div class="row g-2">
                                    @php
                                        $permMenuHints = [
                                            'view-dashboard'                  => 'Dashboard',
                                            'manage-master'                   => 'Grup Master Data (Legacy)',
                                            'manage-religions'                => 'Menu: Religions',
                                            'manage-marital-status'           => 'Menu: Marital Statuses',
                                            'manage-departments'              => 'Menu: Departments',
                                            'manage-positions'                => 'Menu: Positions',
                                            'manage-campaign'                 => 'Menu: QR Registrasi',
                                            'manage-users'                    => 'Menu: Users (Admin)',
                                            'manage-role-permission'          => 'Menu: Roles & Permissions (Admin)',
                                            'manage-role-menu'                => 'Menu: Role Menu (Admin)',
                                            'manage-personel'                 => 'Menu: Personel (Nominatif) & Download Formulir',
                                            'manage-activation'               => 'Menu: Activation',
                                            'view-reports'                    => 'Grup Laporan (Legacy)',
                                            'edit-reports'                    => 'Edit / Export Laporan',
                                            'view-report-nominatif-nik'       => 'Report: Nominatif NIK',
                                            'view-report-nominatif-custom'    => 'Report: Nominatif Custom',
                                            'view-report-nominatif'           => 'Report: Nominatif Rutin',
                                            'view-report-keluarga'            => 'Report: Nominatif Keluarga',
                                            'view-report-nomnyata'            => 'Report: Nominatif Nyata Personel',
                                            'view-monthly-110'                => 'Monthly: Report 110.1 & 110 Matra',
                                            'view-monthly-112'                => 'Monthly: Report 112.1',
                                            'view-monthly-210'                => 'Monthly: Report 210 PNS',
                                            'view-monthly-212'                => 'Monthly: Report 212',
                                            'view-rekap-rutin-pmpp'             => 'Rekapitulasi: Rekap Rutin PMPP',
                                            'view-rekap-rutin-pmpp-pangkat' => 'Rekapitulasi: Rekap Rutin PMPP (Pangkat)',
                                            'view-rekap-personel-per-satker' => 'Rekapitulasi: Rekap Personel per Satker',
                                            'view-rekap-personel-per-satker-pangkat' => 'Rekapitulasi: Rekap Personel per Satker (Pangkat)',
                                            'view-rekap-personel-per-matra' => 'Rekapitulasi: Rekap Personel per Matra',
                                            'view-rekap-personel-per-matra-pangkat' => 'Rekapitulasi: Rekap Personel per Matra (Pangkat)',
                                            'view-monthly-rekap'              => 'Monthly: Report Rekap',
                                            'view-monthly-rekap-pangkat-matra'=> 'Monthly: Rekap Pangkat Matra',
                                            'view-master-rank'                => 'Menu: Master Rank',
                                            'manage-strength-types'                => 'Menu: Master Jenis Kekuatan',
                                            'export-master-rank'              => 'Master Rank: Export Excel',
                                        ];
                                    @endphp
                                    @foreach($allPermissions as $perm)
                                        @php
                                            $isChecked = in_array((int) $perm->id, array_map('intval', $selectedRolePerms), true);
                                        @endphp
                                        <div class="col-12 col-md-6">
                                            <div class="rp-check-item" wire:key="perm-item-{{ $selectedRoleId }}-{{ $perm->id }}">
                                                <input type="checkbox"
                                                    wire:key="rperm-input-{{ $selectedRoleId }}-{{ $perm->id }}"
                                                    id="rperm-{{ $selectedRoleId }}-{{ $perm->id }}"
                                                    value="{{ $perm->id }}"
                                                    @checked($isChecked)
                                                    wire:click.stop="togglePermission({{ $perm->id }})"
                                                    wire:loading.attr="disabled">
                                                <label for="rperm-{{ $selectedRoleId }}-{{ $perm->id }}"
                                                    title="{{ $permMenuHints[$perm->name] ?? $perm->name }}">
                                                    <span class="d-block">{{ $perm->name }}</span>
                                                    @if(isset($permMenuHints[$perm->name]))
                                                        <small class="text-muted d-block text-truncate" style="font-size:.7rem;">{{ $permMenuHints[$perm->name] }}</small>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Save --}}
                            <button class="btn btn-primary px-4"
                                style="font-size:.9rem;font-weight:500;"
                                wire:click="saveRolePerms" wire:loading.attr="disabled">
                                <span wire:loading.remove>
                                    <i class="fa fa-save me-1"></i> Simpan
                                </span>
                                <span wire:loading>Menyimpan…</span>
                            </button>

                            </div>

                        @else
                            <div class="py-5 text-center">
                                <div class="mb-3" style="font-size:2.5rem;opacity:.3;">
                                    <i class="fa fa-shield text-muted"></i>
                                </div>
                                <p class="text-muted mb-0" style="font-size:.9rem;">
                                    Pilih role di atas untuk mengatur izinnya.
                                </p>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
