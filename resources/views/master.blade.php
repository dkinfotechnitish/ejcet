@extends('index')

@section('meta')
    <title>EJCET AI | Scholarship Exam for Engineering, Law, Nursing, Design & 30+ Courses</title>

    <meta name="description"
        content="EJCET 2026: Get 100% Scholarship for 30+ professional courses like Engineering, Nursing, and Law. Join 1500+ top institutes across India and secure your future with zero tuition fees. Apply now to grab this opportunity!">

    <meta name="keywords"
        content="EJCET Entrance College, predictor India, best college after 12th,best college after intermediate, career counselling India, AI college
        predictor, admission guidance India, paramedical college admission, best college suggestion, online career counselling,
        nursing college admission, pharmacy college admission, BBA BCA admission India, paramedical colleges India,
        Engineering admission India, nursing admission India,  private college admission help,
        student counselling platform, college selection guidance, scholarship college admission">

    <meta name="robots" content="index, follow">

    <link rel="canonical" href="https://ejcet.ai">

    <meta property="og:title" content="EJCET AI | Scholarship Exam for Engineering, Law, Nursing, Design & 30+ Courses">
    <meta property="og:description"
        content="EJCET 2026: Get 100% Scholarship for 30+ professional courses like Engineering, Nursing and law. Join 1500+ top institute across India and secure your future with zero tution fees. Apply Now to grab this opportunity">
    <meta property="og:image" content="https://ejcet.ai/assets/images/og-image.jpg">
    <meta property="og:url" content="https://ejcet.ai/">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="EJCET AI">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="EJCET AI | Scholarship Exam for Engineering, Law, Nursing, Design & 30+ Courses">
    <meta name="twitter:description"
        content="EJCET 2026: Get 100% Scholarship for 30+ professional courses like Engineering, Nursing, and Law. Join 1500+ top institutes across India and secure your future with zero tuition fees. Apply now to grab this opportunity!">
    <meta name="twitter:image" content="https://ejcet.ai/assets/images/og-image.jpg">
@endsection

