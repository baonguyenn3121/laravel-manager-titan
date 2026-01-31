@extends('layouts.auth')
@section('title')
Quản lý Payment
@endsection

@section('content')

  <!-- Page -->
  <div class="autentication-bg">
    <div class="container-lg">
      <div class="row justify-content-center authentication authentication-basic align-items-center h-100">
        <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
          <div class="my-4 d-flex justify-content-center">
            <a href="#">
              <img src="{{asset('assets/images/brand-logos/light-logo.png')}}" width="150" height="100" alt="logo">
            </a>
          </div>
          <div class="card custom-card login-card">
            <div class="card-body p-5">
              <p class="h5 fw-semibold mb-2 text-center">Đăng nhập tài khoản admin</p>
              <p class="mb-4 text-muted op-7 fw-normal text-center">Vui lòng nhập đầy đủ thông tin bên dưới!</p>
              @include('shared.alert')
              <form id="signin-form" class="mb-5" action="{{route('login_admin')}}" method="POST">
                @csrf
                <div class="row gy-3">
                  <div class="col-xl-12">
                    <label for="signin-username" class="form-label text-default">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control form-control-lg" id="signin-username" value="{{old('username')}}" placeholder="username" autofocus tabindex="1">
                  </div>

                  <div class="col-xl-12">
                    {{-- <label for="signin-password" class="form-label text-default d-block">Mật khẩu<a
                        href="{{route('reset_admin')}}" class="float-end text-danger">Quên mật khẩu ?</a></label> --}}
                    <div class="input-group">
                      <input type="password" name="password" class="form-control form-control-lg" id="signin-password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" tabindex="2">
                      <button class="btn btn-light" type="button" onclick="createpassword('signin-password',this)"
                        id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                    </div>
                    {{-- <div class="mt-2">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" name="remember">
                        <label class="form-check-label text-muted fw-normal" for="defaultCheck1">
                          Ghi nhớ ?
                        </label>
                      </div>
                    </div> --}}
                  </div>

                  {{-- <div class="col-xl-12">
                    <img src="{{captcha_src('inverse')}}" id="captchaImage">
                    <button type="button" class="btn btn-primary" id="refreshCaptcha" data-captcha-src="{{captcha_src('inverse')}}">
                      <i class="bi bi-arrow-repeat"></i>
                    </button>
                  </div>

                  <div class="col-xl-12 mb-2">
                    <label for="signup-captcha" class="form-label text-default">Mã xác thực</label>
                    <input type="text" name="captcha" class="form-control form-control-lg" id="signup-captcha"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;" tabindex="3">
                  </div> --}}

                  <!-- Recaptcha V2-->
                  {{-- <div class="col-xl-12 mb-2 g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY_V2', '') }}"></div> --}}

                  <div class="col-xl-12 d-grid mt-2">
                    <button type="submit" class="btn btn-lg btn-primary">Đăng nhập</button>
                  </div>
                </div>
                {{-- <div class="text-center">
                  <p class="text-muted mt-3">Bạn đã có tài khoản chưa? <a href="{{route('register_admin')}}"  class="text-primary">Đăng ký</a>
                  </p>
                </div> --}}
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @push('script')
  <!-- Recaptcha V2-->
  {{-- <script src="{{env('URL_RECAPTCHA_JS', '')}}" async defer></script> --}}
  @endpush

@endsection