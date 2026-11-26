<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formulir KTP TNI</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; padding: 24px; line-height: 1.5; }
    .org-header { width: 48%; text-align: center; margin-bottom: 8px; font-weight: 700; font-size: 13px; }
    .org-header .line2 { font-size: 12px; }
    .org-divider { width: 48%; border-bottom: 2px solid #000; margin-bottom: 76px; }
    .form-title { text-align: center; font-weight: 700; font-size: 12px; margin-bottom: 28px; }

    table.fields { width: 100%; border-collapse: collapse; }
    table.fields td { padding: 4px 0; vertical-align: top; }
    table.fields .num { width: 30px; text-align: right; padding-right: 6px; }
    table.fields .label { width: 160px; font-weight: 600; }
    table.fields .colon { width: 12px; text-align: center; }
    table.fields .value {
        min-height: 18px;
        padding: 2px 4px;
    }
    table.fields .manual { border-bottom: 1px dotted #000; }
    table.fields .value .dots { color: #999; letter-spacing: 1px; }
    .radio-group { font-size: 10px; }
    .radio-group span { margin-right: 4px; }

    .sub-field { padding: 4px 0; }
    .sub-field .sub-label { font-weight: 600; width: 30px; display: inline-block; }
    .honor-lines { border-collapse: collapse; margin: 8px 0 0 50px; width: 92%; }
    .honor-lines td { height: 23px; vertical-align: bottom; }
    .honor-lines .marker { padding-right: 8px; text-align: right; width: 28px; }
    .honor-lines .writing-line { border-bottom: 1px dotted #000; }
    .instruction { margin-top: 28px; }
    .instruction .instruction-text { font-weight: normal; padding-left: 0; }

    .note { margin-top: 28px; font-size: 10px; line-height: 1.6; }
    .note strong { font-size: 10px; }

    .sign-block { margin-top: 70px; display: flex; justify-content: flex-end; }
    .sign-right { text-align: center; width: 200px; }
    .sign-right .city { margin-bottom: 4px; }
    .sign-right .line { border-bottom: 1px dotted #000; display: block; margin-bottom: 4px; }
    .sign-right .label { font-size: 11px; }
    .sign-right .spacer { height: 86px; }

    .footnotes { margin-top: 44px; font-size: 10px; }
    .footnotes .fn { margin-bottom: 4px; }
    .footnotes .underline { text-decoration: underline; }
</style>
</head>
<body>

<!-- Header -->
<div class="org-header">
    <div>MARKAS BESAR TENTARA NASIONAL INDONESIA</div>
    <div>PUSAT MISI PEMELIHARAAN PERDAMAIAN</div>
</div>
<div class="org-divider"></div>

<!-- Title -->
<div class="form-title">
    <div>FORMULIR PERMOHONAN PEMBUATAN</div>
    <div>KARTU TANDA PRAJURIT (KTP TNI)</div>
</div>

<!-- Fields -->
<table class="fields">
    <tr>
        <td class="num">1.</td>
        <td class="label">Nama</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->name ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">2.</td>
        <td class="label">Pangkat</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->rank?->name ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">3.</td>
        <td class="label">NRP/NBI</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->nrp ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">4.</td>
        <td class="label">Jabatan</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->position?->name ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">5.</td>
        <td class="label">Kesatuan</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->branch?->name ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">6.</td>
        <td class="label">Tinggi Badan</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="num">7.</td>
        <td class="label">Berat Badan</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="num">8.</td>
        <td class="label">Rambut</td>
        <td class="colon">:</td>
        <td class="value">
            <div class="radio-group">
                <span>Lurus</span> / <span>Bergelombang</span> / <span>Ikal (*)</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="num">9.</td>
        <td class="label">Mata</td>
        <td class="colon">:</td>
        <td class="value">
            <div class="radio-group">
                <span>Hitam</span> / <span>Cokelat</span> / <span>Biru (*)</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="num">10.</td>
        <td class="label">Golongan Darah</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="num">11.</td>
        <td class="label">Tempat Lahir</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->place_of_birth ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">12.</td>
        <td class="label">Tanggal Lahir</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->date_of_birth ? \Carbon\Carbon::parse($personel->date_of_birth)->format('d/m/Y') : '' }}</td>
    </tr>
    <tr>
        <td class="num">13.</td>
        <td class="label">Agama</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->religion?->name ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">14.</td>
        <td class="label">Alamat Rumah</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->address ?? '' }}</td>
    </tr>
</table>

<!-- Tanda Kehormatan dan keterangan -->
<table class="fields" style="margin-top:12px;">
    <tr>
        <td class="num">15.</td>
        <td class="label">Tanda Kehormatan</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
</table>
<table class="honor-lines">
    <tr><td class="marker">a.</td><td class="writing-line"></td></tr>
    <tr><td class="marker">b.</td><td class="writing-line"></td></tr>
    <tr><td class="marker">c.</td><td class="writing-line"></td></tr>
    <tr><td class="marker">d.</td><td class="writing-line"></td></tr>
    <tr><td class="marker">e.</td><td class="writing-line"></td></tr>
    <tr><td class="marker">f.</td><td class="writing-line"></td></tr>
</table>
<table class="fields instruction">
    <tr>
        <td class="num">16.</td>
        <td colspan="3" class="label">Menyertakan Foto berpakaian PDH background merah ukuran 2 X 3 sebanyak 2 (dua) lembar, dan 4 X 6 sebanyak 1 (satu) lembar.</td>
    </tr>
</table>

<!-- Sign block -->
<div class="sign-block">
    <div class="sign-right">
        <div class="city">Bogor,<span class="dots">........................................</span></div>
        <div class="label">Pemohon,</div>
        <div class="spacer"></div>
        <span class="dots" style="display:block;">........................................</span>
    </div>
</div>

<!-- Footnotes -->
<div class="footnotes">
    <div class="fn">(*) <span class="underline">Coret yang tidak perlu</span></div>
</div>

</body>
</html>
