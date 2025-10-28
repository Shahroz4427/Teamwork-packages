<!doctype html>
<html lang="en">

<!-- Mirrored from vetra.laborasyon.com/demos/default/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 11 Mar 2022 04:47:34 GMT -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> @yield('title') </title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('favicon.ico')}}">

    <meta name="description" content="Discover the full spectrum of luxury car services at Exotic Cars Dubai, offering specialized services. maintain and enhance your vehicle's excellence.">

    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&amp;display=swap"
        rel="stylesheet">

    <!-- Bootstrap icons -->
    <link rel="stylesheet" href="{{ asset('admin_panel/dist/icons/bootstrap-icons-1.4.0/bootstrap-icons.min.css') }}"
        type="text/css">

    <link rel="stylesheet" href="{{ asset('admin_panel/dist/icons/font-awesome/css/font-awesome.min.css') }}"
        type="text/css">
        
    <!-- Bootstrap Docs -->
    <link rel="stylesheet" href="{{ asset('admin_panel/dist/css/bootstrap-docs.css') }}" type="text/css">


    <!-- Main style file -->
    <link rel="stylesheet" href="{{ asset('admin_panel/dist/css/app.min.css') }}" type="text/css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('admin_panel/libs/clockpicker/bootstrap-clockpicker.min.css') }}" type="text/css">
    

    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    @yield('css')
</head>

<body>

    <!-- preloader -->
    <!-- <div class="preloader">
        <img src="{{ asset('logo.png') }}" alt="logo">
        <div class="preloader-icon"></div>
    </div> -->
    <!-- ./ preloader -->

    <!-- menu -->

    @include('partials.sidebar')

    <!-- ./  menu -->

    <!-- layout-wrapper -->
    <div class="layout-wrapper">
        <!-- header -->
         @include('partials.header')
        <!-- ./ header -->

        <!-- content -->
        <div class="content">
            @yield('content')
        </div>
        <!-- ./ content -->

        <!-- content-footer -->
        @include('partials.footer')
        <!-- ./ content-footer -->

    </div>
    <!-- ./ layout-wrapper -->

    <!-- Bundle scripts -->
    <script src="{{ asset('admin_panel/libs/bundle.js') }}"></script>

    <!-- ClockPicker -->
    <script src="{{ asset('admin_panel/libs/clockpicker/bootstrap-clockpicker.min.js') }}"></script>

    @stack('js')

    <!-- Main Javascript file -->
    <script src="{{ asset('admin_panel/dist/js/app.min.js') }}"></script>
</body>

<!-- Mirrored from vetra.laborasyon.com/demos/default/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 11 Mar 2022 04:48:06 GMT -->

</html>