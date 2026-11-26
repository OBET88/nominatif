<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi — {{ $campaign->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                        <div>
                            <i class="fa fa-users me-2 text-primary"></i>
                            <strong>Registrasi — {{ $campaign->name }}</strong>
                            <span class="badge bg-primary ms-2">{{ $registrations->count() }} registrasi</span>
                        </div>
                        <a href="{{ url('/master/qr-campaign') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                    <div class="card-body">
                        @if ($registrations->isEmpty())
                            <div class="text-center py-5">
                                <i class="fa fa-users fa-3x text-secondary mb-3 d-block"></i>
                                <p class="text-muted">Belum ada registrasi untuk kampanye ini.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="fw-semibold" style="width: 40px">#</th>
                                            <th class="fw-semibold">NRP</th>
                                            <th class="fw-semibold">Status</th>
                                            <th class="fw-semibold">IP Address</th>
                                            <th class="fw-semibold">Waktu</th>
                                            <th class="fw-semibold text-end" style="width:60px">PDF</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($registrations as $idx => $reg)
                                            <tr>
                                                <td class="text-muted">{{ $idx + 1 }}</td>
                                                <td><code class="small">{{ $reg->nrp }}</code></td>
                                                <td>
                                                    @if (($reg->status ?? '') === 'verified')
                                                        <span class="badge bg-success">Terverifikasi</span>
                                                    @elseif (($reg->status ?? '') === 'pending')
                                                        <span class="badge bg-warning text-dark">Pending</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $reg->status ?? '-' }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-muted small">{{ $reg->ip_address }}</td>
                                                <td class="text-muted small">
                                                    {{ $reg->submitted_at ? \Illuminate\Support\Carbon::parse($reg->submitted_at)->format('d M Y H:i') : '-' }}
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('formulir-inti.print', $reg->nrp) }}"
                                                       target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2">
                                                        <i class="fa fa-download"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
