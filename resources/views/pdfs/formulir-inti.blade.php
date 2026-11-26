<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Formulir Data Personel</title>
    <style>
        * { box-sizing: border-box; }
        @page { margin: 18mm 16mm 16mm; }
        body { color: #000; font-family: 'Courier New', Courier, monospace; font-size: 10.5pt; line-height: 1.35; margin: 0; }
        .org-header { font-size: 11pt; font-weight: bold; margin-bottom: 2px; text-align: center; }
        .org-header .unit { font-size: 10pt; }
        .org-divider { border-bottom: 2px solid #000; margin: 7px 0 20px; }
        .form-title { font-size: 11pt; font-weight: bold; line-height: 1.45; margin-bottom: 20px; text-align: center; }
        .fields { border-collapse: collapse; table-layout: fixed; width: 100%; }
        .fields td { padding: 3px 0; vertical-align: top; }
        .fields .num { padding-right: 5px; text-align: right; width: 6%; }
        .fields .label { font-weight: bold; width: 31%; }
        .fields .colon { text-align: center; width: 3%; }
        .fields .value { padding-left: 5px; width: 60%; word-wrap: break-word; }
        .fields .manual { border-bottom: 1px dotted #000; min-height: 18px; }
        .section { font-weight: bold; margin: 15px 0 5px; }
        .photo-cell { padding-left: 18px; text-align: center; vertical-align: top; width: 118px; }
        .photo { border: 1px solid #000; height: 120px; object-fit: cover; width: 92px; }
        .photo-placeholder { border: 1px solid #000; font-size: 9pt; height: 120px; margin-left: auto; padding-top: 47px; text-align: center; width: 92px; }
        .sub-note { font-size: 9pt; font-style: italic; margin: 16px 0 0; }
        .signatures { margin-top: 42px; width: 100%; }
        .signatures td { text-align: center; vertical-align: top; width: 50%; }
        .signature-space { height: 60px; }
        .signature-name { border-bottom: 1px dotted #000; display: inline-block; font-weight: bold; min-width: 190px; padding: 0 8px 3px; }
        .footer-note { font-size: 8.5pt; margin-top: 22px; }
    </style>
</head>
<body>
    <div class="org-header">
        <div>MARKAS BESAR TENTARA NASIONAL INDONESIA</div>
        <div class="unit">PUSAT MISI PEMELIHARAAN PERDAMAIAN</div>
    </div>
    <div class="org-divider"></div>

    <div class="form-title">
        <div>FORMULIR DATA PERSONEL</div>
        <div>{{ $campaign?->name ?? 'PUSAT MISI PEMELIHARAAN PERDAMAIAN' }}</div>
    </div>

    <table style="border-collapse:collapse; width:100%;">
        <tr>
            <td style="vertical-align:top;">
                <div class="section">A. DATA PRIBADI</div>
                <table class="fields">
                    <tr><td class="num">1.</td><td class="label">Nama Lengkap</td><td class="colon">:</td><td class="value">{{ $personel->name ?? '' }}</td></tr>
                    <tr><td class="num">2.</td><td class="label">Pangkat / NRP</td><td class="colon">:</td><td class="value">{{ ($personel->rank?->name ? $personel->rank->name . ' / ' : '') . ($personel->nrp ?? '') }}</td></tr>
                    <tr><td class="num">3.</td><td class="label">NIK</td><td class="colon">:</td><td class="value">{{ $personel->nik ?? '' }}</td></tr>
                    <tr><td class="num">4.</td><td class="label">Tempat / Tgl. Lahir</td><td class="colon">:</td><td class="value">{{ $personel->place_of_birth ?? '' }}{{ $personel->date_of_birth ? ' / ' . \Carbon\Carbon::parse($personel->date_of_birth)->format('d/m/Y') : '' }}</td></tr>
                    <tr><td class="num">5.</td><td class="label">Jenis Kelamin</td><td class="colon">:</td><td class="value">{{ \App\Models\Gender::find($personel->gender_id)?->name ?? '' }}</td></tr>
                    <tr><td class="num">6.</td><td class="label">Agama</td><td class="colon">:</td><td class="value">{{ $personel->religion?->name ?? '' }}</td></tr>
                    <tr><td class="num">7.</td><td class="label">Status Pernikahan</td><td class="colon">:</td><td class="value">{{ $personel->maritalStatus?->status ?? '' }}</td></tr>
                    <tr><td class="num">8.</td><td class="label">Alamat Rumah</td><td class="colon">:</td><td class="value">{{ $personel->address ?? '' }}</td></tr>
                    <tr><td class="num">9.</td><td class="label">Nomor Telepon</td><td class="colon">:</td><td class="value">{{ $personel->phone ?? '' }}</td></tr>
                    <tr><td class="num">10.</td><td class="label">Email</td><td class="colon">:</td><td class="value">{{ $personel->email ?? '' }}</td></tr>
                </table>
            </td>
            <td class="photo-cell">
                @if($photoPath && file_exists($photoPath))
                    <img class="photo" src="{{ $photoPath }}" alt="Foto personel">
                @else
                    <div class="photo-placeholder">PAS FOTO<br>4 x 6</div>
                @endif
            </td>
        </tr>
    </table>

    <div class="section">B. DATA KEDINASAN</div>
    <table class="fields">
        <tr><td class="num">11.</td><td class="label">Jabatan</td><td class="colon">:</td><td class="value">{{ $personel->position?->name ?? '' }}</td></tr>
        <tr><td class="num">12.</td><td class="label">Departemen</td><td class="colon">:</td><td class="value">{{ $personel->actualDepartment?->name ?? $personel->actual_department?->name ?? '' }}</td></tr>
        <tr><td class="num">13.</td><td class="label">Kesatuan / Cabang</td><td class="colon">:</td><td class="value">{{ $personel->branch?->name ?? '' }}</td></tr>
        <tr><td class="num">14.</td><td class="label">Korps</td><td class="colon">:</td><td class="value">{{ $personel->korps ?? '' }}</td></tr>
        <tr><td class="num">15.</td><td class="label">Tanggal Bergabung</td><td class="colon">:</td><td class="value">{{ $personel->date_of_joining ? \Carbon\Carbon::parse($personel->date_of_joining)->format('d/m/Y') : '' }}</td></tr>
    </table>

    <div class="sub-note">Data di atas diisi dengan benar dan dapat dipertanggungjawabkan.</div>

    <table class="signatures">
        <tr>
            <td>
                Mengetahui,<br>
                Atasan Langsung
                <div class="signature-space"></div>
                <span class="signature-name">&nbsp;</span>
            </td>
            <td>
                Bogor, {{ now()->translatedFormat('d F Y') }}<br>
                Yang Bersangkutan
                <div class="signature-space"></div>
                <span class="signature-name">{{ $personel->name ?? '' }}</span>
            </td>
        </tr>
    </table>

    <div class="footer-note">Catatan: Lampirkan dokumen pendukung sesuai persyaratan yang berlaku.</div>
</body>
</html>
