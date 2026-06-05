@extends('index')

@section('meta')
    <title>Refund Policy – EJCET AI | Cancellation & Refund Guidelines</title>

    <meta name="description"
        content="Understand the EJCET AI refund policy including cancellation rules, eligibility criteria, refund process, and timelines for counselling and application fees.">

    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://ejcet.ai/refund">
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

                                    <li class="current">Refund And Cancellation Policy</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container" id="row-content">


                <div class="switchViewHead">


                    <div class="row ">
                        <section class="bg-light text-dark py-5">
                            <div class="container" style="max-width:900px;">

                                <div class="container" style="max-width:900px;">

                                    <div class="section-heading text-center mb-4">
                                        <h1 class="edu-title">
                                            <span>{{ $data->heading }}</span>
                                        </h1>
                                        <p class="edu-subtitle">
                                            {{ $data->sub_heading }}
                                        </p>
                                        <span class="edu-underline"></span>
                                    </div>

                                    {!! $data->description !!}



                                </div>
                        </section>


                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