@section('content')
    <main>
        <div id="SkipContent"></div>

        <section class="section-row ">

            <div id="carouselExampleIndicators" class="carousel carousel-fade position-relative " data-bs-ride="carousel"
                data-bs-interval="4000" data-bs-pause="false">

                <div class="carousel-inner">
                    @forelse ($heroImages ?? [] as $key => $item)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="{{ asset($item) }}" class="d-block w-100 carousel-img" alt="slider image"
                                loading="lazy">
                        </div>
                    @empty
                        <div class="carousel-item active">
                            <img src="{{ asset('assets/slider2.webp') }}" alt="slider image" loading="lazy"
                                class="d-block w-100">
                        </div>
                    @endforelse
                </div>
                <div class="carousel-overlay"></div>

                <div class="carousel-caption-custom">
                    <h1 class="fw-bold text-white mb-4">
                        @if (!empty($titleDesc))
                            {{ $titleDesc->hero_title ?? '' }}
                            {{ $titleDesc->hero_description ?? '' }}
                        @endif
                    </h1>

                    <form id="aiForm" class="search-wrapper-slider">
                        @csrf
                        <input type="text" id="user_text" name="user_text"
                            class="form-control pretty-input-slider "style="    font-size: 16px;
                                                                                                                                                                padding: 20px 55px 18px 22px;
                                                                                                                                                                border-radius: 50px;
                                                                                                                                                                border: 1px solid #e2e2e2;
                                                                                                                                                                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);"
                            placeholder="🔍 Search For Your Educational Support..." required>

                        <button type="submit" id="submitBtn" class="btn ai-btn-slider text-dark"
                            style="background: rgb(251, 172, 27);
                                font-weight: 600;
                                border-radius: 30px;
                                padding: 6px 20px;
                                margin: 1px;
                                box-shadow: 0 6px 25px rgba(251, 172, 27, 0.6);">
                            ✨ Ask EJ AI
                        </button>
                    </form>

                    <div id="loader" style="display:none; text-align:center; margin-top:15px;">
                        <div class="spinner-border text-warning"></div>
                        <p class="text-white mt-2">Processing...</p>
                    </div>
                </div>

            </div>

            <div class="container" id="row-content">
                <div class="switchViewHead">
                    <div class="row">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 hidden-xs hide">
                            <div class="viewSwicther push-right clearfix">
                                <a class="text-dark" href="#" tabindex="0" class="thumbs-view-btn"
                                    aria-label="Grid View" title="Grid View"><span class="icon-thumbs-view"
                                        aria-hidden="true"></span></a>
                                <a class="text-dark" href="#" tabindex="0" class="thumbs-list-view-btn"
                                    aria-label="List View" title="List View"><span class="icon-list-view"
                                        aria-hidden="true"></span></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-12">
                        <div id="answerWrapper" style="display: none;">
                            <h4 class="mt edu-heading">Answer : </h4>
                            <div class="exam-pattern-cards mt-3">
                                <div class="card-row" id="responseText" style="line-height: 1.6; font-size: 15px;">
                                </div>
                            </div>
                        </div>

                        <div
                            class="vc_row wpb_row vc_row-fluid vc_custom_1649833967764 vc_column-gap-10 vc_row-o-equal-height vc_row-flex">

                            <div class="col-lg-4 col-md-6 col-12 top-second-card order-2 order-lg-1">
                                <div class="vc_column-inner vc_custom_1703742747097">
                                    <div class="wpb_wrapper col-12 card rounded-4 p-4" style="background-color: #dddddd;">
                                        <div
                                            class="gen-list    no-border yes-bg  padding-20 border-radius-medium arrow-list mr-top15 ">
                                            <h2 class="title-font-bold title-font-black edu-heading"> @php
                                                $head = \App\Models\notice::where('status', 'active')
                                                    ->whereNotNull('heading')
                                                    ->where('heading', '!=', '')
                                                    ->value('heading');
                                            @endphp

                                                @if ($head)
                                                    {{ $head }}
                                                @endif
                                            </h2>
                                            <ul>


                                                @forelse ($notice as $item)
                                                    <li class="listStyle">

                                                        @if ($item->is_modal == 1)
                                                            <a type="button" 
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#noticeModal{{ $item->id }}">
                                                                {{ $item->title ?? 'View Details' }}
                                                            </a>

                                                            <!-- Modal -->
                                                            <div class="modal fade" id="noticeModal{{ $item->id }}"
                                                                tabindex="-1"
                                                                aria-labelledby="noticeModalLabel{{ $item->id }}"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-dialog-centered">
                                                                    <div class="modal-content">

                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title"
                                                                                id="noticeModalLabel{{ $item->id }}">
                                                                                {{ $item->title }}
                                                                            </h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"></button>
                                                                        </div>

                                                                        <div class="modal-body">
                                                                            {!! $item->modal_content !!}
                                                                        </div>

                                                                        @if ($item->btn_txt && $item->btn_link)
                                                                            <div class="modal-footer">
                                                                                <a href="{{ $item->btn_link }}"
                                                                                    target="_blank"
                                                                                    class="btn btn-primary">
                                                                                    {{ $item->btn_txt }}
                                                                                </a>
                                                                            </div>
                                                                        @endif

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            @if ($item->gif)
                                                                <div class="d-inline d-flex">
                                                                    {!! $item->content !!}
                                                                    <img src="{{ asset('uploads/notice/gif/' . $item->gif) }}"
                                                                        alt="notice {{ $item->title }}" loading="lazy"
                                                                        class="apply-gif">
                                                                </div>
                                                            @else
                                                                {!! $item->content !!}
                                                            @endif
                                                        @endif

                                                    </li>
                                                @empty

                                                    <li class="listStyle">
                                                        <p class="text-danger">Announancements Not Available Right Now!</p>
                                                    </li>
                                                @endforelse

                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 col-12 top-card order-1 order-lg-2">
                                <div class="vc_column-inner vc_custom_1703742766457">
                                    <div class="">
                                        <div class="row g-5 justify-content-center mx-auto">

                                            <div class="col-12 card rounded-4 text-light p-4 shadow"
                                                style="background: linear-gradient(135deg, #1a458a, #0a2a5e);
                                                        box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px,
                                                           rgba(0, 0, 0, 0.22) 0px 15px 12px;">

                                                <div class="p-3 text-center gen-list mx-auto">

                                                    <h4 class="fw-bold mt-3 mb-2">
                                                        {{ $profileData->title }}
                                                    </h4>

                                                    <a href="{{ $profileData->url }}"
                                                        style="text-decoration:none; color:rgb(251, 172, 27) !important; font-size:2.3rem; font-weight:600">
                                                        &#9658; {{ $profileData->subtitle }}
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="col-12 card rounded-4">
                                                <div class="row g-3 text-center">

                                                    @php
                                                        $filteredData = $anotherData->whereNull('url')->skip(1);
                                                    @endphp

                                                    @forelse ($filteredData as $item)
                                                        <div class="col-lg-6 col-md-6 col-6">
                                                            <div class="edu-card rounded-4 p-4 fore-color-white">
                                                                <span class="display-6">{{ $item->emoji }}</span>

                                                                <h5 class="mt-2">
                                                                    {{ $item->newtitle }}
                                                                </h5>

                                                                <p class="mb-0">
                                                                    {{ $item->newsubtitle }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    @empty
                                                        <div class="col-12">
                                                            <p class="text-muted text-center">No data available</p>
                                                        </div>
                                                    @endforelse

                                                </div>
                                            </div>


                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 col-12 third-card order-3 order-lg-3">
                                <div class="vc_column-inner vc_custom_1703743411940">
                                    <div class="wpb_wrapper col-12 card rounded-4 p-4" style="background-color: #dddddd;">
                                        <div class="gen-list  yes-bg  padding-20 border-radius-medium arrow-list  ">
                                            <h2 class="title-font-bold title-font-black edu-heading">
                                                @php
                                                    $head = \App\Models\CurrentEvent::where('status', 'active')
                                                        ->whereNotNull('heading')
                                                        ->where('heading', '!=', '')
                                                        ->value('heading');
                                                @endphp

                                                @if ($head)
                                                    {{ $head }}
                                                @endif

                                            </h2>
                                            <ul>

                                                @forelse ($event as $item)
                                                    <li class="listStyle">

                                                        @if ($item->is_modal == 1)
                                                            <a type="button" 
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#noticeModal{{ $item->id }}">
                                                                {{ $item->title ?? 'View Details' }}
                                                            </a>

                                                            <!-- Modal -->
                                                            <div class="modal fade" id="noticeModal{{ $item->id }}"
                                                                tabindex="-1"
                                                                aria-labelledby="noticeModalLabel{{ $item->id }}"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                                    <div class="modal-content">

                                                                        <div class="modal-header ">
                                                                            <h5 class="modal-title"
                                                                                id="noticeModalLabel{{ $item->id }}">
                                                                                {{ $item->title }}
                                                                            </h5>
                                                                            <button type="button" class="btn-close"
                                                                                data-bs-dismiss="modal"></button>
                                                                        </div>

                                                                        <div class="modal-body">
                                                                            {!! $item->modal_content !!}
                                                                        </div>

                                                                        @if ($item->btn_txt && $item->btn_link)
                                                                            <div class="modal-footer">
                                                                                <a href="{{ $item->btn_link }}"
                                                                                    target="_blank"
                                                                                    class="btn btn-primary">
                                                                                    {{ $item->btn_txt }}
                                                                                </a>
                                                                            </div>
                                                                        @endif

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            @if ($item->gif)
                                                                <div class="d-inline d-flex">
                                                                    {!! $item->content !!}
                                                                    <img src="{{ asset('uploads/notice/gif/' . $item->gif) }}"
                                                                        alt="notice {{ $item->title }}" loading="lazy"
                                                                        class="apply-gif">
                                                                </div>
                                                            @else
                                                                {!! $item->content !!}
                                                            @endif
                                                        @endif
                                                    </li>
                                                @empty

                                                    <li class="listStyle">
                                                        <p class="text-danger">Announancements Not Available Right Now!</p>
                                                    </li>
                                                @endforelse

                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.getElementById('aiForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const textInput = document.getElementById('user_text');
            const submitBtn = document.getElementById('submitBtn');
            const loader = document.getElementById('loader');
            const responseText = document.getElementById('responseText');
            const answerWrapper = document.getElementById('answerWrapper');

            loader.style.display = 'block';
            submitBtn.disabled = true;
            answerWrapper.style.display = 'none';
            responseText.innerHTML = '';

            try {
                const response = await fetch("{{ route('ask.ai') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        user_text: textInput.value
                    })
                });

                const data = await response.json();

                loader.style.display = 'none';
                submitBtn.disabled = false;

                if (data.answer) {

                    answerWrapper.style.display = 'block';

                    typeEffect(responseText, data.answer);

                    answerWrapper.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            } catch (error) {
                loader.style.display = 'none';
                submitBtn.disabled = false;
                alert("Sorry, connection slow hai. Dobara try karein.");
            }
        });

        function typeEffect(element, text) {
            let i = 0;
            element.innerHTML = "";
            const timer = setInterval(() => {
                if (i < text.length) {
                    if (text.charAt(i) === "\n") {
                        element.innerHTML += "<br>";
                    } else {
                        element.innerHTML += text.charAt(i);
                    }
                    i++;
                } else {
                    clearInterval(timer);
                }
            }, 5);
        }
    </script>

    <script type="application/ld+json">
        {
         "@@context": "https://schema.org",
         "@@type": "EducationalOrganization",
         "name": "EJCET AI",
         "url": "https://ejcet.ai/"
        }
    </script>

    <script type="application/ld+json">
        {
         "@@context": "https://schema.org",
         "@@type": "WebSite",
         "name": "EJCET AI",
         "url": "https://ejcet.ai/",
         "potentialAction": {
           "@@type": "SearchAction",
           "target": "https://ejcet.ai/search?q={search_term_string}",
           "query-input": "required name=search_term_string"
         }
        }
    </script>

    <script type="application/ld+json">
        {
         "@@context": "https://schema.org",
         "@@type": "Exam",
         "name": "EJCET 2026",
         "provider": {
           "@@type": "Organization",
           "name": "EJCET AI"
         }
        }
    </script>
@endsection
