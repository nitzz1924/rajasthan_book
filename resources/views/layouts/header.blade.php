<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/logo/logo.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="bg-dark">
    <header>
        <!-- place navbar here -->
        <nav class="navbar navbar-expand-lg navbar-light  nav-border ">
            <div class="container ">
                <a class="navbar-brand" href="#">
                    <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Logo1" class="img-fluid logo">
                </a>
                <button class="navbar-toggler ms-auto text-white" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon text-white"></span>
                </button>
                <div class="collapse navbar-collapse ps-lg-5" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto gap-lg-4 mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link text-white" aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="#">License</a>
                        </li>
                    </ul>

                </div>
                <div class="d-flex ms-auto">
                    @if (Auth::guard('customer')->check())
                        <a href="{{ url('/logout') }}" class="btn btn-primary">Logout</a>
                    @else
                        <a href="{{ url('/register') }}" class="btn btn-primary">Register</a>
                    @endif
                </div>
        </nav>
    </header>
    <main>

        @yield('website-main-content')
    </main>
    <footer>
        <!-- place footer here -->

    </footer>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11.13.2/dist/sweetalert2.all.min.js"></script>
    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>


</body>

</html>