@extends('layouts.websitemain')
@section('website-content')
@push('title')
<title>About | {{env('APP_NAME')}}</title>
@endpush
<!-- ======= About Us Page Header ======= -->
<section class="py-5 bg-dark text-white text-center">
    <div class="container" data-aos="fade-up">
        <h1 class="fw-bold">About Us</h1>
        <p class="lead mb-3">
            Discover the story behind
            <span class="fw-semibold">Rajasthan-Book</span> — your ultimate
            destination for sports insights, news, and analysis.
        </p>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="mb-0">
                    At Rajasthan-Book, we bring together passionate writers, analysts,
                    and fans to deliver accurate and engaging sports content. From
                    match breakdowns and player interviews to business trends and
                    expert opinions, we cover every angle of the sports world.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 3.1 Our Mission Statement -->
<section class="py-5 bg-white">
    <div class="container text-center" data-aos="fade-up">
        <h1 class="fw-bold text-uppercase mb-4">Our Mission</h1>
        <p class="lead text-muted mx-auto" style="max-width: 800px">
            Our mission is to deliver authentic, timely, and insightful sports
            news while building a vibrant community where fans can connect,
            compete, and celebrate their love for the game through interactive
            quizzes and engaging content experiences.
        </p>
    </div>
</section>

<!-- 3.2 Our Story -->
<section class="py-5">
    <div class="container" data-aos="fade-up">
        <h2 class="fw-bold text-uppercase text-center mb-5">Our Story</h2>
        <div class="row align-items-center gy-4">
            <div class="col-md-6">
                <img src="{{asset('websiteAssets/images/heroback.webp')}}" class="img-fluid rounded-4 shadow" alt="Our Story" />
            </div>
            <div class="col-md-6">
                <p class="text-muted fs-6 mb-3">
                    Founded with a passion for sports journalism and innovation,
                    Sports News & Updates began as a vision to bring fans closer to
                    the action. We started with a small team of sports enthusiasts
                    determined to create a platform that delivers real, verified news
                    and engaging experiences.
                </p>
                <p class="text-muted fs-6 mb-3">
                    Over the years, we’ve grown into a trusted hub for sports updates,
                    achieving milestones through dedication, credibility, and
                    cutting-edge storytelling.
                </p>
                <p class="text-muted fs-6">
                    Our team of experienced journalists, analysts, and developers work
                    relentlessly to ensure every report, quiz, and highlight is
                    accurate, timely, and meaningful for our audience.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 3.3 What We Offer -->
<section class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="fw-bold text-uppercase mb-5">What We Offer</h2>
        <div class="row g-4" data-aos="fade-up">
            <div class="col-md-3">
                <div class="card border-0 border-bottom border-dark border-5 shadow-sm h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="display-5 text-primary mb-3">
                            <i class="bi bi-newspaper"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Comprehensive Coverage</h5>
                        <p class="text-muted">
                            Latest sports updates, match analyses, and expert insights
                            from trusted sources.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 border-bottom border-dark border-5 shadow-sm h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="display-5 text-danger mb-3">
                            <i class="bi bi-controller"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Interactive Quizzes</h5>
                        <p class="text-muted">
                            Test your sports knowledge and compete with fans through fun
                            quiz games.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 border-bottom border-dark border-5 shadow-sm h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="display-5 text-success mb-3">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Community Engagement</h5>
                        <p class="text-muted">
                            Connect with like-minded sports fans and share your passion
                            for the game.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 border-bottom border-dark border-5 shadow-sm h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="display-5 text-warning mb-3">
                            <i class="bi bi-award"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Rewards & Recognition</h5>
                        <p class="text-muted">
                            Earn badges, climb leaderboards, and get featured for your
                            quiz achievements.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3.4 Join Our Community -->
<section class="py-5">
    <div class="container text-start">
        <h2 class="fw-bold text-uppercase mb-5">Join Our Community</h2>
        <div class="row g-4" data-aos="fade-up">
            <div class="col-md-4">
                <div class="card border-0 border-bottom border-primary border-5 shadow-lg h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="display-6 mb-3">📸</div>
                        <h5 class="fw-bold">Instagram</h5>
                        <p class="text-muted">
                            Follow us for daily highlights, behind-the-scenes content, and
                            quick updates.
                        </p>
                        <p class="fw-semibold text-primary">@SportsNewsUpdates</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 border-bottom border-primary border-5 shadow-lg h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="display-6 mb-3">✈️</div>
                        <h5 class="fw-bold">Telegram</h5>
                        <p class="text-muted">
                            Join our community for instant news, live match chats, and
                            exclusive content.
                        </p>
                        <p class="fw-semibold text-primary">t.me/SportsNewsHub</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 border-bottom border-primary border-5 shadow-lg h-100 rounded-4">
                    <div class="card-body p-4">
                        <div class="display-6 mb-3">▶️</div>
                        <h5 class="fw-bold">YouTube</h5>
                        <p class="text-muted">
                            Subscribe for video highlights, interviews, and quiz gameplay
                            videos.
                        </p>
                        <p class="fw-semibold text-primary">
                            YouTube.com/SportsNewsUpdates
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3.5 Our Values -->
<section class="py-5 bg-white">
    <div class="container text-center">
        <h2 class="fw-bold text-uppercase mb-5">Our Values</h2>
        <div class="row g-4" data-aos="fade-up">
            <div class="col-md-3">
                <div class="border-0 border-bottom border-primary border-5 rounded-4 p-4 h-100 shadow-sm">
                    <h5 class="fw-bold mb-2 text-primary">
                        <i class="bi bi-check-circle"></i> Accuracy
                    </h5>
                    <p class="text-muted">
                        We ensure all information is verified and reliable before
                        reaching our audience.
                    </p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border-0 border-bottom border-success border-5 rounded-4 p-4 h-100 shadow-sm">
                    <h5 class="fw-bold mb-2 text-success">
                        <i class="bi bi-lightning-charge"></i> Engagement
                    </h5>
                    <p class="text-muted">
                        We design interactive experiences to make fans feel part of
                        every story.
                    </p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border-0 border-bottom border-danger border-5 rounded-4 p-4 h-100 shadow-sm">
                    <h5 class="fw-bold mb-2 text-danger">
                        <i class="bi bi-people"></i> Community
                    </h5>
                    <p class="text-muted">
                        We believe in building meaningful connections among global
                        sports enthusiasts.
                    </p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border-0 border-bottom border-warning border-5 rounded-4 p-4 h-100 shadow-sm">
                    <h5 class="fw-bold mb-2 text-warning">
                        <i class="bi bi-lightbulb"></i> Innovation
                    </h5>
                    <p class="text-muted">
                        We use technology to deliver smarter, faster, and richer fan
                        experiences.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
