<div>
    <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        {{-- <li class="breadcrumb-item active"><a href="javascript:void(0)">Home</a></li> --}}
                    </ol>
                </div>
            </div>
            <!-- row -->

            <div class="container-fluid">
            {{-- -awal isi content --}}
            ISI DASHBOARD DISINI {{ $satu }}
            <br>
            Waktu Server {{ $jam }}
            <br>
            {{-- Waktu Client {{ $waktuClient }} --}}
            <br>
            title {{ $title }}
            <div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <p>Jam Server: <span id="serverTime">{{ $jam }}</span></p>
                <p>Jam Client: <span id="clientTime">--:--:--</span></p>

            </div>
        </div>
    </div>

</div>


            {{-- - akhir isi content --}}
            </div>
            <!-- #/ container -->




</div>
@push('scripts')
<script>
    function updateClientTime() {
        document.getElementById('clientTime').innerText =
            new Date().toLocaleString('id-ID');
    }

    // ⬇️ INI LETAK function updateServerTime
    function updateServerTime() {
        fetch("{{ route('server.time') }}")
            .then(res => res.ok ? res.text() : '{{ $jam }}')
            .then(time => {
                document.getElementById('serverTime').innerText = time;
            })
            .catch(() => {
                document.getElementById('serverTime').innerText = '{{ $jam }}';
            });
    }

    updateClientTime();
    setInterval(updateClientTime, 1000);
    setInterval(updateServerTime, 1000);
</script>
@endpush


