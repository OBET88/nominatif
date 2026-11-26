<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Formulir KTA-K</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; padding: 24px; line-height: 1.5; }
    .org-header { width: 48%; text-align: center; margin-bottom: 8px; font-weight: 700; font-size: 13px; }
    .org-header .line2 { font-size: 12px; }
    .org-divider { width: 48%; border-bottom: 2px solid #000; margin-bottom: 76px; }
    .form-title { text-align: center; font-weight: 700; font-size: 12px; margin-bottom: 28px; }
    .form-title .sub { font-size: 11px; }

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
    table.fields .value .dots {
        color: #999;
        letter-spacing: 1px;
    }
    .radio-group { font-size: 10px; }
    .radio-group span { margin-right: 4px; }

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
    .instruction { margin-top: 28px; }
    .instruction .instruction-text { font-weight: normal; padding-left: 0; }

    .page-break { page-break-before: always; }
</style>
</head>
<body>

<!-- Header -->
<div class="org-header">
    <div>MARKAS BESAR TENTARA NASIONAL INDONESIA</div>
    <div class="line2">PUSAT MISI PEMELIHARAAN PERDAMAIAN</div>
</div>
<div class="org-divider"></div>

<!-- Title -->
<div class="form-title">
    <div>FORMULIR PERMOHONAN PEMBUATAN</div>
    <div>KARTU TANDA ANGGOTA KELUARGA (KTA-K)</div>
</div>

<!-- Fields -->
<table class="fields">
    <tr>
        <td class="num">1.</td>
        <td class="label">Nama Istri</td>
        <td class="colon">:</td>
        <td class="value">{{ $namaIstri ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">2.</td>
        <td class="label">Nama Suami (#)</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->name ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">3.</td>
        <td class="label">Pangkat / NRP (#)</td>
        <td class="colon">:</td>
        <td class="value">
            {{ ($personel->rank?->name ? $personel->rank->name . ' / ' : '') . ($personel->nrp ?? '') }}
        </td>
    </tr>
    <tr>
        <td class="num">4.</td>
        <td class="label">Jabatan (#)</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->position?->name ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">5.</td>
        <td class="label">Kesatuan (#)</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->branch?->name ?? '' }}</td>
    </tr>
    <tr>
        <td class="num">6.</td>
        <td class="label">Agama / Alamat</td>
        <td class="colon">:</td>
        <td class="value">
            {{ $personel->religion?->name ? $personel->religion->name : '....' }}
            @if($personel->address) / {{ $personel->address }} @endif
        </td>
    </tr>
</table>

<table class="fields" style="margin-top:12px;">
    <tr>
        <td class="num">7.</td>
        <td class="label">Tempat / Tgl Lahir</td>
        <td class="colon">:</td>
        <td class="value">
            {{ $personel->place_of_birth ? $personel->place_of_birth : '....' }}
            @if($personel->date_of_birth)
                / {{ \Carbon\Carbon::parse($personel->date_of_birth)->format('d/m/Y') }}
            @else
                / ....
            @endif
        </td>
    </tr>
    <tr>
        <td class="num">8.</td>
        <td class="label">Nama Orang tua</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="num">9.</td>
        <td class="label">Tinggi Badan</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="num">10.</td>
        <td class="label">Berat Badan</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="num">11.</td>
        <td class="label">Mata</td>
        <td class="colon">:</td>
        <td class="value">
            <div class="radio-group">
                <span>Hitam</span> / <span>Cokelat</span> / <span>Biru (*)</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="num">12.</td>
        <td class="label">Rambut</td>
        <td class="colon">:</td>
        <td class="value">
            <div class="radio-group">
                <span>Lurus</span> / <span>Bergelombang</span> / <span>Ikal (*)</span>
            </div>
        </td>
    </tr>
    <tr>
        <td class="num">13.</td>
        <td class="label">Golongan Darah</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="num">14.</td>
        <td class="label">Tempat Nikah (Kota)</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
    <tr>
        <td class="num">15.</td>
        <td class="label">Nomor Surat Nikah</td>
        <td class="colon">:</td>
        <td class="value"></td>
    </tr>
</table>

<table class="fields instruction">
    <tr>
        <td class="num">16.</td>
        <td colspan="3" class="instruction-text">Menyertakan Foto gandeng (Suami kanan, Istri kiri), Suami berpakaian PDH, Istri berpakaian IKKT, background merah ukuran 3 X 4 sebanyak 2 (dua) lembar.</td>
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
    <div class="fn">(#) <span class="underline">Di isli data suami</span></div>
</div>

</body>
</html>
