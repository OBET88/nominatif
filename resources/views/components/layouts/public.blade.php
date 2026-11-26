<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Registrasi Personel' }}</title>
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon.png">
    <link href="/assets/css/style.css?v={{ now()->timestamp }}" rel="stylesheet">
    <link href="/assets/plugins/select2/css/select2.min.css" rel="stylesheet">
    @livewireStyles
    <style>
        /* Keep the public registration form contained without affecting back-office pages. */
        .qr-register-container {
            min-width: 0;
        }

        .qr-register-container .container {
            max-width: 1080px;
        }

        .qr-register-card {
            width: 100%;
        }

        .qr-register-steps {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: .5rem;
        }

        .qr-register-steps span {
            min-width: 0;
            text-align: center;
            line-height: 1.25;
        }

        .qr-register-card .form-group.row {
            margin-bottom: 1rem;
        }

        .qr-register-card .select2-container {
            max-width: 100%;
        }

        .qr-register-card .table {
            table-layout: fixed;
        }

        .qr-register-card .table th,
        .qr-register-card .table td {
            overflow-wrap: anywhere;
        }

        .qr-register-actions {
            gap: .75rem;
        }

        @media (max-width: 767.98px) {
            .qr-register-container {
                align-items: flex-start !important;
                padding-top: .75rem !important;
                padding-bottom: 1.5rem !important;
            }

            .qr-register-container .container {
                padding-right: .75rem;
                padding-left: .75rem;
            }

            .qr-register-card .card-header {
                padding: 1.25rem 1rem 1rem !important;
            }

            .qr-register-card .card-body {
                padding: 1.25rem 1rem !important;
            }

            .qr-register-card .form-group.row {
                margin-bottom: .9rem;
            }

            .qr-register-card .form-group.row > label {
                padding-bottom: .35rem;
            }

            .qr-register-card .table th {
                width: 40% !important;
            }
        }

        @media (max-width: 575.98px) {
            .qr-register-card .card-header h3 {
                font-size: 1.15rem;
            }

            .qr-register-steps {
                gap: .2rem;
            }

            .qr-register-steps span {
                font-size: .68rem;
            }

            .qr-register-card .progress {
                margin-bottom: .75rem !important;
            }

            .qr-register-actions,
            .qr-register-actions > .d-flex {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
            }

            .qr-register-actions .btn {
                width: 100%;
            }

            .qr-register-card .alert {
                padding: .75rem;
            }

            .qr-register-card .table-sm th,
            .qr-register-card .table-sm td {
                padding: .35rem .25rem;
                font-size: .78rem;
            }
        }
    </style>
</head>

<body class="h-100">
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div>

    {{-- Public layout tanpa sidebar/header --}}
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10 col-md-12">
                {{ $slot }}
            </div>
        </div>
    </div>

    <script src="/assets/plugins/common/common.min.js"></script>
    <script src="/assets/plugins/select2/js/select2.full.min.js"></script>
    <script src="/assets/js/custom.min.js"></script>
    <script src="/assets/js/settings.js"></script>
    <script src="/assets/js/gleek.js"></script>
    <script src="/assets/js/styleSwitcher.js"></script>

    @livewireScripts
    <script>
        // Sembunyikan preloader setelah halaman selesai dimuat
        jQuery(window).on('load', function () {
            $('#preloader').fadeOut(500);
        });
        // Fallback agar preloader tak terus-menerus menutupi layar
        setTimeout(function () {
            $('#preloader').fadeOut(500);
        }, 3000);
    </script>
    @stack('scripts')
</body>

</html>
