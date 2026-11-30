<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formulir Data Ronda</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; padding: 24px; line-height: 1.5; }
    .org-header { width: 52%; text-align: center; margin-bottom: 8px; font-weight: 700; font-size: 13px; }
    .org-header .line2 { font-size: 12px; }
    .org-divider { width: 52%; border-bottom: 2px solid #000; margin-bottom: 36px; }
    .form-title { text-align: center; font-weight: 700; font-size: 13px; margin-bottom: 24px; }
    .form-title .sub { font-size: 11px; font-weight: 600; margin-top: 2px; }

    table.fields { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
    table.fields td { padding: 5px 0; vertical-align: top; }
    table.fields .num { width: 28px; text-align: right; padding-right: 8px; }
    table.fields .label { width: 175px; font-weight: 600; }
    table.fields .colon { width: 14px; text-align: center; }
    table.fields .value { border-bottom: 1px dotted #000; padding: 2px 4px; min-height: 18px; }

    .section-title { font-weight: 700; margin: 18px 0 8px; text-decoration: underline; }
    table.ronda-box { width: 100%; border-collapse: collapse; margin-top: 8px; }
    table.ronda-box th, table.ronda-box td { border: 1px solid #000; padding: 6px 8px; font-size: 10px; }
    table.ronda-box th { background: #f2f2f2; text-align: center; }

    .note { margin-top: 18px; font-size: 10px; line-height: 1.6; }
    .sign-table { width: 100%; margin-top: 40px; border-collapse: collapse; }
    .sign-table td { width: 50%; text-align: center; vertical-align: top; }
    .sign-spacer { height: 70px; }
</style>
</head>
<body>

<div class="org-header">
    <div>MARKAS BESAR TENTARA NASIONAL INDONESIA</div>
    <div class="line2">PUSAT MISI PEMELIHARAAN PERDAMAIAN</div>
</div>
<div class="org-divider"></div>

<div class="form-title">
    <div>FORMULIR DATA PERSONEL DINAS JAGA / RONDA</div>
    <div class="sub">TAHUN {{ now()->format('Y') }}</div>
</div>

<table class="fields">
    <tr>
        <td class="num">1.</td>
        <td class="label">Nama Lengkap</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="num">2.</td>
        <td class="label">Pangkat / Korps</td>
        <td class="colon">:</td>
        <td class="value">{{ trim(($personel->rank?->name ?? '-') . ' ' . ($personel->korps ?? '')) }}</td>
    </tr>
    <tr>
        <td class="num">3.</td>
        <td class="label">NRP / NIP</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->nrp ?? '-' }}</td>
    </tr>
    <tr>
        <td class="num">4.</td>
        <td class="label">Jabatan</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->position?->name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="num">5.</td>
        <td class="label">Kesatuan / Matra</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->branch?->name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="num">6.</td>
        <td class="label">Departemen / Bagian</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->actualDepartment?->name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="num">7.</td>
        <td class="label">Golongan Darah</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->blood_type ?? '-' }}</td>
    </tr>
    <tr>
        <td class="num">8.</td>
        <td class="label">No. HP / Telepon</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->phone ?? '-' }}</td>
    </tr>
    <tr>
        <td class="num">9.</td>
        <td class="label">Alamat Tempat Tinggal</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->address ?? '-' }}</td>
    </tr>
    <tr>
        <td class="num">10.</td>
        <td class="label">Keluarga yang Dapat Dihubungi</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->spouse_name ?: ($personel->father_name ?: ($personel->mother_name ?: '-')) }}</td>
    </tr>
</table>

<div class="section-title">CATATAN PELAKSANAAN RONDA / DINAS JAGA</div>
<table class="ronda-box">
    <thead>
        <tr>
            <th style="width: 8%;">No</th>
            <th style="width: 24%;">Hari / Tanggal</th>
            <th style="width: 22%;">Pos / Sektor Jaga</th>
            <th style="width: 28%;">Keterangan</th>
            <th style="width: 18%;">Paraf Perwira Jaga</th>
        </tr>
    </thead>
    <tbody>
        @for ($i = 1; $i <= 4; $i++)
            <tr>
                <td style="text-align: center;">{{ $i }}</td>
                <td style="height: 24px;"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        @endfor
    </tbody>
</table>

<div class="note">
    <strong>Catatan:</strong><br>
    1. Formulir ini digunakan sebagai data kesiapan personel untuk pelaksanaan tugas jaga / ronda.<br>
    2. Apabila terdapat perubahan alamat atau nomor telepon, harap segera melaporkan kepada staf personel.
</div>

<table class="sign-table">
    <tr>
        <td>
            <div>Mengetahui,</div>
            <div>Perwira Seksi Personel / Piket</div>
            <div class="sign-spacer"></div>
            <div>( ........................................ )</div>
            <div>NRP. ................................</div>
        </td>
        <td>
            <div>Sentul, {{ now()->translatedFormat('d F Y') }}</div>
            <div>Yang Bersangkutan,</div>
            <div class="sign-spacer"></div>
            <div><strong>{{ $personel->name ?? '........................................' }}</strong></div>
            <div>{{ trim(($personel->rank?->name ?? '') . ($personel->nrp ? ' NRP ' . $personel->nrp : '')) }}</div>
        </td>
    </tr>
</table>

</body>
</html>
