@extends('layouts.websitemain')
@section('website-content')
@push('title')
<title>Blogs | {{env('APP_NAME')}}</title>
@endpush
<!-- ======= Blog Page Header ======= -->
<section class="py-5 bg-dark text-white text-center">
    <div class="container" data-aos="fade-up">
        <h1 class="fw-bold">Our Blog</h1>
        <p class="lead mb-3">
            Latest sports stories, match analyses, and player insights — all in
            one place.
        </p>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="mb-0">
                    Stay updated with expert opinions, tournament coverage, and
                    exclusive interviews. Dive deep into the world of sports through
                    our curated articles and explore new perspectives daily.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ======= Featured Article Section ======= -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center" data-aos="fade-up">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="{{asset('websiteAssets/images/heroback.webp')}}" class="img-fluid rounded" alt="Featured Article" />
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h2 class="fw-bold mb-3">
                            Inside the Epic Final: A Complete Match Analysis
                        </h2>
                        <p class="text-muted mb-3">
                            By <strong>John Doe</strong> | June 15, 2025 |
                            <i class="bi bi-clock"></i> 6 min read
                        </p>
                        <p>
                            In this in-depth analysis, we break down every play that
                            defined the championship final and shaped the future of the
                            league...
                        </p>
                        <a href="#" class="btn btn-dark rounded-pill">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="border-bottom py-3">
    <div class="container">
        <div class="row gy-2 align-items-center">
            <div class="col-md-8"></div>
            <div class="col-md-4"></div>
        </div>
    </div>
</section>

<!-- ======= Blog Grid + Sidebar ======= -->
<section class="py-5">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <!-- Blog Grid -->
            <div class="col-lg-8">
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <!-- Blog Card -->
                    <div class="col">
                        <div class="card shadow-sm border-0 rounded-4 overflow-hidden news-cardblog">
                            <div class="position-relative">
                                <img src="{{asset('websiteAssets/images/blog.jpeg')}}" class="card-img-top img-fluid" alt="news" />
                                <span class="badge bg-light text-black position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                                    Cricket
                                </span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold mt-2">
                                    Player Spotlight: Rising Star of 2025
                                </h5>
                                <p class="card-text text-muted mb-3">
                                    An incredible finish as India clinches victory in the last
                                    over...
                                </p>
                                <div class="d-flex justify-content-around align-items-center">
                                    By Jane Smith | <i class="bi bi-clock"></i> 4 min read
                                    <a href="#" class="btn btn-outline-dark btn-sm rounded-pill">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card shadow-sm border-0 rounded-4 overflow-hidden news-cardblog">
                            <div class="position-relative">
                                <img src="{{asset('websiteAssets/images/blog.jpeg')}}" class="card-img-top img-fluid" alt="news" />
                                <span class="badge bg-light text-black position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                                    Cricket
                                </span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold mt-2">
                                    Player Spotlight: Rising Star of 2025
                                </h5>
                                <p class="card-text text-muted mb-3">
                                    An incredible finish as India clinches victory in the last
                                    over...
                                </p>
                                <div class="d-flex justify-content-around align-items-center">
                                    By Jane Smith | <i class="bi bi-clock"></i> 4 min read
                                    <a href="#" class="btn btn-outline-dark btn-sm rounded-pill">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add more cards as needed -->
                </div>

                <!-- Pagination -->
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link">Prev</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 80px">
                    <!-- Sidebar Card Wrapper -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <!-- Popular Posts -->
                            <div class="mb-4">
                                <h5 class="fw-bold border-bottom pb-2">Popular Posts</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item px-0">
                                        <a href="#" class="text-decoration-none text-dark d-block">
                                            10 Greatest Finals in Sports History
                                        </a>
                                    </li>
                                    <li class="list-group-item px-0">
                                        <a href="#" class="text-decoration-none text-dark d-block">
                                            The Evolution of Sports Analytics
                                        </a>
                                    </li>
                                    <li class="list-group-item px-0">
                                        <a href="#" class="text-decoration-none text-dark d-block">
                                            Athlete Diets That Changed the Game
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- Recent Posts -->
                            <div class="mb-4">
                                <h5 class="fw-bold border-bottom pb-2">Recent Posts</h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item px-0">
                                        <a href="#" class="text-decoration-none text-dark d-block">
                                            Tournament Predictions: Season 2025
                                        </a>
                                    </li>
                                    <li class="list-group-item px-0">
                                        <a href="#" class="text-decoration-none text-dark d-block">
                                            Behind the Scenes: Team Strategies
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- Categories -->
                            <div class="mb-4">
                                <h5 class="fw-bold border-bottom pb-2">Categories</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="#" class="badge bg-primary text-decoration-none">Match Analysis</a>
                                    <a href="#" class="badge bg-success text-decoration-none">Player Spotlights</a>
                                    <a href="#" class="badge bg-warning text-dark text-decoration-none">Opinion Pieces</a>
                                    <a href="#" class="badge bg-info text-dark text-decoration-none">Sports Business</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm rounded-4 mt-4">
                        <div class="card-body p-4">
                            <!-- Newsletter Signup -->
                            <div class="mb-4">
                                <h5 class="fw-bold border-bottom pb-2">
                                    Newsletter Signup
                                </h5>
                                <form class="mt-3">
                                    <div class="input-group">
                                        <input type="email" class="form-control" placeholder="Enter your email" aria-label="Email" />
                                        <button class="btn btn-primary" type="submit">
                                            Subscribe
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Quiz Promotion -->
                            <div class="card text-center border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-1">Test Your Knowledge!</h6>
                                    <p class="small mb-3 text-muted">
                                        Take our Sports Quiz now and earn points!
                                    </p>
                                    <a href="#" class="btn btn-outline-dark rounded-pill btn-sm">Go to Dashboard</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
