{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:header container class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <a href="{{ route('dashboard') }}" class="ms-2 me-5 flex items-center space-x-2 rtl:space-x-reverse lg:ms-0" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navbar class="-mb-px max-lg:hidden">
                <flux:navbar.item icon="layout-grid" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:navbar.item>
            </flux:navbar>

            <flux:spacer />

            <flux:navbar class="me-1.5 space-x-0.5 rtl:space-x-reverse py-0!">
                <flux:tooltip :content="__('Search')" position="bottom">
                    <flux:navbar.item class="!h-10 [&>div>svg]:size-5" icon="magnifying-glass" href="#" :label="__('Search')" />
                </flux:tooltip>
                <flux:tooltip :content="__('Repository')" position="bottom">
                    <flux:navbar.item
                        class="h-10 max-lg:hidden [&>div>svg]:size-5"
                        icon="folder-git-2"
                        href="https://github.com/laravel/livewire-starter-kit"
                        target="_blank"
                        :label="__('Repository')"
                    />
                </flux:tooltip>
                <flux:tooltip :content="__('Documentation')" position="bottom">
                    <flux:navbar.item
                        class="h-10 max-lg:hidden [&>div>svg]:size-5"
                        icon="book-open-text"
                        href="https://laravel.com/docs/starter-kits#livewire"
                        target="_blank"
                        label="Documentation"
                    />
                </flux:tooltip>
            </flux:navbar>

            <!-- Desktop User Menu -->
            <flux:dropdown position="top" align="end">
                <flux:profile
                    class="cursor-pointer"
                    :initials="auth()->user()->initials()"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        <!-- Mobile Menu -->
        <flux:sidebar stashable sticky class="lg:hidden border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="ms-1 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')">
                    <flux:navlist.item icon="layout-grid" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <flux:navlist variant="outline">
                <flux:navlist.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                {{ __('Repository') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                {{ __('Documentation') }}
                </flux:navlist.item>
            </flux:navlist>
        </flux:sidebar>

        {{ $slot }}

        @fluxScripts
    </body>
</html> --}}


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

    <link rel="stylesheet" href="https://unpkg.com/trix@2.0.0/dist/trix.css">
    {{-- <link rel="stylesheet" href="https://cdn.ckeditor.com/4.22.1/standard/contents.css"> --}}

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
            <div class="topbar-custom">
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



        <script src="https://unpkg.com/trix@2.0.0/dist/trix.umd.min.js"></script>
        {{-- <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script> --}}
        <!-- FORCE CACHE BUST -->
        {{-- <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js?v=1"></script> --}}


        <!-- App js-->
        <script src="{{ asset('assets/js/app.js') }}"></script>


        @livewireScripts
    </body>

</html>
