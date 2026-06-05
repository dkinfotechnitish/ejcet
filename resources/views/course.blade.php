@extends('index')

@section('meta')
    <title>EJCET AI | Explore Courses After 12th | Nursing, BCA, BBA & More</title>

    <meta name="description"
        content="Explore top courses after 12th including Nursing,BCA,BBA & more. Get AI-based guidance and find the best course and college for your career with EJCET AI.">

    <meta name="keywords"
        content="courses after 12th, nursing course admission, pharmacy colleges India, BBA BCA admission, best courses after 12th India, career guidance courses, EJCET AI courses">

    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://ejcet.ai/course">

    <meta property="og:title" content="Top Courses After 12th | Find Your Career Path with EJCET AI">
    <meta property="og:description"
        content="Discover the best courses after 12th with AI-powered career guidance. Explore Nursing, Pharmacy, BBA, BCA and more.">
    <meta property="og:url" content="https://ejcet.ai/course">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('images/meta/course.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Best Courses After 12th | EJCET AI">
    <meta name="twitter:description"
        content="Find the right course and college with AI-based counselling and admission guidance.">
    <meta name="twitter:image" content="{{ asset('images/meta/course.jpg') }}">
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

                                    <li class="current">Courses And Eligibility </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container" id="row-content">

                @php
                    $heading = \App\Models\CourseSection::where('status', 'active')
                        ->whereNotNull('heading')
                        ->where('heading', '!=', '')
                        ->first(['heading', 'sub_heading']);
                @endphp
                <div class="section-heading text-center mb-4">
                    <h1 class="edu-title"><span>

                            @if ($heading)
                                {{ $heading->heading }}
                            @endif
                        </span>
                    </h1>
                    <p class="edu-subtitle">
                        @if ($heading)
                            {{ $heading->sub_heading }}
                        @endif
                    </p>
                    <span class="edu-underline"></span>
                </div>


                <div class="switchViewHead">
                    <div class="row">

                        @if (!empty($courseData) && count($courseData) > 0)
                            @foreach ($courseData as $item)
                                <div class="course-section mt-4">

                                    <h4 class="mt-4 edu-heading d-inline">
                                        {{ $item['title'] ?? 'Title Not Available' }}
                                    </h4>

                                    &nbsp; &nbsp;

                                    @if (!empty($item['apply_link']))
                                        <a href="{{ $item['apply_link'] }}" class="btn btn-primary text-dark">
                                            Apply Now
                                        </a>
                                    @endif

                                    <p class="mt-4 text-primary ">
                                        {{ $item['subtitle'] ?? '' }}
                                    </p>

                                    @if (!empty($item['courses']) && count($item['courses']) > 0)
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Course Name</th>
                                                    <th>Duration</th>
                                                    <th>Eligibility Criteria</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($item['courses'] as $course)
                                                    <tr>
                                                        <td>{{ $course['name'] ?? '-' }}</td>
                                                        <td>{{ $course['duration'] ?? '-' }}</td>
                                                        <td>{!! nl2br(e($course['eligibility'] ?? 'Not Available')) !!}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="alert alert-warning text-center">
                                            🚫 No courses available for this section.
                                        </div>
                                    @endif

                                </div>
                            @endforeach
                        @else
                            <div class="alert alert-danger text-center">
                                ❌ Course data not found.
                            </div>
                        @endif


                        @php
                            $heading = \App\Models\CourseSection::where('status', 'active')
                                ->whereNotNull('note')
                                ->where('note', '!=', '')
                                ->first(['title', 'note']);
                        @endphp

                        <div class="alert alert-warning" style="margin:20px 0px;">
                            <strong>{{$heading->title ?? ''}}</strong><br>
                            {{$heading->note ?? ''}}
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
