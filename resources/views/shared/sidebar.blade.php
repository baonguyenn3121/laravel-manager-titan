<!-- Start::app-sidebar -->
<aside class="app-sidebar sticky" id="sidebar">

  <!-- Start::main-sidebar-header -->
  <div class="main-sidebar-header">
    <a href="{{route('home')}}" class="header-logo">
      <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="100" height="45" alt="logo" class="desktop-logo">
      <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="100" height="45" alt="logo" class="toggle-logo">
      <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="100" height="45" alt="logo" class="desktop-dark">
      <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="100" height="45" alt="logo" class="toggle-dark">
      <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="100" height="45" alt="logo" class="desktop-white">
      <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="100" height="45" alt="logo" class="toggle-white">
    </a>
  </div>
  <!-- End::main-sidebar-header -->

  <!-- Start::main-sidebar -->
  <div class="main-sidebar" id="sidebar-scroll">

    <!-- Start::nav -->
    <nav class="main-menu-container nav nav-pills flex-column sub-open">
      <div class="slide-left" id="slide-left">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
          <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
        </svg>
      </div>
      <ul class="main-menu">
        <!-- Start::slide__category -->
        <li class="slide__category"><span class="category-name">Danh sách</span></li>
        <!-- End::slide__category -->

        <!-- Start::slide -->
        @can('check_account_info')
        <li class="slide">
          <a href="{{route('check')}}" class="side-menu__item">
            <i class="fe fe-user-check side-menu__icon"></i>
            <span class="side-menu__label">Check thông tin tài khoản</span>
          </a>
        </li>
         @endcan

        @can('update_account_info')
        <li class="slide">
          <a href="{{route('check_update')}}" class="side-menu__item">
            <i class="fe fe-user-plus side-menu__icon"></i>
            <span class="side-menu__label">Update thông tin tài khoản</span>
          </a>
        </li>
        @endcan

        @can('check_card_info')
        <li class="slide">
          <a href="{{route('check_serial_info')}}" class="side-menu__item">
            <i class="fe fe-credit-card side-menu__icon"></i>
            <span class="side-menu__label">Check thông tin thẻ</span>
          </a>
        </li>
        @endcan

        @can('check_coin_info')
        <li class="slide">
          <a href="{{route('check_account_coin_info')}}" class="side-menu__item">
            <i class="fe fe-check-square side-menu__icon"></i>
            <span class="side-menu__label">Check thông tin Coin tài khoản</span>
          </a>
        </li>
        @endcan

        @can('add_coin')
        <li class="slide">
          <a href="{{route('create_account_coin')}}" class="side-menu__item">
            <i class="fe fe-plus-square side-menu__icon"></i>
            <span class="side-menu__label">Add Coin tài khoản</span>
          </a>
        </li>
        @endcan

        @can('check_revenue')
        <li class="slide">
          <a href="{{route('check_revenue_info')}}" class="side-menu__item">
            <i class="fe fe-dollar-sign side-menu__icon"></i>
            <span class="side-menu__label">Check Doanh thu</span>
          </a>
        </li>
        @endcan

        @can('check_nganluong_log')
        <li class="slide">
          <a href="{{route('check_log_ngan_luong_info')}}" class="side-menu__item">
            <i class="fe fe-file side-menu__icon"></i>
            <span class="side-menu__label">Check Log Ngân Lượng</span>
          </a>
        </li>
        @endcan

        @can('check_card_recharge_history')
        <li class="slide">
          <a href="{{route('check_card_recharge_history_info')}}" class="side-menu__item">
            <i class="fe fe-credit-card side-menu__icon"></i>
            <span class="side-menu__label">Check Lịch sử nạp thẻ</span>
          </a>
        </li>
        @endcan

        @can('check_nganluong_recharge_history')
        <li class="slide">
          <a href="{{route('check_ngan_luong_recharge_history_info')}}" class="side-menu__item">
            <i class="fe fe-dollar-sign side-menu__icon"></i>
            <span class="side-menu__label">Check Lịch sử nạp Ngân Lượng</span>
          </a>
        </li>
        @endcan

        <li class="slide">
          <a href="{{route('logout')}}" class="side-menu__item">
            <i class="fe fe-log-out side-menu__icon"></i>
            <span class="side-menu__label">Đăng xuất</span>
          </a>
        </li>
        <!-- End::slide -->

      </ul>
      <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24"
          height="24" viewBox="0 0 24 24">
          <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
        </svg></div>
    </nav>
    <!-- End::nav -->

  </div>
  <!-- End::main-sidebar -->

</aside>
<!-- End::app-sidebar -->