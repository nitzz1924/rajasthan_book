<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('websiteAssets/css/customstyle.css')}}" />
    @vite('resources/js/app.js')
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-light navbar-light py-3">
        <div class="container">
            <a class="navbar-brand" href="{{route('web.home')}}">🏆 Rajasthan-Book</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteNamed('web.home') ? 'active' : '' }}"
                            href="{{route('web.home')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteNamed('web.about') ? 'active' : '' }}"
                            href="{{route('web.about')}}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteNamed('web.blogs') ? 'active' : '' }}"
                            href="{{route('web.blogs')}}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteNamed('web.contact') ? 'active' : '' }}"
                            href="{{route('web.contact')}}">Contact Us</a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="#">Quiz Dashboard</a>
                    </li> --}}
                </ul>

                <form class="d-flex me-3">
                    <input class="form-control me-2" type="search" placeholder="Search news..." />
                    <button class="btn btn-outline-dark" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                <div>
                    <a href="{{ route('user.login') }}" target="_blank" class="btn btn-outline-dark me-2">Login</a>
                    <a href="{{ route('user.registration') }}" target="_blank" class="btn btn-outline-dark">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="page-content">
        @yield('website-content')
        @stack('title')
    </div>


    <footer class="bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row gy-4" data-aos="fade-up">
                <!-- Brand & About -->
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">🏆 Sports News & Updates</h5>
                    <p class="small text-secondary">
                        Stay up to date with the latest sports headlines, match analyses,
                        and quiz challenges. Join our growing community of passionate
                        fans!
                    </p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="text-light fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light fs-5"><i class="bi bi-telegram"></i></a>
                        <a href="#" class="text-light fs-5"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-3">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li>
                            <a href="{{route('web.home')}}"
                                class="text-decoration-none text-secondary d-block mb-2">Home</a>
                        </li>
                        <li>
                            <a href="{{route('web.about')}}"
                                class="text-decoration-none text-secondary d-block mb-2">About Us</a>
                        </li>
                        <li>
                            <a href="{{route('web.blogs')}}"
                                class="text-decoration-none text-secondary d-block mb-2">Blog</a>
                        </li>
                        <li>
                            <a href="{{route('web.contact')}}"
                                class="text-decoration-none text-secondary d-block mb-2">Contact Us</a>
                        </li>
                        {{-- <li>
                            <a href="#" class="text-decoration-none text-secondary d-block">Quiz Dashboard</a>
                        </li> --}}
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="col-md-5">
                    <h5 class="fw-bold mb-3">Subscribe to Our Newsletter</h5>
                    <p class="small text-secondary">
                        Get the latest updates, match insights, and quiz announcements
                        directly in your inbox.
                    </p>
                    <form class="d-flex">
                        <input type="email" class="form-control me-2" placeholder="Enter your email" required />
                        <button class="btn btn-primary" type="submit">Subscribe</button>
                    </form>
                </div>
            </div>

            <hr class="border-secondary my-4" />

            <!-- Bottom Links -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center" data-aos="fade-up">
                <small class="text-secondary mb-2 mb-md-0">
                    © 2025 Sports News & Updates. All Rights Reserved.
                </small>
                <div>
                    <a href="#" class="text-decoration-none text-secondary me-3">Privacy Policy</a>
                    <a href="#" class="text-decoration-none text-secondary">Terms of Use</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000
            , once: true
        });

    </script>
</body>

</html>