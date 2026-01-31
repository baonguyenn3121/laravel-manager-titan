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
          <h1 class="page-title my-auto">Dữ liệu đã được tải thành công cho serial: {{$result->seri}}</h1>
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
                                <h1 class="page-title my-auto">Thông tin thẻ:</h1>
                              </div>
                              <div class="col-xl-4">
                                <label for="username" class="form-label text-default">Số Serial</label>
                                <input type="text" name="serial" class="form-control form-control-lg" id="serial" value="{{old('serial', isset($result) ? $result->seri : '')}}" readonly autofocus tabindex="1">
                              </div>

                               <div class="col-xl-4">
                                <label for="code" class="form-label text-default">Mã thẻ</label>
                                <input type="text" name="code" class="form-control form-control-lg" id="code" value="{{old('code', isset($result) ? $result->code : '')}}" readonly tabindex="2">
                              </div>

                              <div class="col-xl-4">
                                <label for="time_create" class="form-label text-default">Thời gian tạo</label>
                                <input type="text" name="time_create" class="form-control form-control-lg" id="time_create" value="{{old('time_create', isset($result) ? \Carbon\Carbon::parse($result->time_creat)->format('H:i:s d-m-Y') : '')}}" readonly tabindex="3">
                              </div>

                               <div class="col-xl-4">
                                <label for="time_expired" class="form-label text-default">Thời gian hết hạn</label>
                                <input type="text" name="time_expired" class="form-control form-control-lg" id="time_expired" value="{{old('time_expired', isset($result) ? \Carbon\Carbon::parse($result->time_expired)->format('H:i:s d-m-Y') : '')}}" readonly tabindex="4">
                              </div>

                               <div class="col-xl-4">
                                <label for="amount" class="form-label text-default">Mệnh giá</label>
                                <input type="text" name="amount" class="form-control form-control-lg" id="amount" value="{{old('amount', number_format(isset($result) ? $result->amount : '', 0, ',', '.') . ' đ')}}" readonly tabindex="5">
                              </div>

                              <div class="col-xl-4">
                                <label for="real_amount" class="form-label text-default">Giá trị thực</label>
                                <input type="text" name="real_amount" class="form-control form-control-lg" id="real_amount" value="{{old('real_amount', isset($result) ? $result->real_amount : '')}}" readonly tabindex="6">
                              </div>

                              <div class="col-xl-4">
                                <label for="status" class="form-label text-default">Trạng thái</label>
                                <input type="text" name="status" class="form-control form-control-lg" id="status" value="{{old('status', isset($result) ? ($result->status == 'used' ? 'đã sử dụng' : $result->status) : '')}}" readonly tabindex="7">
                              </div>

                              <div class="col-xl-4">
                                <label for="created_by" class="form-label text-default">Tạo bởi</label>
                                <input type="text" name="created_by" class="form-control form-control-lg" id="created_by" value="{{old('created_by', isset($result) ? $result->creat_by : '')}}" readonly tabindex="8">
                              </div>

                              <div class="col-xl-4">
                                <label for="used_for_username" class="form-label text-default">Đã dùng cho tài khoản</label>
                                <input type="text" name="used_for_username" class="form-control form-control-lg" id="used_for_username" value="{{old('used_for_username', isset($result) ? $result->used_for_username : '')}}" readonly tabindex="9">
                              </div>

                              <div class="col-xl-4">
                                <label for="agency_used_for_username" class="form-label text-default">Đại lý sử dụng</label>
                                <input type="text" name="agency_used_for_username" class="form-control form-control-lg" id="agency_used_for_username" value="{{old('agency_used_for_username', isset($result) ? $result->agency_used_for_username : '')}}" readonly tabindex="10">
                              </div>

                               <div class="col-xl-4">
                                <label for="time_used" class="form-label text-default">Thời gian sử dụng</label>
                                <input type="text" name="time_used" class="form-control form-control-lg" id="time_used" value="{{old('time_used', isset($result) ? \Carbon\Carbon::parse($result->time_used)->format('H:i:s d-m-Y') : '')}}" readonly tabindex="11">
                              </div>
                            </div><br>

                            <div class="row gy-3">
                              <div>
                                <h1 class="page-title my-auto">Thông tin sử dụng thẻ:</h1>
                              </div>
                              <div class="col-xl-4">
                                <label for="username" class="form-label text-default">Tên người dùng</label>
                                <input type="text" name="username" class="form-control form-control-lg" id="username" value="{{old('username', isset($result2) ? $result2->username : '')}}" readonly tabindex="12">
                              </div>

                              <div class="col-xl-4">
                                <label for="type" class="form-label text-default">Loại giao dịch</label>
                                <input type="text" name="type" class="form-control form-control-lg" id="type" value="{{old('type', isset($result2) ? $result2->type : '')}}" readonly tabindex="13">
                              </div>

                              <div class="col-xl-4">
                                <label for="serial" class="form-label text-default">Số Serial</label>
                                <input type="text" name="serial" class="form-control form-control-lg" id="serial" value="{{old('serial', isset($result2) ? $result2->seri : '')}}" readonly tabindex="14">
                              </div>

                               <div class="col-xl-4">
                                <label for="code" class="form-label text-default">Mã thẻ</label>
                                <input type="text" name="code" class="form-control form-control-lg" id="code" value="{{old('code', isset($result2) ? $result2->code : '')}}" readonly tabindex="15">
                              </div>

                              <div class="col-xl-4">
                                <label for="time_used" class="form-label text-default">Thời gian sử dụng</label>
                                <input type="text" name="time_used" class="form-control form-control-lg" id="time_used" value="{{old('time_used', isset($result2) ? \Carbon\Carbon::parse($result2->time_used)->format('H:i:s d-m-Y') : '')}}" readonly tabindex="16">
                              </div>

                               <div class="col-xl-4">
                                <label for="amount" class="form-label text-default">Mệnh giá</label>
                                <input type="text" name="amount" class="form-control form-control-lg" id="amount" value="{{old('amount', number_format(isset($result) ? $result->amount : '', 0, ',', '.') . ' đ')}}" readonly tabindex="17">
                              </div>

                              <div class="col-xl-4">
                                <label for="real_amount" class="form-label text-default">Giá trị thực</label>
                                <input type="text" name="real_amount" class="form-control form-control-lg" id="real_amount" value="{{old('real_amount', isset($result2) ? $result2->real_amount : '')}}" readonly tabindex="18">
                              </div>

                              <div class="col-xl-4">
                                <label for="coin_before" class="form-label text-default">Số dư trước giao dịch</label>
                                <input type="text" name="coin_before" class="form-control form-control-lg" id="coin_before" value="{{old('coin_before', isset($result2) ? $result2->coin_before : '')}}" readonly tabindex="19">
                              </div>

                              <div class="col-xl-4">
                                <label for="ip" class="form-label text-default">Địa chỉ IP</label>
                                <input type="text" name="ip" class="form-control form-control-lg" id="ip" value="{{old('ip', isset($result2) ? $result2->ip : '')}}" readonly tabindex="19">
                              </div>

                              <div class="col-xl-4">
                                <label for="status" class="form-label text-default">Trạng thái</label>
                                <input type="text" name="status" class="form-control form-control-lg" id="status" value="{{old('status', isset($result2) ? ($result2->status == '1' ? 'thành công' : $result2->status) : '')}}" readonly tabindex="20">
                              </div>

                               <div class="col-xl-8">
                                <label for="transaction_code" class="form-label text-default">Mã giao dịch</label>
                                <input type="text" name="transaction_code" class="form-control form-control-lg" id="transaction_code" value="{{old('transaction_code', isset($result2) ? $result2->transaction_code : '')}}" readonly tabindex="20">
                              </div>

                              <div class="col-xl-12">
                                <a href="{{route('check_serial_info')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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

