<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $seo->title ?? 'Premium Printing & Packaging Solutions | Team Work Packages' }}</title>
    <meta name="robots" content="max-image-preview:large">
    @if($seo)
    <meta name="description" content="{{ $seo->description }}">
    <meta name="keywords" content="{{ $seo->keywords }}">
    @endif
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" id="jkit-elements-main-css" href=" {{asset('assets/frontend/home/css/elements-main.css')}}"
        media="all">
    <link rel="stylesheet" id="wp-block-library-css"
        href=" {{asset('assets/frontend/home/css/block-library-style.min.css')}}" media="all">
    <link rel="stylesheet" id="allow-webp-image-css"
        href=" {{asset('assets/frontend/home/css/css-allow-webp-image-public.css')}}" media="all">
    <link rel="stylesheet" id="template-kit-export-css"
        href="{{asset('assets/frontend/home/css/css-template-kit-export-public.min.css')}}" media="all">
    <link rel="stylesheet" id="elementor-icons-css"
        href=" {{asset('assets/frontend/home/css/css-elementor-icons.min.css')}}" media="all">
    <link rel="stylesheet" id="elementor-frontend-css"
        href=" {{asset('assets/frontend/home/css/css-frontend-lite.min.css')}}" media="all">
    <link rel="stylesheet" id="swiper-css" href="{{asset('assets/frontend/home/css/css-swiper.min.css')}}" media="all">
    <link rel="stylesheet" id="elementor-post-3-css" href="{{asset('assets/frontend/home/css/css-post-3.css')}}"
        media="all">
    <link rel="stylesheet" id="elementor-global-css" href="{{asset('assets/frontend/home/css/css-global.css')}}"
        media="all">
    <link rel="stylesheet" id="elementor-post-6-css" href=" {{asset('assets/frontend/home/css/css-post-6.css')}}"
        media="all">
    <link rel="stylesheet" id="font-awesome-5-all-css" href=" {{asset('assets/frontend/home/css/css-all.min.css')}}"
        media="all">
    <link rel="stylesheet" id="font-awesome-4-shim-css"
        href=" {{asset('assets/frontend/home/css/css-v4-shims.min.css')}}" media="all">
    <link rel="stylesheet" id="text-editor-style-css" href=" {{asset('assets/frontend/home/css/css-text-editor.css')}}"
        media="all">
    <link rel="stylesheet" id="hello-elementor-css"
        href=" {{asset('assets/frontend/home/css/hello-elementor-style.min.css')}}" media="all">
    <link rel="stylesheet" id="hello-elementor-theme-style-css"
        href="{{asset('assets/frontend/home/css/hello-elementor-theme.min.css')}}" media="all">
    <link rel="stylesheet" id="google-fonts-1-css" href="{{ asset('assets/frontend/home/css/css-font.css')}}"
        media="all">
    <link rel="stylesheet" id="elementor-icons-shared-0-css"
        href=" {{asset('assets/frontend/home/css/css-fontawesome.min.css')}}" media="all">
    <link rel="stylesheet" id="elementor-icons-fa-solid-css"
        href=" {{asset('assets/frontend/home/css/css-solid.min.css')}}" media="all">
    <link rel="stylesheet" id="elementor-icons-jkiticon-css"
        href=" {{asset('assets/frontend/home/css/jkiticon-jkiticon.css')}}" media="all">
    <link rel="stylesheet" id="elementor-icons-fa-regular-css"
        href=" {{asset('assets/frontend/home/css/css-regular.min.css')}}" media="all">
    <link rel="stylesheet" id="elementor-icons-fa-brands-css"
        href=" {{asset('assets/frontend/home/css/css-brands.min.css')}}" media="all">
    <link rel="stylesheet" id="elementor-post-659-css" href=" {{asset('assets/frontend/home/css/css-post-659.css')}}"
        media="all">
    <script src=" {{asset('assets/frontend/home/js/jquery-jquery.min.js')}}" id="jquery-core-js"></script>
    <script src=" {{asset('assets/frontend/home/js/jquery-jquery-migrate.min.js')}}" id="jquery-migrate-js"></script>
    <script src=" {{asset('assets/frontend/home/js/js-allow-webp-image-public.js')}}" id="allow-webp-image-js"></script>
    <script src=" {{asset('assets/frontend/home/js/js-template-kit-export-public.min.js')}}"
        id="template-kit-export-js"></script>
    <script src=" {{asset('assets/frontend/home/js/js-v4-shims.min.js')}}" id="font-awesome-4-shim-js"></script>
    <style>
        html,
        body {
            overflow-x: hidden !important;
        }

        .brochure-container {
            margin-top: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .custom-button-broucher {
            background-color: transparent !important;
            color: #ffffff !important;
            font-weight: bold !important;
            border: 1px solid #bfe35c !important;
            border-radius: 30px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            outline: none;
            text-transform: capitalize;
            position: relative;
        }

        .custom-button-broucher:hover {
            background-color: #bfe35c !important;
            color: black !important;
        }


        @keyframes pulseEffect {
            0% {
                box-shadow: 0 0 0px #bfe35c;
            }

            50% {
                box-shadow: 0 0 10px #bfe35c;
            }

            100% {
                box-shadow: 0 0 0px #bfe35c;
            }
        }

        .custom-button-broucher {
            animation: pulseEffect 2s infinite;
        }

    </style>
</head>

<body
    class="home page-template page-template-elementor_canvas page page-id-6 jkit-color-scheme elementor-default elementor-template-canvas elementor-kit-3 elementor-page elementor-page-6">
    <div data-elementor-type="wp-page" data-elementor-id="6" class="elementor elementor-6">
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-88c9518 elementor-section-content-middle elementor-hidden-phone elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="88c9518" data-element_type="section" data-settings='{"background_background":"classic"}'>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-fac5ca7"
                    data-id="fac5ca7" data-element_type="column">
                    <div class="elementor-widget-wrap">
                    </div>
                </div>
                <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-8ce4022"
                    data-id="8ce4022" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-ae1bae8 elementor-icon-list--layout-inline elementor-align-right elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                            data-id="ae1bae8" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                                <link rel="stylesheet"
                                    href="{{asset('assets/frontend/home/css/css-widget-icon-list.min.css')}}">
                                <ul class="elementor-icon-list-items elementor-inline-items">
                                    <li class="elementor-icon-list-item elementor-inline-item">
                                        <span class="elementor-icon-list-icon">
                                            <i aria-hidden="true" class="fas fa-map-marker-alt"></i> </span>
                                        <span class="elementor-icon-list-text">
                                            {{ $locationAddress->location ?? 'Default Location Address' }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-606fa88"
                    data-id="606fa88" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-5bf1d92 elementor-icon-list--layout-inline elementor-align-right elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                            data-id="5bf1d92" data-element_type="widget" data-widget_type="icon-list.default">
                            <div class="elementor-widget-container">
                                <ul class="elementor-icon-list-items elementor-inline-items">
                                    <li class="elementor-icon-list-item elementor-inline-item">
                                        <span class="elementor-icon-list-icon">
                                            <i aria-hidden="true" class="fas fa-envelope"></i> </span>
                                        <span class="elementor-icon-list-text">
                                            {{ $emailAddress->email ?? 'Default Email' }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-6e2e4b5 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="6e2e4b5" data-element_type="section" data-settings='{"background_background":"classic"}'>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-38d7cf3"
                    data-id="38d7cf3" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-9fb4723 elementor-widget__width-initial elementor-widget-tablet__width-initial elementor-widget-mobile__width-initial elementor-widget elementor-widget-image"
                            data-id="9fb4723" data-element_type="widget" data-widget_type="image.default">
                            <div class="elementor-widget-container">
                                <style>
                                    /*! elementor - v3.17.0 - 08-11-2023 */
                                    .elementor-widget-image {
                                        text-align: center
                                    }

                                    .elementor-widget-image a {
                                        display: inline-block
                                    }

                                    .elementor-widget-image a img[src$=".svg"] {
                                        width: 48px
                                    }

                                    .elementor-widget-image img {
                                        vertical-align: middle;
                                        display: inline-block
                                    }
                                </style>

                                <style>
                                    .logo-desktop {
                                        display: block !important;
                                    }

                                    .logo-mobile {
                                        display: none !important;
                                    }

                                    @media (max-width: 768px) {
                                        .logo-desktop {
                                            display: none !important;
                                        }

                                        .logo-mobile {
                                            display: block !important;
                                        }
                                    }
                                </style>
                                <!-- Desktop Logo -->
                                <img class="logo logo-desktop" src="{{ asset('assets/frontend/home/images/logo.png') }}"
                                    alt="Logo" />

                                <!-- Mobile Logo -->
                                <img class="logo logo-mobile"
                                    src="{{ asset('assets/frontend/home/images/logo-300x80.png') }}" alt="Mobile Logo"
                                    style="height: 50px;" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-5a553b4"
                    data-id="5a553b4" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-611ef1f elementor-widget elementor-widget-jkit_nav_menu"
                            data-id="611ef1f" data-element_type="widget" data-widget_type="jkit_nav_menu.default">
                            <div class="elementor-widget-container">
                                <div class="jeg-elementor-kit jkit-nav-menu break-point-tablet submenu-click-title jeg_module_6__67d402dd817c0"
                                    data-item-indicator='&lt;i aria-hidden="true" class="jki jki-chevron-down-light"&gt;&lt;/i&gt;'>
                                    <button class="jkit-hamburger-menu"><i aria-hidden="true"
                                            class="jki jki-bars-solid"></i></button>
                                    <div class="jkit-menu-wrapper">
                                        <div class="jkit-menu-container">
                                            <ul id="menu-menu-1"
                                                class="jkit-menu jkit-menu-direction-flex jkit-submenu-position-top">
                                                <li id="menu-item-31"
                                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home page_item page-item-6 {{ request()->routeIs('frontend.home') ? 'current-menu-item' : '' }} menu-item-31">
                                                    <a href="{{ route('frontend.home') }}" aria-current="page">Home</a>
                                                </li>
                                                <li id="menu-item-904"
                                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-904 ">
                                                    <a href="{{ route('frontend.about') }}">About</a>
                                                </li>
                                                <li id="menu-item-231"
                                                    class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-231">
                                                    <a href="javascript:void(0)">Services</a>
                                                    <ul class="sub-menu">

                                                        @foreach ($services as $service)
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page">
                                                            <a href="{{ route('frontend.service', $service->id) }}">
                                                                {{ $service->name }}
                                                            </a>
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                </li>
                                                <li id="menu-item-232"
                                                    class="menu-item menu-item-type-custom menu-item-object-page  menu-item-232">
                                                    <a href="{{ route('frontend.career') }}">Careers</a>
                                                </li>

                                                <li id="menu-item-903"
                                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-903">
                                                    <a href="{{ route('frontend.contact') }}">Contact</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="jkit-nav-identity-panel">
                                            <div class="jkit-nav-site-title">
                                                <a href="{{ route('frontend.home') }}" class="jkit-nav-logo"><img
                                                        decoding="async"
                                                        src="{{asset('assets/frontend/home/images/logo.png')}}"></a>
                                            </div>
                                            <button class="jkit-close-menu"><i aria-hidden="true"
                                                    class="jki jki-times-solid"></i></button>
                                        </div>
                                    </div>
                                    <div class="jkit-overlay"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-b0bb851 elementor-hidden-mobile elementor-hidden-tablet"
                    data-id="b0bb851" data-element_type="column" data-settings='{"background_background":"classic"}'>
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-c22482f elementor-widget elementor-widget-jkit_off_canvas"
                            data-id="c22482f" data-element_type="widget" data-widget_type="jkit_off_canvas.default">
                            <div class="elementor-widget-container">
                                <div class="jeg-elementor-kit jkit-off-canvas jeg_module_6_1_67d402dd88bcc">
                                    <div class="toggle-wrapper"><a style="display: none;"
                                            class="offcanvas-sidebar-button"><i aria-hidden="true"
                                                class="jki jki-menu-7-light"></i></a></div>
                                    <div class="offcanvas-sidebar position-right">
                                        <div class="bg-overlay"></div>
                                        <div class="sidebar-widget">
                                            <div class="widget-container">
                                                <div class="widget-heading"><a class="offcanvas-close-button"><i
                                                            aria-hidden="true" class="jki jki-times-solid"></i></a>
                                                </div>
                                                <div class="widget-content">
                                                    <style>
                                                        .elementor-500 .elementor-element.elementor-element-746fa95>.elementor-container {
                                                            max-width: 1290px;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ab3fdc4 {
                                                            text-align: left;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ab3fdc4 img {
                                                            width: 45%;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ab3fdc4>.elementor-widget-container {
                                                            margin: 0px 0px 30px 0px;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-074bc2a .elementor-heading-title {
                                                            color: #FFFFFF;
                                                            font-family: var(--e-global-typography-be4e6a2-font-family), Sans-serif;
                                                            font-size: var(--e-global-typography-be4e6a2-font-size);
                                                            font-weight: var(--e-global-typography-be4e6a2-font-weight);
                                                            line-height: var(--e-global-typography-be4e6a2-line-height);
                                                            letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                            word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-items:not(.elementor-inline-items) .elementor-icon-list-item:not(:last-child) {
                                                            padding-bottom: calc(10px/2);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-items:not(.elementor-inline-items) .elementor-icon-list-item:not(:first-child) {
                                                            margin-top: calc(10px/2);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-items.elementor-inline-items .elementor-icon-list-item {
                                                            margin-right: calc(10px/2);
                                                            margin-left: calc(10px/2);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-items.elementor-inline-items {
                                                            margin-right: calc(-10px/2);
                                                            margin-left: calc(-10px/2);
                                                        }

                                                        body.rtl .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-items.elementor-inline-items .elementor-icon-list-item:after {
                                                            left: calc(-10px/2);
                                                        }

                                                        body:not(.rtl) .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-items.elementor-inline-items .elementor-icon-list-item:after {
                                                            right: calc(-10px/2);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-icon i {
                                                            color: var(--e-global-color-accent);
                                                            transition: color 0.3s;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-icon svg {
                                                            fill: var(--e-global-color-accent);
                                                            transition: fill 0.3s;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item:hover .elementor-icon-list-icon i {
                                                            color: var(--e-global-color-1adb059);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item:hover .elementor-icon-list-icon svg {
                                                            fill: var(--e-global-color-1adb059);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a {
                                                            --e-icon-list-icon-size: 14px;
                                                            --icon-vertical-offset: 0px;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item>.elementor-icon-list-text,
                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item>a {
                                                            font-family: var(--e-global-typography-text-font-family), Sans-serif;
                                                            font-size: var(--e-global-typography-text-font-size);
                                                            font-weight: var(--e-global-typography-text-font-weight);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-text {
                                                            color: var(--e-global-color-5eca36b);
                                                            transition: color 0.3s;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item:hover .elementor-icon-list-text {
                                                            color: var(--e-global-color-1adb059);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-79d843a>.elementor-widget-container {
                                                            margin: 0px 0px 30px 0px;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-82ffa7f .elementor-heading-title {
                                                            color: #FFFFFF;
                                                            font-family: var(--e-global-typography-be4e6a2-font-family), Sans-serif;
                                                            font-size: var(--e-global-typography-be4e6a2-font-size);
                                                            font-weight: var(--e-global-typography-be4e6a2-font-weight);
                                                            line-height: var(--e-global-typography-be4e6a2-line-height);
                                                            letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                            word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-items:not(.elementor-inline-items) .elementor-icon-list-item:not(:last-child) {
                                                            padding-bottom: calc(10px/2);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-items:not(.elementor-inline-items) .elementor-icon-list-item:not(:first-child) {
                                                            margin-top: calc(10px/2);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-items.elementor-inline-items .elementor-icon-list-item {
                                                            margin-right: calc(10px/2);
                                                            margin-left: calc(10px/2);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-items.elementor-inline-items {
                                                            margin-right: calc(-10px/2);
                                                            margin-left: calc(-10px/2);
                                                        }

                                                        body.rtl .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-items.elementor-inline-items .elementor-icon-list-item:after {
                                                            left: calc(-10px/2);
                                                        }

                                                        body:not(.rtl) .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-items.elementor-inline-items .elementor-icon-list-item:after {
                                                            right: calc(-10px/2);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-icon i {
                                                            color: var(--e-global-color-accent);
                                                            transition: color 0.3s;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-icon svg {
                                                            fill: var(--e-global-color-accent);
                                                            transition: fill 0.3s;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-item:hover .elementor-icon-list-icon i {
                                                            color: var(--e-global-color-accent);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-item:hover .elementor-icon-list-icon svg {
                                                            fill: var(--e-global-color-accent);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f {
                                                            --e-icon-list-icon-size: 14px;
                                                            --icon-vertical-offset: 0px;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-item>.elementor-icon-list-text,
                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-item>a {
                                                            font-family: var(--e-global-typography-text-font-family), Sans-serif;
                                                            font-size: var(--e-global-typography-text-font-size);
                                                            font-weight: var(--e-global-typography-text-font-weight);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-text {
                                                            color: var(--e-global-color-5eca36b);
                                                            transition: color 0.3s;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-012d87f>.elementor-widget-container {
                                                            margin: 0px 0px 30px 0px;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-62222fc .elementor-heading-title {
                                                            color: var(--e-global-color-5eca36b);
                                                            font-family: var(--e-global-typography-be4e6a2-font-family), Sans-serif;
                                                            font-size: var(--e-global-typography-be4e6a2-font-size);
                                                            font-weight: var(--e-global-typography-be4e6a2-font-weight);
                                                            line-height: var(--e-global-typography-be4e6a2-line-height);
                                                            letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                            word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-62222fc>.elementor-widget-container {
                                                            margin: 30px 0px 0px 0px;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50 {
                                                            --grid-template-columns: repeat(0, auto);
                                                            --icon-size: 16px;
                                                            --grid-column-gap: 15px;
                                                            --grid-row-gap: 0px;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50 .elementor-widget-container {
                                                            text-align: left;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50 .elementor-social-icon {
                                                            background-color: #FFFFFF00;
                                                            --icon-padding: 0.7em;
                                                            border-style: solid;
                                                            border-width: 1px 1px 1px 1px;
                                                            border-color: #D1D1D16B;
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50 .elementor-social-icon i {
                                                            color: var(--e-global-color-accent);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50 .elementor-social-icon svg {
                                                            fill: var(--e-global-color-accent);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50 .elementor-social-icon:hover {
                                                            background-color: var(--e-global-color-accent);
                                                            border-color: var(--e-global-color-accent);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50 .elementor-social-icon:hover i {
                                                            color: var(--e-global-color-secondary);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50 .elementor-social-icon:hover svg {
                                                            fill: var(--e-global-color-secondary);
                                                        }

                                                        .elementor-500 .elementor-element.elementor-element-ba7be50>.elementor-widget-container {
                                                            margin: 20px 0px 0px 0px;
                                                        }

                                                        @media(max-width:1024px) {
                                                            .elementor-500 .elementor-element.elementor-element-074bc2a .elementor-heading-title {
                                                                font-size: var(--e-global-typography-be4e6a2-font-size);
                                                                line-height: var(--e-global-typography-be4e6a2-line-height);
                                                                letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                                word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item>.elementor-icon-list-text,
                                                            .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item>a {
                                                                font-size: var(--e-global-typography-text-font-size);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-82ffa7f .elementor-heading-title {
                                                                font-size: var(--e-global-typography-be4e6a2-font-size);
                                                                line-height: var(--e-global-typography-be4e6a2-line-height);
                                                                letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                                word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-item>.elementor-icon-list-text,
                                                            .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-item>a {
                                                                font-size: var(--e-global-typography-text-font-size);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-62222fc .elementor-heading-title {
                                                                font-size: var(--e-global-typography-be4e6a2-font-size);
                                                                line-height: var(--e-global-typography-be4e6a2-line-height);
                                                                letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                                word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-ba7be50 .elementor-widget-container {
                                                                text-align: left;
                                                            }
                                                        }

                                                        @media(max-width:767px) {
                                                            .elementor-500 .elementor-element.elementor-element-074bc2a .elementor-heading-title {
                                                                font-size: var(--e-global-typography-be4e6a2-font-size);
                                                                line-height: var(--e-global-typography-be4e6a2-line-height);
                                                                letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                                word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item>.elementor-icon-list-text,
                                                            .elementor-500 .elementor-element.elementor-element-79d843a .elementor-icon-list-item>a {
                                                                font-size: var(--e-global-typography-text-font-size);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-82ffa7f .elementor-heading-title {
                                                                font-size: var(--e-global-typography-be4e6a2-font-size);
                                                                line-height: var(--e-global-typography-be4e6a2-line-height);
                                                                letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                                word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-item>.elementor-icon-list-text,
                                                            .elementor-500 .elementor-element.elementor-element-012d87f .elementor-icon-list-item>a {
                                                                font-size: var(--e-global-typography-text-font-size);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-62222fc .elementor-heading-title {
                                                                font-size: var(--e-global-typography-be4e6a2-font-size);
                                                                line-height: var(--e-global-typography-be4e6a2-line-height);
                                                                letter-spacing: var(--e-global-typography-be4e6a2-letter-spacing);
                                                                word-spacing: var(--e-global-typography-be4e6a2-word-spacing);
                                                            }

                                                            .elementor-500 .elementor-element.elementor-element-ba7be50>.elementor-widget-container {
                                                                margin: 0px 0px 0px 0px;
                                                            }
                                                        }
                                                    </style>
                                                    <div data-elementor-type="page" data-elementor-id="500"
                                                        class="elementor elementor-500">
                                                        <section
                                                            class="elementor-section elementor-top-section elementor-element elementor-element-746fa95 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                                                            data-id="746fa95" data-element_type="section">
                                                            <div
                                                                class="elementor-container elementor-column-gap-default">
                                                                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-fe8a78f"
                                                                    data-id="fe8a78f" data-element_type="column">
                                                                    <div
                                                                        class="elementor-widget-wrap elementor-element-populated">
                                                                        <div class="elementor-element elementor-element-ab3fdc4 elementor-widget elementor-widget-image"
                                                                            data-id="ab3fdc4" data-element_type="widget"
                                                                            data-widget_type="image.default">
                                                                            <div class="elementor-widget-container">
                                                                                <!-- srcset="https://templatekit.jegtheme.com/packpals/wp-content/uploads/sites/297/2022/06/Logo-2.png 1125w, https://templatekit.jegtheme.com/packpals/wp-content/uploads/sites/297/2022/06/Logo-2-300x80.png 300w, https://templatekit.jegtheme.com/packpals/wp-content/uploads/sites/297/2022/06/Logo-2-1024x274.png 1024w, https://templatekit.jegtheme.com/packpals/wp-content/uploads/sites/297/2022/06/Logo-2-768x205.png 768w, https://templatekit.jegtheme.com/packpals/wp-content/uploads/sites/297/2022/06/Logo-2-800x214.png 800w" -->
                                                                                <img decoding="async" width="1125"
                                                                                    height="301"
                                                                                    src="{{asset('assets/frontend/home/images/footerlogo.png')}}"
                                                                                    class="attachment-full size-full wp-image-362"
                                                                                    alt="logo"
                                                                                    sizes="(max-width: 1125px) 100vw, 1125px">
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-element elementor-element-074bc2a elementor-widget elementor-widget-heading"
                                                                            data-id="074bc2a" data-element_type="widget"
                                                                            data-widget_type="heading.default">
                                                                            <div class="elementor-widget-container">
                                                                                <style>
                                                                                    /*! elementor - v3.17.0 - 08-11-2023 */

                                                                                    .elementor-heading-title {
                                                                                        padding: 0;
                                                                                        margin: 0;
                                                                                        line-height: 1
                                                                                    }

                                                                                    .elementor-widget-heading .elementor-heading-title[class*=elementor-size-]>a {
                                                                                        color: inherit;
                                                                                        font-size: inherit;
                                                                                        line-height: inherit
                                                                                    }

                                                                                    .elementor-widget-heading .elementor-heading-title.elementor-size-small {
                                                                                        font-size: 15px
                                                                                    }

                                                                                    .elementor-widget-heading .elementor-heading-title.elementor-size-medium {
                                                                                        font-size: 19px
                                                                                    }

                                                                                    .elementor-widget-heading .elementor-heading-title.elementor-size-large {
                                                                                        font-size: 29px
                                                                                    }

                                                                                    .elementor-widget-heading .elementor-heading-title.elementor-size-xl {
                                                                                        font-size: 39px
                                                                                    }

                                                                                    .elementor-widget-heading .elementor-heading-title.elementor-size-xxl {
                                                                                        font-size: 59px
                                                                                    }
                                                                                </style>
                                                                                <h2
                                                                                    class="elementor-heading-title elementor-size-default">
                                                                                    Useful Link</h2>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-element elementor-element-79d843a elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                                                            data-id="79d843a" data-element_type="widget"
                                                                            data-widget_type="icon-list.default">
                                                                            <div class="elementor-widget-container">
                                                                                <ul class="elementor-icon-list-items">
                                                                                    <li
                                                                                        class="elementor-icon-list-item">
                                                                                        <a
                                                                                            href="{{ route('frontend.home') }}">

                                                                                            <span
                                                                                                class="elementor-icon-list-icon">
                                                                                                <i aria-hidden="true"
                                                                                                    class="jki jki-right-arrow-light"></i>
                                                                                            </span>
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-icon-list-text">Home</span>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li
                                                                                        class="elementor-icon-list-item">
                                                                                        <a
                                                                                            href="{{ route('frontend.about') }}">

                                                                                            <span
                                                                                                class="elementor-icon-list-icon">
                                                                                                <i aria-hidden="true"
                                                                                                    class="jki jki-right-arrow-light"></i>
                                                                                            </span>
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-icon-list-text">About</span>
                                                                                        </a>
                                                                                    </li>
                                                                                    @foreach ($services as $service)
                                                                                    <li
                                                                                        class="elementor-icon-list-item">
                                                                                        <a
                                                                                            href="{{ route('frontend.service', $service->id) }}">
                                                                                            <span
                                                                                                class="elementor-icon-list-icon">
                                                                                                <i aria-hidden="true"
                                                                                                    class="jki jki-right-arrow-light"></i>
                                                                                            </span>
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-icon-list-text">{{$service->name }}</span>

                                                                                        </a>
                                                                                    </li>
                                                                                    @endforeach
                                                                                    <li
                                                                                        class="elementor-icon-list-item">
                                                                                        <a
                                                                                            href="{{ route('frontend.career') }}">

                                                                                            <span
                                                                                                class="elementor-icon-list-icon">
                                                                                                <i aria-hidden="true"
                                                                                                    class="jki jki-right-arrow-light"></i>
                                                                                            </span>
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-icon-list-text">Careers</span>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li
                                                                                        class="elementor-icon-list-item">
                                                                                        <a
                                                                                            href="{{ route('frontend.contact') }}">

                                                                                            <span
                                                                                                class="elementor-icon-list-icon">
                                                                                                <i aria-hidden="true"
                                                                                                    class="jki jki-right-arrow-light"></i>
                                                                                            </span>
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-icon-list-text">Contact</span>
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-element elementor-element-82ffa7f elementor-widget elementor-widget-heading"
                                                                            data-id="82ffa7f" data-element_type="widget"
                                                                            data-widget_type="heading.default">
                                                                            <div class="elementor-widget-container">
                                                                                <h2
                                                                                    class="elementor-heading-title elementor-size-default">
                                                                                    Contact</h2>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-element elementor-element-012d87f elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                                                            data-id="012d87f" data-element_type="widget"
                                                                            data-widget_type="icon-list.default">
                                                                            <div class="elementor-widget-container">
                                                                                <ul class="elementor-icon-list-items">

                                                                                    <li
                                                                                        class="elementor-icon-list-item">
                                                                                        <span
                                                                                            class="elementor-icon-list-icon">
                                                                                            <i aria-hidden="true"
                                                                                                class="jki jki-right-arrow-light"></i>
                                                                                        </span>
                                                                                        <span style="font-size: 16px;"
                                                                                            class="elementor-icon-list-text">
                                                                                            136,Sector 23,Korangi
                                                                                            Industrial Area,Karachi
                                                                                            74900 </span>
                                                                                    </li>
                                                                                    <li
                                                                                        class="elementor-icon-list-item">
                                                                                        <span
                                                                                            class="elementor-icon-list-icon">
                                                                                            <i aria-hidden="true"
                                                                                                class="jki jki-right-arrow-light"></i>
                                                                                        </span>
                                                                                        <span style="font-size: 16px;"
                                                                                            class="elementor-icon-list-text">+92
                                                                                            2135115606-07-08</span>
                                                                                    </li>
                                                                                    <li
                                                                                        class="elementor-icon-list-item">
                                                                                        <span style="font-size: 16px;"
                                                                                            class="elementor-icon-list-icon">
                                                                                            <i aria-hidden="true"
                                                                                                class="jki jki-right-arrow-light"></i>
                                                                                        </span>
                                                                                        <span
                                                                                            class="elementor-icon-list-text">teamwork@cyber.net.pk</span>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-element elementor-element-62222fc elementor-widget elementor-widget-heading"
                                                                            data-id="62222fc" data-element_type="widget"
                                                                            data-widget_type="heading.default">
                                                                            <div class="elementor-widget-container">
                                                                                <h2
                                                                                    class="elementor-heading-title elementor-size-default">
                                                                                    Social Media</h2>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-element elementor-element-ba7be50 elementor-shape-circle e-grid-align-left e-grid-align-tablet-left elementor-grid-0 elementor-widget elementor-widget-social-icons"
                                                                            data-id="ba7be50" data-element_type="widget"
                                                                            data-widget_type="social-icons.default">
                                                                            <div class="elementor-widget-container">
                                                                                <style>
                                                                                    /*! elementor - v3.17.0 - 08-11-2023 */

                                                                                    .elementor-widget-social-icons.elementor-grid-0 .elementor-widget-container,
                                                                                    .elementor-widget-social-icons.elementor-grid-mobile-0 .elementor-widget-container,
                                                                                    .elementor-widget-social-icons.elementor-grid-tablet-0 .elementor-widget-container {
                                                                                        line-height: 1;
                                                                                        font-size: 0
                                                                                    }

                                                                                    .elementor-widget-social-icons:not(.elementor-grid-0):not(.elementor-grid-tablet-0):not(.elementor-grid-mobile-0) .elementor-grid {
                                                                                        display: inline-grid
                                                                                    }

                                                                                    .elementor-widget-social-icons .elementor-grid {
                                                                                        grid-column-gap: var(--grid-column-gap, 5px);
                                                                                        grid-row-gap: var(--grid-row-gap, 5px);
                                                                                        grid-template-columns: var(--grid-template-columns);
                                                                                        justify-content: var(--justify-content, center);
                                                                                        justify-items: var(--justify-content, center)
                                                                                    }

                                                                                    .elementor-icon.elementor-social-icon {
                                                                                        font-size: var(--icon-size, 25px);
                                                                                        line-height: var(--icon-size, 25px);
                                                                                        width: calc(var(--icon-size, 25px) + (2 * var(--icon-padding, .5em)));
                                                                                        height: calc(var(--icon-size, 25px) + (2 * var(--icon-padding, .5em)))
                                                                                    }

                                                                                    .elementor-social-icon {
                                                                                        --e-social-icon-icon-color: #fff;
                                                                                        display: inline-flex;
                                                                                        background-color: #69727d;
                                                                                        align-items: center;
                                                                                        justify-content: center;
                                                                                        text-align: center;
                                                                                        cursor: pointer
                                                                                    }

                                                                                    .elementor-social-icon i {
                                                                                        color: var(--e-social-icon-icon-color)
                                                                                    }

                                                                                    .elementor-social-icon svg {
                                                                                        fill: var(--e-social-icon-icon-color)
                                                                                    }

                                                                                    .elementor-social-icon:last-child {
                                                                                        margin: 0
                                                                                    }

                                                                                    .elementor-social-icon:hover {
                                                                                        opacity: .9;
                                                                                        color: #fff
                                                                                    }

                                                                                    .elementor-social-icon-android {
                                                                                        background-color: #a4c639
                                                                                    }

                                                                                    .elementor-social-icon-apple {
                                                                                        background-color: #999
                                                                                    }

                                                                                    .elementor-social-icon-behance {
                                                                                        background-color: #1769ff
                                                                                    }

                                                                                    .elementor-social-icon-bitbucket {
                                                                                        background-color: #205081
                                                                                    }

                                                                                    .elementor-social-icon-codepen {
                                                                                        background-color: #000
                                                                                    }

                                                                                    .elementor-social-icon-delicious {
                                                                                        background-color: #39f
                                                                                    }

                                                                                    .elementor-social-icon-deviantart {
                                                                                        background-color: #05cc47
                                                                                    }

                                                                                    .elementor-social-icon-digg {
                                                                                        background-color: #005be2
                                                                                    }

                                                                                    .elementor-social-icon-dribbble {
                                                                                        background-color: #ea4c89
                                                                                    }

                                                                                    .elementor-social-icon-elementor {
                                                                                        background-color: #d30c5c
                                                                                    }

                                                                                    .elementor-social-icon-envelope {
                                                                                        background-color: #ea4335
                                                                                    }

                                                                                    .elementor-social-icon-facebook,
                                                                                    .elementor-social-icon-facebook-f {
                                                                                        background-color: #3b5998
                                                                                    }

                                                                                    .elementor-social-icon-flickr {
                                                                                        background-color: #0063dc
                                                                                    }

                                                                                    .elementor-social-icon-foursquare {
                                                                                        background-color: #2d5be3
                                                                                    }

                                                                                    .elementor-social-icon-free-code-camp,
                                                                                    .elementor-social-icon-freecodecamp {
                                                                                        background-color: #006400
                                                                                    }

                                                                                    .elementor-social-icon-github {
                                                                                        background-color: #333
                                                                                    }

                                                                                    .elementor-social-icon-gitlab {
                                                                                        background-color: #e24329
                                                                                    }

                                                                                    .elementor-social-icon-globe {
                                                                                        background-color: #69727d
                                                                                    }

                                                                                    .elementor-social-icon-google-plus,
                                                                                    .elementor-social-icon-google-plus-g {
                                                                                        background-color: #dd4b39
                                                                                    }

                                                                                    .elementor-social-icon-houzz {
                                                                                        background-color: #7ac142
                                                                                    }

                                                                                    .elementor-social-icon-instagram {
                                                                                        background-color: #262626
                                                                                    }

                                                                                    .elementor-social-icon-jsfiddle {
                                                                                        background-color: #487aa2
                                                                                    }

                                                                                    .elementor-social-icon-link {
                                                                                        background-color: #818a91
                                                                                    }

                                                                                    .elementor-social-icon-linkedin,
                                                                                    .elementor-social-icon-linkedin-in {
                                                                                        background-color: #0077b5
                                                                                    }

                                                                                    .elementor-social-icon-medium {
                                                                                        background-color: #00ab6b
                                                                                    }

                                                                                    .elementor-social-icon-meetup {
                                                                                        background-color: #ec1c40
                                                                                    }

                                                                                    .elementor-social-icon-mixcloud {
                                                                                        background-color: #273a4b
                                                                                    }

                                                                                    .elementor-social-icon-odnoklassniki {
                                                                                        background-color: #f4731c
                                                                                    }

                                                                                    .elementor-social-icon-pinterest {
                                                                                        background-color: #bd081c
                                                                                    }

                                                                                    .elementor-social-icon-product-hunt {
                                                                                        background-color: #da552f
                                                                                    }

                                                                                    .elementor-social-icon-reddit {
                                                                                        background-color: #ff4500
                                                                                    }

                                                                                    .elementor-social-icon-rss {
                                                                                        background-color: #f26522
                                                                                    }

                                                                                    .elementor-social-icon-shopping-cart {
                                                                                        background-color: #4caf50
                                                                                    }

                                                                                    .elementor-social-icon-skype {
                                                                                        background-color: #00aff0
                                                                                    }

                                                                                    .elementor-social-icon-slideshare {
                                                                                        background-color: #0077b5
                                                                                    }

                                                                                    .elementor-social-icon-snapchat {
                                                                                        background-color: #fffc00
                                                                                    }

                                                                                    .elementor-social-icon-soundcloud {
                                                                                        background-color: #f80
                                                                                    }

                                                                                    .elementor-social-icon-spotify {
                                                                                        background-color: #2ebd59
                                                                                    }

                                                                                    .elementor-social-icon-stack-overflow {
                                                                                        background-color: #fe7a15
                                                                                    }

                                                                                    .elementor-social-icon-steam {
                                                                                        background-color: #00adee
                                                                                    }

                                                                                    .elementor-social-icon-stumbleupon {
                                                                                        background-color: #eb4924
                                                                                    }

                                                                                    .elementor-social-icon-telegram {
                                                                                        background-color: #2ca5e0
                                                                                    }

                                                                                    .elementor-social-icon-thumb-tack {
                                                                                        background-color: #1aa1d8
                                                                                    }

                                                                                    .elementor-social-icon-tripadvisor {
                                                                                        background-color: #589442
                                                                                    }

                                                                                    .elementor-social-icon-tumblr {
                                                                                        background-color: #35465c
                                                                                    }

                                                                                    .elementor-social-icon-twitch {
                                                                                        background-color: #6441a5
                                                                                    }

                                                                                    .elementor-social-icon-twitter {
                                                                                        background-color: #1da1f2
                                                                                    }

                                                                                    .elementor-social-icon-viber {
                                                                                        background-color: #665cac
                                                                                    }

                                                                                    .elementor-social-icon-vimeo {
                                                                                        background-color: #1ab7ea
                                                                                    }

                                                                                    .elementor-social-icon-vk {
                                                                                        background-color: #45668e
                                                                                    }

                                                                                    .elementor-social-icon-weibo {
                                                                                        background-color: #dd2430
                                                                                    }

                                                                                    .elementor-social-icon-weixin {
                                                                                        background-color: #31a918
                                                                                    }

                                                                                    .elementor-social-icon-whatsapp {
                                                                                        background-color: #25d366
                                                                                    }

                                                                                    .elementor-social-icon-wordpress {
                                                                                        background-color: #21759b
                                                                                    }

                                                                                    .elementor-social-icon-xing {
                                                                                        background-color: #026466
                                                                                    }

                                                                                    .elementor-social-icon-yelp {
                                                                                        background-color: #af0606
                                                                                    }

                                                                                    .elementor-social-icon-youtube {
                                                                                        background-color: #cd201f
                                                                                    }

                                                                                    .elementor-social-icon-500px {
                                                                                        background-color: #0099e5
                                                                                    }

                                                                                    .elementor-shape-rounded .elementor-icon.elementor-social-icon {
                                                                                        border-radius: 10%
                                                                                    }

                                                                                    .elementor-shape-circle .elementor-icon.elementor-social-icon {
                                                                                        border-radius: 50%
                                                                                    }
                                                                                </style>
                                                                                <div
                                                                                    class="elementor-social-icons-wrapper elementor-grid">
                                                                                    <span class="elementor-grid-item">
                                                                                        <a class="elementor-icon elementor-social-icon elementor-social-icon-facebook-f elementor-animation-shrink elementor-repeater-item-c0163ab"
                                                                                            target="_blank">
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-screen-only">Facebook-f</span>
                                                                                            <i
                                                                                                class="fab fa-facebook-f"></i>
                                                                                        </a>
                                                                                    </span>
                                                                                    <span class="elementor-grid-item">
                                                                                        <a class="elementor-icon elementor-social-icon elementor-social-icon-twitter elementor-animation-shrink elementor-repeater-item-310ab07"
                                                                                            target="_blank">
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-screen-only">Twitter</span>
                                                                                            <i
                                                                                                class="fab fa-twitter"></i>
                                                                                        </a>
                                                                                    </span>
                                                                                    <span class="elementor-grid-item">
                                                                                        <a class="elementor-icon elementor-social-icon elementor-social-icon-instagram elementor-animation-shrink elementor-repeater-item-63f86db"
                                                                                            target="_blank">
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-screen-only">Instagram</span>
                                                                                            <i
                                                                                                class="fab fa-instagram"></i>
                                                                                        </a>
                                                                                    </span>
                                                                                    <span class="elementor-grid-item">
                                                                                        <a class="elementor-icon elementor-social-icon elementor-social-icon-youtube elementor-animation-shrink elementor-repeater-item-d54d883"
                                                                                            target="_blank">
                                                                                            <span
                                                                                                style="font-size: 16px;"
                                                                                                class="elementor-screen-only">Youtube</span>
                                                                                            <i
                                                                                                class="fab fa-youtube"></i>
                                                                                        </a>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </section>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section style="background-image: url('{{ asset($homeBannerImagePath) }}');"
            class="elementor-section elementor-top-section elementor-element elementor-element-a38fa28 elementor-hidden-mobile elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="a38fa28" data-element_type="section" data-settings='{"background_background":"classic"}'>
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-1bbb153"
                    data-id="1bbb153" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-68c423a elementor-widget__width-initial elementor-widget-tablet__width-initial animated-slow elementor-invisible elementor-widget elementor-widget-image"
                            data-id="68c423a" data-element_type="widget" data-settings='{"_animation":"zoomIn"}'
                            data-widget_type="image.default">
                            <div class="elementor-widget-container">
                                <img decoding="async" width="1280" height="1920"
                                    src="{{asset($homeContent->banner_side_square_image    )}}"
                                    class="attachment-full size-full wp-image-49" alt="Printing Press Machine">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-66 elementor-top-column elementor-element elementor-element-34a6d8b"
                    data-id="34a6d8b" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-64969f6 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-id="64969f6" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}'
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h1 class="elementor-heading-title elementor-size-default">
                                    {{ $homeContent->banner_section_heading ?? 'Inovative Packaging To Enhance Brands' }}
                                </h1>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-30e6ed3 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                            data-id="30e6ed3" data-element_type="widget" data-settings='{"_position":"absolute"}'
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">Teamwork</h2>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-1d9b0a2 elementor-widget elementor-widget-text-editor"
                            data-id="1d9b0a2" data-element_type="widget" data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                <style>
                                    /*! elementor - v3.17.0 - 08-11-2023 */

                                    .elementor-widget-text-editor.elementor-drop-cap-view-stacked .elementor-drop-cap {
                                        background-color: #69727d;
                                        color: #fff
                                    }

                                    .elementor-widget-text-editor.elementor-drop-cap-view-framed .elementor-drop-cap {
                                        color: #69727d;
                                        border: 3px solid;
                                        background-color: transparent
                                    }

                                    .elementor-widget-text-editor:not(.elementor-drop-cap-view-default) .elementor-drop-cap {
                                        margin-top: 8px
                                    }

                                    .elementor-widget-text-editor:not(.elementor-drop-cap-view-default) .elementor-drop-cap-letter {
                                        width: 1em;
                                        height: 1em
                                    }

                                    .elementor-widget-text-editor .elementor-drop-cap {
                                        float: left;
                                        text-align: center;
                                        line-height: 1;
                                        font-size: 50px
                                    }

                                    .elementor-widget-text-editor .elementor-drop-cap-letter {
                                        display: inline-block
                                    }
                                </style>
                                {!! $homeContent->banner_section_content !!}
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-9faab21 elementor-widget elementor-widget-jkit_button"
                            data-id="9faab21" data-element_type="widget" data-widget_type="jkit_button.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="jeg-elementor-kit jkit-button  icon-position-before jeg_module_6_2_67d402dd9d510">
                                    <a href="{{ route('frontend.contact') }}" class="jkit-button-wrapper"><i
                                            aria-hidden="true" class="jki jki-right-arrow-light"></i>Get Started</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-8b83e8b elementor-hidden-desktop elementor-hidden-tablet elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="8b83e8b" data-element_type="section" data-settings='{"background_background":"classic"}'>
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-75d9aa9"
                    data-id="75d9aa9" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-430d8b7 elementor-widget__width-initial elementor-widget-tablet__width-initial elementor-widget-mobile__width-initial elementor-widget elementor-widget-image"
                            data-id="430d8b7" data-element_type="widget" data-widget_type="image.default">
                            <div class="elementor-widget-container">
                                <img decoding="async" width="1280" height="1920"
                                    src="{{asset('assets/frontend/home/images/banner-sq-img.jpg')}}"
                                    class="attachment-full size-full wp-image-49"
                                    alt="Delivery containers for takeaway food on black smokey table">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-66 elementor-top-column elementor-element elementor-element-4b36ccf"
                    data-id="4b36ccf" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-c513799 elementor-widget elementor-widget-heading"
                            data-id="c513799" data-element_type="widget" data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h1 class="elementor-heading-title elementor-size-default">
                                    {{ $homeContent->banner_section_heading }}
                                </h1>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-4cb2c18 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                            data-id="4cb2c18" data-element_type="widget" data-settings='{"_position":"absolute"}'
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">Teamwork</h2>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-83949a1 elementor-widget elementor-widget-text-editor"
                            data-id="83949a1" data-element_type="widget" data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                {!! $homeContent->banner_section_content !!}
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-af2cf2c elementor-widget elementor-widget-jkit_button"
                            data-id="af2cf2c" data-element_type="widget" data-widget_type="jkit_button.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="jeg-elementor-kit jkit-button  icon-position-before jeg_module_6_3_67d402dda085c">
                                    <a class="jkit-button-wrapper"><i aria-hidden="true"
                                            class="jki jki-right-arrow-light"></i>Get Started</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-f981731 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="f981731" data-element_type="section" data-settings='{"background_background":"gradient"}'>
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-2a34b16"
                    data-id="2a34b16" data-element_type="column" data-settings='{"background_background":"classic"}'>
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-e92a2a7 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="e92a2a7" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-e81aa3d"
                                    data-id="e81aa3d" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-05d0286 elementor-widget elementor-widget-jkit_pie_chart"
                                            data-id="05d0286" data-element_type="widget"
                                            data-widget_type="jkit_pie_chart.default">
                                            <div class="elementor-widget-container">
                                                <div class="jeg-elementor-kit jkit-pie-chart style-static  jeg_module_6_4_67d402dda31db"
                                                    data-cutout="85" data-percent="{{ $unit->quality_percentage_unit }}"
                                                    data-color-type="normal" data-color="#BFE35C"
                                                    data-bg-color="#ADADAD" data-gradient1="" data-gradient2=""
                                                    data-animation-duration="3600" data-content-type="percentage">
                                                    <div class="pie-chart-wrapper">
                                                        <span class="pie-chart-content">0%</span>
                                                        <canvas class="main-canvas" height="100" width="100"></canvas>
                                                        <canvas class="background-canvas" height="100"
                                                            width="100"></canvas>
                                                    </div>
                                                    <h2 class="pie-chart-title">Quality</h2>
                                                    <div class="pie-chart-description">
                                                        <p></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-18c037c"
                                    data-id="18c037c" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-78f402b elementor-widget elementor-widget-jkit_pie_chart"
                                            data-id="78f402b" data-element_type="widget"
                                            data-widget_type="jkit_pie_chart.default">
                                            <div class="elementor-widget-container">
                                                <div class="jeg-elementor-kit jkit-pie-chart style-static  jeg_module_6_5_67d402dda4080"
                                                    data-cutout="85"
                                                    data-percent="{{ $unit->sustainable_percentage_unit }}"
                                                    data-color-type="normal" data-color="#BFE35C"
                                                    data-bg-color="#ADADAD" data-gradient1="" data-gradient2=""
                                                    data-animation-duration="3600" data-content-type="percentage">
                                                    <div class="pie-chart-wrapper">
                                                        <span class="pie-chart-content">0%</span>
                                                        <canvas class="main-canvas" height="100" width="100"></canvas>
                                                        <canvas class="background-canvas" height="100"
                                                            width="100"></canvas>
                                                    </div>
                                                    <h2 class="pie-chart-title">Sustainable</h2>
                                                    <div class="pie-chart-description">
                                                        <p></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-7e9fae6"
                                    data-id="7e9fae6" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-5f3c133 elementor-widget elementor-widget-jkit_pie_chart"
                                            data-id="5f3c133" data-element_type="widget"
                                            data-widget_type="jkit_pie_chart.default">
                                            <div class="elementor-widget-container">
                                                <div class="jeg-elementor-kit jkit-pie-chart style-static  jeg_module_6_6_67d402dda4f16"
                                                    data-cutout="85" data-percent="{{ $unit->design_percentage_unit }}"
                                                    data-color-type="normal" data-color="#BFE35C"
                                                    data-bg-color="#ADADAD" data-gradient1="" data-gradient2=""
                                                    data-animation-duration="3600" data-content-type="percentage">
                                                    <div class="pie-chart-wrapper">
                                                        <span class="pie-chart-content">0%</span>
                                                        <canvas class="main-canvas" height="100" width="100"></canvas>
                                                        <canvas class="background-canvas" height="100"
                                                            width="100"></canvas>
                                                    </div>
                                                    <h2 class="pie-chart-title">Design</h2>
                                                    <div class="pie-chart-description">
                                                        <p></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-eebeabf"
                    data-id="eebeabf" data-element_type="column" data-settings='{"background_background":"classic"}'>
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-background-overlay"></div>
                        <div class="elementor-element elementor-element-3d1677d elementor-widget elementor-widget-text-editor"
                            data-id="3d1677d" data-element_type="widget" data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                OUR CLIENTELE
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-f13a708 elementor-widget elementor-widget-jkit_client_logo"
                            data-id="f13a708" data-element_type="widget" data-widget_type="jkit_client_logo.default">
                            <div class="elementor-widget-container">
                                <div class="jeg-elementor-kit jkit-client-logo arrow-bottom-middle jeg_module_6_7_67d402dda7c43"
                                    data-id="jeg_module_6_7_67d402dda7c43"
                                    data-settings='{"autoplay":true,"autoplay_speed":3500,"autoplay_hover_pause":false,"show_navigation":false,"navigation_left":"&lt;i aria-hidden=\"true\" class=\"fas fa-angle-left\"&gt;&lt;\/i&gt;","navigation_right":"&lt;i aria-hidden=\"true\" class=\"fas fa-angle-right\"&gt;&lt;\/i&gt;","show_dots":false,"arrow_position":"bottom","responsive":{"desktop":{"items":3,"margin":40,"breakpoint":1025},"tablet":{"items":2,"margin":40,"breakpoint":768},"mobile":{"items":2,"margin":50,"breakpoint":0}}}'>
                                    <div class="client-list">
                                        <div class="client-track">
                                            @foreach ($brands as $brand)
                                            <div class="client-slider item ">
                                                <div class="image-list">
                                                    <div class="content-image"><img decoding="async"
                                                            src="{{asset($brand->image)}}" width="116px" height="75px"
                                                            class="main-image" alt="{{ $brand->name }}"></div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-dec3490 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="dec3490" data-element_type="section">
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-4c6405f"
                    data-id="4c6405f" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-588346b elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                            data-id="588346b" data-element_type="widget" data-settings='{"_position":"absolute"}'
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">About Us</h2>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-d4e52e9 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                            data-id="d4e52e9" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}'
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="elementor-heading-title elementor-size-default">
                                    {{ $homeContent->about_us_section_heading }}
                                </h2>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-2457a24 elementor-widget elementor-widget-text-editor"
                            data-id="2457a24" data-element_type="widget" data-widget_type="text-editor.default">
                            <div class="elementor-widget-container">
                                {!!$homeContent->about_us_section_content !!}
                            </div>
                        </div>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-6b714b3 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="6b714b3" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-ba5f4fe"
                                    data-id="ba5f4fe" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-86ba441 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                            data-id="86ba441" data-element_type="widget"
                                            data-widget_type="icon-list.default">
                                            <div class="elementor-widget-container">
                                                <ul class="elementor-icon-list-items">
                                                    @foreach ($tags->take(ceil($tags->count() / 2)) as $tag)
                                                    <!-- First half of the tags -->
                                                    <li class="elementor-icon-list-item">
                                                        <span class="elementor-icon-list-icon">
                                                            <i aria-hidden="true"
                                                                class="jki jki-arrow-up-right-line"></i>
                                                        </span>
                                                        <span class="elementor-icon-list-text">{{ $tag->name }}</span>
                                                    </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-985dafe"
                                    data-id="985dafe" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-cbdeede elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                            data-id="cbdeede" data-element_type="widget"
                                            data-widget_type="icon-list.default">
                                            <div class="elementor-widget-container">
                                                <ul class="elementor-icon-list-items">
                                                    @foreach ($tags->skip(ceil($tags->count() / 2)) as $tag)
                                                    <!-- Second half of the tags -->
                                                    <li class="elementor-icon-list-item">
                                                        <span class="elementor-icon-list-icon">
                                                            <i aria-hidden="true"
                                                                class="jki jki-arrow-up-right-line"></i>
                                                        </span>
                                                        <span class="elementor-icon-list-text">{{ $tag->name }}</span>
                                                    </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <div class="elementor-element elementor-element-e3c0e17 elementor-widget elementor-widget-jkit_button"
                            data-id="e3c0e17" data-element_type="widget" data-widget_type="jkit_button.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="jeg-elementor-kit jkit-button  icon-position-before jeg_module_6_8_67d402ddadf5a">
                                    <a href="{{ route('frontend.about') }}" class="jkit-button-wrapper"><i
                                            aria-hidden="true" class="jki jki-right-arrow-light"></i>About Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-24267d9"
                    data-id="24267d9" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-8fe419b elementor-widget elementor-widget-image"
                            data-id="8fe419b" data-element_type="widget" data-widget_type="image.default">
                            <div class="elementor-widget-container">
                                <img loading="lazy" decoding="async" width="1920" height="1280"
                                    src="{{asset($homeContent->about_us_section_image)}}"
                                    class="attachment-full size-full wp-image-88" alt="packaging industry equipment">
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-4ef3e1c elementor-widget__width-auto elementor-absolute elementor-hidden-mobile animated-slow elementor-invisible elementor-widget elementor-widget-jkit_video_button"
                            data-id="4ef3e1c" data-element_type="widget"
                            data-settings='{"_position":"absolute","_animation":"zoomIn"}'
                            data-widget_type="jkit_video_button.default">
                            <div class="elementor-widget-container">
                                <div class="jeg-elementor-kit jkit-video-button jeg_module_6_9_67d402ddb0923"
                                    data-autoplay="0" data-loop="0" data-controls="0" data-type="youtube" data-mute="0"
                                    data-start="0" data-end="0"><a href="https://www.youtube.com/watch?v=MLpWrANjFbI"
                                        class="jkit-video-popup-btn glow-enable"><span class="icon-position-before"><i
                                                aria-hidden="true" class="jki jki-play"></i></span></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-1e02781 elementor-section-full_width elementor-section-content-middle elementor-reverse-tablet elementor-reverse-mobile elementor-section-height-default elementor-section-height-default"
            data-id="1e02781" data-element_type="section" data-settings='{"background_background":"classic"}'>
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div style="background-image: url('{{ asset($homeContent->why_us_section_image) }}');"
                    class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-2b92f7d"
                    data-id="2b92f7d" data-element_type="column" data-settings='{"background_background":"classic"}'>
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-955bb74 elementor-widget elementor-widget-spacer"
                            data-id="955bb74" data-element_type="widget" data-widget_type="spacer.default">
                            <div class="elementor-widget-container">
                                <style>
                                    /*! elementor - v3.17.0 - 08-11-2023 */

                                    .elementor-column .elementor-spacer-inner {
                                        height: var(--spacer-size)
                                    }

                                    .e-con {
                                        --container-widget-width: 100%
                                    }

                                    .e-con-inner>.elementor-widget-spacer,
                                    .e-con>.elementor-widget-spacer {
                                        width: var(--container-widget-width, var(--spacer-size));
                                        --align-self: var(--container-widget-align-self, initial);
                                        --flex-shrink: 0
                                    }

                                    .e-con-inner>.elementor-widget-spacer>.elementor-widget-container,
                                    .e-con>.elementor-widget-spacer>.elementor-widget-container {
                                        height: 100%;
                                        width: 100%
                                    }

                                    .e-con-inner>.elementor-widget-spacer>.elementor-widget-container>.elementor-spacer,
                                    .e-con>.elementor-widget-spacer>.elementor-widget-container>.elementor-spacer {
                                        height: 100%
                                    }

                                    .e-con-inner>.elementor-widget-spacer>.elementor-widget-container>.elementor-spacer>.elementor-spacer-inner,
                                    .e-con>.elementor-widget-spacer>.elementor-widget-container>.elementor-spacer>.elementor-spacer-inner {
                                        height: var(--container-widget-height, var(--spacer-size))
                                    }

                                    .e-con-inner>.elementor-widget-spacer.elementor-widget-empty,
                                    .e-con>.elementor-widget-spacer.elementor-widget-empty {
                                        position: relative;
                                        min-height: 22px;
                                        min-width: 22px
                                    }

                                    .e-con-inner>.elementor-widget-spacer.elementor-widget-empty .elementor-widget-empty-icon,
                                    .e-con>.elementor-widget-spacer.elementor-widget-empty .elementor-widget-empty-icon {
                                        position: absolute;
                                        top: 0;
                                        bottom: 0;
                                        left: 0;
                                        right: 0;
                                        margin: auto;
                                        padding: 0;
                                        width: 22px;
                                        height: 22px
                                    }
                                </style>
                                <div class="elementor-spacer">
                                    <div class="elementor-spacer-inner"></div>
                                </div>
                            </div>
                        </div>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-c44160f elementor-section-content-bottom animated-slow elementor-section-boxed elementor-section-height-default elementor-section-height-default elementor-invisible"
                            data-id="c44160f" data-element_type="section" data-settings='{"animation":"fadeInLeft"}'>
                            <div class="elementor-container elementor-column-gap-default">
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-72164c4"
                                    data-id="72164c4" data-element_type="column"
                                    data-settings='{"background_background":"classic"}'>
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-07f8136 elementor-widget elementor-widget-heading"
                                            data-id="07f8136" data-element_type="widget"
                                            data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h3 class="elementor-heading-title elementor-size-default">We Production
                                                    Best Packaging!</h3>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-0fbac4f elementor-widget elementor-widget-text-editor"
                                            data-id="0fbac4f" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                Our clientele includes some of Pakistan's top
                                                brands who trust with how their end product
                                                looks in the market. Our customers include
                                                FMCGs, pharmaceutical companies,
                                                manufacturers, departmental stores,
                                                eateries and confectionaries.
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-226ed88 elementor-widget__width-auto elementor-widget elementor-widget-jkit_button"
                                            data-id="226ed88" data-element_type="widget"
                                            data-widget_type="jkit_button.default">
                                            <div class="elementor-widget-container">
                                                <div
                                                    class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_6_10_67d402ddb37e5">
                                                    <a href="{{ route('frontend.contact') }}"
                                                        class="jkit-button-wrapper"> View Portfolio<i aria-hidden="true"
                                                            class="jki jki-right-arrow-light"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-09ab77a"
                                    data-id="09ab77a" data-element_type="column">
                                    <div class="elementor-widget-wrap">
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-b6969ad"
                    data-id="b6969ad" data-element_type="column" data-settings='{"background_background":"classic"}'>
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-background-overlay"></div>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-df7e4cc elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="df7e4cc" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-6b45400"
                                    data-id="6b45400" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-7462131 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                                            data-id="7462131" data-element_type="widget"
                                            data-settings='{"_position":"absolute"}' data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h2 class="elementor-heading-title elementor-size-default">Why Us</h2>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-c1d7f42 elementor-widget elementor-widget-heading"
                                            data-id="c1d7f42" data-element_type="widget"
                                            data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h2 class="elementor-heading-title elementor-size-default">
                                                    {{ $homeContent->why_us_section_heading }}
                                                </h2>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-f0b1eb6 elementor-widget elementor-widget-text-editor"
                                            data-id="f0b1eb6" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                {!! $homeContent->why_us_section_content !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-f97330d elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="f97330d" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-381880b"
                                    data-id="381880b" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-5aa9573 jkit-equal-height-disable elementor-widget elementor-widget-jkit_icon_box"
                                            data-id="5aa9573" data-element_type="widget"
                                            data-widget_type="jkit_icon_box.default">
                                            <div class="elementor-widget-container">
                                                <div
                                                    class="jeg-elementor-kit jkit-icon-box icon-position-left elementor-animation- jeg_module_6_11_67d402ddb910e">
                                                    <div class="jkit-icon-box-wrapper hover-from-left">
                                                        <div class="icon-box icon-box-header elementor-animation-">
                                                            <div class="icon style-color"><img decoding="async"
                                                                    src="{{asset('assets/frontend/home/images/06-Asset-1.png')}}"
                                                                    alt="CUSTOMIZED SOLUTIONS"></div>
                                                        </div>
                                                        <div class="icon-box icon-box-body">
                                                            <h3 class="title">CUSTOMIZED SOLUTIONS</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-aa70555 elementor-widget elementor-widget-text-editor"
                                            data-id="aa70555" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                Our exclusively tailored solutions to all
                                                our clients ensure that you receive
                                                excellent services with the results
                                                better than what your expect. We
                                                give great importance to the vision of
                                                our clients and put our best efforts in
                                                staying true to that vision whilst
                                                creating a magical packaging and
                                                printing solution.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-57e246d elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="57e246d" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-f9963af"
                                    data-id="f9963af" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-e049cc4 jkit-equal-height-disable elementor-widget elementor-widget-jkit_icon_box"
                                            data-id="e049cc4" data-element_type="widget"
                                            data-widget_type="jkit_icon_box.default">
                                            <div class="elementor-widget-container">
                                                <div
                                                    class="jeg-elementor-kit jkit-icon-box icon-position-left elementor-animation- jeg_module_6_12_67d402ddbba58">
                                                    <div class="jkit-icon-box-wrapper hover-from-left">
                                                        <div class="icon-box icon-box-header elementor-animation-">
                                                            <div class="icon style-color"><img decoding="async"
                                                                    src="{{asset('assets/frontend/home/images/06-Asset-3.png')}}"
                                                                    alt="EXCEPTIONAL CUSTOMER SERVICE"></div>
                                                        </div>
                                                        <div class="icon-box icon-box-body">
                                                            <h3 class="title">EXCEPTIONAL CUSTOMER SERVICE</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-eb17e73 elementor-widget elementor-widget-text-editor"
                                            data-id="eb17e73" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                We are not only speedy when it
                                                comes to execution of your printing
                                                and packaging work, but also very
                                                proactive in maintaining a very smooth
                                                customer relationship with our
                                                exceptional service. We believe in
                                                nurturing warm and communicative
                                                relationship with all our clients.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-335bb19 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="335bb19" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-caa129d"
                                    data-id="caa129d" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-905c092 jkit-equal-height-disable elementor-widget elementor-widget-jkit_icon_box"
                                            data-id="905c092" data-element_type="widget"
                                            data-widget_type="jkit_icon_box.default">
                                            <div class="elementor-widget-container">
                                                <div
                                                    class="jeg-elementor-kit jkit-icon-box icon-position-left elementor-animation- jeg_module_6_13_67d402ddbe55f">
                                                    <div class="jkit-icon-box-wrapper hover-from-left">
                                                        <div class="icon-box icon-box-header elementor-animation-">
                                                            <div class="icon style-color"><img decoding="async"
                                                                    src="{{asset('assets/frontend/home/images/06-Asset-2.png')}}"
                                                                    alt="UNMATCHED EXECUTION"></div>
                                                        </div>
                                                        <div class="icon-box icon-box-body">
                                                            <h3 class="title">UNMATCHED EXECUTION</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-60e4a2f elementor-widget elementor-widget-text-editor"
                                            data-id="60e4a2f" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                We finish your product to the highest
                                                standard and ensure that once in the
                                                shelves, it outshines the competitors just
                                                by the look of it. Be it a retail product
                                                or POS Material or even internal
                                                corporate collaterals, we give
                                                attention to every single unit that
                                                leaves our production site.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
        @if(count($services) >= 1)
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-ebe4ccc elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="ebe4ccc" data-element_type="section">
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-c5cf079"
                    data-id="c5cf079" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-08d90c2 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="08d90c2" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-default">
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-da8c481"
                                    data-id="da8c481" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-7ac44ee elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                                            data-id="7ac44ee" data-element_type="widget"
                                            data-settings='{"_position":"absolute"}' data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h2 class="elementor-heading-title elementor-size-default">Our Services
                                                </h2>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-325ffed elementor-widget elementor-widget-heading"
                                            data-id="325ffed" data-element_type="widget"
                                            data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h2 class="elementor-heading-title elementor-size-default">
                                                    {{ $homeContent->our_service_section_heading }}
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-0ba585b"
                                    data-id="0ba585b" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-a0503f9 elementor-widget elementor-widget-text-editor"
                                            data-id="a0503f9" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                {!! $homeContent->our_service_section_content !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-024e882 elementor-section-full_width elementor-reverse-mobile animated-slow elementor-section-height-default elementor-section-height-default elementor-invisible"
                            data-id="024e882" data-element_type="section" data-settings='{"animation":"fadeInUp"}'>
                            <div class="elementor-container elementor-column-gap-default">
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-572e862 jkit-sticky-element--enabled jkit-sticky-element-on--down jkit-sticky-position--sticky"
                                    data-id="572e862" data-element_type="column"
                                    data-settings='{"jkit_sticky_device":["desktop","tablet","mobile"],"jkit_sticky_top_position":{"unit":"px","size":0,"sizes":[]}}'>
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        @php
                                        $half = ceil($services->count() / 2);
                                        @endphp
                                        @foreach ($services->take($half) as $service)
                                        <div class="elementor-element elementor-element-f0c2734 elementor-widget elementor-widget-jkit_gallery"
                                            data-id="f0c2734" data-element_type="widget"
                                            data-widget_type="jkit_gallery.default">
                                            <div class="elementor-widget-container">
                                                <div class="jeg-elementor-kit jkit-gallery layout-overlay jeg_module_6_14_67d402ddc8fb8"
                                                    data-grid="grid" data-id="jeg_module_6_14_67d402ddc8fb8"
                                                    data-per-page="1" data-load-more="0" data-current-loaded="1"
                                                    data-count-items="1" data-animation-duration="500"
                                                    data-no-more="No More Item">
                                                    <div class="gallery-items">
                                                        <div class="gallery-item-wrap ">
                                                            <div class="grid-item">
                                                                <div class="thumbnail-wrap"><img decoding="async"
                                                                        src="{{asset('admin_panel/services/service/'.$service->home_page_image)}}"
                                                                        alt="Press"></div>
                                                                <a href="{{ route('frontend.service', $service->id) }}"
                                                                    class="gallery-link"
                                                                    data-elementor-open-lightbox="no">
                                                                    <div
                                                                        class="caption-wrap style-overlay overlay-slide">
                                                                        <div class="item-hover-bg"></div>
                                                                        <div class="item-caption-over">
                                                                            <h5 class="item-title">{{ $service->name }}
                                                                            </h5>
                                                                            <div class="item-content">
                                                                                {!! $service->home_page_image_hover_text
                                                                                !!}
                                                                            </div>
                                                                        </div>
                                                                        <div class="caption-head"></div>
                                                                        <div class="caption-category"></div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="load-more-items"></div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-c818023"
                                    data-id="c818023" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        @foreach ($services->slice($half) as $service)
                                        <div class="elementor-element elementor-element-2577279 elementor-widget elementor-widget-jkit_gallery"
                                            data-id="2577279" data-element_type="widget"
                                            data-widget_type="jkit_gallery.default">
                                            <div class="elementor-widget-container">
                                                <div class="jeg-elementor-kit jkit-gallery layout-overlay jeg_module_6_16_67d402ddce095"
                                                    data-grid="grid" data-id="jeg_module_6_16_67d402ddce095"
                                                    data-per-page="1" data-load-more="0" data-current-loaded="1"
                                                    data-count-items="1" data-animation-duration="500"
                                                    data-no-more="No More Item"
                                                    data-items='["&lt;div class=\"gallery-item-wrap \"&gt; &lt;div class=\"grid-item\"&gt;&lt;div class=\"thumbnail-wrap\"&gt;&lt;img src=\"https:\/\/templatekit.jegtheme.com\/packpals\/wp-content\/uploads\/sites\/297\/2022\/06\/Coffee-Pouch-Packaging-Mockup-01.jpg\" alt=\"Coffee Packaging\"&gt;&lt;\/div&gt;&lt;a href=\"\" class=\"gallery-link\" data-elementor-open-lightbox=\"no\"&gt;&lt;div class=\"caption-wrap style-overlay overlay-slide\"&gt; &lt;div class=\"item-hover-bg\"&gt;&lt;\/div&gt; &lt;div class=\"item-caption-over\"&gt; &lt;h5 class=\"item-title\"&gt;Coffee Packaging&lt;\/h5&gt; &lt;div class=\"item-content\"&gt;Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna&lt;\/div&gt; &lt;\/div&gt; &lt;div class=\"caption-head\"&gt;&lt;\/div&gt; &lt;div class=\"caption-category\"&gt;&lt;\/div&gt; &lt;\/div&gt;&lt;\/a&gt;&lt;\/div&gt; &lt;\/div&gt;"]'>
                                                    <div class="gallery-items">
                                                        <div class="gallery-item-wrap ">
                                                            <div class="grid-item">
                                                                <div class="thumbnail-wrap"><img decoding="async"
                                                                        src="{{asset('admin_panel/services/service/'.$service->home_page_image)}}"
                                                                        alt="Offset Printing"></div>
                                                                <a href="{{ route('frontend.service', $service->id) }}"
                                                                    class="gallery-link"
                                                                    data-elementor-open-lightbox="no">
                                                                    <div
                                                                        class="caption-wrap style-overlay overlay-slide">
                                                                        <div class="item-hover-bg"></div>
                                                                        <div class="item-caption-over">
                                                                            <h5 class="item-title">{{$service->name}}
                                                                            </h5>
                                                                            <div class="item-content">
                                                                                {!! $service->home_page_image_hover_text
                                                                                !!}
                                                                            </div>
                                                                        </div>
                                                                        <div class="caption-head"></div>
                                                                        <div class="caption-category"></div>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="load-more-items"></div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-14e3fa3 elementor-section-full_width elementor-section-height-default elementor-section-height-default"
                            data-id="14e3fa3" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-default">
                                <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-084679f animated-slow elementor-invisible"
                                    data-id="084679f" data-element_type="column"
                                    data-settings='{"animation":"fadeInUp"}'>
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-7ce7e93 elementor-widget__width-auto elementor-widget elementor-widget-text-editor"
                                            data-id="7ce7e93" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <p>View more service</p>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-08c74f4 elementor-widget__width-auto elementor-widget elementor-widget-jkit_button"
                                            data-id="08c74f4" data-element_type="widget"
                                            data-widget_type="jkit_button.default">
                                            <div class="elementor-widget-container">
                                                <div
                                                    class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_6_19_67d402ddd6c14">
                                                    <a href="" class="jkit-button-wrapper">Click Here<i
                                                            aria-hidden="true"
                                                            class="jki jki-right-arrow-light"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
        @else
        <section style="height: 400px;"></section>
        @endif

        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-d054382 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="d054382" data-element_type="section" data-settings='{"background_background":"classic"}'>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-dfcc6b1 animated-slow elementor-invisible"
                    data-id="dfcc6b1" data-element_type="column"
                    data-settings='{"animation":"fadeInUp","animation_delay":20}'>
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-7391283 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                            data-id="7391283" data-element_type="widget" data-settings='{"_position":"absolute"}'
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h3 class="elementor-heading-title elementor-size-default">01 Step</h3>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-aa3c740 elementor-widget elementor-widget-jkit_heading"
                            data-id="aa3c740" data-element_type="widget" data-widget_type="jkit_heading.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="jeg-elementor-kit jkit-heading  align-left align-tablet- align-mobile- jeg_module_6_20_67d402dddb2cc">
                                    <div class="heading-section-title  display-inline-block">
                                        <h3 class="heading-title">Choose Your packaging</h3>
                                    </div>
                                    <div class="heading-section-description">Lorem ipsum dolor sit amet, consectetu
                                        adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                                        aliqua minim veniam</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-5850fb0 animated-slow elementor-invisible"
                    data-id="5850fb0" data-element_type="column"
                    data-settings='{"animation":"fadeInUp","animation_delay":60}'>
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-12166d3 elementor-widget elementor-widget-jkit_heading"
                            data-id="12166d3" data-element_type="widget" data-widget_type="jkit_heading.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="jeg-elementor-kit jkit-heading  align-left align-tablet- align-mobile- jeg_module_6_21_67d402dddc9cb">
                                    <div class="heading-section-title  display-inline-block">
                                        <h3 class="heading-title">Packaging In Process</h3>
                                    </div>
                                    <div class="heading-section-description">Lorem ipsum dolor sit amet, consectetu
                                        adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                                        aliqua minim veniam</div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-4e0493c elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                            data-id="4e0493c" data-element_type="widget" data-settings='{"_position":"absolute"}'
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h3 class="elementor-heading-title elementor-size-default">02 Step</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-a1ce1cc animated-slow elementor-invisible"
                    data-id="a1ce1cc" data-element_type="column"
                    data-settings='{"animation":"fadeInUp","animation_delay":100}'>
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <div class="elementor-element elementor-element-b395dde elementor-widget elementor-widget-jkit_heading"
                            data-id="b395dde" data-element_type="widget" data-widget_type="jkit_heading.default">
                            <div class="elementor-widget-container">
                                <div
                                    class="jeg-elementor-kit jkit-heading  align-left align-tablet- align-mobile- jeg_module_6_22_67d402ddde529">
                                    <div class="heading-section-title  display-inline-block">
                                        <h3 class="heading-title">Packaging Ready To Use</h3>
                                    </div>
                                    <div class="heading-section-description">Lorem ipsum dolor sit amet, consectetu
                                        adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                                        aliqua minim veniam</div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-1221db1 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                            data-id="1221db1" data-element_type="widget" data-settings='{"_position":"absolute"}'
                            data-widget_type="heading.default">
                            <div class="elementor-widget-container">
                                <h3 class="elementor-heading-title elementor-size-default">03 Step</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="brochure-container">
                <form action="{{ route('download.brochure') }}" method="GET">
                    <button type="submit" class="custom-button-broucher">
                        Download Brochure
                    </button>
                </form>
            </div>
        </section>

        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-4e00fb1 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="4e00fb1" data-element_type="section" data-settings='{"background_background":"classic"}'>
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-no">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-5491dc7"
                    data-id="5491dc7" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-9225971 elementor-reverse-tablet elementor-reverse-mobile elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="9225971" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-4f08631"
                                    data-id="4f08631" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-e93cc35 animated-slow elementor-invisible elementor-widget elementor-widget-jkit_testimonials"
                                            data-id="e93cc35" data-element_type="widget"
                                            data-settings='{"_animation":"fadeInLeft"}'
                                            data-widget_type="jkit_testimonials.default">
                                            <div class="elementor-widget-container">
                                                <div class="jeg-elementor-kit jkit-testimonials arrow-middle-edge style-2  jeg_module_6_26_67d402ddec0c3"
                                                    data-id="jeg_module_6_26_67d402ddec0c3"
                                                    data-settings='{"autoplay":true,"autoplay_speed":3500,"autoplay_hover_pause":false,"show_navigation":false,"navigation_left":"&lt;i aria-hidden=\"true\" class=\"fas fa-angle-left\"&gt;&lt;\/i&gt;","navigation_right":"&lt;i aria-hidden=\"true\" class=\"fas fa-angle-right\"&gt;&lt;\/i&gt;","show_dots":false,"arrow_position":"bottom","responsive":{"desktop":{"items":"1","margin":10,"breakpoint":1025},"tablet":{"items":"1","margin":10,"breakpoint":768},"mobile":{"items":1,"margin":10,"breakpoint":0}}}'>
                                                    <div class="testimonials-list">
                                                        <div class="testimonials-track">
                                                            @foreach ($testimonials as $testimonial)
                                                            <div
                                                                class="testimonial-item elementor-repeater-item-d4b38ca">
                                                                <div class="testimonial-box hover-from-left">
                                                                    <div class="comment-content">
                                                                        <p>{{ $testimonial->message }}</p>
                                                                    </div>
                                                                    <div class="comment-header">
                                                                        <ul class="rating-stars">
                                                                            @php
                                                                            $fullStars = floor($testimonial->rating);
                                                                            $halfStar = ($testimonial->rating -
                                                                            $fullStars) >= 0.5 ? 1 : 0;
                                                                            $emptyStars = 5 - $fullStars - $halfStar;
                                                                            @endphp

                                                                            {{-- Full stars --}}
                                                                            @for ($i = 0; $i < $fullStars; $i++) <li><i
                                                                                    class="jki jki-star-solid"
                                                                                    aria-hidden="true"
                                                                                    style="color: gold;"></i></li>
                                                                                @endfor

                                                                                {{-- Half star --}}
                                                                                @if ($halfStar)
                                                                                <li><i class="jki jki-star-half"
                                                                                        aria-hidden="true"
                                                                                        style="color: gold;"></i></li>
                                                                                @endif

                                                                                {{-- "Empty" stars using low opacity --}}
                                                                                @for ($i = 0; $i < $emptyStars; $i++)
                                                                                    <li><i class="jki jki-star-solid"
                                                                                        aria-hidden="true"
                                                                                        style="color: lightgray;"></i>
                                                                                    </li>
                                                                                    @endfor
                                                                        </ul>

                                                                    </div>
                                                                    <div class="comment-bio">
                                                                        <div class="bio-details">
                                                                            <div class="profile-image">
                                                                                <img decoding="async"
                                                                                    src="{{ asset($testimonial->profile_picture) }}"
                                                                                    alt="{{ $testimonial->name }}">
                                                                            </div>
                                                                            <span class="profile-info">
                                                                                <strong
                                                                                    class="profile-name">{{ $testimonial->name }}</strong>
                                                                                <p class="profile-des">
                                                                                    {{ $testimonial->designation }}
                                                                                </p>
                                                                            </span>
                                                                        </div>
                                                                        <div class="icon-content">
                                                                            <i class="jki jki-quote-light"
                                                                                aria-hidden="true"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @endforeach

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-b2560b4"
                                    data-id="b2560b4" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-d2a2c67 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                                            data-id="d2a2c67" data-element_type="widget"
                                            data-settings='{"_position":"absolute"}' data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h2 class="elementor-heading-title elementor-size-default">Testimonials
                                                </h2>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-f05da32 elementor-widget elementor-widget-heading"
                                            data-id="f05da32" data-element_type="widget"
                                            data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h2 class="elementor-heading-title elementor-size-default">Our Client
                                                    Said</h2>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-ca8ee3d elementor-widget elementor-widget-text-editor"
                                            data-id="ca8ee3d" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                Our clientele includes some of Pakistan's top
                                                brands who trust with how their end product
                                                looks in the market. Our customers include
                                                FMCGs, pharmaceutical companies,
                                                manufacturers, departmental stores,
                                                eateries and confectionaries.

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
        <section style="height: 120px;"></section>
        <div data-elementor-type="wp-page" data-elementor-id="659" class="elementor elementor-659">
            <section
                class="elementor-section elementor-top-section elementor-element elementor-element-cb77422 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                data-id="cb77422" data-element_type="section" data-settings='{"background_background":"classic"}'>
                <div class="elementor-background-overlay"></div>
                <div class="elementor-container elementor-column-gap-default">
                    <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-0923d62"
                        data-id="0923d62" data-element_type="column">
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <div class="elementor-element elementor-element-9eef64b animated-slow elementor-invisible elementor-widget elementor-widget-jkit_video_button"
                                data-id="9eef64b" data-element_type="widget"
                                data-settings='{"_animation":"fadeInUp","_animation_delay":10}'
                                data-widget_type="jkit_video_button.default">
                                <div class="elementor-widget-container">
                                    <div class="jeg-elementor-kit jkit-video-button jeg_module_659_15_67d2829b64c81"
                                        data-autoplay="0" data-loop="0" data-controls="0" data-type="youtube"
                                        data-mute="0" data-start="0" data-end="0"><a
                                            href="https://www.youtube.com/watch?v=MLpWrANjFbI"
                                            class="jkit-video-popup-btn glow-enable"><span
                                                class="icon-position-before"><i aria-hidden="true"
                                                    class="jki jki-play"></i></span></a></div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-7fab0fd elementor-widget elementor-widget-heading"
                                data-id="7fab0fd" data-element_type="widget" data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="elementor-heading-title elementor-size-default">Do You Need Packaging For
                                        Your Brand? Contact Us Now
                                    </h2>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-f647282 elementor-widget elementor-widget-text-editor"
                                data-id="f647282" data-element_type="widget" data-widget_type="text-editor.default">
                                <div class="elementor-widget-container">
                                    <p style="font-size: 16px;">
                                        Let us redefine your brand with the finest quality of packaging.
                                        Connect with us right away so that we can handle all your
                                        packaging needs with our expertise.
                                    </p>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-87d8ce1 elementor-widget elementor-widget-jkit_button"
                                data-id="87d8ce1" data-element_type="widget" data-widget_type="jkit_button.default">
                                <div class="elementor-widget-container">
                                    <div
                                        class="jeg-elementor-kit jkit-button  icon-position-before jeg_module_659_16_67d2829b661d1">
                                        <a href="{{ route('frontend.contact') }}" class="jkit-button-wrapper"><i
                                                aria-hidden="true" class="jki jki-right-arrow-light"></i>Contact Us</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <section
            class="elementor-section elementor-top-section elementor-element elementor-element-25c08b3 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
            data-id="25c08b3" data-element_type="section"
            data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
            <div class="elementor-background-overlay"></div>
            <div class="elementor-container elementor-column-gap-default">
                <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-95eefe9"
                    data-id="95eefe9" data-element_type="column">
                    <div class="elementor-widget-wrap elementor-element-populated">
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-8cf6f67 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="8cf6f67" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-25 elementor-inner-column elementor-element elementor-element-ea49ede"
                                    data-id="ea49ede" data-element_type="column"
                                    data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-a4b3998 elementor-widget elementor-widget-image"
                                            data-id="a4b3998" data-element_type="widget"
                                            data-widget_type="image.default">
                                            <div class="elementor-widget-container">
                                                <img decoding="async" width="1125" height="301"
                                                    src="{{asset('assets/frontend/home/images/footerlogo.png')}}"
                                                    class="attachment-full size-full wp-image-362" alt=""
                                                    sizes="(max-width: 1125px) 100vw, 1125px">
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-f425357 elementor-widget elementor-widget-text-editor"
                                            data-id="f425357" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <p style="font-size: 16px; padding-left:8px">Teamwork Packages is one of
                                                    the most innovative, ISO 9001:2008 -
                                                    Quality Management System Certified and trusted printers in
                                                    Pakistan.</p>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-272914e elementor-shape-circle e-grid-align-left e-grid-align-tablet-left elementor-grid-0 elementor-widget elementor-widget-social-icons"
                                            data-id="272914e" data-element_type="widget"
                                            data-widget_type="social-icons.default">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-social-icons-wrapper elementor-grid">
                                                    <span class="elementor-grid-item">
                                                        <a class="elementor-icon elementor-social-icon elementor-social-icon-facebook-f elementor-animation-shrink elementor-repeater-item-c0163ab"
                                                            target="_blank">
                                                            <span style="font-size: 16px;"
                                                                class="elementor-screen-only">Facebook-f</span>
                                                            <i class="fab fa-facebook-f"></i> </a>
                                                    </span>
                                                    <span class="elementor-grid-item">
                                                        <a class="elementor-icon elementor-social-icon elementor-social-icon-twitter elementor-animation-shrink elementor-repeater-item-310ab07"
                                                            target="_blank">
                                                            <span style="font-size: 16px;"
                                                                class="elementor-screen-only">Twitter</span>
                                                            <i class="fab fa-twitter"></i> </a>
                                                    </span>
                                                    <span class="elementor-grid-item">
                                                        <a class="elementor-icon elementor-social-icon elementor-social-icon-instagram elementor-animation-shrink elementor-repeater-item-63f86db"
                                                            target="_blank">
                                                            <span style="font-size: 16px;"
                                                                class="elementor-screen-only">Instagram</span>
                                                            <i class="fab fa-instagram"></i> </a>
                                                    </span>
                                                    <span class="elementor-grid-item">
                                                        <a class="elementor-icon elementor-social-icon elementor-social-icon-youtube elementor-animation-shrink elementor-repeater-item-d54d883"
                                                            target="_blank">
                                                            <span style="font-size: 16px;"
                                                                class="elementor-screen-only">Youtube</span>
                                                            <i class="fab fa-youtube"></i> </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-25 elementor-inner-column elementor-element elementor-element-275159e"
                                    data-id="275159e" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-8b92ab1 elementor-widget elementor-widget-heading"
                                            data-id="8b92ab1" data-element_type="widget"
                                            data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h5 class="elementor-heading-title elementor-size-default">Quick Links
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-248ae91 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                            data-id="248ae91" data-element_type="widget"
                                            data-widget_type="icon-list.default">
                                            <div class="elementor-widget-container">
                                                <ul class="elementor-icon-list-items">

                                                    <li class="elementor-icon-list-item">
                                                        <a href="{{ route('frontend.home') }}">
                                                            <span style="font-size: 16px;"
                                                                class="elementor-icon-list-text">Home</span>
                                                        </a>
                                                    </li>
                                                    <li class="elementor-icon-list-item">
                                                        <a href="{{ route('frontend.about') }}">
                                                            <span style="font-size: 16px;"
                                                                class="elementor-icon-list-text">About</span>
                                                        </a>
                                                    </li>
                                                    <li class="elementor-icon-list-item">
                                                        <a href="{{ route('frontend.career') }}">
                                                            <span style="font-size: 16px;"
                                                                class="elementor-icon-list-text">Careers</span>
                                                        </a>
                                                    </li>
                                                    <li class="elementor-icon-list-item">
                                                        <a href="{{ route('frontend.contact') }}">
                                                            <span style="font-size: 16px;"
                                                                class="elementor-icon-list-text">Contact</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-25 elementor-inner-column elementor-element elementor-element-7657c3b"
                                    data-id="7657c3b" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-6c40147 elementor-widget elementor-widget-heading"
                                            data-id="6c40147" data-element_type="widget"
                                            data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h5 class="elementor-heading-title elementor-size-default">Contact Info
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-171cee1 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                            data-id="171cee1" data-element_type="widget"
                                            data-widget_type="icon-list.default">
                                            <div class="elementor-widget-container">
                                                <ul class="elementor-icon-list-items">
                                                    <li class="elementor-icon-list-item">
                                                        <span class="elementor-icon-list-icon">
                                                            <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                                                        </span>
                                                        <span style="font-size: 16px;"
                                                            class="elementor-icon-list-text">{{ $locationAddress->location ?? 'Default Location Address' }}</span>
                                                    </li>
                                                    <li class="elementor-icon-list-item">
                                                        <span class="elementor-icon-list-icon">
                                                            <i aria-hidden="true" class="fas fa-phone-alt"></i>
                                                        </span>
                                                        <span style="font-size: 16px;"
                                                            class="elementor-icon-list-text">{{ $phoneNumber->phone_number ?? 'Default Phone Number' }}</span>
                                                    </li>
                                                    <li class="elementor-icon-list-item">
                                                        <span class="elementor-icon-list-icon">
                                                            <i aria-hidden="true" class="fas fa-envelope"></i>
                                                        </span>
                                                        <span style="font-size: 16px;"
                                                            class="elementor-icon-list-text">{{ $emailAddress->email ?? 'default@example.com' }}</span>
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-25 elementor-inner-column elementor-element elementor-element-591c4a4"
                                    data-id="591c4a4" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-fa9b616 elementor-widget elementor-widget-heading"
                                            data-id="fa9b616" data-element_type="widget"
                                            data-widget_type="heading.default">
                                            <div class="elementor-widget-container">
                                                <h5 class="elementor-heading-title elementor-size-default">Newsletter
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-1c388d7 elementor-widget elementor-widget-text-editor"
                                            data-id="1c388d7" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <span style="font-size: 16px;">Subscribe to our Newsletter </span>
                                            </div>
                                        </div>
                                        <div class="elementor-element elementor-element-471fcb4 elementor-widget-tablet__width-initial elementor-widget-mobile__width-initial elementor-widget elementor-widget-jkit_mailchimp"
                                            data-id="471fcb4" data-element_type="widget"
                                            data-widget_type="jkit_mailchimp.default">
                                            <div class="elementor-widget-container">
                                                <div
                                                    class="jeg-elementor-kit jkit-mailchimp style-inline jeg_module_6_29_67cad196537e7">
                                                    <form method="post" class="jkit-mailchimp-form" data-listed=""
                                                        data-success-message="Successfully listed this email"
                                                        data-error-message="Something went wrong">
                                                        <div class="jkit-mailchimp-message"></div>
                                                        <div class="jkit-form-wrapper email-form">
                                                            <div
                                                                class="jkit-mailchimp-email jkit-input-wrapper input-container">
                                                                <div class="jkit-form-group">
                                                                    <div
                                                                        class="jkit-input-element-container jkit-input-group">
                                                                        <label for="email"></label>
                                                                        <input id="email" type="email" name="email"
                                                                            class="jkit-email jkit-form-control "
                                                                            placeholder="Your Email Address" required=""
                                                                            autocomplete="e">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="jkit-submit-input-holder jkit-input-wrapper">
                                                                <button type="submit"
                                                                    class="jkit-mailchimp-submit position-before"
                                                                    name="jkit-mailchimp">
                                                                    <i aria-hidden="true"
                                                                        class="fas fa-paper-plane"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section
                            class="elementor-section elementor-inner-section elementor-element elementor-element-2896dee elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                            data-id="2896dee" data-element_type="section">
                            <div class="elementor-container elementor-column-gap-no">
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-4c33024"
                                    data-id="4c33024" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-b7d123a elementor-widget elementor-widget-text-editor"
                                            data-id="b7d123a" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <span style="font-size: 16px;">
                                                    Teamwork Packages
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-c2b19a7"
                                    data-id="c2b19a7" data-element_type="column">
                                    <div class="elementor-widget-wrap elementor-element-populated">
                                        <div class="elementor-element elementor-element-6812ee3 elementor-widget elementor-widget-text-editor"
                                            data-id="6812ee3" data-element_type="widget"
                                            data-widget_type="text-editor.default">
                                            <div class="elementor-widget-container">
                                                <p style="font-size: 16px;">Copyright © 2025. All rights reserved. </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <link rel="stylesheet" id="jeg-dynamic-style-css"
        href="{{asset('assets/frontend/home/css/css-jeg-dynamic-styles.css')}}" media="all">
    <link rel="stylesheet" id="elementor-post-500-css" href="{{asset('assets/frontend/home/css/css-post-500.css')}}"
        media="all">
    <link rel="stylesheet" id="tiny-slider-css" href="{{asset('assets/frontend/home/css/tiny-slider-tiny-slider.css')}}"
        media="all">
    <link rel="stylesheet" id="sweetalert2-css"
        href="{{asset('assets/frontend/home/css/sweetalert2-sweetalert2.min.css')}}" media="all">
    <link rel="stylesheet" id="e-animations-css"
        href="{{asset('assets/frontend/home/css/animations-animations.min.css')}}" media="all">
    <script src="{{asset('assets/frontend/home/js/js-hello-frontend.min.js')}}" id="hello-theme-frontend-js"></script>
    <script src="{{asset('assets/frontend/home/js/js-webpack.runtime.min.js')}}" id="elementor-webpack-runtime-js">
    </script>
    <script src="{{asset('assets/frontend/home/js/js-frontend-modules.min.js')}}" id="elementor-frontend-modules-js">
    </script>
    <script src="{{asset('assets/frontend/home/js/waypoints-waypoints.min.js')}}" id="elementor-waypoints-js"></script>
    <script src="{{asset('assets/frontend/home/js/ui-core.min.js')}}" id="jquery-ui-core-js"></script>
    <script src="{{asset('assets/frontend/home/js/elementor-frontend-js-before.js') }}"
        id="elementor-frontend-js-before"> </script>
    <script src="{{asset('assets/frontend/home/js/js-frontend.min.js')}}" id="elementor-frontend-js"></script>
    <script src="{{asset('assets/frontend/home/js/elements-sticky-element.js')}}" id="jkit-sticky-element-js"></script>
    <script src="{{asset('assets/frontend/home/js/elements-nav-menu.js')}}" id="jkit-element-navmenu-js"></script>
    <script src="{{asset('assets/frontend/home/js/elements-off-canvas.js')}}" id="jkit-element-offcanvas-js"></script>
    <script src="{{asset('assets/frontend/home/js/elements-pie-chart.js')}}" id="jkit-element-piechart-js"></script>
    <script src="{{asset('assets/frontend/home/js/chartjs-chart.min.js')}}" id="chartjs-js"></script>
    <script src="{{asset('assets/frontend/home/js/elements-client-logo.js')}}" id="jkit-element-clientlogo-js"></script>
    <script src="{{asset('assets/frontend/home/js/tiny-slider-tiny-slider.js')}}" id="tiny-slider-js"></script>
    <script src="{{asset('assets/frontend/home/js/elements-video-button.js')}}" id="jkit-element-videobutton-js">
    </script>
    <script src="{{asset('assets/frontend/home/js/sweetalert2-sweetalert2.min.js')}}" id="sweetalert2-js"></script>
    <script src="{{asset('assets/frontend/home/js/elements-gallery.js')}}" id="jkit-element-gallery-js"></script>
    <script src="{{asset('assets/frontend/home/js/js-imagesloaded.min.js')}}" id="imagesloaded-js"></script>
    <script src="{{asset('assets/frontend/home/js/isotope-isotope.min.js')}}" id="isotope-js"></script>
    <script src="{{asset('assets/frontend/home/js/elements-testimonials.js')}}" id="jkit-element-testimonials-js">
    </script>
    <script src="{{asset('assets/frontend/home/js/elements-post-pagination.js')}}" id="jkit-element-pagination-js">
    </script>
    <script src="{{asset('assets/frontend/home/js/elements-mailchimp.js')}}" id="jkit-element-mailchimp-js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const header = document.querySelector(".elementor-element-6e2e4b5");

            function handleScroll() {
                if (window.scrollY > 10) {
                    header.classList.add("scrolled");
                } else {
                    header.classList.remove("scrolled");
                }
            }

            window.addEventListener("scroll", handleScroll);
            handleScroll(); 
        });
    </script>

</body>

</html>