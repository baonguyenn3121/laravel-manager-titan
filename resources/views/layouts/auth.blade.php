<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light"
  data-menu-styles="light" data-toggled="close">

  <head>

    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    {{-- <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests"> --}}
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="Description" content="Công ty Cổ phần Titan Studio Việt Nam">
    <meta name="Author" content="Titan Studio">
    <meta name="keywords" content="Titan Studio">
    <title>@yield('title')</title>
  
    <!-- Favicon -->
    <link rel="icon" href="{{asset('assets/images/brand-logos/light-logo.png')}}" type="image/x-icon">

    <!-- Main Theme Js -->
  <script src="{{asset('assets/js/authentication-main.js')}}"></script>

    <!-- Bootstrap Css -->
    <link id="style" href="{{asset('assets/libs/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

    <!-- Icons Css -->
  <link href="{{asset('assets/css/icons.min.css')}}" rel="stylesheet">

    <!-- Style Css -->
    <link href="{{asset('assets/css/styles.min.css')}}" rel="stylesheet">

    <!-- Custom Css -->
    <link href="{{asset('assets/css/custom.css')}}" rel="stylesheet">

    @stack('css')
  
  </head>

  <body>
    
    @include('shared.switcher')
    @include('shared.loader')
    @yield('content')

    <!-- JQuery -->
    <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>

    <!-- JQuery Validate -->
    <script src="{{asset('assets/js/jquery.validate.js')}}"></script>

    <!-- Custom-Switcher JS -->
    <script src="{{asset('assets/js/custom-switcher.min.js')}}"></script>

    <!-- Custom JS -->
    <script src="{{asset('assets/js/custom-script.js')}}"></script>

    <!-- Bootstrap JS -->
    <script src="{{asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Show Password JS -->
    <script src="{{asset('assets/js/show-password.js')}}"></script>

    @stack('script')

  </body>

</html>