<div>
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Master Jenis Kekuatan</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid">
        @if (session()->has('message'))
            <div class="alert alert-success" role="status">{{ session('message') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{ $editingId ? 'Edit jenis kekuatan' : 'Tambah jenis kekuatan' }}</h4>
                <form wire:submit="save">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label for="strength-code">Kode</label>
                            <input id="strength-code" class="form-control" wire:model="code" maxlength="20" required
                                   @readonly($editingId !== null) aria-describedby="strength-code-hint">
                            <small id="strength-code-hint" class="form-text text-muted">
                                Awali dengan huruf. Gunakan huruf kecil, angka, atau garis bawah.
                            </small>
                            @error('code') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="form-group col-md-5">
                            <label for="strength-name">Nama</label>
                            <input id="strength-name" class="form-control" wire:model="name" maxlength="255" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="form-group col-md-2">
                            <label for="strength-order">Urutan</label>
                            <input id="strength-order" type="number" min="0" class="form-control" wire:model="sortOrder" required>
                            @error('sortOrder') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input id="strength-default" type="checkbox" class="form-check-input" wire:model="includedByDefault">
                        <label for="strength-default" class="form-check-label">Tercentang saat laporan bulanan dibuka</label>
                        @error('includedByDefault') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">Simpan</button>
                    @if ($editingId)
                        <button type="button" class="btn btn-secondary" wire:click="cancel">Batal</button>
                    @endif
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Urutan</th>
                            <th>Centang bawaan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($types as $type)
                            <tr wire:key="strength-type-{{ $type->id }}">
                                <td>{{ $type->code }}</td>
                                <td>{{ $type->name }}</td>
                                <td>{{ $type->sort_order }}</td>
                                <td>{{ $type->included_by_default ? 'Ya' : 'Tidak' }}</td>
                                <td>
                                    <span class="badge {{ $type->is_active ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $type->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            wire:click="edit({{ $type->id }})">Edit</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            wire:click="setActive({{ $type->id }}, {{ $type->is_active ? 'false' : 'true' }})"
                                            wire:loading.attr="disabled" wire:target="setActive">
                                        {{ $type->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Belum ada jenis kekuatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
