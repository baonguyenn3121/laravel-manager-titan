<!-- app-header -->
<header class="app-header">

  <!-- Start::main-header-container -->
  <div class="main-header-container container-fluid">

    <!-- Start::header-content-left -->
    <div class="header-content-left">

      <!-- Start::header-element -->
      <div class="header-element">
        <div class="horizontal-logo">
          <a href="{{route('admin_home')}}" class="header-logo">
            <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="107" height="150" alt="logo" class="desktop-logo">
            <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="107" height="150" alt="logo" class="toggle-logo">
            <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="107" height="150" alt="logo" class="desktop-dark">
            <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="107" height="150" alt="logo" class="toggle-dark">
            <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="107" height="150" alt="logo" class="desktop-white">
            <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="107" height="150" alt="logo" class="toggle-white">
          </a>
        </div>
      </div>
      <!-- End::header-element -->

      <!-- Start::header-element -->
      <div class="header-element">
        <!-- Start::header-link -->
        <a aria-label="Hide Sidebar"
          class="sidemenu-toggle header-link animated-arrow hor-toggle horizontal-navtoggle"
          data-bs-toggle="sidebar" href="javascript:void(0);"><span></span></a>
        <!-- End::header-link -->
      </div>
      <!-- End::header-element -->

    </div>
    <!-- End::header-content-left -->

    <!-- Start::header-content-right -->
    <div class="header-content-right">

      <!-- Start::header-element -->
      <div class="header-element header-search d-lg-none d-block">
        <!-- Start::header-link -->
        <a aria-label="anchor" href="javascript:void(0);" class="header-link" data-bs-toggle="modal"
          data-bs-target="#searchModal">
          <i class="fe fe-search header-link-icon"></i>
        </a>
        <!-- End::header-link -->
      </div>
      <!-- End::header-element -->

      <!-- Start::header-element -->
      <div class="header-element header-theme-mode">
        <!-- Start::header-link|layout-setting -->
        <a aria-label="anchor" href="javascript:void(0);" class="header-link layout-setting">
          <span class="light-layout">
            <!-- Start::header-link-icon -->
            <i class="fe fe-moon header-link-icon"></i>
            <!-- End::header-link-icon -->
          </span>
          <span class="dark-layout">
            <!-- Start::header-link-icon -->
            <i class="fe fe-sun header-link-icon"></i>
            <!-- End::header-link-icon -->
          </span>
        </a>
        <!-- End::header-link|layout-setting -->
      </div>
      <!-- End::header-element -->


      <!-- Start::header-element -->
      <div class="header-element main-profile-user">
        <!-- Start::header-link|dropdown-toggle -->
        <a href="#" class="header-link dropdown-toggle" id="mainHeaderProfile" data-bs-toggle="dropdown"
          data-bs-auto-close="outside" aria-expanded="false">
          <div class="d-flex align-items-center">
            <div class="me-xxl-2 me-0">
              <img src="{{asset('assets/images/faces/1.png')}}" alt="img" width="32" height="32" class="rounded-circle">
            </div>
            <div class="d-xxl-block d-none my-auto">
              <h6 class="fw-semibold mb-0 lh-1 fs-14">
                 @php
                 echo Auth::guard('admin')->user()->username;   
                @endphp
              </h6>
              <span class="op-7 fw-normal d-block fs-11 text-muted"></span>
            </div>
          </div>
        </a>
        <!-- End::header-link|dropdown-toggle -->
        <ul class="main-header-dropdown dropdown-menu pt-0 header-profile-dropdown dropdown-menu-end"
          aria-labelledby="mainHeaderProfile">
          <li class="drop-heading d-xxl-none d-block">
            <div class="text-center">
              <h5 class="text-dark mb-0 fs-14 fw-semibold">
                 @php
                echo Auth::guard('admin')->user()->username;   
               @endphp
              </h5>
              <small class="text-muted"></small>
            </div>
          </li>
          <li class="dropdown-item"><a class="d-flex w-100" href="{{route('signout')}}"><i
                class="fe fe-log-out fs-18 me-2 text-primary"></i>Đăng xuất</a></li>
        </ul>
      </div>
      <!-- End::header-element -->

      <!-- Start::header-element -->
      {{-- <div class="header-element">
        <!-- Start::header-link|switcher-icon -->
        <a aria-label="anchor" href="#" class="header-link switcher-icon" data-bs-toggle="offcanvas"
          data-bs-target="#switcher-canvas">
          <i class="bx bx-cog header-link-icon"></i>
        </a>
        <!-- End::header-link|switcher-icon -->
      </div> --}}
      <!-- End::header-element -->

    </div>
    <!-- End::header-content-right -->

  </div>
  <!-- End::main-header-container -->

</header>
<!-- /app-header -->