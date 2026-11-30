<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fakta Integritas</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #000; padding: 28px 34px; line-height: 1.6; }
    .org-header { width: 52%; text-align: center; margin-bottom: 8px; font-weight: 700; font-size: 13px; }
    .org-header .line2 { font-size: 12px; }
    .org-divider { width: 52%; border-bottom: 2px solid #000; margin-bottom: 34px; }
    .form-title { text-align: center; font-weight: 700; font-size: 14px; margin-bottom: 24px; letter-spacing: 0.5px; }
    .form-title .sub { font-size: 11px; font-weight: 600; margin-top: 2px; }

    .intro { margin-bottom: 12px; }
    table.identity { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
    table.identity td { padding: 3px 0; vertical-align: top; }
    table.identity .label { width: 165px; font-weight: 600; }
    table.identity .colon { width: 14px; text-align: center; }
    table.identity .value { border-bottom: 1px dotted #000; padding: 1px 4px; }

    .statement-list { margin: 12px 0 18px 20px; }
    .statement-list li { margin-bottom: 8px; text-align: justify; }

    .closing { text-align: justify; margin-bottom: 28px; }

    .sign-block { width: 100%; margin-top: 24px; }
    .sign-right { float: right; width: 250px; text-align: center; }
    .materai-box {
        display: inline-block;
        border: 1px dashed #666;
        padding: 8px 14px;
        font-size: 9px;
        color: #555;
        margin: 18px 0;
    }
    .clear { clear: both; }
</style>
</head>
<body>

<div class="org-header">
    <div>MARKAS BESAR TENTARA NASIONAL INDONESIA</div>
    <div class="line2">PUSAT MISI PEMELIHARAAN PERDAMAIAN</div>
</div>
<div class="org-divider"></div>

<div class="form-title">
    <div>PAKTA INTEGRITAS</div>
    <div class="sub">PERNYATAAN KOMITMEN DAN INTEGRITAS PERSONEL</div>
</div>

<p class="intro">Saya yang bertanda tangan di bawah ini:</p>

<table class="identity">
    <tr>
        <td class="label">Nama Lengkap</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Pangkat / Korps</td>
        <td class="colon">:</td>
        <td class="value">{{ trim(($personel->rank?->name ?? '-') . ' ' . ($personel->korps ?? '')) }}</td>
    </tr>
    <tr>
        <td class="label">NRP / NIP</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->nrp ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">NIK</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->nik ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Jabatan</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->position?->name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Kesatuan / Matra</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->branch?->name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="label">Alamat</td>
        <td class="colon">:</td>
        <td class="value">{{ $personel->address ?? '-' }}</td>
    </tr>
</table>

<p class="intro">Dengan ini menyatakan dengan sesungguhnya bahwa saya:</p>

<ol class="statement-list">
    <li>Berkomitmen untuk melaksanakan tugas dan tanggung jawab kedinasan dengan penuh integritas, jujur, disiplin, profesional, serta menjunjung tinggi kehormatan TNI dan PMPP TNI.</li>
    <li>Tidak akan melakukan praktik korupsi, kolusi, dan nepotisme (KKN), serta tidak meminta atau menerima suap, gratifikasi, atau imbalan dalam bentuk apa pun yang bertentangan dengan ketentuan peraturan perundang-undangan.</li>
    <li>Bersedia menjaga kerahasiaan data, informasi, serta dokumen kedinasan yang dipercayakan kepada saya dan tidak menyalahgunakannya untuk kepentingan pribadi maupun pihak lain.</li>
    <li>Menjamin bahwa seluruh data dan dokumen administrasi yang saya sampaikan adalah benar, sah, dan dapat dipertanggungjawabkan secara hukum.</li>
    <li>Apabila di kemudian hari saya terbukti melanggar pernyataan dalam Pakta Integritas ini, saya bersedia menerima sanksi disiplin maupun sanksi hukum sesuai ketentuan yang berlaku di lingkungan TNI.</li>
</ol>

<p class="closing">
    Demikian Pakta Integritas ini saya buat dengan sadar, tanpa paksaan dari pihak mana pun, untuk dipergunakan sebagaimana mestinya.
</p>

<div class="sign-block">
    <div class="sign-right">
        <div>Sentul, {{ now()->translatedFormat('d F Y') }}</div>
        <div>Yang Membuat Pernyataan,</div>
        <div class="materai-box">Materai<br>Rp 10.000</div>
        <div><strong><u>{{ $personel->name ?? '........................................' }}</u></strong></div>
        <div>{{ trim(($personel->rank?->name ?? '') . ($personel->nrp ? ' NRP ' . $personel->nrp : '')) }}</div>
    </div>
    <div class="clear"></div>
</div>

</body>
</html>
