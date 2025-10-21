<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="index-page">

    <header id="header" class="header fixed-top">

        <div class="topbar d-flex align-items-center dark-background">
            <div class="container d-flex justify-content-center justify-content-md-between">
                <div class="contact-info d-flex align-items-center">

                    @if ($settings->email)
                        <a href="mailto:{{ $settings->email }}"
                            class="flex items-center d-flex align-items-center text-gray-600 hover:text-blue-600 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ $settings->email }}
                        </a>
                    @endif


                    <span>
                        @if ($settings->phone)
                            <a href="tel:{{ $settings->phone }}"
                                class="flex items-center d-flex align-items-center ms-4 text-gray-600 hover:text-blue-600 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                {{ $settings->phone }}
                            </a>
                        @endif
                    </span>
                </div>
                <div class="social-links d-none d-md-flex align-items-center">
                    <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div><!-- End Top Bar -->

        <div class="branding d-flex align-items-cente">

            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="index.html" class="logo d-flex align-items-center">
                    <img src="{{ Storage::url($settings->logo) }}" alt="logo" class="h-100">
                    <h1 class="sitename">{{ $settings->company_name }}</h1>
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li><a href="#hero" class="active">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#portfolio">Portfolio</a></li>
                        <li><a href="#team">Team</a></li>
                        <li class="dropdown"><a href="#"><span>Dropdown</span> <i
                                    class="bi bi-chevron-down toggle-dropdown"></i></a>
                            <ul>
                                <li><a href="#client">Client</a></li>
                                <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i
                                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                                    <ul>
                                        <li><a href="#">Deep Dropdown 1</a></li>
                                        <li><a href="#">Deep Dropdown 2</a></li>
                                        <li><a href="#">Deep Dropdown 3</a></li>
                                        <li><a href="#">Deep Dropdown 4</a></li>
                                        <li><a href="#">Deep Dropdown 5</a></li>
                                    </ul>
                                </li>
                                <li><a href="#">Dropdown 2</a></li>
                                <li><a href="#">Dropdown 3</a></li>
                                <li><a href="#">Dropdown 4</a></li>
                            </ul>
                        </li>

                        <!-- Megamenu 2 -->
                        <li class="megamenu-2"><a href="#"><span>Megamenu</span> <i
                                    class="bi bi-chevron-down toggle-dropdown"></i></a>

                            <!-- Mobile Megamenu -->
                            <ul class="mobile-megamenu">

                                <li><a href="#">Product Analytics</a></li>
                                <li><a href="#">Customer Insights</a></li>
                                <li><a href="#">Market Research</a></li>

                                <li class="dropdown"><a href="#"><span>Enterprise Software</span> <i
                                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                                    <ul>
                                        <li><a href="#">CRM Solutions</a></li>
                                        <li><a href="#">ERP Systems</a></li>
                                        <li><a href="#">Workflow Automation</a></li>
                                        <li><a href="#">Document Management</a></li>
                                        <li><a href="#">Business Intelligence</a></li>
                                        <li><a href="#">Integration Platform</a></li>
                                    </ul>
                                </li>

                                <li class="dropdown"><a href="#"><span>Development Tools</span> <i
                                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                                    <ul>
                                        <li><a href="#">Code Editors</a></li>
                                        <li><a href="#">Version Control</a></li>
                                        <li><a href="#">Testing Frameworks</a></li>
                                        <li><a href="#">Deployment Tools</a></li>
                                        <li><a href="#">API Management</a></li>
                                        <li><a href="#">Performance Monitoring</a></li>
                                    </ul>
                                </li>

                                <li class="dropdown"><a href="#"><span>Creative Suite</span> <i
                                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                                    <ul>
                                        <li><a href="#">Design Software</a></li>
                                        <li><a href="#">Video Editing</a></li>
                                        <li><a href="#">Audio Production</a></li>
                                        <li><a href="#">Animation Tools</a></li>
                                        <li><a href="#">Photo Editing</a></li>
                                        <li><a href="#">3D Modeling</a></li>
                                    </ul>
                                </li>

                                <li class="dropdown"><a href="#"><span>Resources</span> <i
                                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                                    <ul>
                                        <li><a href="#">Documentation</a></li>
                                        <li><a href="#">Tutorials</a></li>
                                        <li><a href="#">Community</a></li>
                                        <li><a href="#">Blog Posts</a></li>
                                    </ul>
                                </li>

                            </ul><!-- End Mobile Megamenu -->

                            <!-- Desktop Megamenu -->
                            <div class="desktop-megamenu">

                                <div class="tab-navigation">
                                    <ul class="nav nav-tabs flex-column" id="2190-megamenu-tabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="2190-tab-1-tab" data-bs-toggle="tab"
                                                data-bs-target="#2190-tab-1" type="button" role="tab"
                                                aria-controls="2190-tab-1" aria-selected="true">
                                                <i class="bi bi-building-gear"></i>
                                                <span>Enterprise Software</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="2190-tab-2-tab" data-bs-toggle="tab"
                                                data-bs-target="#2190-tab-2" type="button" role="tab"
                                                aria-controls="2190-tab-2" aria-selected="false">
                                                <i class="bi bi-code-slash"></i>
                                                <span>Development Tools</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="2190-tab-3-tab" data-bs-toggle="tab"
                                                data-bs-target="#2190-tab-3" type="button" role="tab"
                                                aria-controls="2190-tab-3" aria-selected="false">
                                                <i class="bi bi-palette"></i>
                                                <span>Creative Suite</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="2190-tab-4-tab" data-bs-toggle="tab"
                                                data-bs-target="#2190-tab-4" type="button" role="tab"
                                                aria-controls="2190-tab-4" aria-selected="false">
                                                <i class="bi bi-journal-text"></i>
                                                <span>Resources</span>
                                            </button>
                                        </li>
                                    </ul>
                                </div>

                                <div class="tab-content">

                                    <!-- Enterprise Software Tab -->
                                    <div class="tab-pane fade show active" id="2190-tab-1" role="tabpanel"
                                        aria-labelledby="2190-tab-1-tab">
                                        <div class="content-grid">
                                            <div class="product-section">
                                                <h4>Core Solutions</h4>
                                                <div class="product-list">
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-people"></i>
                                                        <div>
                                                            <span>CRM Solutions</span>
                                                            <small>Manage customer relationships effectively</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-diagram-3"></i>
                                                        <div>
                                                            <span>ERP Systems</span>
                                                            <small>Integrate all business processes</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-gear-wide"></i>
                                                        <div>
                                                            <span>Workflow Automation</span>
                                                            <small>Streamline repetitive tasks</small>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="product-section">
                                                <h4>Data &amp; Analytics</h4>
                                                <div class="product-list">
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-file-earmark-text"></i>
                                                        <div>
                                                            <span>Document Management</span>
                                                            <small>Organize and secure documents</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-bar-chart"></i>
                                                        <div>
                                                            <span>Business Intelligence</span>
                                                            <small>Make data-driven decisions</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-share"></i>
                                                        <div>
                                                            <span>Integration Platform</span>
                                                            <small>Connect all your systems</small>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="featured-banner">
                                            <div class="banner-content">
                                                <img src="assets/img/misc/misc-7.webp" alt="Enterprise Solutions"
                                                    class="banner-image">
                                                <div class="banner-info">
                                                    <h5>Enterprise Package</h5>
                                                    <p>Comprehensive business management solution with advanced features
                                                        and 24/7 support.</p>
                                                    <a href="#" class="cta-btn">Get Started <i
                                                            class="bi bi-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Development Tools Tab -->
                                    <div class="tab-pane fade" id="2190-tab-2" role="tabpanel"
                                        aria-labelledby="2190-tab-2-tab">
                                        <div class="content-grid">
                                            <div class="product-section">
                                                <h4>Code &amp; Build</h4>
                                                <div class="product-list">
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-code-square"></i>
                                                        <div>
                                                            <span>Code Editors</span>
                                                            <small>Advanced development environment</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-git"></i>
                                                        <div>
                                                            <span>Version Control</span>
                                                            <small>Track changes and collaborate</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-check2-square"></i>
                                                        <div>
                                                            <span>Testing Frameworks</span>
                                                            <small>Ensure code quality</small>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="product-section">
                                                <h4>Deploy &amp; Monitor</h4>
                                                <div class="product-list">
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-cloud-upload"></i>
                                                        <div>
                                                            <span>Deployment Tools</span>
                                                            <small>Seamless application deployment</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-api"></i>
                                                        <div>
                                                            <span>API Management</span>
                                                            <small>Design and manage APIs</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-speedometer2"></i>
                                                        <div>
                                                            <span>Performance Monitoring</span>
                                                            <small>Track application performance</small>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="featured-banner">
                                            <div class="banner-content">
                                                <img src="assets/img/misc/misc-12.webp" alt="Development Tools"
                                                    class="banner-image">
                                                <div class="banner-info">
                                                    <h5>Developer Suite</h5>
                                                    <p>Complete toolkit for modern development teams with integrated
                                                        CI/CD pipelines.</p>
                                                    <a href="#" class="cta-btn">Explore Tools <i
                                                            class="bi bi-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Creative Suite Tab -->
                                    <div class="tab-pane fade" id="2190-tab-3" role="tabpanel"
                                        aria-labelledby="2190-tab-3-tab">
                                        <div class="content-grid">
                                            <div class="product-section">
                                                <h4>Design &amp; Visual</h4>
                                                <div class="product-list">
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-brush"></i>
                                                        <div>
                                                            <span>Design Software</span>
                                                            <small>Professional graphic design tools</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-camera-video"></i>
                                                        <div>
                                                            <span>Video Editing</span>
                                                            <small>Professional video production</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-image"></i>
                                                        <div>
                                                            <span>Photo Editing</span>
                                                            <small>Advanced image manipulation</small>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="product-section">
                                                <h4>Media Production</h4>
                                                <div class="product-list">
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-music-note"></i>
                                                        <div>
                                                            <span>Audio Production</span>
                                                            <small>Professional audio editing</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-play-circle"></i>
                                                        <div>
                                                            <span>Animation Tools</span>
                                                            <small>Create stunning animations</small>
                                                        </div>
                                                    </a>
                                                    <a href="#" class="product-link">
                                                        <i class="bi bi-box"></i>
                                                        <div>
                                                            <span>3D Modeling</span>
                                                            <small>Advanced 3D design software</small>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="featured-banner">
                                            <div class="banner-content">
                                                <img src="assets/img/misc/misc-5.webp" alt="Creative Suite"
                                                    class="banner-image">
                                                <div class="banner-info">
                                                    <h5>Creative Pro</h5>
                                                    <p>Everything you need for creative projects, from concept to final
                                                        production.</p>
                                                    <a href="#" class="cta-btn">Start Creating <i
                                                            class="bi bi-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Resources Tab -->
                                    <div class="tab-pane fade" id="2190-tab-4" role="tabpanel"
                                        aria-labelledby="2190-tab-4-tab">
                                        <div class="resources-layout">
                                            <div class="resource-categories">
                                                <div class="resource-category">
                                                    <i class="bi bi-book"></i>
                                                    <h5>Documentation</h5>
                                                    <p>Comprehensive guides and API references for all our products and
                                                        services.</p>
                                                    <a href="#" class="resource-link">Browse Docs <i
                                                            class="bi bi-arrow-right"></i></a>
                                                </div>
                                                <div class="resource-category">
                                                    <i class="bi bi-play-circle"></i>
                                                    <h5>Video Tutorials</h5>
                                                    <p>Step-by-step video guides to help you get the most out of our
                                                        solutions.</p>
                                                    <a href="#" class="resource-link">Watch Tutorials <i
                                                            class="bi bi-arrow-right"></i></a>
                                                </div>
                                                <div class="resource-category">
                                                    <i class="bi bi-chat-square-dots"></i>
                                                    <h5>Community Forum</h5>
                                                    <p>Connect with other users, share tips, and get answers to your
                                                        questions.</p>
                                                    <a href="#" class="resource-link">Join Community <i
                                                            class="bi bi-arrow-right"></i></a>
                                                </div>
                                                <div class="resource-category">
                                                    <i class="bi bi-newspaper"></i>
                                                    <h5>Blog &amp; Articles</h5>
                                                    <p>Latest insights, best practices, and industry trends from our
                                                        experts.</p>
                                                    <a href="#" class="resource-link">Read Blog <i
                                                            class="bi bi-arrow-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div><!-- End Desktop Megamenu -->

                        </li><!-- End Megamenu 2 -->

                        <li><a href="#contact">Contact</a></li>

                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>

            </div>

        </div>

    </header>

    <main class="main">

        @yield('content')

    </main>

    <footer id="footer" class="footer position-relative dark-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-5 col-md-12 footer-about">
                    <a href="index.html" class="logo d-flex align-items-center">
                        <span class="sitename">{{ $settings->company_name }}</span>
                    </a>
                    <p>{{ $aboutSection->description }}</p>
                    <div class="social-links d-flex mt-4">
                        <a href=""><i class="bi bi-twitter-x"></i></a>
                        <a href=""><i class="bi bi-facebook"></i></a>
                        <a href=""><i class="bi bi-instagram"></i></a>
                        <a href=""><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-6 footer-links">
                    <h4>Useful Links</h4>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About us</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Terms of service</a></li>
                        <li><a href="#">Privacy policy</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-6 footer-links">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="#">Web Design</a></li>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Product Management</a></li>
                        <li><a href="#">Marketing</a></li>
                        <li><a href="#">Graphic Design</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
                    <h4>Contact Us</h4>
                    {{-- <p>A108 Adam Street</p>
                    <p>New York, NY 535022</p> --}}
                    <p>{{ $settings->address }}</p>
                    <p class="mt-4"><strong>Phone:</strong> <span>{{ $settings->phone }}</span></p>
                    <p><strong>Email:</strong> <span>{{ $settings->email }}</span></p>
                </div>

            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">{{ $settings->company_name }}</strong> <span>All
                    Rights
                    Reserved</span></p>
            <div class="credits">
                Designed by <a href="https://monroviamatrix.com/">Marcus Suah</a>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
