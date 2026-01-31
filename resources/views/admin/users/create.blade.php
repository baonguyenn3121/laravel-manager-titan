@extends('layouts.admin')
@section('title')
Quản lý tài khoản - Titan Studio
@endsection

@section('content')

  <!-- Page -->
  <div class="page">
    @include('shared.admin_navigation')
    @include('shared.admin_sidebar')

    <!-- Start::app-content -->
    <div class="main-content app-content">
      <div class="container-fluid">
         <!-- PAGE-HEADER -->
         <div class="page-header">
          <h1 class="page-title my-auto">Tạo User</h1>
        </div>
        <!-- PAGE-HEADER END -->

        <!-- Start::row-1 -->
        @include('shared.alert')
        <div class="row">
          <div class="col-xl-12">
            <div class="card custom-card">
              <div class="card-body add-products p-0">
                <div class="p-4">
                  <div class="row gx-5">
                    <div class="col-xl-12 col-lg-12">
                      <div class="card custom-card shadow-none mb-0 border-0">
                        <div class="card-body p-0">
                          <form id="signup-form" action="{{route('admin_users_create')}}" method="post">
                            @csrf
                            <div class="row gy-3">
                              <div class="col-xl-12">
                                <label for="username" class="form-label text-default">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" id="username" value="{{old('username')}}" placeholder="Nhập username" tabindex="1" autofocus>
                              </div>

                              <div class="col-xl-12">
                                <label for="password" class="form-label text-default">Mật khẩu</label>
                                <input type="password" name="password" class="form-control form-control-lg" id="password" value="{{old('password')}}" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" tabindex="2">
                              </div>

                              <div class="col-xl-12">
                                <img src="{{captcha_src('inverse')}}" id="captchaImage">
                                <button type="button" class="btn btn-primary" id="refreshCaptcha" data-captcha-src="{{captcha_src('inverse')}}">
                                  <i class="bi bi-arrow-repeat"></i>
                                </button>
                              </div>
            
                              <div class="col-xl-12 mb-2">
                                <label for="signup-captcha" class="form-label text-default">Mã xác thực</label>
                                <input type="text" name="captcha" class="form-control form-control-lg" id="signup-captcha"
                                  placeholder="&#xb7;&#xb7;&#xb7;&#xb7;" tabindex="3">
                              </div>

                              <div class="col-xl-12">
                                <button type="submit" class="btn btn-primary btn-wave waves-effect waves-light">Cập nhật</button>
                                <a href="{{route('admin_users_show')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
                              </div>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--End::row-1 -->

      </div>
    </div>
    <!-- End::app-content -->
    
    <!-- Footer -->
    @include('shared.footer')
  </div>

  <!-- Scroll To Top -->
  <div class="scrollToTop">
    <span class="arrow"><i class="ri-arrow-up-s-fill fs-20"></i></span>
  </div>
  <div id="responsive-overlay"></div>
  <!-- Scroll To Top -->

  @push('script')
  @endpush
@endsection