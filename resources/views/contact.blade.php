@extends('index')

@section('meta')
    <title>EJCET Information Bulletin – Exam Details, Syllabus And More</title>

    <meta name="description"
        content="Explore 1400+ participating colleges in EJCET across India. Find top institutes for Engineering, Nursing, BBA, BCA and more with admission through EJCET.">

    <meta name="keywords"
        content="Get complete details of EJCET 2026 Information Bulletin including eligibility, exam pattern, syllabus, application process, scholarship benefits, and admission guidelines. Apply now for Nursing, Pharmacy, BCA, BBA & more.">

    <meta name="robots" content="index, follow">
    <meta name="author" content="EJCET AI">

    <meta property="og:title" content="Contact EJCET AI – Admission & Counselling Support">
    <meta property="og:description"
        content="Need help with EJCET 2026? Contact our support team for admission guidance, counselling, and scholarship queries.">
    <meta property="og:url" content="https://ejcet.ai/contact-us">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://ejcet.ai/assets/images/contact-banner.jpg">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Contact EJCET AI – Get Admission Help">
    <meta name="twitter:description"
        content="Reach out to EJCET AI for counselling, admission support, and exam assistance.">
    <meta name="twitter:image" content="https://ejcet.ai/assets/images/contact-banner.jpg">

    <link rel="canonical" href="https://ejcet.ai/contact-us">
@endsection

<style>
    .contact-wrapper {
        background: linear-gradient(135deg, #f8fafc, #eef2ff);
        padding: 50px 0;
    }

    .contact-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        padding: 30px;
        transition: 0.3s;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .contact-title {
        font-weight: 800;
        font-size: 28px;
        color: #1e293b;
        margin-bottom: 10px;
    }

    .contact-subtitle {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .contact-item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .contact-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: #eef2ff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
        font-size: 18px;
    }

    .contact-text strong {
        display: block;
        color: #334155;
        font-size: 14px;
    }

    .contact-text span {
        font-size: 14px;
        color: #475569;
    }

    .social-icons a {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #f1f5f9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 8px;
        color: #4f46e5;
        transition: 0.3s;
    }

    .social-icons a:hover {
        background: #4f46e5;
        color: #fff;
        transform: translateY(-3px);
    }

    /* Form Styling */
    .form-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        padding: 30px;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px;
        border: 1px solid #e2e8f0;
    }

    .form-control:focus {
        border-color: #4f46e5;
        box-shadow: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@section('content')
    <div class="contact-wrapper">
        <div class="container">
            <div class="row g-4">

                @if (session('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: "{{ session('success') }}",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    </script>
                @endif


                <div class="col-lg-6">
                    <div class="contact-card">

                        @php
                            $heading = \App\Models\Contact::where('status', 'active')->first();
                        @endphp

                        <div class="contact-title">{{ $heading->heading ?? 'Contact Us' }}</div>
                        <div class="contact-subtitle">{{ $heading->sub_heading ?? 'We would love to hear from you' }}</div>

                        @foreach ($contactData as $item)
                            <div class="contact-item">

                                <div class="contact-text">
                                    <strong>{{ $item->title }}</strong>
                                    <span>{!! $item->description !!}</span>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-4">
                            <div class="social-icons">
                                @foreach ($socialLinks as $link)
                                    @php $url = strip_tags($link->description); @endphp
                                    <a href="{{ $url }}" target="_blank" style="text-decoration:none;">
                                        @switch(strtolower($link->follw))
                                            @case('fb')
                                                <i class="fa fa-facebook"></i>
                                            @break

                                            @case('insta')
                                                <i class="fa fa-instagram"></i>
                                            @break

                                            @case('twitter')
                                                <i class="fa fa-twitter"></i>
                                            @break

                                            @case('youtube')
                                                <i class="fa fa-youtube"></i>
                                            @break

                                            @case('whatsapp')
                                                <i class="fa fa-whatsapp"></i>
                                            @break

                                            @default
                                                <i class="fa fa-globe"></i>
                                        @endswitch
                                    </a>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Form -->
                <div class="col-lg-6">
                    <div class="form-card">

                        <h5 class="mb-4 text-center fw-bold">Have Questions? We're Here to Help</h5>

                        <form action="{{ route('enquiry.submit') }}" method="POST">
                            @csrf
                            @method('POST')

                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    placeholder="Full Name" required>
                            </div>

                            <div class="mb-3">
                                <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}"
                                    placeholder="Mobile Number" required>
                            </div>

                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    placeholder="Email Address">
                            </div>

                            <div class="mb-3">
                                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}"
                                    placeholder="Subject">
                            </div>

                            <div class="mb-3">
                                <textarea name="message" rows="4" class="form-control" placeholder="Your Message" required>{{ old('message') }}</textarea>
                            </div>

                            <div class="">
                                <button type="submit" class="btn btn-submit text-white w-50 rounded-4"
                                    style="background-color: rgb(251, 172, 27);">
                                    Submit Enquiry
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

<script type="application/ld+json">
        {
        "@@context": "https://schema.org",
        "@@type": "ItemList",
        "name": "EJCET Courses List",
        "url": "https://ejcet.ai/course",
        "description": "Explore various courses like Nursing, Pharmacy, BCA, BBA and more offered through EJCET AI platform.",
        "itemListElement": [
            {
            "@@type": "Course",
            "name": "B.Sc Nursing",
            "description": "Healthcare course for students interested in medical field",
            "provider": {
                "@@type": "Organization",
                "name": "EJCET AI",
                "sameAs": "https://ejcet.ai/"
                }
            },
           {
                "@@type": "Course",
                "name": "BCA",
                "description": "Bachelor of Computer Applications for IT and software careers",
                "provider": {
                    "@@type": "Organization",
                    "name": "EJCET AI"
                }
            },
           {
                "@@type": "Course",
                "name": "BBA",
                "description": "Business management course for corporate careers",
                "provider": {
                    "@@type": "Organization",
                    "name": "EJCET AI"
                }
           },
           {
                "@@type": "Course",
                "name": "B.Pharma",
                "description": "Pharmacy course focused on medicine and healthcare",
                "provider": {
                    "@@type": "Organization",
                    "name": "EJCET AI"
                }
            }]
        }
    </script>

@endsection
