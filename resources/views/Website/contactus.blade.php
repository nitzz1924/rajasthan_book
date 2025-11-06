@extends('layouts.websitemain')
@section('website-content')
@push('title')
<title>Contact Us | {{env('APP_NAME')}}</title>
@endpush

<!-- ======= Page Header ======= -->
<section class="py-5 bg-dark text-white text-center">
    <div class="container" data-aos="fade-up">
        <h1 class="fw-bold">Contact Us</h1>
        <p class="lead mb-0">
            We’d love to hear from you! Get in touch with our team below.
        </p>
    </div>
</section>

<!-- ======= Contact Form & Info Section ======= -->
<section class="py-5">
    <div class="container">
        <div class="row g-4" data-aos="fade-up">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 border-bottom pb-2">
                            Send Us a Message
                        </h4>
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="Enter your name" required />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" placeholder="example@email.com" required />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" placeholder="+91 9876543210" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subject <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="Subject" required />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Message Type <span class="text-danger">*</span></label>
                                    <select class="form-select" required>
                                        <option selected disabled>Select Message Type</option>
                                        <option>General Inquiry</option>
                                        <option>Technical Support</option>
                                        <option>Content Suggestion</option>
                                        <option>Partnership Opportunity</option>
                                        <option>Advertising</option>
                                        <option>Report an Issue</option>
                                        <option>Feedback</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea rows="5" class="form-control" placeholder="Type your message..." required></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-dark rounded-pill px-4">
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3 border-bottom pb-2">Get in Touch</h4>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2">
                                <i class="bi bi-envelope-fill text-primary me-2"></i>
                                Email:
                                <a href="mailto:contact@sportsnewsupdates.com" class="text-decoration-none">contact@sportsnewsupdates.com</a>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-headset text-success me-2"></i>
                                Support:
                                <a href="mailto:support@sportsnewsupdates.com" class="text-decoration-none">support@sportsnewsupdates.com</a>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-clock-fill text-warning me-2"></i>
                                Business Hours: Monday – Friday, 9:00 AM – 6:00 PM
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-hourglass-split text-danger me-2"></i>
                                Response Time: Within 24–48 hours
                            </li>
                        </ul>

                        <h5 class="fw-bold border-bottom pb-2 mb-3">Connect With Us</h5>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#" class="text-decoration-none text-dark d-flex align-items-center">
                                <i class="bi bi-instagram fs-4 text-danger me-2"></i>
                                Instagram
                                <span class="badge bg-light text-dark ms-2">15K+</span>
                            </a>
                            <a href="#" class="text-decoration-none text-dark d-flex align-items-center">
                                <i class="bi bi-telegram fs-4 text-primary me-2"></i>
                                Telegram
                                <span class="badge bg-light text-dark ms-2">8K+</span>
                            </a>
                            <a href="#" class="text-decoration-none text-dark d-flex align-items-center">
                                <i class="bi bi-youtube fs-4 text-danger me-2"></i> YouTube
                                <span class="badge bg-light text-dark ms-2">25K+</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= FAQ Section ======= -->
<section class="py-5 bg-white border-top">
    <div class="container">
        <h3 class="fw-bold text-center mb-4">Frequently Asked Questions</h3>
        <div class="accordion shadow-sm" id="faqAccordion" data-aos="fade-up">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        How do I register for quiz games?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Simply sign up on our dashboard and navigate to the quiz section
                        to start participating in ongoing contests.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        How does the points system work?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Points are awarded based on accuracy and speed of your quiz
                        responses. Top scorers earn rewards each week.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Can I suggest quiz topics?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Absolutely! You can submit quiz ideas via our “Content
                        Suggestion” form option in the contact section.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                        How often is content updated?
                    </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Our editorial team updates the platform daily with new articles,
                        stats, and quizzes.
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                        What sports do you cover?
                    </button>
                </h2>
                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        We cover Cricket, Football, Basketball, Tennis, and major global
                        sporting events.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
