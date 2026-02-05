
<!DOCTYPE html>
<html>

<head>
    <title>Adshmin Dashboard</title>
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/titleDM.png') }}">

    <!-- App css -->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Head CSS -->
    {{-- <script src="{{ asset('assets/js/head.js') }}"></script> --}}

    {{-- <link rel="stylesheet" href="https://unpkg.com/trix@2.0.0/dist/trix.css"> --}}
    <link rel="stylesheet" href="https://cdn.ckeditor.com/4.22.1/standard/contents.css">
    {{-- <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet"> --}}

    <style>
        /* ========= CKEDITOR HARD FIX FOR ADMIN TEMPLATE ========= */

        .cke {
            display: block !important;
            visibility: visible !important;
            height: auto !important;
            min-height: 300px !important;
        }

        .cke_contents {
            display: block !important;
            height: 260px !important;
            min-height: 260px !important;
        }

        .cke_top {
            display: block !important;
            visibility: visible !important;
        }

        .cke_toolbar,
        .cke_toolgroup {
            display: inline-block !important;
        }

        .cke_inner {
            display: block !important;
        }

        .cke iframe {
            min-height: 250px !important;
        }

        /* REMOVE bootstrap/form-control interference */
        .form-control.cke_editable,
        textarea.cke_source {
            height: auto !important;
        }
    </style>
    @livewireStyles
</head>

<body>
    <!-- body start -->

    <body data-menu-color="dark" data-sidebar="default">

        <!-- Start Begin Page -->
        <div id="app-layout">

            <!-- Topbar Start -->
            <div class="topbar-custom mx-4">
                <div class="">
                    <div class="d-flex justify-content-between">
                        <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                            <li>
                                <button type="button" class="button-toggle-menu nav-link">
                                    <iconify-icon icon="solar:hamburger-menu-linear"
                                        class="fs-22 align-middle text-dark"></iconify-icon>
                                </button>
                            </li>
                            <li class="d-none d-lg-block">
                                <form class="app-search d-none d-md-block me-auto">
                                    <div class="position-relative topbar-search">
                                        <iconify-icon icon="solar:minimalistic-magnifer-line-duotone"
                                            class="fs-18 align-middle text-dark position-absolute text-dark top-50 translate-middle-y ms-2">
                                        </iconify-icon>
                                        <input type="text" class="form-control shadow-none"
                                            placeholder="Search for somethings" />
                                    </div>
                                </form>
                            </li>
                        </ul>

                        <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center gap-2">
                            <!-- Light/Dark Mode Button Themes -->
                            <li class="d-none d-sm-flex">
                                <button type="button"
                                    class="btn nav-link d-flex align-items-center justify-content-center"
                                    id="light-dark-mode">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <iconify-icon icon="solar:sun-2-bold-duotone"
                                            class="fs-22 text-dark align-middle dark-mode"></iconify-icon>
                                        <iconify-icon icon="solar:moon-bold-duotone"
                                            class="fs-22 text-dark align-middle light-mode"></iconify-icon>
                                    </div>
                                </button>
                            </li>

                            <!-- Notifications -->
                            <li class="dropdown notification-list topbar-dropdown">
                                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#"
                                    role="button" aria-expanded="false" data-bs-auto-close="outside">
                                    <iconify-icon icon="solar:bell-bing-bold-duotone"
                                        class="fs-22 text-dark align-middle"></iconify-icon>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end dropdown-lg dropdown-notifications">

                                    <div class="dropdown-item noti-title">
                                        <p class="m-0 fs-14 mb-0 fw-medium text-dark">
                                            <span class="float-end">
                                                <a href="" class="text-dark">
                                                    <small>
                                                        <iconify-icon icon="solar:close-circle-broken"
                                                            class="fs-20 text-dark align-middle light-mode"></iconify-icon>
                                                    </small>
                                                </a>
                                            </span>
                                            Your Notifications
                                        </p>
                                    </div>

                                    <!-- Navbar -->
                                    <div class="notification-tabs">
                                        <div class="border-bottom border-dashed">
                                            <ul class="nav nav-tabs nav-tabs-custom border-bottom-0 mb-2"
                                                role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link-tab mx-0 active fw-medium" data-bs-toggle="tab"
                                                        href="#viewAll" role="tab" aria-selected="true">
                                                        View All
                                                        <span
                                                            class="badge bg-light ms-1 text-dark rounded-2 fs-12">24</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item text-muted" role="presentation">
                                                    <a class="nav-link-tab mx-0 fw-medium" data-bs-toggle="tab"
                                                        href="#files" role="tab" aria-selected="false"
                                                        tabindex="-1">Projects</a>
                                                </li>
                                                <li class="nav-item text-muted" role="presentation">
                                                    <a class="nav-link-tab mx-0 fw-medium" data-bs-toggle="tab"
                                                        href="#jobs" role="tab" aria-selected="false"
                                                        tabindex="-1">Team</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- User Dropdown -->
                            <li class="dropdown notification-list topbar-dropdown">
                                <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown"
                                    href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                    <img src="{{ asset('assets/images/user.png') }}" alt="user-image"
                                        class="img-fluid " />
                                </a>
                                <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                                    <!-- item-->
                                    <div
                                        class="dropdown-header noti-title border-bottom border-dashed d-flex align-items-center">
                                        <img src="assets/images/users/avatar/avatar-07.svg" alt="user-image"
                                            class="avatar avatar-xs rounded-circle me-2" />
                                        <h6 class="text-overflow m-0">Welcome !</h6>
                                    </div>

                                    <!-- item-->
                                    <a href="pages-profile.html"
                                        class="dropdown-item notify-item border-bottom border-dashed">
                                        <iconify-icon icon="solar:user-bold-duotone" class="fs-18 align-middle"
                                            id="selected-language-image"></iconify-icon>
                                        <span>My Account</span>
                                    </a>

                                    <!-- item-->
                                    <a href="auth-logout.html" class="dropdown-item notify-item">

                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <iconify-icon icon="solar:logout-2-bold-duotone"
                                                class="fs-18 align-middle"
                                                id="selected-language-image"></iconify-icon>
                                            <button type="submit" class="border border-none bg-white">
                                                Logout
                                            </button>
                                        </form>
                                    </a>
                                </div>
                            </li>



                        </ul>
                    </div>
                </div>
            </div>


        </div>
        <!-- End Begin Page -->

        <!-- Vendor -->
        <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/libs/iconify-icon/iconify-icon.min.js') }}"></script>
        <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
        <script src="{{ asset('assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
        <script src="{{ asset('assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
        <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>

        <!-- Echarts JS -->
        <script src="{{ asset('assets/libs/echarts/echarts.min.js') }}"></script>

        <!-- Widgets Init Js -->
        <script src="{{ asset('assets/js/pages/crm-dashboard.init.js') }}"></script>



        {{-- ck-editor files  --}}
        <script src="{{ asset('assets/js/tinymce/tinymce.min.js') }}"></script>
        {{-- <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script> --}}

        {{-- alert --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="{{ asset('assets/js/sweetalert-global.js') }}"></script>



        <!-- App js-->
        <script src="{{ asset('assets/js/app.js') }}"></script>
        @livewireScripts
    </body>

</html>
