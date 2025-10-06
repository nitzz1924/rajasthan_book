<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr" data-bs-theme="light"
  data-color-theme="Blue_Theme" data-layout="horizontal" data-boxed-layout="boxed" data-card="shadow">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />

  <title>Admin - Land-Squire</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <!-- Styles -->
  @livewireStyles
  <!-- Required meta tags -->

  <!-- Favicon icon-->
  <link rel="shortcut icon" href="{{asset('adminAssets/images/greenlogo.png')}}">

  <!-- Core Css -->
  <link rel="stylesheet" href="{{ asset('adminAssets/css/styles.css') }}" />
  <!-- Owl Carousel  -->
  <link rel="stylesheet" href="{{ asset('adminAssets/css/owl.carousel.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-material-datetimepicker/2.7.1/css/bootstrap-material-datetimepicker.min.css">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('adminAssets/css/dataTables.bootstrap5.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('adminAssets/css/dropzone.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('adminAssets/css/quill.snow.css') }}" />
  <link rel="stylesheet" href="{{ asset('adminAssets/css/owl.carousel.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('adminAssets/css/daterangepicker.css') }}" />
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css">



</head>

<body>


  <div id="main-wrapper">
    <aside class="left-sidebar with-vertical">
      <div>
        <!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="../horizontal/index.html" class="text-nowrap logo-img">
            <img src="../assets/images/logos/dark-logo.svg" class="dark-logo" alt="Logo-Dark" />
            <img src="../assets/images/logos/light-logo.svg" class="light-logo" alt="Logo-light" />
          </a>
          <a href="javascript:void(0)" class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none">
            <i class="ti ti-x"></i>
          </a>
        </div>

        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Menu</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ Route('dashboard') }}" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-grid"></i>
                </span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ Route('admin.users') }}" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-grid"></i>
                </span>
                <span class="hide-menu">All Users</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ Route('admin.addgames') }}" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-grid"></i>
                </span>
                <span class="hide-menu">All Games</span>
              </a>
            </li>
          </ul>
        </nav>

        <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
          <div class="hstack gap-3">
            <div class="john-img">
              <img src="../assets/images/profile/user-1.jpg" class="rounded-circle" width="40" height="40"
                alt="modernize-img" />
            </div>
            <div class="john-title">
              <h6 class="mb-0 fs-4 fw-semibold">Mathew</h6>
              <span class="fs-2">Designer</span>
            </div>
            <button class="border-0 bg-transparent text-primary ms-auto" tabindex="0" type="button" aria-label="logout"
              data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="logout">
              <i class="ti ti-power fs-6"></i>
            </button>
          </div>
        </div>

        <!-- ---------------------------------- -->
        <!-- Start Vertical Layout Sidebar -->
        <!-- ---------------------------------- -->
      </div>
    </aside>
    <div class="page-wrapper">
      @include('livewire.admin.adminheader')
      @stack('title')
      <div class="body-wrapper">
        {{ $slot }}
      </div>
    </div>
  </div>
  {{-- <div class="dark-transparent sidebartoggler"></div> --}}
  <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.all.min.js"></script>


  <!-- Import Js Files -->
  <script src="{{ asset('adminAssets/js/vendor.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/simplebar.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/app.init.js') }}"></script>
  <script src="{{ asset('adminAssets/js/theme.js') }}"></script>
  {{-- Horizontal layout scripts --}}

  <script src="{{ asset('adminAssets/js/app.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('adminAssets/js/dropzone.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/quill.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/quill-init.js') }}"></script>


  <script src="{{ asset('adminAssets/js/iconify-icon.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/apexcharts.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/dashboard.js') }}"></script>
  <script src="{{ asset('adminAssets/js/select2.full.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/select2.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/select2.init.js') }}"></script>
  <script src="{{ asset('adminAssets/js/jquery.dataTables.min.js') }}"></script>


  <script src="https://cdn.jsdelivr.net/npm/@tabler/icons@1.74.0/icons-react/dist/index.umd.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
  <script src="{{ asset('adminAssets/js/moment.min.js') }}"></script>
  <script
    src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-material-datetimepicker/2.7.1/js/bootstrap-material-datetimepicker.min.js"></script>
  <script src="{{ asset('adminAssets/js/material-datepicker-init.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

  <script src="{{ asset('adminAssets/js/datatable-advanced.init.js') }}"></script>
  <script src="{{ asset('adminAssets/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/productDetail.js') }}"></script>
  <script src="{{ asset('adminAssets/js/daterangepicker.js') }}"></script>
  <script src="{{ asset('adminAssets/js/daterangepicker-init.js') }}"></script>
  <script src="{{ asset('adminAssets/js/jquery-ui.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/kanban.js') }}"></script>
  <script src="{{ asset('adminAssets/js/map.js') }}"></script>
  <script src="{{ asset('adminAssets/js/bootstarpvalidation.js') }}"></script>
  <script src="{{ asset('adminAssets/js/custom-validation-init.js') }}"></script>

  <script src="https://rawgit.com/Logicify/jquery-locationpicker-plugin/master/dist/locationpicker.jquery.js"></script>
  <script src="https://cdnjs.com/libraries/Chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
  <script>
    $('.floating-labels .form-control').on('focus blur', function (e) {
      $(this).parents('.form-group').toggleClass('focused', (e.type === 'focus' || this.value.length > 0));
    }).trigger('blur');

  </script>
  <script src="{{ asset('adminAssets/js/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('adminAssets/js/datatable-basic.init.js') }}"></script>


</body>

</html>