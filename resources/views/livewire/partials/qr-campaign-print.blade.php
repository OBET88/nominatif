<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>QR {{ $campaign->name }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .no-print {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: #1e293b;
            color: #fff;
            padding: 10px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }
        .no-print button {
            background: #3b82f6;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 18px;
            font-size: 14px;
            cursor: pointer;
            font-weight: 600;
        }
        .no-print button:hover { background: #2563eb; }

        .label-card {
            width: 150mm;          /* A5 landscape-ish label */
            height: 105mm;
            background: #fff;
            border: 1.5px solid #cbd5e1;
            border-radius: 6px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.10);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 7mm 8mm;
            margin-top: 40px;
            position: relative;
        }

        .label-header {
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            width: 100%;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        .label-header .instansi {
            font-size: 9pt;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #334155;
        }
        .label-header .sub {
            font-size: 7pt;
            color: #64748b;
            margin-top: 2px;
        }

        .qr-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex: 1;
        }
        .qr-box {
            width: 52mm;
            height: 52mm;
            border: 1px solid #334155;
            border-radius: 4px;
            padding: 2mm;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #fff;
        }
        .qr-box canvas, .qr-box img {
            width: 100% !important;
            height: 100% !important;
            object-fit: contain;
        }

        .info-col {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 50mm;
        }
        .info-col .campaign-name {
            font-size: 11pt;
            font-weight: 800;
            color: #1e293b;
            line-height: 1.2;
        }
        .info-col .badge {
            display: inline-block;
            font-size: 7pt;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 10px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .badge.active   { background: #dcfce7; color: #15803d; }
        .badge.inactive { background: #f1f5f9; color: #64748b; }
        .badge.expired  { background: #fee2e2; color: #b91c1c; }
        .period {
            font-size: 7.5pt;
            color: #475569;
            line-height: 1.4;
        }

        .label-footer {
            width: 100%;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
        }
        .instruction {
            font-size: 7.5pt;
            color: #475569;
            line-height: 1.5;
            font-weight: 500;
        }
        .link-text {
            font-size: 6.5pt;
            color: #94a3b8;
            word-break: break-all;
            margin-top: 4px;
        }

        @media print {
            .no-print { display: none; }
            body { background: #fff; }
            .label-card {
                box-shadow: none;
                border: none;
                margin: 0;
                page-break-inside: avoid;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
</head>
<body>

<div class="no-print">
    <span>Label QR — <strong>{{ $campaign->name }}</strong> &nbsp;·&nbsp; {{ $campaign->getRegistrationUrl() }}</span>
    <button onclick="window.print()">🖨️ Print</button>
</div>

<div class="label-card" id="label-card">
    {{-- Header --}}
    <div class="label-header">
        <div class="instansi">Ditbinpers</div>
        <div class="sub">Registrasi Data Personel</div>
    </div>

    {{-- QR + Info --}}
    <div class="qr-wrap">
        <div class="qr-box" id="qr-print">
            {{-- QR akan dirender ke sini oleh JS --}}
        </div>
        <div class="info-col">
            <div class="campaign-name">{{ $campaign->name }}</div>
            <span class="badge {{ $campaign->status }}">
                @if($campaign->status === 'active') Aktif
                @elseif($campaign->status === 'inactive') Nonaktif
                @else Expired @endif
            </span>
            <div class="period">
                @if($campaign->starts_at || $campaign->ends_at)
                    Periode:
                    <strong>{{ $campaign->starts_at?->format('d M Y') ?? '—' }}</strong>
                    @if($campaign->ends_at) — <strong>{{ $campaign->ends_at->format('d M Y') }}</strong> @endif
                @else
                    Tanpa batas periode
                @endif
            </div>
            <div class="period">
                @if($campaign->max_registrations)
                    Maks: <strong>{{ $campaign->max_registrations }}</strong> registrasi
                @else
                    Tanpa batas registrasi
                @endif
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="label-footer">
        <div class="instruction">
            🔍 Scan QR di atas dengan kamera HP untuk mengisi form registrasi.<br>
            Pastikan Anda terhubung internet.
        </div>
        <div class="link-text">{{ $campaign->getRegistrationUrl() }}</div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Render QR ke dalam box
        new QRCode(document.getElementById('qr-print'), {
            text: "{{ $campaign->getRegistrationUrl() }}",
            width: 220,
            height: 220,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    });
</script>

</body>
</html>
