@extends('index')

@section('meta')
    <title>Participating Colleges in EJCET | 1400+ Institutes Across India</title>

    <meta name="description"
        content="Explore 1400+ participating colleges in EJCET across India. Find top institutes for Engineering, Nursing, BBA, BCA and more with admission through EJCET.">

    <meta name="keywords"
        content="EJCET participating colleges, EJCET institutes list, colleges accepting EJCET, engineering colleges India, nursing colleges list, BCA BBA colleges India, EJCET partner colleges">

    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://ejcet.ai/participating-institute">

    <meta property="og:title" content="EJCET Participating Institutes | 1400+ Colleges">
    <meta property="og:description"
        content="Browse the complete list of colleges participating in EJCET exam across India. Choose the best institute for your career.">
    <meta property="og:url" content="https://ejcet.ai/participating-institute">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('images/meta/colleges.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="EJCET Colleges List | 1400+ Participating Institutes">
    <meta name="twitter:description"
        content="Find top participating colleges for EJCET exam across multiple streams and locations.">
    <meta name="twitter:image" content="{{ asset('images/meta/colleges.jpg') }}">
@endsection

<style>
    .pagination {
        gap: 6px;
    }

    .pagination .page-link {
        border-radius: 8px !important;
        padding: 8px 14px;
        color: #4f46e5;
        border: 1px solid #ddd;
        font-weight: 500;
    }

    .pagination .page-item.active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #fff;
    }

    .pagination .page-link:hover {
        background-color: #eef2ff;
    }

    .pagination,
    .pagination li {
        list-style: none !important;
    }

    .pagination li::before {
        content: none !important;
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

                                    <li class="current">List Of Colleges</li>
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

                            <div class="section-heading text-center mb-4">
                                <h1 class="edu-title">
                                    @php
                                        $head = \App\Models\College::where('status', 'active')
                                            ->whereNotNull('heading')
                                            ->where('heading', '!=', '')
                                            ->value('heading');
                                    @endphp

                                    @if ($head)
                                        {{ $head }}
                                    @endif
                                </h1>
                                <span class="edu-underline"></span>
                            </div>

                            <div class="text-center mt-4 p-4 mb-4">

                                @forelse ($headData as $item)
                                    <h4 class=" mb-3">
                                        {!! $item->title ?? 'No Title' !!}
                                        </h4>

                                        <p>
                                            {!! $item->description ?? 'No Description' !!}
                                        </p>
                                    @empty
                                        <p class="text-center text-muted text-danger">No Content Available</p>
                                @endforelse

                            </div>

                            <div class="container">

                                <h4 class="mt-4 edu-heading">Search Your College</h4>
                                <p class="text-muted">(Find institute easily using filters)</p>

                                <form method="GET" action="{{ url('participating-institute') }}" id="searchForm">

                                    <div class="row g-2 mb-4">
                                        <div class="col-md-3">
                                            <select name="course" class="form-control search-input">
                                                <option value="">-- Select Course --</option>

                                               @foreach ($courseData as $item)
                                                    <option value="{{ $item->course_name }}">
                                                        {{ $item->course_name }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <select name="state" class="form-control search-input">
                                                <option value="">-- Select State --</option>

                                                @foreach ($stateData as $item)
                                                    <option value="{{ $item->state }}">
                                                        {{ $item->state }}
                                                    </option>
                                                @endforeach

                                            </select>

                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" name="institute_name" class="form-control search-input"
                                                placeholder="🔍 Institute Name" value="{{ request('institute_name') }}">
                                        </div>

                                        <div class="col-md-3">
                                            <button type="button" id="btnSearch"
                                                class="btn btn-primary text-dark rounded w-100">Fetch
                                                Data</button>
                                        </div>
                                    </div>
                                </form>

                                <h4 class="mt-4 edu-heading"> List of Participating Colleges</h4>
                            </div>
                            <div class="container mt-4">
                                <div class="table-responsive" id="results-container">
                                    @include('institute_table')
                                </div>
                            </div>

                            <div class="alert alert-warning mt-4">
                                @php
                                    $disclaimer = \App\Models\College::where('status', 'active')
                                        ->whereNotNull('disclaimer')
                                        ->where('disclaimer', '!=', '')
                                        ->first(['title', 'disclaimer']);
                                @endphp

                                @if ($disclaimer)
                                    <strong>{{ $disclaimer->title }}</strong><br>
                                    {{ $disclaimer->disclaimer }}
                                @endif
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        $(document).ready(function() {
            function fetchInstitutes(url) {
                $.ajax({
                    url: url,
                    type: "GET",
                    data: $('#searchForm').serialize(),
                    beforeSend: function() {
                        $('#results-container').css('opacity', '0.5');
                    },
                    success: function(response) {
                        $('#results-container').html(response);
                        $('#results-container').css('opacity', '1');
                    },
                    error: function() {
                        alert("Error fetching data.");
                        $('#results-container').css('opacity', '1');
                    }
                });
            }

            $('#btnSearch').on('click', function(e) {
                e.preventDefault();
                fetchInstitutes("{{ url('participating-institute') }}");
            });

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                fetchInstitutes(url);

                $('html, body').animate({
                    scrollTop: $("#searchForm").offset().top
                }, 500);
            });
        });
    </script>
@endsection
