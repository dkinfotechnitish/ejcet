@extends('index')

@section('meta')
    <title>EJCET Scholarship | Up to 100% Tuition Fee Waiver & Scholarships</title>

    <meta name="description"
        content="Apply for EJCET scholarship and get up to 100% tuition fee waiver. Explore Best scholarship pool for Nursing, BBA, BCA & more courses. Check and apply now.">

    <meta name="keywords"
        content="EJCET scholarship 2026, college scholarship India, 100% tuition fee waiver, entrance exam scholarship, nursing scholarship, BCA BBA scholarship India, EJCET AI scholarship">

    <meta name="robots" content="index, follow">

    <meta property="og:title" content="EJCET Scholarship 2026 | Get Up to 100% Fee Waiver">
    <meta property="og:description"
        content="Unlock scholarships through EJCET exam. Get admission in top colleges with up to 100% tuition fee waiver.">
    <meta property="og:url" content="https://ejcet.ai/scholrship">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('images/meta/scholarship.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="EJCET Scholarship Program 2026">
    <meta name="twitter:description" content="Apply now and get scholarships based on merit through EJCET entrance exam.">
    <meta name="twitter:image" content="{{ asset('images/meta/scholarship.jpg') }}">

    <link rel="canonical" href="https://ejcet.ai/scholrship">
@endsection

<style>
    .terms-box {
        background: #fff;
        padding: 26px;
        border-radius: 14px;
        border-left: 5px solid var(--edu-primary);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    }

    .terms-title {
        font-weight: 800;
        color: var(--edu-primary);
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }

    .terms-icon {
        font-size: 22px;
    }

    .terms-list {
        list-style: none;
        padding-left: 0;
    }

    .terms-list li {
        background: var(--edu-soft-bg);
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 12px;
        font-size: 15px;
        line-height: 1.6;
        display: flex;
        gap: 10px;
    }

    .terms-list .check {
        color: var(--edu-secondary);
        font-weight: bold;
        margin-top: 2px;
    }


    @media (max-width: 768px) {

        .terms-box {
            padding: 18px;
            border-left-width: 4px;
        }

        .terms-title {
            font-size: 17px;
            gap: 8px;
        }

        .terms-icon {
            font-size: 20px;
        }

        .terms-list li {
            font-size: 14.5px;
            padding: 12px;
            gap: 8px;
        }

        .terms-list .check {
            font-size: 14px;
            margin-top: 1px;
        }
    }

    @media (max-width: 480px) {

        .terms-box {
            padding: 16px;
            border-radius: 12px;
        }

        .terms-title {
            font-size: 16px;
            line-height: 1.3;
        }

        .terms-list li {
            flex-direction: row;
            font-size: 14px;
            line-height: 1.5;
        }
    }



    .scholarship-box {
        background: #ffffff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
    }

    .scholarship-title {
        font-weight: 800;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .number-circle {
        width: 34px;
        height: 34px;
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
    }

    .scholarship-text {
        color: #374151;
        font-size: 15.5px;
        line-height: 1.7;
    }

    .highlight-text {
        color: #2563eb;
        font-weight: 700;
    }

    .scholarship-list {
        list-style: none;
        padding-left: 0;
        margin-top: 18px;
    }

    .scholarship-list li {
        background: #f8fafc;
        padding: 12px 14px;
        border-left: 4px solid var(--edu-primary);
        border-radius: 8px;
        margin-bottom: 10px;
        font-size: 15px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .scholarship-list .icon {
        font-size: 18px;
        line-height: 1.4;
    }


    .scholarship-card {
        background: #fff;
        border-radius: 20px;
        padding: 28px;
        text-align: center;
        position: relative;
        height: 100%;
        transition: all 0.35s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .scholarship-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15);
    }

    .badge-rank {
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        padding: 7px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    .scholarship-card h3 {
        margin-top: 30px;
        font-size: 42px;
        font-weight: 800;
    }

    .benefit {
        font-size: 14px;
        color: #555;
    }

    .rank-gold {
        background: linear-gradient(133deg, #ffdd72, #ffffff);

        border: 2px solid #f1c40f;
    }

    .rank-gold h3 {
        color: #c9a227;
    }

    .rank-gold .badge-rank {
        background: linear-gradient(135deg, #f1c40f, #d4ac0d);
    }

    .rank-silver {
        background: linear-gradient(133deg, #6b7074, #ffffff);
        border: 2px solid #adb5bd;
    }

    .rank-silver h3 {
        color: #6c757d;
    }

    .rank-silver .badge-rank {
        background: linear-gradient(135deg, #adb5bd, #6c757d);
    }

    .rank-bronze {
        background: linear-gradient(135deg, #ce9a66, #ffffff);
        border: 2px solid #cd7f32;
    }

    .rank-bronze h3 {
        color: #b87333;
    }

    .rank-bronze .badge-rank {
        background: linear-gradient(135deg, #cd7f32, #a97142);
    }

    .rank-merit {
        background: linear-gradient(135deg, #5382c7, #ffffff);
        border: 2px solid #0d6efd;
    }

    .rank-merit h3 {
        color: #0d6efd;
    }

    .rank-merit .badge-rank {
        background: linear-gradient(135deg, #0d6efd, #084298);
    }

    .rank-assurance {
        background: linear-gradient(135deg, #7fcca8, #ffffff);
        border: 2px solid #198754;
    }

    .rank-assurance h3 {
        color: #198754;
    }

    .rank-assurance .badge-rank {
        background: linear-gradient(135deg, #198754, #0f5132);
    }




    .scholarship-flow {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .flow-step {
        background: #ffffff;
        border-radius: 15px;
        padding: 20px;
        width: 190px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
    }

    .flow-step:hover {
        transform: translateY(-6px);
    }

    .step-circle {
        width: 55px;
        height: 55px;
        background: linear-gradient(135deg, #4e4126, #fbac1b);
        color: #fff;
        font-size: 20px;
        font-weight: bold;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
    }

    .flow-step h6 {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .flow-step p {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 0;
    }

    .flow-arrow {
        font-size: 30px;
        font-weight: bold;
        color: #0d6efd;
    }

    @media (max-width: 768px) {
        .scholarship-flow {
            flex-direction: column;
        }

        .flow-arrow {
            transform: rotate(90deg);
        }

        .flow-step {
            width: 100%;
        }
    }

    .section-heading {
        position: relative;
    }

    .main-title {
        font-weight: 900;
        color: #111827;
        letter-spacing: -0.5px;
    }

    .sub-title {
        font-size: 15px;
        color: #6b7280;
        margin-top: 6px;
    }

    /* Decorative underline */
    .title-underline {
        display: block;
        width: 90px;
        height: 4px;
        margin: 12px auto 0;
        border-radius: 50px;
        background: linear-gradient(90deg, #2563eb, #4f46e5, #9333ea);
    }

    .section-heading {
        animation: fadeUp 0.8s ease forwards;
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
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

                                    <li class="current">Scholarship Process</li>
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
                                $head = \App\Models\Scholarship::where('status', 'active')
                                    ->whereNotNull('heading')
                                    ->where('heading', '!=', '')
                                    ->first(['heading', 'sub_heading']);
                            @endphp

                            <div class="section-heading text-center mb-4">
                                <h1 class="edu-title">
                                    {{ $head->heading }}
                                </h1>
                                <p class="edu-subtitle">
                                    {{ $head->sub_heading }}
                                </p>
                                <span class="edu-underline"></span>
                            </div>

                            <div class="scholarship-box mt-4 ">

                                <h2 class="scholarship-title edu-heading">
                                    {{ $firstData->title }}
                                </h2>

                                <p class="scholarship-text">
                                    {{ $firstData->subtitle }}
                                </p>

                                {!! $firstData->description ?? 'No Description' !!}

                            </div>

                            @if (!empty($scholrshipData->title))
                                <h3 class="mt-5 text-center edu-heading">{{ $scholrshipData->title }}</h3>
                                <p class="text-muted text-center">
                                   {{ $scholrshipData->subtitle }}
                                </p>
                            @endif

                            <div class="row g-4 my-4">

                                @forelse ($scholrshipData as $item)
                                    <div class="col-md-4 mt-5">
                                        <div
                                            class="scholarship-card
                                                {{ $item->rank == '🏆 Rank 01 – 10'
                                                    ? 'rank-gold'
                                                    : ($item->rank == '🥇 Rank 11 – 50'
                                                        ? 'rank-silver'
                                                        : ($item->rank == '🥈 Rank 51 – 100'
                                                            ? 'rank-bronze'
                                                            : ($item->rank == '✔ Rank 101 – 500'
                                                                ? 'rank-merit'
                                                                : 'rank-assurance'))) }}">
                                            <div class="badge-rank">{{ $item->rank }}</div>

                                            <h4>{{ $item->amount }}</h4>
                                            <h5>{{ $item->benefit_title }}</h5>

                                            <p class="benefit">
                                                {{ $item->benefit_description }}
                                            </p>
                                        </div>
                                    </div>

                                @empty
                                    <div class="col-12 text-center mt-5">
                                        <div class="alert alert-warning">
                                            No scholarship data available
                                        </div>
                                    </div>
                                @endforelse

                            </div>

                            @forelse ($restData as $item)
                                <div class="scholarship-box my-4">

                                    <h6 class="scholarship-title edu-heading">
                                        {{ $item->title }}
                                    </h6>

                                    <p class="scholarship-text">
                                        {{ $item->subtitle }}
                                    </p>

                                    {!! $item->description ?? 'No Description' !!}

                                </div>
                                @empty
                                    <div class="col-12 text-center mt-5">
                                        <div class="alert alert-warning">
                                            No scholarship data available
                                        </div>
                                    </div>
                                @endforelse


                            </div>

                        </div>
                    </div>
                </div>
            </section>
        </main>

 <script type="application/ld+json">
        {
        "@@context": "https://schema.org",
        "@@type": "Scholarship",
        "name": "EJCET Scholarship 2026",
        "description": "EJCET scholarship offers up to 100% tuition fee waiver for students based on entrance exam performance.",
        "provider": {
            "@@type": "Organization",
            "name": "EJCET AI",
            "url": "https://ejcet.ai/"
        },
        "amount": {
            "@@type": "MonetaryAmount",
            "currency": "INR",
            "value": "Up to 100% Tuition Fee Waiver"
        },
        "eligibleRegion": {
            "@@type": "Country",
            "name": "India"
        },
        "educationalLevel": "Undergraduate"
        }
    </script>

    @endsection
