<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <!-- Favicon -->
    <link href="{{asset('UserPanelAssets/images/favicon.png')}}" rel="shortcut icon">

    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&amp;family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="{{asset('UserPanelAssets/css/all.min.css')}}" rel="stylesheet">
    <link href="{{asset('UserPanelAssets/css/bootstrap-icons.css')}}" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{asset('UserPanelAssets/lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
    <link href="{{asset('UserPanelAssets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css')}}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{asset('UserPanelAssets/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Stylesheet -->
    <link href="{{asset('UserPanelAssets/css/master.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css">

</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        @include('layouts.UserPanelMainLayouts.sidebar')
        <div class="content">
            @include('layouts.UserPanelMainLayouts.navbar')
            @yield('user-panel-content')
            @stack('title')
        </div>
    </div>
    <!-- Libraries -->
    <script src="{{asset('UserPanelAssets/js/jquery-3.4.1.min.js')}}"></script>
    <script src="{{asset('UserPanelAssets/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('UserPanelAssets/lib/chart/chart.min.js')}}"></script>
    <script src="{{asset('UserPanelAssets/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('UserPanelAssets/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('UserPanelAssets/lib/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="{{asset('UserPanelAssets/lib/tempusdominus/js/moment.min.js')}}"></script>
    <script src="{{asset('UserPanelAssets/lib/tempusdominus/js/moment-timezone.min.js')}}"></script>
    <script src="{{asset('UserPanelAssets/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js')}}"></script>

    <!-- Main -->
    <script src="{{asset('UserPanelAssets/js/master.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
