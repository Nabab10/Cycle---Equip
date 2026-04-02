<!DOCTYPE html>
<html lang="fr">
@include('components.head')
<head>

    

   <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Metronic / Custom CSS -->
<link href="{{ asset('assets/css/plugins.bundle.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet">
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<script src="assets/plugins/custom/menus/kt-menu.js"></script>


</head>

<body id="kt_body"
    class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled toolbar-fixed aside-enabled aside-fixed"
    style="--kt-toolbar-height:55px;--kt-toolbar-height-tablet-and-mobile:55px">
   <div class="d-flex flex-column flex-root">
    <!--begin::Page-->
    <div class="page d-flex flex-row flex-column-fluid">

        <!--begin::Aside-->
        <div id="kt_aside" class="aside aside-dark aside-hoverable"
            data-kt-drawer="true"
            data-kt-drawer-name="aside"
            data-kt-drawer-activate="{default: true, lg: false}"
            data-kt-drawer-overlay="true"
            data-kt-drawer-width="{default:'200px', '300px': '250px'}"
            data-kt-drawer-direction="start"
            data-kt-drawer-toggle="#kt_aside_mobile_toggle">

            <!--begin::Brand-->
            <div class="aside-logo flex-column-auto" id="kt_aside_logo">
                <a href="{{ route('home') }}">
                    <img alt="Logo" src="{{ asset('assets/logo_dark.png') }}" class="h-35px logo" />
                </a>

                <div id="kt_aside_toggle"
                    class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle"
                    data-kt-toggle="true"
                    data-kt-toggle-state="active"
                    data-kt-toggle-target="body"
                    data-kt-toggle-name="aside-minimize">
                    
                    <span class="svg-icon svg-icon-1 rotate-180">
                        <!-- SVG -->
                    </span>
                </div>
            </div>
            <!--end::Brand-->

            <!--begin::Aside menu-->
            <div class="aside-menu flex-column-fluid">
                <div class="hover-scroll-overlay-y my-5 my-lg-5"
                    id="kt_aside_menu_wrapper"
                    data-kt-scroll="true">

                    <div class="menu menu-column menu-title-gray-800 menu-state-title-primary"
                        id="kt_aside_menu"
                        data-kt-menu="true">

                        <!-- SECTION -->
                        <div class="menu-item">
                            <div class="menu-content pb-2">
                                <span class="menu-section text-muted text-uppercase fs-8 ls-1">
                                    Dashboard
                                </span>
                            </div>
                        </div>

                        <!-- ACCUEIL (CORRIGÉ) -->
                        <div class="menu-item">
                            <a href="{{ route('home') }}"
                               class="menu-link {{ request()->routeIs('home') ? 'active' : '' }}">

                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <rect x="2" y="2" width="9" height="9" rx="2" fill="black" />
                                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="black"/>
                                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="black"/>
                                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="black"/>
                                        </svg>
                                    </span>
                                </span>

                                <span class="menu-title">Accueil</span>
                            </a>
                        </div>

                        <!-- ADMIN -->
                        @hasrole('tout')
                        <div class="menu-item">
                            <a href="{{ route('pages.admin.index') }}" class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <rect x="2" y="2" width="20" height="20" rx="2" fill="black" />
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title">Administration</span>
                            </a>
                        </div>
                        @endhasrole

                    </div>
                </div>
            </div>
            <!--end::Aside menu-->
        </div>
        <!--end::Aside-->

        <!--begin::Wrapper-->
        <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">

            <!--begin::Header-->
            <div id="kt_header" class="header align-items-stretch">
                <div class="container-fluid d-flex align-items-stretch justify-content-between">

                    <!-- Mobile toggle -->
                    <div class="d-flex align-items-center d-lg-none ms-n3 me-1">
                        <div class="btn btn-icon btn-active-light-primary"
                             id="kt_aside_mobile_toggle">
                            <span class="svg-icon svg-icon-2x mt-1"></span>
                        </div>
                    </div>

                    <!-- Mobile logo -->
                    <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
                        <a href="{{ route('home') }}" class="d-lg-none">
                            <img alt="Logo" src="{{ asset('assets/logo_dark.png') }}" class="h-30px" />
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
            <!--end::Content-->

            <!--begin::Footer-->
            <div class="footer py-4 d-flex flex-lg-column" id="kt_footer">
                <div class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-between">
                    @include('components.footer')
                </div>
            </div>
            <!--end::Footer-->

        </div>
        <!--end::Wrapper-->

    </div>
</div>
    <script>var hostUrl = "assets/";</script>
    <script src="assets/plugins/global/plugins.bundle.js"></script>
    <script src="assets/js/scripts.bundle.js"></script>
    <script src="assets/plugins/custom/fullcalendar/fullcalendar.bundle.js"></script>
    <script src="assets/js/custom/widgets.js"></script>
    <script src="assets/js/custom/apps/chat/chat.js"></script>
    <script src="assets/js/custom/modals/create-app.js"></script>
    <script src="assets/js/custom/modals/upgrade-plan.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!--end::Page Custom Javascript-->
    <!--end::Javascript-->

    @yield('scripts')
</body>
<!--end::Body-->

</html>