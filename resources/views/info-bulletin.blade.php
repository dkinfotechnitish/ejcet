@extends('index')

@section('meta')

<title>EJCET Information Bulletin – Exam Details, Syllabus And More</title>

<meta name="description" content="Explore 1400+ participating colleges in EJCET across India. Find top institutes for Engineering, Nursing, BBA, BCA and more with admission through EJCET.">

<meta name="keywords" content="Get complete details of EJCET 2026 Information Bulletin including eligibility, exam pattern, syllabus, application process, scholarship benefits, and admission guidelines. Apply now for Nursing, Pharmacy, BCA, BBA & more.">

<meta name="robots" content="index, follow">
<meta name="author" content="EJCET AI">

<meta property="og:title" content="EJCET 2026 Information Bulletin – Exam Details, Eligibility & Syllabus">
<meta property="og:description" content="Read the complete EJCET 2026 Information Bulletin. Check eligibility, syllabus, exam pattern, application process & scholarship details.">
<meta property="og:url" content="https://ejcet.ai/info-bulletin">
<meta property="og:type" content="website">
<meta property="og:image" content="https://ejcet.ai/assets/images/og-image.jpg">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="EJCET 2026 Information Bulletin – Full Details">
<meta name="twitter:description" content="Explore EJCET 2026 exam details, eligibility, syllabus, pattern, and scholarship benefits. Apply now.">
<meta name="twitter:image" content="https://ejcet.ai/assets/images/og-image.jpg">

<link rel="canonical" href="https://ejcet.ai/info-bulletin">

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

    .btn-download:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45);
        color: #fff;
    }

    .accordion {
        width: 100%;
    }

    .accordion-header {
        width: 100%;
        color: #000000;
        background: #f0f0f0;
        padding: 15px;
        border: none;
        outline: none;
        text-align: left;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s;
    }

    .accordion-header:hover {
        border: 1px solid #0b5ed7;
    }

    .accordion-body {
        display: none;
        padding: 15px;
        border: 1px solid #ddd;
        border-top: none;
        background: #f8f9fa;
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

                                    <li class="current">Information Bulletin</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container" id="row-content">

                @php
                    $head = \App\Models\Bulletin::where('status', 'active')
                        ->whereNotNull('heading')
                        ->where('heading', '!=', '')
                        ->get('heading', 'sub_heading')->first();
                @endphp

                <div class="section-heading text-center mb-4">
                    <h1 class="edu-title">
                        {{ $head->heading ?? ''}}
                    </h1>
                    <p class="edu-subtitle">
                        {{ $head->sub_heading ?? ''}}
                    </p>
                    <span class="edu-underline"></span>
                </div>



                <div class="switchViewHead">
                    <div class="row">
                        <div class="container my-5">

                            @foreach ($infodata as $item)
                                <div class="accordion-item">
                                    <button class="accordion-header">
                                        {{ $item->title ?? ''}}
                                        {{ $item->subtitle ?? ''}}
                                        <span class="icon" style="float:inline-end;">▼</span>
                                    </button>

                                    <div class="accordion-body">
                                        {!! $item->description !!}
                                    </div>
                                </div>
                            @endforeach

                            <div class="accordion col-md-10" id="ejcetFAQ2">

                                <h4 class="mt-5 edu-heading"> Information Bulletin</h4>

                                @php
                                    $filePath = $infoBultin
                                        ? public_path('uploads/doc/info_bulltin_docs/' . $infoBultin->info_bulltin_docs)
                                        : null;
                                @endphp

                                @if ($infoBultin && !empty($infoBultin->info_bulltin_docs) && file_exists($filePath))
                                    <a href="{{ asset('uploads/doc/info_bulltin_docs/' . $infoBultin->info_bulltin_docs) }}"
                                        class="btn btn-download fs-3 mb-4 rounded">
                                        <i class="fa fa-download fs-2 rounded-4 py-3"></i>
                                        {{ $infoBultin->title ?? 'Information Bulletin' }}
                                    </a>
                                @else
                                    <button class="btn btn-download mt-3 fs-3 rounded-4 py-3 mb-5" disabled>
                                        <i class="bi bi-file-earmark-pdf-fill me-2"></i> Information Bulletin Not
                                        Available
                                    </button>
                                @endif



                            </div>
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
         "description": "EJCET 2026 is an entrance exam for admission and scholarship opportunities in top colleges across India including Nursing, Pharmacy, BBA and BCA.",
         "provider": {
           "@@type": "Organization",
           "name": "EJCET AI",
           "url": "https://ejcet.ai/"
         },
         "educationalLevel": "Undergraduate",
         "inLanguage": ["English", "Hindi"],
         "url": "https://ejcet.ai/info-bulletin"
        }
    </script>

@endsection
