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
                                    <td style="min-width: 140px">
                                        @php
                                            $pct = $campaign->max_registrations
                                                ? min(100, round($campaign->current_registrations / $campaign->max_registrations * 100))
                                                : 0;
                                        @endphp
                                        <div class="d-flex flex-column gap-1" style="width:100%; padding: 4px 0">
                                            @if ($campaign->max_registrations)
                                                <div class="d-flex align-items-center justify-content-center gap-1">
                                                    <span style="font-size:.85rem; font-weight:700; color:var(--primary)">{{ $campaign->current_registrations }}</span>
                                                    <span style="font-size:.7rem; color:var(--muted)">/ {{ $campaign->max_registrations }}</span>
                                                </div>
                                                <div class="progress mx-auto" style="width:100px; height:5px; border-radius:5px; background:var(--border)">
                                                    <div class="progress-bar" style="width:{{ $pct }}%; background:var(--primary); border-radius:5px; transition:width .3s"></div>
                                                </div>
                                            @else
                                                <div class="d-flex align-items-center justify-content-center gap-1">
                                                    <span style="font-size:.85rem; font-weight:700; color:var(--primary)">{{ $campaign->current_registrations }}</span>
                                                    <span style="font-size:.7rem; color:var(--muted)">registrasi</span>
                                                </div>
                                            @endif
                                            <div class="text-center">
                                                <button class="btn btn-sm"
                                                    style="font-size:.7rem; padding:2px 10px; border-radius:20px;
                                                            border:1px solid var(--primary); color:var(--primary);
                                                            background:transparent"
                                                    wire:click="showRegsFor({{ $campaign->id }})"
                                                    title="Lihat daftar registrasi">
                                                    <i class="fa fa-eye me-1"></i>Detail
                                                </button>
                                            </div>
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
                            <button type="button" wire:click="cancelForm"
                                style="width:28px; height:28px; border-radius:50%; border:1px solid var(--border);
                                       background:var(--surface); color:var(--muted); display:flex;
                                       align-items:center; justify-content:center; font-size:.7rem; cursor:pointer"
                                title="Tutup">
                                <i class="fa fa-times"></i>
                            </button>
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

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Status</label>
                                        <div class="btn-group w-100" role="group">
                                            <button type="button"
                                                class="btn {{ $status === 'active' ? 'btn-primary' : 'btn-outline-secondary' }}"
                                                wire:click="setStatus('active')"
                                                style="border-radius:10px 0 0 10px; font-size:.82rem; padding:6px 14px">
                                                <i class="fa fa-check me-1"></i>Aktif
                                            </button>
                                            <button type="button"
                                                class="btn {{ $status === 'inactive' ? 'btn-secondary' : 'btn-outline-secondary' }}"
                                                wire:click="setStatus('inactive')"
                                                style="font-size:.82rem; padding:6px 14px">
                                                Nonaktif
                                            </button>
                                            <button type="button"
                                                class="btn {{ $status === 'expired' ? 'btn-danger' : 'btn-outline-secondary' }}"
                                                wire:click="setStatus('expired')"
                                                style="border-radius:0 10px 10px 0; font-size:.82rem; padding:6px 14px">
                                                <i class="fa fa-ban me-1"></i>Expired
                                            </button>
                                        </div>
                                        <div class="form-text" style="font-size:.7rem; margin-top:5px">
                                            @if ($status === 'active')
                                                <i class="fa fa-circle" style="color:var(--primary); font-size:.5rem; vertical-align:middle"></i> Kampanye dapat diakses
                                            @elseif ($status === 'inactive')
                                                <i class="fa fa-circle" style="color:var(--muted); font-size:.5rem; vertical-align:middle"></i> Kampanye disembunyikan
                                            @else
                                                <i class="fa fa-circle" style="color:var(--danger); font-size:.5rem; vertical-align:middle"></i> Tidak dapat diakses
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Mulai</label>
                                        <input type="datetime-local" class="form-control" wire:model="starts_at">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Berakhir</label>
                                        <input type="datetime-local" class="form-control" wire:model="ends_at">
                                    </div>

                                    <div class="col-md-4">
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
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold" for="edit-window-days">Batas edit QR (hari)</label>
                                        <input id="edit-window-days" type="number" min="1" max="65535" step="1"
                                               class="form-control @error('edit_window_days') is-invalid @enderror"
                                               wire:model="edit_window_days" aria-describedby="edit-window-days-help">
                                        <small class="text-muted" id="edit-window-days-help">Dihitung sejak data personel pertama disimpan.</small>
                                        @error('edit_window_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" wire:model="show_downloads_for_active" id="show-downloads-for-active" aria-describedby="show-downloads-for-active-help">
                                            <label class="form-check-label small" for="show-downloads-for-active">
                                                Tampilkan unduhan Langkah 5 untuk personel aktif
                                            </label>
                                        </div>
                                        <small id="show-downloads-for-active-help" class="text-muted">Jika dimatikan, unduhan hanya tampil untuk pendaftar baru dan personel nonaktif.</small>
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
                            <button type="button" wire:click="showDelete = false"
                                style="width:28px; height:28px; border-radius:50%; border:1px solid rgba(255,255,255,.3);
                                       background:rgba(255,255,255,.15); color:#fff; display:flex;
                                       align-items:center; justify-content:center; font-size:.7rem; cursor:pointer"
                                title="Tutup">
                                <i class="fa fa-times"></i>
                            </button>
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
            <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,.6)">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content" style="border:0; border-radius:16px; overflow:hidden">

                        {{-- Header --}}
                        <div style="background:var(--surface-2); padding:16px 20px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid var(--border)">
                            <div style="display:flex; align-items:center; gap:8px">
                                <div style="width:32px; height:32px; border-radius:8px; background:var(--primary); display:flex; align-items:center; justify-content:center; color:#fff; font-size:14px">
                                    <i class="fa fa-qrcode"></i>
                                </div>
                                <div>
                                    <div style="font-weight:600; font-size:.9rem">{{ $qrName }}</div>
                                    <div style="font-size:.72rem; color:var(--muted)">QR Code Registrasi</div>
                                </div>
                            </div>
                            <button type="button" wire:click="closeQr"
                                style="width:28px; height:28px; border-radius:50%; border:1px solid var(--border);
                                       background:var(--surface); color:var(--muted); display:flex;
                                       align-items:center; justify-content:center; font-size:.7rem; cursor:pointer;
                                       transition:all .15s"
                                title="Tutup">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>

                        {{-- Body --}}
                        <div style="padding:24px 20px; text-align:center">

                            {{-- QR Image --}}
                            <div style="display:inline-block; border-radius:12px; padding:12px; background:var(--surface); border:1px solid var(--border); box-shadow:var(--shadow-sm)">
                                <img
                                    src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($qrUrl) }}"
                                    alt="QR Code"
                                    style="width:180px; height:180px; display:block"
                                >
                            </div>

                            {{-- Scan hint --}}
                            <p style="margin:14px 0 0; font-size:.78rem; color:var(--muted)">
                                <i class="fa fa-mobile me-1"></i>Scan untuk buka form registrasi
                            </p>

                            {{-- URL --}}
                            <div style="margin-top:12px; background:var(--surface-2); border-radius:8px; padding:8px 12px; border:1px solid var(--border)">
                                <code style="font-size:.7rem; color:var(--muted); word-break:break-all; display:block">{{ $qrUrl }}</code>
                            </div>

                            {{-- Actions --}}
                            <div style="display:flex; gap:8px; justify-content:center; margin-top:16px">
                                <a href="{{ $qrUrl }}" target="_blank"
                                   style="display:inline-flex; align-items:center; gap:6px;
                                          font-size:.8rem; font-weight:500;
                                          padding:8px 16px; border-radius:20px;
                                          background:var(--primary); color:#fff; text-decoration:none">
                                    <i class="fa fa-external-link"></i> Buka Link
                                </a>
                                <a href="{{ $qrPrintUrl }}" target="_blank"
                                   style="display:inline-flex; align-items:center; gap:6px;
                                          font-size:.8rem; font-weight:500;
                                          padding:8px 16px; border-radius:20px;
                                          border:1px solid var(--success); color:var(--success);
                                          background:transparent; text-decoration:none">
                                    <i class="fa fa-print"></i> Print Label
                                </a>
                            </div>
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
                            <button type="button" wire:click="closeRegs"
                                style="width:28px; height:28px; border-radius:50%; border:1px solid var(--border);
                                       background:var(--surface); color:var(--muted); display:flex;
                                       align-items:center; justify-content:center; font-size:.7rem; cursor:pointer"
                                title="Tutup">
                                <i class="fa fa-times"></i>
                            </button>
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


