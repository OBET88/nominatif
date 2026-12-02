<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Unduh Nominatif</title>
    <style>
        body { margin: 0; padding: 1rem; min-height: 100vh; box-sizing: border-box; display: grid; place-items: center; background: #f4f6f9; font: 600 1rem system-ui, sans-serif; }
        main { display: flex; justify-content: center; flex-wrap: wrap; gap: .75rem; }
        a { display: block; padding: .8rem 1.25rem; border-radius: .45rem; color: white; text-decoration: none; }
        a:focus-visible { outline: 3px solid #17365d; outline-offset: 3px; }
        .pdf { background: #a52635; }
        .excel { background: #17664b; }
    </style>
</head>
<body>
    <main aria-label="Unduh Nominatif">
        <a class="pdf" href="{{ route('nominatif.download', ['format' => 'pdf', 'token' => $token]) }}">Unduh PDF</a>
        <a class="excel" href="{{ route('nominatif.download', ['format' => 'excel', 'token' => $token]) }}">Unduh Excel</a>
    </main>
</body>
</html>
