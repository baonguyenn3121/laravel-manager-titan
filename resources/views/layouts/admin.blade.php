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

  <!-- Choices JS -->
  <script src="{{asset('assets/libs/choices.js/public/assets/scripts/choices.min.js')}}"></script>

  <!-- Main Theme Js -->
  <script src="{{asset('assets/js/main.js')}}"></script>

  <!-- Bootstrap Css -->
  <link id="style" href="{{asset('assets/libs/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

  <!-- Icons Css -->
  <link href="{{asset('assets/css/icons.min.css')}}" rel="stylesheet">

  <!-- Style Css -->
  <link href="{{asset('assets/css/styles.min.css')}}" rel="stylesheet">

  <!-- Custom Css -->
  <link href="{{asset('assets/css/custom.css')}}" rel="stylesheet">

  <!-- Node Waves Css -->
  <link href="{{asset('assets/libs/node-waves/waves.min.css')}}" rel="stylesheet">

  <!-- Simplebar Css -->
  <link href="{{asset('assets/libs/simplebar/simplebar.min.css')}}" rel="stylesheet">

  <!-- Color Picker Css -->
  <link rel="stylesheet" href="{{asset('assets/libs/flatpickr/flatpickr.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/libs/@simonwep/pickr/themes/nano.min.css')}}">

  <!-- FlatPickr CSS -->
  <link rel="stylesheet" href="{{asset('assets/libs/flatpickr/flatpickr.min.css')}}">

  <!-- Choices Css -->
  <link rel="stylesheet" href="{{asset('assets/libs/choices.js/public/assets/styles/choices.min.css')}}">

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

  <!-- Custom JS -->
  <script src="{{asset('assets/js/custom-script.js')}}"></script>

  <!-- Popper JS -->
  <script src="{{asset('assets/libs/@popperjs/core/umd/popper.min.js')}}"></script>

  <!-- Bootstrap JS -->
  <script src="{{asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

  <!-- Defaultmenu JS -->
  <script src="{{asset('assets/js/defaultmenu.min.js')}}"></script>

  <!-- Node Waves JS-->
  <script src="{{asset('assets/libs/node-waves/waves.min.js')}}"></script>

  <!-- Sticky JS -->
  <script src="{{asset('assets/js/sticky.js')}}"></script>

  <!-- Simplebar JS -->
  <script src="{{asset('assets/libs/simplebar/simplebar.min.js')}}"></script>
  <script src="{{asset('assets/js/simplebar.js')}}"></script>

  <!-- Color Picker JS -->
  <script src="{{asset('assets/libs/@simonwep/pickr/pickr.es5.min.js')}}"></script>

  <!-- Custom-Switcher JS -->
  <script src="{{asset('assets/js/custom-switcher.min.js')}}"></script>

  <!-- Custom JS -->
  <script src="{{asset('assets/js/custom.js')}}"></script>

  <!-- Date & Time Picker JS -->
  <script src="{{asset('assets/libs/flatpickr/flatpickr.min.js')}}"></script>
  <script src="{{asset('assets/js/date&time_pickers.js')}}"></script>

  @stack('script')

</body>

</html>