<div>
    {{-- Breadcrumb --}}
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">QR Campaign</li>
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

        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Search & Add Button --}}
        <div class="row mb-3 g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control" placeholder="Cari kampanye..." wire:model.live.debounce.500ms="search">
                </div>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-primary" wire:click="openAddModal">
                    <i class="fa fa-plus me-1"></i> Tambah Kampanye
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <strong><i class="fa fa-qrcode me-1"></i>Kampanye QR Registrasi</strong>
                <span class="text-muted ms-2 small">{{ $campaigns->total() }} kampanye</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="table-light">
                                <th class="fw-semibold">Nama</th>
                                <th class="fw-semibold">Status</th>
                                <th class="fw-semibold">Periode</th>
                                <th class="fw-semibold text-center">Registrasi</th>
                                <th class="fw-semibold">Token</th>
                                <th class="fw-semibold text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($campaigns as $campaign)
                                <tr>
                                    <td style="min-width: 180px">
                                        <strong>{{ $campaign->name }}</strong>
                                        @if ($campaign->description)
                                            <br><small class="text-muted">{{ Str::limit($campaign->description, 40) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($campaign->isActive())
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif ($campaign->status === 'inactive')
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @else
                                            <span class="badge bg-danger">Expired</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            @if ($campaign->starts_at || $campaign->ends_at)
                                                {{ $campaign->starts_at?->format('d M Y') ?? '—' }}
                                                @if ($campaign->ends_at) — {{ $campaign->ends_at->format('d M Y') }} @endif
                                            @else
                                                Tanpa batas
                                            @endif
                                        </small>
                                    </td>
                                    <td style="min-width: 130px">
                                        @php
                                            $pct = $campaign->max_registrations
                                                ? min(100, round($campaign->current_registrations / $campaign->max_registrations * 100))
                                                : 0;
                                        @endphp
                                        <div class="d-flex flex-column align-items-center gap-1">
                                            @if ($campaign->max_registrations)
                                                <div class="d-flex align-items-baseline gap-1">
                                                    <span class="fs-4 fw-bold" style="color:var(--primary)">{{ $campaign->current_registrations }}</span>
                                                    <span class="text-muted" style="font-size:.75rem">/ {{ $campaign->max_registrations }}</span>
                                                </div>
                                                <div class="progress w-100" style="height:4px; border-radius:4px">
                                                    <div class="progress-bar" style="width:{{ $pct }}%; background:var(--primary); border-radius:4px"></div>
                                                </div>
                                            @else
                                                <div class="d-flex align-items-baseline gap-1">
                                                    <span class="fs-4 fw-bold" style="color:var(--primary)">{{ $campaign->current_registrations }}</span>
                                                    <span class="text-muted" style="font-size:.75rem">registrasi</span>
                                                </div>
                                            @endif
                                            <button class="btn btn-link p-0 border-0"
                                                style="font-size:.72rem; color:var(--primary)"
                                                wire:click="showRegsFor({{ $campaign->id }})"
                                                title="Lihat daftar registrasi">
                                                <i class="fa fa-eye me-1"></i>Detail
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="small" style="word-break: break-all">{{ Str::limit($campaign->token, 12) }}…</code>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('qr-campaign.print', $campaign) }}" target="_blank" class="btn btn-outline-success" title="Print Label QR">
                                                <i class="fa fa-print"></i>
                                            </a>
                                            <button class="btn btn-outline-primary" wire:click="generateQr({{ $campaign->id }})" title="Lihat QR Code">
                                                <i class="fa fa-qrcode"></i>
                                            </button>
                                            <button class="btn btn-outline-secondary" wire:click="edit({{ $campaign->id }})" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" wire:click="confirmDelete({{ $campaign->id }})" title="Hapus">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="fa fa-qrcode fa-2x mb-2 d-block text-secondary"></i>
                                        Belum ada kampanye.<br>
                                        Klik <strong>Tambah Kampanye</strong> untuk membuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $campaigns->links() }}
                </div>
            </div>
        </div>

        {{-- ─── Modal Form (Livewire-managed, tidak wire:ignore) ─── --}}
        @if ($showForm)
            <div class="modal fade show d-block" id="qr-modal-form" tabindex="-1" style="background: rgba(0,0,0,.5)">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fa fa-{{ $isEdit ? 'edit' : 'plus' }} me-1"></i>
                                {{ $isEdit ? 'Edit' : 'Tambah' }} Kampanye QR
                            </h5>
                            <button type="button" class="btn-close" wire:click="cancelForm"></button>
                        </div>
                        <form wire:submit.prevent="save">
                            <div class="modal-body">
                                <div class="alert alert-info py-2 small">
                                    <i class="fa fa-info-circle me-1"></i>
                                    Link registrasi dibuat otomatis: <code>/register/qr/{token}</code>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nama Kampanye <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Contoh: Registrasi Personel 2026">
                                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('slug') is-invalid @enderror" wire:model="slug" placeholder="registrasi-personel-2026">
                                        <div class="form-text small">URL: <code>/register/qr/{{ $slug ?: 'token' }}</code></div>
                                        @error('slug') <div class="text-danger small">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Deskripsi</label>
                                        <textarea class="form-control" wire:model="description" rows="2" placeholder="Deskripsi kampanye (opsional)"></textarea>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Status</label>
                                        <select class="form-select" wire:model="status">
                                            <option value="active">Aktif</option>
                                            <option value="inactive">Nonaktif</option>
                                            <option value="expired">Expired</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Mulai</label>
                                        <input type="datetime-local" class="form-control" wire:model="starts_at">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Berakhir</label>
                                        <input type="datetime-local" class="form-control" wire:model="ends_at">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Max Registrasi</label>
                                        <input type="number" class="form-control" wire:model="max_registrations" min="1" placeholder="Kosong = unlimited">
                                    </div>

                                    <div class="col-12">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" wire:model="allow_edit_existing" id="allow_edit_existing">
                                            <label class="form-check-label small" for="allow_edit_existing">
                                                <i class="fa fa-pencil me-1 text-muted"></i>Izinkan edit data existing (NRP sudah terdaftar)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" wire:click="cancelForm">
                                    <i class="fa fa-times me-1"></i> Batal
                                </button>
                                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                    <span wire:loading.remove><i class="fa fa-save me-1"></i>{{ $isEdit ? 'Update' : 'Simpan' }}</span>
                                    <span wire:loading><i class="fa fa-spinner fa-spin me-1"></i> Memproses...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        {{-- ─── Modal Delete ─── --}}
        @if ($showDelete)
            <div class="modal fade show d-block" id="qr-modal-delete" tabindex="-1" style="background: rgba(0,0,0,.5)">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title"><i class="fa fa-trash me-1"></i>Hapus Kampanye</h5>
                            <button type="button" class="btn-close btn-close-white" wire:click="showDelete = false"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Yakin ingin menghapus kampanye ini?<br>
                            <small class="text-muted">Data registrasi terkait juga akan dihapus.</small></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="showDelete = false">Batal</button>
                            <button type="button" class="btn btn-danger" wire:click="delete" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fa fa-trash me-1"></i> Hapus</span>
                                <span wire:loading><i class="fa fa-spinner fa-spin me-1"></i> Menghapus...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ─── Modal QR Code ─── --}}
        @if ($showQr)
            <div class="modal fade show d-block" id="qr-modal-qr" tabindex="-1" style="background: rgba(0,0,0,.5)">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h5 class="modal-title"><i class="fa fa-qrcode me-1"></i>QR — {{ $qrName }}</h5>
                            <button type="button" class="btn-close" wire:click="closeQr"></button>
                        </div>
                        <div class="modal-body text-center p-4">
                            <div class="d-inline-block border rounded p-2 bg-white" style="max-width:200px">
                                <img
                                    src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrUrl) }}"
                                    alt="QR Code"
                                    style="max-width:200px; height:auto"
                                >
                            </div>
                            <p class="mt-3 mb-1 small text-muted"><i class="fa fa-mobile me-1"></i>Scan untuk buka form registrasi</p>
                            <p class="mb-3"><code class="small" style="word-break:break-all">{{ $qrUrl }}</code></p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ $qrUrl }}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fa fa-external-link me-1"></i> Buka Link
                                </a>
                                <a href="{{ $qrPrintUrl }}" target="_blank" class="btn btn-sm btn-success">
                                    <i class="fa fa-print me-1"></i> Print Label
                                </a>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="closeQr">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Modal Registrasi Detail (Livewire-managed) --}}
        @if ($showRegs)
            <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,.5)">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fa fa-users me-1 text-primary"></i>
                                Registrasi — {{ $regsCampaignName }}
                            </h5>
                            <button type="button" class="btn-close" wire:click="closeRegs"></button>
                        </div>
                        <div class="modal-body">
                            @if (count($regsData) === 0)
                                <div class="text-center py-4">
                                    <i class="fa fa-users fa-2x mb-2 d-block text-secondary"></i>
                                    <p class="text-muted mb-0">Belum ada registrasi untuk kampanye ini.</p>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead>
                                            <tr class="table-light">
                                                <th class="fw-semibold">#</th>
                                                <th class="fw-semibold">NRP</th>
                                                <th class="fw-semibold">Status</th>
                                                <th class="fw-semibold">IP</th>
                                                <th class="fw-semibold">Waktu</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($regsData as $i => $reg)
                                                <tr>
                                                    <td class="text-muted">{{ $i + 1 }}</td>
                                                    <td><code class="small">{{ $reg['nrp'] }}</code></td>
                                                    <td>
                                                        @if ($reg['status'] === 'verified')
                                                            <span class="badge bg-success">Terverifikasi</span>
                                                        @elseif ($reg['status'] === 'pending')
                                                            <span class="badge bg-warning text-dark">Pending</span>
                                                        @else
                                                            <span class="badge bg-secondary">{{ $reg['status'] ?: '-' }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-muted small">{{ $reg['ip'] ?: '-' }}</td>
                                                    <td class="text-muted small">{{ $reg['time'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="closeRegs">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>


