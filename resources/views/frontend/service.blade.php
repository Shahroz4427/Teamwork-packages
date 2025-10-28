<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>{{ $seo->title ?? 'Our Services – Custom Printing & Packaging | Team Work Packages' }}</title>
    <meta name="robots" content="max-image-preview:large">
    @if($seo)
    <meta name="description" content="{{ $seo->description }}">
    <meta name="keywords" content="{{ $seo->keywords }}">
    @endif
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" id="jkit-elements-main-css" href="{{ asset('assets/frontend/service/css/elements-main.css') }}" media="all">
    <link rel="stylesheet" id="wp-block-library-css" href="{{ asset('assets/frontend/service/css/block-library-style.min.css') }}" media="all">
    <link rel="stylesheet" id="allow-webp-image-css" href="{{ asset('assets/frontend/service/css/css-allow-webp-image-public.css') }}" media="all">
    <link rel="stylesheet" id="template-kit-export-css" href="{{ asset('assets/frontend/service/css/css-template-kit-export-public.min.css') }}" media="all">
    <link rel="stylesheet" id="elementor-icons-css" href="{{ asset('assets/frontend/service/css/css-elementor-icons.min.css') }}" media="all">
    <link rel="stylesheet" id="elementor-frontend-css" href="{{ asset('assets/frontend/service/css/css-frontend-lite.min.css') }}" media="all">
    <link rel="stylesheet" id="swiper-css" href="{{ asset('assets/frontend/service/css/css-swiper.min.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-3-css" href="{{ asset('assets/frontend/service/css/css-post-3.css') }}" media="all">
    <link rel="stylesheet" id="elementor-global-css" href="{{ asset('assets/frontend/service/css/css-global.css') }}" media="all">
    <link rel="stylesheet" id="font-awesome-5-all-css" href="{{ asset('assets/frontend/service/css/css-all.min.css') }}" media="all">
    <link rel="stylesheet" id="font-awesome-4-shim-css" href="{{ asset('assets/frontend/service/css/css-v4-shims.min.css') }}" media="all">
    <link rel="stylesheet" id="text-editor-style-css" href="{{ asset('assets/frontend/service/css/css-text-editor.css') }}" media="all">
    <link rel="stylesheet" id="hello-elementor-css" href="{{ asset('assets/frontend/service/css/hello-elementor-style.min.css') }}" media="all">
    <link rel="stylesheet" id="hello-elementor-theme-style-css" href="{{ asset('assets/frontend/service/css/hello-elementor-theme.min.css') }}" media="all">
    <link rel="stylesheet" id="elementor-icons-jkiticon-css" href="{{ asset('assets/frontend/service/css/jkiticon-jkiticon.css') }}" media="all">
    <link rel="stylesheet" id="elementor-icons-shared-0-css" href="{{ asset('assets/frontend/service/css/css-fontawesome.min.css') }}" media="all">
    <link rel="stylesheet" id="elementor-icons-fa-solid-css" href="{{ asset('assets/frontend/service/css/css-solid.min.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-659-css" href="{{ asset('assets/frontend/service/css/css-post-659.css') }}" media="all">
    <link rel="stylesheet" id="google-fonts-1-css" href="{{ asset('assets/frontend/service/css/css-font.css')}}" media="all">
    <script src="{{ asset('assets/frontend/service/js/jquery-jquery.min.js') }}" id="jquery-core-js"></script>
    <script src="{{ asset('assets/frontend/service/js/jquery-jquery-migrate.min.js') }}" id="jquery-migrate-js"></script>
    <script src="{{ asset('assets/frontend/service/js/js-allow-webp-image-public.js') }}" id="allow-webp-image-js"></script>
    <script src="{{ asset('assets/frontend/service/js/js-template-kit-export-public.min.js') }}" id="template-kit-export-js"></script>
    <script src="{{ asset('assets/frontend/service/js/js-v4-shims.min.js') }}" id="font-awesome-4-shim-js"></script>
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
    class="page-template page-template-elementor_header_footer page page-id-659 jkit-color-scheme elementor-default elementor-template-full-width elementor-kit-3 elementor-page elementor-page-659">
    <div id="page" class="jkit-template  site">
        <x-header />
        <div data-elementor-type="wp-page" data-elementor-id="659" class="elementor elementor-659">
            <section
                style="background-image: url('{{ asset("admin_panel/services/service/" . $service->banner) }}');"
                class="elementor-section elementor-top-section elementor-element elementor-element-154f963 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                data-id="154f963" data-element_type="section" data-settings='{"background_background":"classic"}'>
                <div class="elementor-background-overlay"></div>
                <div class="elementor-container elementor-column-gap-no">
                    <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-ef768a0"
                        data-id="ef768a0" data-element_type="column"
                        data-settings='{"background_background":"classic"}'>
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <section
                                class="elementor-section elementor-inner-section elementor-element elementor-element-21c099b elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                                data-id="21c099b" data-element_type="section">
                                <div class="elementor-container elementor-column-gap-default">
                                    <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-7226a37"
                                        data-id="7226a37" data-element_type="column"
                                        data-settings='{"background_background":"classic"}'>
                                        <div class="elementor-widget-wrap elementor-element-populated">
                                            <div class="elementor-element elementor-element-4168602 elementor-widget elementor-widget-heading"
                                                data-id="4168602" data-element_type="widget"
                                                data-widget_type="heading.default">
                                                <div class="elementor-widget-container">
                                                    <h2 class="elementor-heading-title elementor-size-default">{{ $service->name }}
                                                    </h2>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-6d82c8b elementor-widget__width-auto elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                                data-id="6d82c8b" data-element_type="widget"
                                                data-widget_type="icon-list.default">
                                                <div class="elementor-widget-container">
                                                    <ul class="elementor-icon-list-items">
                                                        <li class="elementor-icon-list-item">
                                                            <span class="elementor-icon-list-text">Service</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-a261bb1 elementor-widget__width-auto elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                                                data-id="a261bb1" data-element_type="widget"
                                                data-widget_type="icon-list.default">
                                                <div class="elementor-widget-container">
                                                    <ul class="elementor-icon-list-items">
                                                        <li class="elementor-icon-list-item">
                                                            <span class="elementor-icon-list-icon">
                                                                <i aria-hidden="true"
                                                                    class="jki jki-right-arrow-light"></i> </span>
                                                            <span class="elementor-icon-list-text">{{ $service->name  }}</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                    <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-afec6ac elementor-hidden-mobile"
                        data-id="afec6ac" data-element_type="column"
                        data-settings='{"background_background":"classic"}'>
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <div class="elementor-element elementor-element-93996d3 elementor-hidden-mobile elementor-widget elementor-widget-spacer"
                                data-id="93996d3" data-element_type="widget" data-widget_type="spacer.default">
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
                        </div>
                    </div>
                </div>
            </section>
            <section
                class="elementor-section elementor-top-section elementor-element elementor-element-8104512 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                data-id="8104512" data-element_type="section">
                <div class="elementor-container elementor-column-gap-default">
                    <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-0be1d49"
                        data-id="0be1d49" data-element_type="column">
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <section
                                class="elementor-section elementor-inner-section elementor-element elementor-element-f7850af elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                                data-id="f7850af" data-element_type="section">
                                <div class="elementor-container elementor-column-gap-default">
                                    <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-62dfb93"
                                        data-id="62dfb93" data-element_type="column">
                                        <div class="elementor-widget-wrap elementor-element-populated">
                                            <div class="elementor-element elementor-element-408581a elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                                                data-id="408581a" data-element_type="widget"
                                                data-settings='{"_position":"absolute"}'
                                                data-widget_type="heading.default">
                                                <div class="elementor-widget-container">
                                                    <h2 class="elementor-heading-title elementor-size-default">Our
                                                        Services</h2>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-5621d2e elementor-widget elementor-widget-heading"
                                                data-id="5621d2e" data-element_type="widget"
                                                data-widget_type="heading.default">
                                                <div class="elementor-widget-container">
                                                    <h2 class="elementor-heading-title elementor-size-default">{{ $service->main_heading }}</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-6a97e0f"
                                        data-id="6a97e0f" data-element_type="column">
                                        <div class="elementor-widget-wrap elementor-element-populated">
                                            <div class="elementor-element elementor-element-e00b47b elementor-widget elementor-widget-text-editor"
                                                data-id="e00b47b" data-element_type="widget"
                                                data-widget_type="text-editor.default">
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
                                                    {!! $service->main_content !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <section
                                class="elementor-section elementor-inner-section elementor-element elementor-element-8d18140 elementor-section-full_width elementor-reverse-mobile animated-slow elementor-section-height-default elementor-section-height-default elementor-invisible"
                                data-id="8d18140" data-element_type="section" data-settings='{"animation":"fadeInUp"}'>
                                <div class="elementor-container elementor-column-gap-default">
                                    <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-db493d6 jkit-sticky-element--enabled jkit-sticky-element-on--down jkit-sticky-position--sticky"
                                        data-id="db493d6" data-element_type="column"
                                        data-settings='{"jkit_sticky_device":["desktop","tablet","mobile"],"jkit_sticky_top_position":{"unit":"px","size":0,"sizes":[]}}'>
                                        <div class="elementor-widget-wrap elementor-element-populated">
                                            @php
                                            $half = ceil($service->subservices->count() / 2);
                                            @endphp
                                            @foreach ($service->subservices->take($half) as $sub)
                                            <div class="elementor-element elementor-element-278294e elementor-widget elementor-widget-jkit_gallery"
                                                data-id="278294e" data-element_type="widget"
                                                data-widget_type="jkit_gallery.default">
                                                <div class="elementor-widget-container">
                                                    <div class="jeg-elementor-kit jkit-gallery layout-overlay jeg_module_659_2_67d2829b430b6"
                                                        data-grid="grid" data-id="jeg_module_659_2_67d2829b430b6"
                                                        data-per-page="1" data-load-more="0" data-current-loaded="1"
                                                        data-count-items="1" data-animation-duration="500"
                                                        data-no-more="No More Item">
                                                        <div class="gallery-items">
                                                            <div class="gallery-item-wrap ">
                                                                <div class="grid-item">
                                                                    <div class="thumbnail-wrap"><img decoding="async"
                                                                            src="{{ asset('admin_panel/services/sub-service/'.$sub->image) }}"
                                                                            alt="{{ $sub->name }}"></div><a
                                                                        class="gallery-link"
                                                                        data-elementor-open-lightbox="no">
                                                                        <div
                                                                            class="caption-wrap style-overlay overlay-slide">
                                                                            <div class="item-hover-bg"></div>
                                                                            <div class="item-caption-over">
                                                                                <h5 class="item-title">{{ $sub->name }}
                                                                                </h5>
                                                                                <div class="item-content">{!! $sub->text_on_hover !!}</div>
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
                                    <div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-29b160b"
                                        data-id="29b160b" data-element_type="column">
                                        <div class="elementor-widget-wrap elementor-element-populated">
                                            @foreach ($service->subservices->slice($half) as $sub)
                                            <div class="elementor-element elementor-element-a46dbdb elementor-widget elementor-widget-jkit_gallery"
                                                data-id="a46dbdb" data-element_type="widget"
                                                data-widget_type="jkit_gallery.default">
                                                <div class="elementor-widget-container">
                                                    <div class="jeg-elementor-kit jkit-gallery layout-overlay jeg_module_659_5_67d2829b499f2"
                                                        data-grid="grid" data-id="jeg_module_659_5_67d2829b499f2"
                                                        data-per-page="1" data-load-more="0" data-current-loaded="1"
                                                        data-count-items="1" data-animation-duration="500"
                                                        data-no-more="No More Item">
                                                        <div class="gallery-items">
                                                            <div class="gallery-item-wrap ">
                                                                <div class="grid-item">
                                                                    <div class="thumbnail-wrap"><img decoding="async"
                                                                            src="{{ asset('admin_panel/services/sub-service/'.$sub->image) }}"
                                                                            alt="{{ $sub->name }}"></div><a
                                                                        class="gallery-link"
                                                                        data-elementor-open-lightbox="no">
                                                                        <div
                                                                            class="caption-wrap style-overlay overlay-slide">
                                                                            <div class="item-hover-bg"></div>
                                                                            <div class="item-caption-over">
                                                                                <h5 class="item-title">{{ $sub->name }}
                                                                                </h5>
                                                                                <div class="item-content">{!! $sub->text_on_hover !!}</div>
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
                        </div>
                    </div>
                </div>
            </section>
            <section
                class="elementor-section elementor-top-section elementor-element elementor-element-411a626 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                data-id="411a626" data-element_type="section" data-settings='{"background_background":"classic"}'>
                <div class="elementor-container elementor-column-gap-default">
                    <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-db330a0 animated-slow elementor-invisible"
                        data-id="db330a0" data-element_type="column"
                        data-settings='{"animation":"fadeInUp","animation_delay":20}'>
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <div class="elementor-element elementor-element-44f64fb elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                                data-id="44f64fb" data-element_type="widget" data-settings='{"_position":"absolute"}'
                                data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h3 class="elementor-heading-title elementor-size-default">01 Step</h3>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-9e1d7e0 elementor-widget elementor-widget-jkit_heading"
                                data-id="9e1d7e0" data-element_type="widget" data-widget_type="jkit_heading.default">
                                <div class="elementor-widget-container">
                                    <div
                                        class="jeg-elementor-kit jkit-heading  align-left align-tablet- align-mobile- jeg_module_659_9_67d2829b56777">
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
                    <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-97e4969 animated-slow elementor-invisible"
                        data-id="97e4969" data-element_type="column"
                        data-settings='{"animation":"fadeInUp","animation_delay":60}'>
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <div class="elementor-element elementor-element-4b55d08 elementor-widget elementor-widget-jkit_heading"
                                data-id="4b55d08" data-element_type="widget" data-widget_type="jkit_heading.default">
                                <div class="elementor-widget-container">
                                    <div
                                        class="jeg-elementor-kit jkit-heading  align-left align-tablet- align-mobile- jeg_module_659_10_67d2829b578ff">
                                        <div class="heading-section-title  display-inline-block">
                                            <h3 class="heading-title">Packaging In Process</h3>
                                        </div>
                                        <div class="heading-section-description">Lorem ipsum dolor sit amet, consectetu
                                            adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                                            aliqua minim veniam</div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-9d4739c elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                                data-id="9d4739c" data-element_type="widget" data-settings='{"_position":"absolute"}'
                                data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h3 class="elementor-heading-title elementor-size-default">02 Step</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-53b9421 animated-slow elementor-invisible"
                        data-id="53b9421" data-element_type="column"
                        data-settings='{"animation":"fadeInUp","animation_delay":100}'>
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <div class="elementor-element elementor-element-4713531 elementor-widget elementor-widget-jkit_heading"
                                data-id="4713531" data-element_type="widget" data-widget_type="jkit_heading.default">
                                <div class="elementor-widget-container">
                                    <div
                                        class="jeg-elementor-kit jkit-heading  align-left align-tablet- align-mobile- jeg_module_659_11_67d2829b59071">
                                        <div class="heading-section-title  display-inline-block">
                                            <h3 class="heading-title">Packaging Ready To Use</h3>
                                        </div>
                                        <div class="heading-section-description">Lorem ipsum dolor sit amet, consectetu
                                            adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna
                                            aliqua minim veniam</div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-a3a63f6 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                                data-id="a3a63f6" data-element_type="widget" data-settings='{"_position":"absolute"}'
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
                        <button type="submit" class="custom-button-broucher">Download Brochure</button>
                    </form>
                </div>
            </section>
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
                                    For over 3 decades, Teamwork Packages has delivered top-notch, cost-effective packaging solutions that make your products stand out. Let us add value to your brand through our intelligent, creative, and qualitative services </div>
                            </div>
                            <div class="elementor-element elementor-element-87d8ce1 elementor-widget elementor-widget-jkit_button"
                                data-id="87d8ce1" data-element_type="widget" data-widget_type="jkit_button.default">
                                <div class="elementor-widget-container">
                                    <div
                                        class="jeg-elementor-kit jkit-button  icon-position-before jeg_module_659_16_67d2829b661d1">
                                        <a href="{{ route('frontend.contact') }}" class="jkit-button-wrapper"><i aria-hidden="true"
                                                class="jki jki-right-arrow-light"></i>Contact Us</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section
                class="elementor-section elementor-top-section elementor-element elementor-element-9afd324 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                data-id="9afd324" data-element_type="section">
                <div class="elementor-background-overlay"></div>
                <div class="elementor-container elementor-column-gap-default">
                    <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-d4a1dfe"
                        data-id="d4a1dfe" data-element_type="column">
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <div class="elementor-element elementor-element-b3294b7 elementor-widget__width-auto elementor-absolute elementor-widget elementor-widget-heading"
                                data-id="b3294b7" data-element_type="widget" data-settings='{"_position":"absolute"}'
                                data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="elementor-heading-title elementor-size-default">FAQ</h2>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-c6fa091 elementor-widget elementor-widget-heading"
                                data-id="c6fa091" data-element_type="widget" data-widget_type="heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="elementor-heading-title elementor-size-default">General Question</h2>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-cdeeddb elementor-widget elementor-widget-text-editor"
                                data-id="cdeeddb" data-element_type="widget" data-widget_type="text-editor.default">
                                <div class="elementor-widget-container">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut labore et dolore magna aliqua. </div>
                            </div>
                            <div class="elementor-element elementor-element-4134ce9 elementor-widget elementor-widget-jkit_accordion"
                                data-id="4134ce9" data-element_type="widget" data-widget_type="jkit_accordion.default">
                                <div class="elementor-widget-container">
                                    <div
                                        class="jeg-elementor-kit jkit-accordion style-shadow jeg_module_659_17_67d2829b6a47d">
                                        @foreach ($faqs as $faq)
                                        <div class="card-wrapper ">
                                            <div class="card-header">
                                                <a href="#expand-8fab880" class="card-header-button"
                                                    aria-expanded="false" data-target="#expand-8fab880"
                                                    aria-controls="expand-8fab880">
                                                    <span class="title">{{$faq->question}}</span>
                                                    <div class="right-icon-group">
                                                        <div class="normal-icon"><i aria-hidden="true"
                                                                class="fas fa-chevron-down"></i></div>
                                                        <div class="active-icon"><i aria-hidden="true"
                                                                class="fas fa-chevron-up"></i></div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="card-expand" id="expand-8fab880" style="display:none">
                                                <div class="card-body">{{ $faq->answer }}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-ea3104c"
                        data-id="ea3104c" data-element_type="column">
                        <div class="elementor-widget-wrap elementor-element-populated">
                            <section
                                class="elementor-section elementor-inner-section elementor-element elementor-element-21e0091 elementor-section-boxed elementor-section-height-default elementor-section-height-default"
                                data-id="21e0091" data-element_type="section">
                                <div class="elementor-container elementor-column-gap-default">
                                    <div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-eb15a04"
                                        data-id="eb15a04" data-element_type="column"
                                        data-settings='{"background_background":"classic"}'>
                                        <div style="background-image: url('{{ asset("assets/frontend/service/images/faq.jpg" ) }}')"
                                            class="elementor-widget-wrap elementor-element-populated">
                                            <div class="elementor-background-overlay"></div>
                                            <div class="elementor-element elementor-element-0e45638 elementor-widget elementor-widget-spacer"
                                                data-id="0e45638" data-element_type="widget"
                                                data-widget_type="spacer.default">
                                                <div class="elementor-widget-container">
                                                    <div class="elementor-spacer">
                                                        <div class="elementor-spacer-inner"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="elementor-element elementor-element-fa5ea23 jkit-equal-height-disable elementor-widget elementor-widget-jkit_icon_box"
                                                data-id="fa5ea23" data-element_type="widget"
                                                data-widget_type="jkit_icon_box.default">
                                                <div class="elementor-widget-container">
                                                    <div
                                                        class="jeg-elementor-kit jkit-icon-box icon-position- elementor-animation- jeg_module_659_18_67d2829b6dee7">
                                                        <div class="jkit-icon-box-wrapper hover-from-left">
                                                            <div class="icon-box icon-box-body">
                                                                <h4 class="title">Innovations In Packaging</h4>
                                                                <p class="icon-box-description">Lorem ipsum dolor sit
                                                                    amet, consectetur adipiscing elit.</p>
                                                                <div class="icon-box-button ">
                                                                    <div class="btn-wrapper icon-position-after">
                                                                        <a href="{{ route('frontend.contact') }}"
                                                                            class="icon-box-link">Learn More<i
                                                                                aria-hidden="true"
                                                                                class="jki jki-right-arrow-light"></i></a>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="hover-watermark">
                                                                <i aria-hidden="true"
                                                                    class="jki jki-idea_generate-light"></i>
                                                            </div>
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
                </div>
            </section>
        </div>
        <x-footer />
    </div>
    <link rel="stylesheet" id="jeg-dynamic-style-css" href="{{ asset('assets/frontend/service/css/css-jeg-dynamic-styles.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-821-css" href="{{ asset('assets/frontend/service/css/css-post-821.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-500-css" href="{{ asset('assets/frontend/service/css/css-post-500.css') }}" media="all">
    <link rel="stylesheet" id="elementor-icons-fa-brands-css" href="{{ asset('assets/frontend/service/css/css-brands.min.css') }}" media="all">
    <link rel="stylesheet" id="sweetalert2-css" href="{{ asset('assets/frontend/service/css/sweetalert2-sweetalert2.min.css') }}" media="all">
    <link rel="stylesheet" id="elementor-post-824-css" href="{{ asset('assets/frontend/service/css/css-post-824.css') }}" media="all">
    <link rel="stylesheet" id="e-animations-css" href="{{ asset('assets/frontend/service/css/animations-animations.min.css') }}" media="all">
    <script src="{{ asset('assets/frontend/service/js/js-hello-frontend.min.js') }}" id="hello-theme-frontend-js"> </script>
    <script src="{{ asset('assets/frontend/service/js/js-webpack.runtime.min.js') }}" id="elementor-webpack-runtime-js"> </script>
    <script src="{{ asset('assets/frontend/service/js/js-frontend-modules.min.js') }}" id="elementor-frontend-modules-js"></script>
    <script src="{{ asset('assets/frontend/service/js/waypoints-waypoints.min.js') }}" id="elementor-waypoints-js"></script>
    <script src="{{ asset('assets/frontend/service/js/ui-core.min.js') }}" id="jquery-ui-core-js"></script>
    <script src="{{ asset('assets/frontend/service/js/elementor-frontend-js-before.js') }}" id="elementor-frontend-js-before"></script>
    <script src="{{ asset('assets/frontend/service/js/js-frontend.min.js') }}" id="elementor-frontend-js"></script>
    <script src="{{ asset('assets/frontend/service/js/elements-sticky-element.js') }}" id="jkit-sticky-element-js"> </script>
    <script src="{{ asset('assets/frontend/service/js/elements-nav-menu.js') }}" id="jkit-element-navmenu-js"></script>
    <script src="{{ asset('assets/frontend/service/js/elements-off-canvas.js') }}" id="jkit-element-offcanvas-js"></script>
    <script src="{{ asset('assets/frontend/service/js/elements-gallery.js') }}" id="jkit-element-gallery-js"></script>
    <script src="{{ asset('assets/frontend/service/js/js-imagesloaded.min.js') }}" id="imagesloaded-js"></script>
    <script src="{{ asset('assets/frontend/service/js/isotope-isotope.min.js') }}" id="isotope-js"></script>
    <script src="{{ asset('assets/frontend/service/js/elements-video-button.js') }}" id="jkit-element-videobutton-js"></script>
    <script src="{{ asset('assets/frontend/service/js/sweetalert2-sweetalert2.min.js') }}" id="sweetalert2-js"></script>
    <script src="{{ asset('assets/frontend/service/js/elements-accordion.js') }}" id="jkit-element-accordion-js"></script>
    <script src="{{ asset('assets/frontend/service/js/elements-mailchimp.js') }}" id="jkit-element-mailchimp-js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const headers = document.querySelectorAll(
                ".elementor-element-6e2e4b5, .elementor-element-972c07c"
            );

            function updateHeaderOnScroll() {
                headers.forEach(header => {
                    if (window.scrollY > 10) {
                        header.classList.add("scrolled");
                    } else {
                        header.classList.remove("scrolled");
                    }
                });
            }

            // Run once on load
            updateHeaderOnScroll();

            // Run on scroll
            window.addEventListener("scroll", updateHeaderOnScroll);
        });
    </script>


</body>

</html>