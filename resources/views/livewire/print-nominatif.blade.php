<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <div class="container mt-4">
    <h2>Rekap Jabatan per Department</h2>

    <button wire:click="export" class="btn btn-danger mb-3">Export PDF</button>

    @foreach($departments as $dept)
        <h4>{{ $dept->nama }}</h4>
        <ol>
            @foreach($dept->jabatans as $jab)
                <li>{{ $jab->jab }}</li>
            @endforeach
        </ol>
    @endforeach
</div>
 
</div>
