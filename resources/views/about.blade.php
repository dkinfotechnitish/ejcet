@extends('index')

@section('meta')
    <title>About EJCET AI | find the best colleges & Career Counselling Platform</title>

    <meta name="description"
        content="about EJCET AI – India’s AI Based college predictor. Helping students find the best colleges and admission guidance after 12th across 1400+ institutions.">

    <meta name="keywords"
        content="About EJCET AI, AI college predictor India, career counselling after 12th, admission guidance India, college recommendation platform, EJCET counselling, AI education platform India">
    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://ejcet.ai/about-us">

    <meta property="og:title" content="About EJCET AI | AI College Predictor & Counselling Platform">
    <meta property="og:description"
        content="Discover how EJCET AI helps students choose the right college and career path with AI-powered guidance and counselling.">

    <meta property="og:url" content="https://ejcet.ai/about-us">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('images/meta/about.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="About EJCET AI | Smart College Predictor">
    <meta name="twitter:description"
        content="AI-powered platform for college prediction, career counselling, and admission guidance in India.">
    <meta name="twitter:image" content="{{ asset('images/meta/about.jpg') }}">
@endsection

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

                                    <li class="current">About Ejcet </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container" id="row-content">

                @forelse ($aboutData as $item)
                    <div class="section-heading text-center mb-4">
                        <h1 class="edu-title">
                            <span>{!! $item->title ?? 'No Title' !!}</span>
                        </h1>
                        <p class="edu-subtitle">
                            {!! $item->description ?? '' !!}
                        </p>
                        <span class="edu-underline"></span>
                    </div>

                    <div class="switchViewHead">
                        <div class="row">
                            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12 p-4 mb-4">

                                <p>
                                    {!! $item->sub_description ?? 'No Description' !!}
                                </p>

                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 hidden-xs hide">
                                <div class="viewSwicther push-right clearfix">
                                    <a href="#" tabindex="0" class="thumbs-view-btn" aria-label="Grid View"
                                        title="Grid View"><span class="icon-thumbs-view" aria-hidden="true"></span></a>
                                    <a href="#" tabindex="0" class="thumbs-list-view-btn" aria-label="List View"
                                        title="List View"><span class="icon-list-view" aria-hidden="true"></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">No Content Available</p>
                @endforelse

            </div>
        </section>
    </main>

    <script type="application/ld+json">
        {
         "@@context": "https://schema.org",
         "@@type": "EducationalOrganization",
         "name": "EJCET AI",
         "url": "https://ejcet.ai/",
         "logo": "{{ asset('assets/logo.webp') }}",
         "description": "EJCET AI is an educational platform providing AI-based college selection, entrance exam guidance, and scholarship opportunities for students across India.",
         "foundingLocation": {
           "@@type": "Place",
           "name": "India"
         },
         "areaServed": ["Bihar", "Jharkhand", "West Bengal", "Uttar Pradesh"],
         "sameAs": [
           "https://www.facebook.com/",
           "https://www.instagram.com/"
         ]
        }
    </script>

@endsection
