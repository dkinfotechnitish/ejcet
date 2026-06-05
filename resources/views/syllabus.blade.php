@extends('index')

@section('meta')
    <title>EJCET Syllabus & Exam Pattern | Complete Guide, Marking Scheme</title>

    <meta name="description"
        content="Check EJCET syllabus and exam pattern including marking scheme, question format, and preparation guide. Get complete details for Nursing, BCA, BBA & more.">

    <meta name="keywords"
        content="EJCET syllabus 2026, EJCET exam pattern, syllabus and pattern EJCET, entrance exam syllabus India, BCA BBA exam syllabus, nursing entrance syllabus, marking scheme EJCET">

    <meta name="robots" content="index, follow">

    <meta property="og:title" content="EJCET Syllabus & Exam Pattern 2026 | Full Details">
    <meta property="og:description"
        content="Understand EJCET exam structure, subjects, marking scheme and syllabus for all courses. Prepare smarter with complete guide.">
    <meta property="og:url" content="https://ejcet.ai/syllabus-pattern">
    <meta property="og:type" content="article">
    <meta property="og:image" content="{{ asset('images/meta/syllabus.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="EJCET 2026 Syllabus & Pattern">
    <meta name="twitter:description" content="Full syllabus, subjects and exam pattern explained for EJCET entrance exam.">
    <meta name="twitter:image" content="{{ asset('images/meta/syllabus.jpg') }}">

    <link rel="canonical" href="https://ejcet.ai/syllabus-pattern">
@endsection

<style>
    .btn-download {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(90deg, var(--edu-secondary), var(--edu-accent));
        color: white;
        font-weight: 600;
        border-radius: 12px;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.9);
    }

    .btn-download i {
        font-size: 1.2rem;
    }

    .btn-download:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        text-decoration: none;
        color: white;
    }

    .exam-pattern-cards {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .card-row {
        display: flex;
        align-items: center;
        background: white;
        border-left: 6px solid var(--edu-primary);
        border-radius: 12px;
        padding: 1rem 1.5rem;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        flex-wrap: wrap;
    }

    .card-row:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .card-row .icon {
        font-size: 1.8rem;
        color: var(--edu-secondary);
        margin-right: 1rem;
        min-width: 40px;
        text-align: center;
    }

    .card-row .label {
        font-weight: 600;
        color: var(--edu-primary);
        min-width: 150px;
    }

    .card-row .value {
        color: var(--edu-text-dark);
        font-weight: 500;
        flex: 1;
    }

    @media (max-width: 768px) {
        .card-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .card-row .label {
            margin-bottom: 0.3rem;
        }
    }



    @media (max-width: 576px) {
        .main-title {
            font-size: 22px;
            line-height: 1.3;
        }

        .sub-title {
            font-size: 14px;
        }
    }
</style>

@section('content')
    <main>
        <div id="SkipContent" tabindex="-1"></div>

        <section class="section-row ">
            <div class="container">
                <div class="page-head">
                    <div class="row">
                        <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                            <div id="breadcrumb" class="push-left" role="navigation" aria-label="breadcrumb">
                                <ul class="breadcrumbs">
                                    <li><a href="{{ url('/') }}" class="home"><span>Home</span></a></li>

                                    <li class="current">Syllabus And Pattern</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container" id="row-content">


                <div class="switchViewHead">
                    <div class="row">
                        <div class="container my-5">

                            @php
                                $heading = \App\Models\Syllabus::where('status', 'active')
                                    ->whereNotNull('heading')
                                    ->where('heading', '!=', '')
                                    ->first(['heading', 'sub_heading']);
                            @endphp

                            <div class="section-heading text-center mb-4">
                                <h1 class="edu-title">
                                    {{ $heading->heading }}
                                </h1>
                                <p class="edu-subtitle">
                                    {{ $heading->sub_heading }}
                                </p>
                                <span class="edu-underline"></span>
                            </div>


                            @foreach ($syllabusData as $item)
                                <h2 class="mt-4 edu-heading my-4">{{ $item->title }}</h2>
                                <h3 class="mt-4 text-primary">{{ $item->subtitle }}</h3>
                                <div class="exam-pattern-cards mt-3 mb-3">
                                    <div class="card-row">
                                        {!! $item->description !!}
                                    </div>
                                </div>
                            @endforeach


                            <h4 class="mt-5 edu-heading"> Syllabus</h4>

                            @php
                                $filePath = $syllabus
                                    ? public_path('uploads/doc/syllabus_docs/' . $syllabus->syllabus_docs)
                                    : null;
                            @endphp

                            @if ($syllabus && !empty($syllabus->syllabus_docs) && file_exists($filePath))
                                <a href="{{ asset('uploads/doc/syllabus_docs/' . $syllabus->syllabus_docs) }}"
                                    class="btn btn-download fs-3">
                                    <i class="fa fa-download fs-2 rounded-4 py-3"></i> {{ $syllabus->title }}
                                </a>
                            @else
                                <button class="btn btn-download fs-3 rounded-4 py-3" disabled>
                                    <i class="bi bi-file-earmark-x me-2"></i> Syllabus Not Available
                                </button>
                            @endif


                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>

<script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "Exam",
            "name": "EJCET 2026",
            "description": "EJCET 2026 syllabus and exam pattern including marking scheme, subjects, and exam details.",
            "educationalLevel": "Undergraduate",
            "examMode": "Online",
            "provider": {
                "@@type": "Organization",
                "name": "EJCET AI",
                "url": "https://ejcet.ai/"
            }
        }
    </script>

    <script type="application/ld+json">
        {
        "@@context": "https://schema.org",
        "@@type": "Article",
        "headline": "EJCET 2026 Syllabus & Exam Pattern",
        "description": "Complete syllabus and exam pattern of EJCET 2026 including subjects, marking scheme, and exam structure.",
        "author": {
            "@@type": "Organization",
            "name": "EJCET AI"
        },
        "publisher": {
        "@@type": "Organization",
        "name": "EJCET AI",
        "logo": {
            "@@type": "ImageObject",
            "url": "{{ asset('assets/logo.webp') }}"
            }
        },
        "mainEntityOfPage": "https://ejcet.ai/syllabus-pattern"
        }
    </script>

@endsection
