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
          <h1 class="page-title my-auto">Kiểm tra thông tin tài khoản</h1>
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
                          <form id="signup-form" action="{{route('check_account')}}" method="post">
                            @csrf
                            <div class="row gy-3">
                              <div class="col-xl-12">
                                <label for="game" class="form-label text-default">Thông tin</label>
                                <select class="form-control" data-trigger id="choices-single-default" name="game">
                                  <option value="" disabled >Chọn</option>
                                  <option value="username">Username</option>
                                  <option value="email">Email</option>
                                  <option value="phone" >Số điện thoại</option>
                                  <option value="cccd">CCCD</option>option>
                                </select>
                              </div>
                              <div class="col-xl-12">
                                <label for="dynamic-input" id="input-label" class="form-label text-default">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" id="dynamic-input" value="" placeholder="Nhập Username" autofocus tabindex="1">
                              </div>
                              <div class="col-xl-12">
                                <button type="submit" class="btn btn-primary btn-wave waves-effect waves-light">Kiểm tra</button>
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
    <script>
      $(document).ready(function () {
        const config = {
          username: { placeholder: 'Nhập Username', label: 'Username', name: 'username' },
          email: { placeholder: 'Nhập Email', label: 'Email', name: 'email' },
          phone: { placeholder: 'Nhập Số điện thoại', label: 'Số điện thoại', name: 'phone' },
          cccd: { placeholder: 'Nhập CCCD', label: 'CCCD', name: 'cccd' }
        };

        $('#choices-single-default').on('change', function () {
          const value = $(this).val();
          const input = $('#dynamic-input');
          const label = $('#input-label');

          if (config[value]) {
            input.attr({
              placeholder: config[value].placeholder,
              name: config[value].name,
            });
            label.text(config[value].label);
          }
        });
      });
  </script>
  @endpush
@endsection