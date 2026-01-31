@extends('layouts.user')
@section('title')
Quản lý tài khoản - Titan Studio
@endsection

@push('css')
@endpush

@section('content')

  <!-- Page -->
  <div class="page">
    @include('shared.navigation')
    @include('shared.sidebar')

    <!-- Start::app-content -->
    <div class="main-content app-content">
      <div class="container-fluid">
         <!-- PAGE-HEADER -->
         <div class="page-header">
          <h1 class="page-title my-auto">Dữ liệu đã được tải thành công cho tài khoản: {{$result->loginName}}</h1>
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
                          <form id="" action="" method="post">
                            @csrf
                            <div class="row gy-3">
                              <div>
                                <h1 class="page-title my-auto">Thông tin tài khoản (account):</h1>
                              </div>
                              <div class="col-xl-4">
                                <label for="username" class="form-label text-default">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" id="username" value="{{old('username', isset($result) ? $result->loginName : '')}}" readonly autofocus tabindex="1">
                              </div>

                               <div class="col-xl-4">
                                <label for="signup-password" class="form-label text-default">Mật khẩu</label>
                                <div class="input-group">
                                  <input type="password" name="password" class="form-control form-control-lg" id="signup-password" value="" placeholder="......" readonly tabindex="2">
                                </div>
                              </div>

                               <div class="col-xl-4">
                                <label for="signin-email" class="form-label text-default">Email</label>
                                <input type="text" name="email" class="form-control form-control-lg" id="signin-email" value="{{old('email', isset($result) ? $result->email : '')}}" readonly tabindex="3">
                              </div>

                               <div class="col-xl-4">
                                <label for="signup-phone" class="form-label text-default">Số điện thoại</label>
                                <input type="number" name="phone" class="form-control form-control-lg" id="signup-phone" value="{{old('phone', isset($result) ? $result->phone : '')}}" tabindex="4" readonly>
                              </div>

                              <div class="col-xl-4">
                                <label for="reg_date" class="form-label text-default">Ngày đăng ký</label>
                                <input type="text" name="reg_date" class="form-control form-control-lg" id="reg_date" value="{{old('reg_date', isset($result) ? \Carbon\Carbon::parse($result->regDate)->format('Y-m-d') : '')}}" readonly tabindex="5">
                              </div>
                              <div>
                                <h1 class="page-title my-auto">Thông tin tài khoản (account_info):</h1>
                              </div>
                              <div class="col-xl-4">
                                <label for="loginName" class="form-label text-default">Username</label>
                                <input type="text" name="loginName" class="form-control form-control-lg" id="loginName" value="{{old('loginName', isset($result2) ? $result2->username : '')}}" readonly tabindex="6">
                              </div>

                              <div class="col-xl-4">
                                <label for="signup-date" class="form-label text-default">Ngày sinh</label>
                                <div class="form-group">
                                  <div class="input-group">
                                    <div class="input-group-text text-muted"> <i class="ri-calendar-line"></i> </div>
                                    <input type="text" name="birth_date" class="form-control" id="date" value="{{old('birth_date', isset($result2) ? $result2->birth_date : '')}}" readonly>
                                  </div>
                                </div>
                              </div>

                              <div class="col-xl-4">
                                <label for="signup-gender" class="form-label text-default">Chọn giới tính</label><br>
                                <div class="form-control p-2 border rounded">
                                  <div class="form-check form-check-inline form-check-lg">
                                      <input
                                          class="form-check-input"
                                          type="radio"
                                          name="gender"
                                          id="genderMale"
                                          value="male"
                                          {{ old('gender', isset($result2) ? $result2->gender : '') == 'male' ? 'checked' : '' }}
                                          readonly
                                      />
                                      <label class="form-check-label" for="genderMale">Nam</label>
                                  </div>
                                  <div class="form-check form-check-inline form-check-lg">
                                      <input
                                          class="form-check-input"
                                          type="radio"
                                          name="gender"
                                          id="genderFemale"
                                          value="female"
                                          {{ old('gender', isset($result2) ? $result2->gender : '') == 'female' ? 'checked' : '' }}
                                          readonly
                                      />
                                      <label class="form-check-label" for="genderFemale">Nữ</label>
                                  </div>
                                  <div class="form-check form-check-inline form-check-lg">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="gender"
                                        id="genderSecret"
                                        value="secret"
                                        {{ old('gender', isset($result2) ? $result2->gender : '') == 'secret' ? 'checked' : '' }}
                                        readonly
                                    />
                                    <label class="form-check-label" for="genderSecret">Bí mật</label>
                                  </div>
                                </div>
                              </div>

                               <div class="col-xl-4">
                                <label for="fullname" class="form-label text-default">Họ &amp; Tên</label>
                                <input type="text" name="fullname" class="form-control form-control-lg" id="fullname" value="{{old('fullname', isset($result2) ? $result2->full_name : '')}}" readonly tabindex="7">
                              </div>

                              <div class="col-xl-4">
                                <label for="cccd_id" class="form-label text-default">CCCD</label>
                                <input type="text" name="cccd_id" class="form-control form-control-lg" id="cccd_id" value="{{old('cccd_id', isset($result2) ? $result2->id_country_id : '')}}" readonly tabindex="8">
                              </div>

                               <div class="col-xl-4">
                                <label for="cccd_date" class="form-label text-default">Ngày cấp CCCD</label>
                                <div class="form-group">
                                  <div class="input-group">
                                    <div class="input-group-text text-muted"> <i class="ri-calendar-line"></i> </div>
                                    <input type="text" name="cccd_date" class="form-control" id="date" value="{{old('cccd_date', isset($result2) ? $result2->date_country_id : '')}}" readonly>
                                  </div>
                                </div>
                              </div>

                              <div class="col-xl-6">
                                <label for="cccd_place" class="form-label text-default">Nơi cấp CCCD</label>
                                <input type="text" name="cccd_place" class="form-control form-control-lg" id="cccd_place" value="{{old('cccd_place', isset($result2) ? $result2->address_country_id : '')}}" tabindex="9" readonly>
                              </div>

                              <div class="col-xl-6">
                                <label for="signup-address" class="form-label text-default">Địa chỉ</label>
                                <input type="text" name="address" class="form-control form-control-lg" id="signup-address" value="{{old('address', isset($result2) ? $result2->address : '')}}" tabindex="10" readonly>
                              </div>

                              <div class="col-xl-12">
                                {{-- <button type="submit" class="btn btn-primary btn-wave waves-effect waves-light">Cập nhật</button> --}}
                                <a href="{{route('check')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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

