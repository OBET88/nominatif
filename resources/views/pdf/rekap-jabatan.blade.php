<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Jabatan</title>
</head>
<body>
   <h2>Rekap Jabatan per Department</h2>

@foreach($departments as $department)
    <h3>{{ $department->name }}</h3>
    <ul>
        @foreach($department->position as $pos)
            <li>{{ $pos->name }}</li>
        @endforeach
    </ul>
@endforeach

</body>
</html>
