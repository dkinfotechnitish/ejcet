<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Title Meta -->
    <meta charset="utf-8">
    <title>Educationji Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Darkone: An advanced, fully responsive admin dashboard template packed with features to streamline your analytics and management needs.">
    <meta name="author" content="StackBros">
    <meta name="keywords" content="Darkone, admin dashboard, responsive template, analytics, modern UI, management tools">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#ffffff">

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/logo.webp') }}">

    <!-- Vendor css -->
    <link href="{{ asset('assets/admin/css/vendor.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Icons css -->
    <link href="{{ asset('assets/admin/css/icons.min.css') }}" rel="stylesheet" type="text/css">

    <!-- App css -->
    <link href="{{ asset('assets/admin/css/style.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Theme Config js -->
    <script src="{{ asset('assets/admin/js/config.js') }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

</head>

<body>

    <!-- START Wrapper -->
    <div class="app-wrapper">

        <!-- Topbar Start -->
        <header class="app-topbar">
            <div class="container-fluid">
                <div class="navbar-header">
                    <div class="d-flex align-items-center gap-2">
                        <!-- Menu Toggle Button -->
                        <div class="topbar-item">
                            <button type="button" class="button-toggle-menu topbar-button">
                                <iconify-icon icon="solar:hamburger-menu-outline"
                                    class="fs-24 align-middle"></iconify-icon>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <div class="topbar-item">
                            <button type="button" class="topbar-button" id="light-dark-mode">
                                <iconify-icon icon="solar:moon-outline"
                                    class="fs-22 align-middle light-mode"></iconify-icon>
                                <iconify-icon icon="solar:sun-2-outline"
                                    class="fs-22 align-middle dark-mode"></iconify-icon>
                            </button>
                        </div>

                        <!-- User -->
                        <div class="dropdown topbar-item">
                            <a type="button" class="topbar-button" id="page-header-user-dropdown"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle" width="32"
                                        src="{{ asset('assets/admin/images/users/avatar-1.jpg') }}" alt="avatar-3">
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Welcome!
                                    @auth
                                        <strong class="text-success">{{ auth()->user()->name }}</strong> <br>

                                        <strong class="text-muted mt-2">{{ auth()->user()->email }}</strong>
                                    @endauth

                                </h6>

                                <div class="dropdown-divider my-1"></div>

                                <form action="{{ route('logout') }}" method="post">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <iconify-icon icon="solar:logout-3-outline"
                                            class="align-middle me-2 fs-18"></iconify-icon><span
                                            class="align-middle">Logout</span>
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @php
            $headlogo = \App\Models\TopHead::where('status', 'active')->where('logo', '!=', '')->latest()->first();
        @endphp

        <div class="app-sidebar">
            <!-- Sidebar Logo -->
            <div class="logo-box">
                <a href="#" class="logo-dark">
                    @if (!empty($headlogo->logo))
                        <img class="logo-sm" src="{{ asset('uploads/logo/' . $headlogo->logo) }}"
                            alt="EducationJi Logo">
                    @else
                        <span>No Logo</span>
                    @endif
                    @if (!empty($headlogo->logo))
                        <img class="logo-lg" src="{{ asset('uploads/logo/' . $headlogo->logo) }}"
                            alt="EducationJi Logo">
                    @endif
                </a>

                <a href="#" class="logo-light">
                    @if (!empty($headlogo->logo))
                        <img class="logo-sm" src="{{ asset('uploads/logo/' . $headlogo->logo) }}"
                            alt="EducationJi Logo">
                    @else
                        <span>No Logo</span>
                    @endif
                    @if (!empty($headlogo->logo))
                        <img class="logo-lg" src="{{ asset('uploads/logo/' . $headlogo->logo) }}"
                            alt="EducationJi Logo">
                    @endif
                </a>
            </div>

            <div class="scrollbar" data-simplebar="">

                <ul class="navbar-nav" id="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.index') }}">
                            <span class="nav-icon">
                                <i class="fa fa-dashboard fa-1x text-primary"></i>
                            </span>
                            <span class="nav-text"> Dashboard </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-arrow collapsed" href="#sidebarAuthentication"
                            data-bs-toggle="collapse" role="button" aria-expanded="false"
                            aria-controls="sidebarAuthentication">
                            <span class="nav-icon">
                                <i class="fa fa-home fa-1x text-primary "></i>
                            </span>
                            <span class="nav-text"> Home Page </span>
                        </a>
                        <div class="collapse" id="sidebarAuthentication" style="">
                            <ul class="nav sub-navbar-nav">

                                <li class="sub-nav-item">
                                    <a class="sub-nav-link" href="{{ route('admin.home.header.list') }}">
                                        <i class="fa fa-bars fa-1x text-primary"></i> &nbsp; Header Section </a>
                                </li>

                                <li class="sub-nav-item">
                                    <a class="sub-nav-link" href="{{ route('admin.home.notice.list') }}">
                                        <i class="fa fa-file-pdf-o fa-1x text-info"></i> &nbsp; Public
                                        Notice</a>
                                </li>

                                <li class="sub-nav-item">
                                    <a class="sub-nav-link" href="{{ route('admin.home.event.list') }}">
                                        <i class="fa fa-calendar text-warning fa-1x"></i> &nbsp; Current Event
                                    </a>
                                </li>

                                <li class="sub-nav-item">
                                    <a class="sub-nav-link" href="{{ route('admin.modal.index') }}">
                                        <i class="fa fa-window-maximize text-success fa-1x"></i> &nbsp; PopUp Content
                                    </a>
                                </li>

                                <li class="sub-nav-item">
                                    <a class="nav-link" href="{{ route('admin.candidate.profile.list') }}">
                                        <i class="fa fa-book fa-1x text-danger" aria-hidden="true"></i>

                                        <span class="nav-text"> Candidate Activity</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.about.list') }}">
                            <i class="fa fa-info text-primary fa-1x" aria-hidden="true"></i>

                            <span class="nav-text"> About Us</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-arrow collapsed" href="#courseMenu" data-bs-toggle="collapse"
                            role="button" aria-expanded="false" aria-controls="courseMenu">
                            <span class="nav-icon">
                                <i class="fa fa-book fa-1x text-primary" aria-hidden="true"></i>
                            </span>
                            <span class="nav-text"> Courses </span>
                        </a>
                        <div class="collapse" id="courseMenu" style="">
                            <ul class="nav sub-navbar-nav">

                                <li class="sub-nav-item">
                                    <a class="sub-nav-link" href="{{ route('admin.course.category.list') }}">
                                        <i class="fa fa-graduation-cap fa-1x text-primary" aria-hidden="true"></i>
                                        &nbsp;
                                        Course Category</a>
                                </li>

                                <li class="sub-nav-item">
                                    <a class="sub-nav-link" href="{{ route('admin.course.list') }}">
                                        <i class="fa fa-graduation-cap fa-1x text-warning" aria-hidden="true"></i>
                                        &nbsp; Course
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.info.bulletin.list') }}">
                            <i class="fa fa-sticky-note fa-1x text-primary" aria-hidden="true"></i>

                            <span class="nav-text"> Information Bulletin </span>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.scholarship.list') }}">
                            <i class="fa fa-star-o fa-1x text-primary" aria-hidden="true"></i>

                            <span class="nav-text"> Scholarship</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.announcement.docs.list') }}">
                            <i class="fa fa-file-text-o fa-1x text-primary" aria-hidden="true"></i>

                            <span class="nav-text"> Docs & Announcements</span>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link menu-arrow collapsed" href="#collegeMenu" data-bs-toggle="collapse"
                            role="button" aria-expanded="false" aria-controls="collegeMenu">
                            <span class="nav-icon">
                                <i class="fa fa-university fa-1x text-primary" aria-hidden="true"></i>
                            </span>
                            <span class="nav-text"> College </span>
                        </a>
                        <div class="collapse" id="collegeMenu" style="">
                            <ul class="nav sub-navbar-nav">

                                <li class="sub-nav-item">
                                    <a class="sub-nav-link" href="{{ route('admin.college.top.list') }}">
                                        <i class="fa fa-university fa-1x text-primary" aria-hidden="true"></i>
                                        &nbsp; head section
                                    </a>
                                </li>

                                <li class="sub-nav-item">
                                    <a class="sub-nav-link" href="{{ route('admin.college.list') }}">
                                        <i class="fa fa-university fa-1x text-primary" aria-hidden="true"></i>
                                        &nbsp;
                                        <span class="nav-text"> College </span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.syllabus.list') }}">
                            <i class="fa fa-file text-primary fa-1x" aria-hidden="true"></i>

                            <span class="nav-text"> Syllabus & Pattern</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.contact.list') }}">
                            <i class="fa fa-phone text-primary fa-1x" aria-hidden="true"></i>

                            <span class="nav-text"> Contact Us</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.policy.list') }}">
                            <i class="fa fa-user-secret fa-1x text-primary" aria-hidden="true"></i>

                            <span class="nav-text"> Policies Pages</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.faq.list') }}">
                            <i class="fa fa-question-circle fa-1x text-primary" aria-hidden="true"></i>

                            <span class="nav-text"> FAQs</span>
                        </a>
                    </li>
                  
                  <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.enquiry.list') }}">
                            <i class="fa fa-comment fa-1x text-primary" aria-hidden="true"></i>
                            <span class="nav-text"> Enquiries</span>
                        </a>
                    </li>


                </ul>
            </div>
        </div>

        <div class="page-content">
            @yield('adminContent')

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 text-center">
                            <script>
                                document.write(new Date().getFullYear())
                            </script> &copy; EducationJi by
                            <strong><a href="https://dkinfotechsolutions.com/" id="liveTime">Dkinfotech Solutions |
                                    <span></span> </a></strong>.
                        </div>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <script>
        function updateTime() {
            const now = new Date();

            const options = {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
                timeZone: 'Asia/Kolkata'
            };

            document.querySelector('#liveTime span').innerText =
                now.toLocaleString('en-IN', options);
        }

        updateTime();
        setInterval(updateTime, 1000);
    </script>
    <script src="{{ asset('assets/admin/js/vendor.min.js') }}"></script>

    <script src="{{ asset('assets/admin/js/app.js') }}"></script>

    @if (Request::is('dashboard'))
        <script src="{{ asset('assets/admin/vendor/jsvectormap/maps/world-merc.js') }}"></script>
        <script src="{{ asset('assets/admin/vendor/jsvectormap/maps/world.js') }}"></script>
        <script src="{{ asset('assets/admin/vendor/jsvectormap/js/jsvectormap.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/pages/dashboard.js') }}"></script>
    @endif


    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

</body>

</html>
