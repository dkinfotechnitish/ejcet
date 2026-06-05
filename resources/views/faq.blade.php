@extends('index')

@section('meta')
    <title>FAQ – EJCET AI | Frequently Asked Questions & Help</title>

    <meta name="description"
        content="Find answers to frequently asked questions about EJCET AI including admissions, counselling, scholarships, eligibility, fees, and application process.">

    <meta name="keywords"
        content="EJCET FAQ, EJCET questions, admission FAQ India, counselling questions, scholarship FAQ, EJCET help, student queries EJCET">

    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://ejcet.ai/faq">
@endsection

<style>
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

                                    <li class="current"> FAQ (Frequently Asked Questions)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container" id="row-content">

                <div class="switchViewHead">

                    @php
                        $head = \App\Models\Faq::where('status', 'active')
                            ->whereNotNull('heading')
                            ->where('heading', '!=', '')
                            ->get('heading', 'subheading')
                            ->first();
                    @endphp

                    <div class="section-heading text-center mb-4">
                        <h1 class="edu-title">
                            {{ $head->heading }}
                        </h1>
                        <p class="edu-subtitle">
                            {{ $head->subheading }}
                        </p>
                        <span class="edu-underline"></span>
                    </div>
                    <div class="switchViewHead">
                        <div class="row">
                            <div class="container my-5">

                                @foreach ($data as $item)
                                    <div class="accordion-item">
                                        <button class="accordion-header">
                                            {{ $item->title }}
                                            {{ $item->subtitle }}
                                            <span class="icon" style="float:inline-end;">▼</span>
                                        </button>

                                        <div class="accordion-body">
                                            {!! $item->description !!}
                                        </div>
                                    </div>
                                @endforeach

                            </div>

                        </div>
                    </div>
                </div>
        </section>
    </main>
@endsection
