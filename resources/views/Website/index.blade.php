@extends('layouts.websitemain')
@vite('resources/js/app.js')
@section('website-content')
    @push('title')
        <title>Home | {{env('APP_NAME')}}</title>
    @endpush
    <!-- 2.2 Hero Section -->
    <section class="hero-section">
        <div class="container" data-aos="fade-up">
            <h1 class="display-4 fw-bold">
                Breaking: Team India Lifts the World Cup 2025!
            </h1>
            <p class="lead my-3">
                Catch the latest sports news, match highlights, and top quiz battles.
            </p>
            <a href="{{ route('user.dashboard') }}" target="_blank"
                class="btn btn-outline-light btn-lg mt-3 rounded-pill">Go to Quiz Dashboard</a>
        </div>
    </section>

    <!-- 2.3 Latest News Section -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Latest News</h2>
                <div>
                    <select class="form-select">
                        <option>All Sports</option>
                        <option>Cricket</option>
                        <option>Football</option>
                        <option>Basketball</option>
                        <option>Tennis</option>
                    </select>
                </div>
            </div>

            <div class="row g-4" data-aos="fade-up">
                <!-- News Card -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-lg border-0 rounded-4 overflow-hidden news-card">
                        <div class="position-relative">
                            <img src="{{asset('websiteAssets/images/news.jpeg')}}" class="card-img-top img-fluid"
                                alt="news" />
                            <span
                                class="badge bg-light text-black position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                                Cricket
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold mt-2">
                                India seals thrilling win against Australia
                            </h5>
                            <p class="card-text text-muted mb-3">
                                An incredible finish as India clinches victory in the last
                                over...
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Nov 5, 2025</small>
                                <a href="#" class="btn btn-outline-dark btn-sm rounded-pill">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- News Card -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-lg border-0 rounded-4 overflow-hidden news-card">
                        <div class="position-relative">
                            <img src="{{asset('websiteAssets/images/news.jpeg')}}" class="card-img-top img-fluid"
                                alt="news" />
                            <span
                                class="badge bg-light text-black position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                                Cricket
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold mt-2">
                                India seals thrilling win against Australia
                            </h5>
                            <p class="card-text text-muted mb-3">
                                An incredible finish as India clinches victory in the last
                                over...
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Nov 5, 2025</small>
                                <a href="#" class="btn btn-outline-dark btn-sm rounded-pill">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- News Card -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-lg border-0 rounded-4 overflow-hidden news-card">
                        <div class="position-relative">
                            <img src="{{asset('websiteAssets/images/news.jpeg')}}" class="card-img-top img-fluid"
                                alt="news" />
                            <span
                                class="badge bg-light text-black position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                                Cricket
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold mt-2">
                                India seals thrilling win against Australia
                            </h5>
                            <p class="card-text text-muted mb-3">
                                An incredible finish as India clinches victory in the last
                                over...
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Nov 5, 2025</small>
                                <a href="#" class="btn btn-outline-dark btn-sm rounded-pill">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button class="btn btn-outline-dark">Load More</button>
            </div>
        </div>
    </section>

    <!-- 2.4 Community Highlights -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <!-- Section Title -->
            <h2 class="fw-bold mb-5 text-uppercase">Community Highlights</h2>

            <!-- Highlight Cards -->
            <div class="row g-4" data-aos="fade-up">
                <div class="col-md-4">
                    <div class="card border-0 border-bottom border-dark border-5 shadow-sm rounded-0 h-100 bg-white p-4">
                        <div class="card-body">
                            <div class="display-6 mb-3">🏅</div>
                            <h5 class="fw-bold">Top Player: Rahul Sharma</h5>
                            <p class="text-muted">Scored 985 points this week!</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 border-bottom border-dark border-5 shadow-sm rounded-0 h-100 bg-white p-4">
                        <div class="card-body">
                            <div class="display-6 mb-3">🔥</div>
                            <h5 class="fw-bold">Recent Achievement</h5>
                            <p class="text-muted">
                                “Quiz Legend” badge unlocked by 12 players this week!
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 border-bottom border-dark border-5 shadow-sm rounded-0 h-100 bg-white p-4">
                        <div class="card-body">
                            <div class="display-6 mb-3">🎯</div>
                            <h5 class="fw-bold">Join the Quiz Battle</h5>
                            <p class="text-muted">
                                Compete in live quizzes and climb the leaderboard.
                            </p>
                            <a href="#" class="btn btn-dark mt-2 rounded-pill px-4">
                                Join Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="mt-5">
                <h6 class="text-uppercase text-secondary fw-semibold">
                    Follow us on social media
                </h6>
                <div class="d-flex justify-content-center gap-4 mt-3">
                    <a href="#" class="text-dark fs-4"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-dark fs-4"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-dark fs-4"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-dark fs-4"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>
    </section>
@endsection