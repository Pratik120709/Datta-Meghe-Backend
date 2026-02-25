{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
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

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-menu-button"
                />

                <flux:menu class="w-[220px]">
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
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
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

        {{ $slot }}

        @fluxScripts
    </body>
</html> --}}

{{-- HEADER (theme header + CSS + JS) --}}
@include('components.layouts.app.header')
<!-- Left Sidebar Start -->

<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="logo-box">
                <a href="/" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('assets/images/nav-logo-tran.png') }}" alt="" height="60">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('assets/images/nav-logo-tran.png') }}" alt="" height="60">
                    </span>
                </a>
            </div>

            <ul id="side-navbar">

                <li class="menu-title">Menu</li>

                <li>
                    <a href="#sidebarDashboards" data-bs-toggle="collapse">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:widget-6-bold-duotone"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Dashboards </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarDashboards">
                        <ul class="nav-second-level">
                            <li>
                                <a href="index.html" class="tp-link"><i class="ti ti-point"></i>CRM</a>
                            </li>
                            <li>
                                <a href="ecommerce.html" class="tp-link"><i class="ti ti-point"></i>E
                                    Commerce</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="menu-title mt-2">Pages</li>

                <li class="menu-title mt-2">General</li>

                <li>
                    <a href="#sidebarBaseui" data-bs-toggle="collapse">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:leaf-bold-duotone"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Institute </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarBaseui">
                        <ul class="nav-second-level">
                            @if (auth()->user()->role === 'super_admin')
                                <a href="{{ route('super.pages') }}" class="tp-link">
                                    <i class="ti ti-point"></i> Pages
                                </a>
                            @elseif(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.pages') }}" class="tp-link">
                                    <i class="ti ti-point"></i> Pages
                                </a>
                            @endif
                        </ul>

                        
                        <ul class="nav-second-level">
                            @if (auth()->user()->role === 'super_admin')
                                <a href="{{ route('super.independent-pages') }}" class="tp-link">
                                    <i class="ti ti-point"></i> Independent Pages
                                </a>
                            @elseif(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.independent-pages') }}" class="tp-link">
                                    <i class="ti ti-point"></i> Independent Pages
                                </a>
                            @endif
                        </ul>

                       
                    </div>
                   
                </li>

                <li>
                    <a href="#menu" data-bs-toggle="collapse">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:fire-minimalistic-bold-duotone"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Menu </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div class="collapse" id="menu">
                        <ul class="nav-second-level">
                        @if (auth()->user()->role === 'super_admin')
                            <a href="{{ route('super.menus') }}" class="tp-link">
                                <i class="ti ti-point"></i> Menus
                            </a>
                        @elseif(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.pages') }}" class="tp-link">
                                <i class="ti ti-point"></i> Menus
                            </a>
                        @endif
                    </ul>


                    </div>

                </li>

                <li>
                    <a href="#programs" data-bs-toggle="collapse">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:fire-minimalistic-bold-duotone"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Programs </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div class="collapse" id="programs">
                        <ul class="nav-second-level">

                            @if (auth()->user()->role === 'super_admin')
                                <li>
                                    <a href="{{ route('super.programs') }}" class="tp-link">
                                        <i class="ti ti-point"></i> Programs
                                    </a>
                                </li>
                            {{-- @elseif (auth()->user()->role === 'admin')
                                <li>
                                    <a href="{{ route('post.index') }}" class="tp-link">
                                        <i class="ti ti-point"></i> Department and Programs
                                    </a>
                                </li> --}}
                            @endif

                        </ul>

                    </div>

                </li>

                {{-- <li>
                    <a href="#sidebarIcons" data-bs-toggle="collapse">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:fire-minimalistic-bold-duotone"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Post </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div class="collapse" id="sidebarIcons">
                        <ul class="nav-second-level">

                            @if (auth()->user()->role === 'super_admin')
                                <li>
                                    <a href="{{ route('post.index') }}" class="tp-link">
                                        <i class="ti ti-point"></i> Department and Programs
                                    </a>
                                </li>
                            @elseif (auth()->user()->role === 'admin')
                                <li>
                                    <a href="{{ route('post.index') }}" class="tp-link">
                                        <i class="ti ti-point"></i> Department and Programs
                                    </a>
                                </li>
                            @endif

                        </ul>

                    </div>

                </li> --}}

                <li>
                    <a href="#sidebarAnnouncements" data-bs-toggle="collapse">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:fire-minimalistic-bold-duotone"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Announcements & Bulletin </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div class="collapse" id="sidebarAnnouncements">
                        <ul class="nav-second-level">

                            @if (auth()->user()->role === 'super_admin')
                                <li>
                                    <a href="{{ route('super.announcements-bulletin') }}" class="tp-link">
                                        <i class="ti ti-point"></i> Announcements & Bulletin
                                    </a>
                                </li>
                            @elseif (auth()->user()->role === 'admin')
                                {{-- <li>
                                    <a href="{{ route('post.index') }}" class="tp-link">
                                        <i class="ti ti-point"></i> Department and Programs
                                    </a>
                                </li> --}}
                            @endif

                        </ul>
                         <ul class="nav-second-level">

                            @if (auth()->user()->role === 'super_admin')
                                <li>
                                    <a href="{{ route('super.categories') }}" class="tp-link">
                                        <i class="ti ti-point"></i> category  
                                    </a>
                                </li>
                            @elseif (auth()->user()->role === 'admin')
                                {{-- <li>
                                    <a href="{{ route('post.index') }}" class="tp-link">
                                        <i class="ti ti-point"></i> Department and Programs
                                    </a>
                                </li> --}}
                            @endif

                        </ul>

                    </div>

                </li>

                <li>
                    <a href="#sidebarForms" data-bs-toggle="collapse">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:planet-3-bold-duotone"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Forms </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarForms">
                        <ul class="nav-second-level">
                            <li>
                                <a href="forms-elements.html" class="tp-link"><i class="ti ti-point"></i>General
                                    Elements</a>
                            </li>
                            <li>
                                <a href="forms-validation.html" class="tp-link"><i
                                        class="ti ti-point"></i>Validation</a>
                            </li>
                            <li>
                                <a href="forms-quilljs.html" class="tp-link"><i class="ti ti-point"></i>Quilljs
                                    Editor</a>
                            </li>
                            <li>
                                <a href="forms-pickers.html" class="tp-link"><i class="ti ti-point"></i>Picker</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="#sidebarTables" data-bs-toggle="collapse">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:bedside-table-3-bold-duotone"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Tables </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarTables">
                        <ul class="nav-second-level">
                            <li>
                                <a href="tables-basic.html" class="tp-link"><i class="ti ti-point"></i>Basic
                                    Tables</a>
                            </li>
                            <li>
                                <a href="tables-datatables.html" class="tp-link"><i class="ti ti-point"></i>Data
                                    Tables</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
</div>

<!-- Left Sidebar End -->
<!-- -------------------------------------------------------------- -->
<!-- Start Right Content Here -->
<!-- -------------------------------------------------------------- -->
<div class="content-page">
    <div class="content">

        <!-- Start Content-->
        <div class="container-fluid">
            <main class="content">
                {{ $slot }}
            </main>
        </div>
    </div>
