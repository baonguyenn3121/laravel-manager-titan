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
          <h1 class="page-title my-auto">Kiểm tra Lịch sử nạp qua Ngân Lượng</h1>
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
                          <form id="check-card-recharge-history" action="{{route('check_ngan_luong_recharge_history')}}" method="post">
                            @csrf
                            <div class="row gy-3">

                              <div class="col-xl-12">
                                <label for="username" class="form-label text-default">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" id="username" value="{{old('username')}}" placeholder="Nhập username" autofocus tabindex="1">
                              </div>

                              <div class="col-xl-6">
                                  <label for="signup-date" class="form-label text-default">Từ ngày</label>
                                  <div class="form-group">
                                    <div class="input-group">
                                      <div class="input-group-text text-muted"> <i class="ri-calendar-line"></i> </div>
                                      <input type="text" name="from_date" class="form-control" id="from_date" placeholder="Chọn ngày" value="{{old('from_date', now()->subDays(30)->format('Y-m-d'))}}">
                                    </div>
                                  </div>
                              </div>

                              <div class="col-xl-6">
                                  <label for="signup-date" class="form-label text-default">Đến ngày</label>
                                  <div class="form-group">
                                    <div class="input-group">
                                      <div class="input-group-text text-muted"> <i class="ri-calendar-line"></i> </div>
                                      <input type="text" name="to_date" class="form-control" id="to_date" placeholder="Chọn ngày" value="{{old('to_date', now()->format('Y-m-d'))}}">
                                    </div>
                                  </div>
                              </div>

                              <div class="col-xl-12">
                                <button type="submit" class="btn btn-primary btn-wave waves-effect waves-light">Kiểm tra</button>
                                <a href="{{route('check_ngan_luong_recharge_history_info')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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