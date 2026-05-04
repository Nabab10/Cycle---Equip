<!DOCTYPE html>
<html lang="fr">
@include('components.head')
@php
    $userSociete = auth()->user()?->getSociete();
    $logo = $userSociete?->logo;
    $logoUrl = $logo ? asset('storage/' . $logo) : asset('assets/logo_dark.png');
    $logoAlt = $userSociete?->nom ?? config('app.name', 'Logo');
@endphp

<body id="kt_body"
    class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled toolbar-fixed aside-enabled aside-fixed"
    style="--kt-toolbar-height:55px;--kt-toolbar-height-tablet-and-mobile:55px">
    <div class="d-flex flex-column flex-root">
        <div class="page d-flex flex-row flex-column-fluid">
            <div id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true"
                data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}"
                data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}"
                data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
                <!--begin::Brand-->
                <div class="aside-logo flex-column-auto" id="kt_aside_logo">
                    <a href="{{ route('home') }}" class="d-flex align-items-center flex-grow-1 me-3">
                        <img alt="{{ $logoAlt }}" src="{{ $logoUrl }}" class="h-35px logo" />
                    </a>
                    <div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle"
                        data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
                        data-kt-toggle-name="aside-minimize">
                        <span class="svg-icon svg-icon-1 rotate-180">
                        </span>
                    </div>
                </div>
                <div class="aside-menu flex-column-fluid">
                    <div class="hover-scroll-overlay-y my-5 my-lg-5" id="kt_aside_menu_wrapper" data-kt-scroll="true">
                        <div class="menu menu-column menu-title-gray-800 menu-state-title-primary" id="kt_aside_menu"
                            data-kt-menu="true">
                            <div class="menu-item">
                                <div class="menu-content pb-2">
                                    <span class="menu-section text-muted text-uppercase fs-8 ls-1">
                                        Tableau de bord
                                    </span>
                                </div>
                            </div>
                            <div data-kt-menu-trigger="click" class="menu-item menu-accordion hover show">
                                <span class="menu-link">
                                    <span class="menu-icon">
                                        <span class="svg-icon svg-icon-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <rect x="2" y="2" width="9" height="9" rx="2" fill="black" />
                                                <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2"
                                                    fill="black" />
                                                <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2"
                                                    fill="black" />
                                                <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2"
                                                    fill="black" />
                                            </svg>
                                        </span>
                                    </span>
                                    <span class="menu-title">Accueil</span>
                                    <span class="menu-arrow"></span>
                                </span>
                                <div class="menu-sub menu-sub-accordion menu-active-bg show" kt-hidden-height="234"
                                    style="">
                                    @can('appareils.manage')
                                    <div class="menu-item">
                                        <a href="{{ route('home') }}"
                                            class="menu-link {{ request()->routeIs('home') || request()->routeIs('appareils.*') ? 'active' : '' }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Gestion des appareils</span>
                                        </a>
                                    </div>
                                    @endcan
                                    @can('consommables.manage')
                                    <div class="menu-item">
                                        <a href="{{ route('consommables.index') }}"
                                            class="menu-link {{ request()->routeIs('consommables.*') ? 'active' : '' }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Gestion des consommables</span>
                                        </a>
                                    </div>
                                    @endcan
                                </div>
                            </div>
                            @can('administration.access')
                            <div data-kt-menu-trigger="click" class="menu-item menu-accordion hover show">
                                <span class="menu-link">
                                    <span class="menu-icon">
                                        <span class="svg-icon svg-icon-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M11.2929 2.70711C11.6834 2.31658 12.3166 2.31658 12.7071 2.70711L15.2929 5.29289C15.6834 5.68342 15.6834 6.31658 15.2929 6.70711L12.7071 9.29289C12.3166 9.68342 11.6834 9.68342 11.2929 9.29289L8.70711 6.70711C8.31658 6.31658 8.31658 5.68342 8.70711 5.29289L11.2929 2.70711Z"
                                                    fill="black"></path>
                                                <path
                                                    d="M11.2929 14.7071C11.6834 14.3166 12.3166 14.3166 12.7071 14.7071L15.2929 17.2929C15.6834 17.6834 15.6834 18.3166 15.2929 18.7071L12.7071 21.2929C12.3166 21.6834 11.6834 21.6834 11.2929 21.2929L8.70711 18.7071C8.31658 18.3166 8.31658 17.6834 8.70711 17.2929L11.2929 14.7071Z"
                                                    fill="black"></path>
                                                <path opacity="0.3"
                                                    d="M5.29289 8.70711C5.68342 8.31658 6.31658 8.31658 6.70711 8.70711L9.29289 11.2929C9.68342 11.6834 9.68342 12.3166 9.29289 12.7071L6.70711 15.2929C6.31658 15.6834 5.68342 15.6834 5.29289 15.2929L2.70711 12.7071C2.31658 12.3166 2.31658 11.6834 2.70711 11.2929L5.29289 8.70711Z"
                                                    fill="black"></path>
                                                <path opacity="0.3"
                                                    d="M17.2929 8.70711C17.6834 8.31658 18.3166 8.31658 18.7071 8.70711L21.2929 11.2929C21.6834 11.6834 21.6834 12.3166 21.2929 12.7071L18.7071 15.2929C18.3166 15.6834 17.6834 15.6834 17.2929 15.2929L14.7071 12.7071C14.3166 12.3166 14.3166 11.6834 14.7071 11.2929L17.2929 8.70711Z"
                                                    fill="black"></path>
                                            </svg>
                                        </span>
                                    </span>
                                    <span class="menu-title">Administration</span>
                                    <span class="menu-arrow"></span>
                                </span>
                                <div class="menu-sub menu-sub-accordion menu-active-bg show" kt-hidden-height="234"
                                    style="">
                                    <div class="menu-item">
                                        @can('societes.manage')
                                        <a class="menu-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.societes.*') ? 'active' : '' }}"
                                            href="{{ route('admin.dashboard') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Gestion des structures</span>
                                        </a>
                                        @endcan
                                    </div>
                                    <div class="menu-item">
                                        @can('users.manage')
                                        <a class="menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                            href="{{ route('admin.users.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Gestion des utilisateurs</span>
                                        </a>
                                        @endcan
                                    </div>
                                    @can('roles.manage')
                                    <div class="menu-item">
                                        <a class="menu-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                                            href="{{ route('admin.roles.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Gestion des rôles</span>
                                        </a>
                                    </div>
                                    @endcan
                                    @can('entrepots.manage')
                                    <div class="menu-item">
                                        <a class="menu-link {{ request()->routeIs('admin.entrepots.*') ? 'active' : '' }}"
                                            href="{{ route('admin.entrepots.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Gestion des entrepôts</span>
                                        </a>
                                    </div>
                                    @endcan
                                    <div class="menu-item">
                                        @can('logs.view')
                                        <a class="menu-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}"
                                            href="{{ route('admin.logs.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Gestion des logs</span>
                                        </a>
                                        @endcan
                                    </div>

                                </div>
                            </div>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                <div id="kt_header" class="header align-items-stretch">
                    <div class="container-fluid d-flex align-items-stretch justify-content-between">
                        <div class="d-flex align-items-center d-lg-none ms-n3 me-1">
                            <div class="btn btn-icon btn-active-light-primary" id="kt_aside_mobile_toggle">
                                <span class="svg-icon svg-icon-2x mt-1"></span>
                            </div>
                        </div>
                        <!-- Mobile logo -->
                        <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
                            <a href="{{ route('home') }}" class="d-lg-none">
                                <img alt="{{ $logoAlt }}" src="{{ $logoUrl }}" class="h-30px" />
                            </a>
                        </div>

                        <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1">
                            @include('components.header')
                        </div>

                    </div>
                </div>
                <!--end::Header-->

                <!--begin::Content-->
                <div class="content d-flex flex-column flex-column-fluid" id="kt_content">

                    <div class="toolbar" id="kt_toolbar">
                        <div class="container-fluid d-flex flex-stack">
                            <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                                @yield('toolbar')
                            </div>
                        </div>
                    </div>
                    <div class="post d-flex flex-column-fluid" id="kt_post">
                        <div class="container-xxl">
                            @yield('content')
                        </div>
                    </div>
                </div>
                <div class="footer py-4 d-flex flex-lg-column" id="kt_footer">
                    <div
                        class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-between">
                        @include('components.footer')
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
        window.showToast = function (message, type = 'success') {
            Toastify({
                text: message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: type === 'success' ? "#28a745" : "#dc3545",
            }).showToast();
        };
    </script>
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/custom/widgets.js') }}"></script>
    <script src="{{ asset('assets/js/custom/apps/chat/chat.js') }}"></script>
    <script src="{{ asset('assets/js/custom/modals/create-app.js') }}"></script>
    <script src="{{ asset('assets/js/custom/modals/upgrade-plan.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>
