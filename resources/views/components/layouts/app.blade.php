<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    {{-- <title> {{ 'Ditbinpers |' $title ??  }}</title> --}}
    <title>{{ 'Nominatif | ' . ($title ?? 'My App') }} </title>

    <!-- Favicon icon -->
    <link rel="icon" type="/assets/image/png" sizes="16x16" href="images/favicon.png">

        <!-- Custom Stylesheet -->
    <link href="/assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">

    <!-- Date picker plugins css -->
    <link href="/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet">
    

    <!-- Custom Stylesheet -->
    <link href="/assets/css/style.css?v={{ now()->timestamp }}" rel="stylesheet">
    <!-- Custom Stylesheet -->
    
    
    @livewireStyles
</head>
<body>


    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        @include('components.layouts.nav-header')
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        @include('components.layouts.header')
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        @include('components.layouts.sidebar')
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">

          {{ $slot }}
           

        </div>
        <!--**********************************
            Content body end
        ***********************************-->
        
        
        <!--**********************************
            Footer start
        ***********************************-->
        @include('components.layouts.footer')
        <!--**********************************
            Footer end
        ***********************************-->
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <script src="/assets/plugins/common/common.min.js?v={{ now()->timestamp }}"></script>
    <script src="/assets/js/custom.min.js?v={{ now()->timestamp }}"></script>
    <script src="/assets/js/settings.js?v={{ now()->timestamp }}"></script>
    <script src="/assets/js/gleek.js?v={{ now()->timestamp }}"></script>
    <script src="/assets/js/styleSwitcher.js?v={{ now()->timestamp }}"></script>
    <script>
        // Dropdown header (notifikasi/bell/profil) — saling eksklusif: klik satu, yang lain ditutup
        jQuery(document).on('click', '[data-toggle="dropdown"]', function (e) {
            e.stopPropagation();
            var $clicked = jQuery(this).closest('.icons');
            jQuery('.icons').removeClass('active');
            if (!$clicked.hasClass('active')) {
                $clicked.addClass('active');
            }
        });
        // Klik di luar dropdown menutup semua dropdown
        jQuery(document).on('click', function (e) {
            if (!jQuery(e.target).closest('.icons').length) {
                jQuery('.icons').removeClass('active');
            }
        });

        // Sembunyikan preloader setelah halaman selesai dimuat
        jQuery(window).on('load', function () {
            $('#preloader').fadeOut(500, function () {
                $('#main-wrapper').addClass('show');
            });
        });
        // Fallback agar preloader tak terus-menerus menutupi layar
        setTimeout(function () {
            $('#preloader').fadeOut(500);
            $('#main-wrapper').addClass('show');
        }, 3000);
    </script>

    <script src="/assets/plugins/moment/moment.js"></script>
    <script src="/assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    
    <!-- Date Picker Plugin JavaScript -->
    <script src="/assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>   
    <script src="/assets/js/plugins-init/form-pickers-init.js"></script>


   
    @livewireScripts
    @stack('scripts')
    
</body>
</html>
