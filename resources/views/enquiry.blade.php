@extends('index')

@section('meta')
    <title>Enquiry – EJCET AI | Ask Us Anything</title>
    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://ejcet.ai/enquiry">
@endsection

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
    }

    .hero {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
            url('https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=1600&auto=format&fit=crop') center/cover no-repeat;
        color: #fff;
        padding: 80px 0;
    }

    .hero1 {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
            url('https://www.brookings.edu/wp-content/uploads/2024/12/college-study-group.jpg?quality=75&w=1500') center/cover no-repeat;
        color: #ffff;
        height: 100%;
        /* color: #1368a6; */
        padding: 80px 0;
    }

    .hero2 {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
            url('https://www.newmetrics.net/files/uploads/2023/08/Student-Experience-Cover-2-1536x613.jpg') center/cover no-repeat;
        color: #ffff;
        height: 100%;
        /* color: #1368a6; */
        padding: 80px 0;
    }

    .highlight {
        color: #ffc107;
    }

    .form-box {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .stats-box {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .feature-box {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .cta {
        background: #0d6efd;
        color: #fff;
        padding: 40px 0;
        text-align: center;
    }
</style>

@section('content')
    <main>

        <section class="section-row ">

            <!-- HERO SECTION -->
            <section class="hero">
                <div class="container">
                    <div class="row align-items-center">

                        <!-- LEFT CONTENT -->
                        <div class="col-lg-7">
                            <h1 class="fw-bold">
                                India's Gateway to <span class="highlight">Top-Tier Education</span>
                            </h1>

                            <p class="mt-3">
                                One Exam. <strong>5000+ Seats</strong>. <strong>1500+ Colleges</strong>
                            </p>

                            <ul class="list-unstyled mt-3">
                                <li>✅ 100% Scholarship Opportunity</li>
                                <li>✅ Single Exam – Multiple Colleges</li>
                                <li>✅ Admission Assistance Included</li>
                            </ul>

                            <div class="mt-4">
                                <span class="badge bg-warning text-dark p-2">⚡ Registration For EJCET 2026 is Live</span>
                                <span class="ms-3 text-warning fw-bold">Only Few Seats Left!</span>
                            </div>
                        </div>

                        <!-- FORM -->
                        <div class="col-lg-5 mt-4 mt-lg-0">
                            <div class="form-box">
                                <div id="ee-form-2"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


            {{-- <section class="hero1">
                <div class="container">

                    <h2 class="fw-bold mb-4 text-center display-3">
                        Why EJCET is Smartest Choice For Your Career
                    </h2>
                    <div class="row align-items-center">

                        <div class="row text-center g-4 text-dark">

                            <div class="col-md-3">
                                <div class="stats-box">
                                    <h3 class="fs-1">5000+</h3>
                                    <p class="fs-2">Seats</p>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="stats-box">
                                    <h3 class="fs-1">₹5 Cr+</h3>
                                    <p class="fs-2">Scholarship</p>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="stats-box">
                                    <h3 class="fs-1">1500+</h3>
                                    <p class="fs-2">Colleges</p>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="stats-box">
                                    <h3 class="fs-1">1500+</h3>
                                    <p class="fs-2">Universities</p>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="row mt-4">
                        <h2 class="fw-bold mb-4 text-center display-4">
                            "The Leading Scholarship-Led Admission Platform <br> For Meritorious Students From All Over
                            India"
                        </h2>
                    </div>


                </div>
            </section> --}}

            <section >
                <div class="container">

                    {{-- <h2 class="fw-bold mb-4 text-center display-3">
                        Why EJCET is Smartest Choice For Your Career
                    </h2>
                    <div class="row align-items-center">

                        <div class="row text-center g-4 text-dark">

                            <div class="col-md-3">
                                <div class="stats-box">
                                    <h3 class="fs-1">Financial Freedom</h3>
                                    <p class="fs-2">100% Tution Free Waiver</p>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="stats-box">
                                    <h3 class="fs-1">Single Window Access</h3>
                                    <p class="fs-2">1 Exam - 1500+ Instiute</p>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="stats-box">
                                    <h3 class="fs-1">Expert Guidance </h3>
                                    <p class="fs-2">Admission Support</p>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="stats-box">
                                    <h3 class="fs-1">Versatile Oppertunity</h3>
                                    <p class="fs-2">All stream</p>
                                </div>
                            </div>

                        </div>

                    </div> --}}

                    <div class="row mt-4 text-center">
                        <h2 class="fw-bold mb-4 text-center display-4">
                            "Choose your dream career"
                        </h2>

                        <h3 class="fw-bold">Don't Miss Your Chance</h3>
                        <p>Get up to 100% Scholarship | Apply to 1500+ Colleges</p>

                        <button class="btn btn-warning fw-bold fs-2 mx-auto">
                            Apply Now – Limited Seats
                        </button>
                    </div>
                </div>
            </section>
        </section>

    </main>

    <script src="https://eeconfigstaticfiles.blob.core.windows.net/staticfiles/ejcet/ee-form-widget/form-2/widget.js">
    </script>
@endsection
