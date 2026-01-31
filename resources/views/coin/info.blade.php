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
          <h1 class="page-title my-auto">Dữ liệu đã được tải thành công cho tài khoản: <span style="color: #666cff;">{{$accountPayInfo->username}}</span></h1>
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
                                <h1 class="page-title my-auto">Thông tin Coin:</h1>
                              </div>
                              <div class="col-xl-4">
                                <label for="all_coin" class="form-label text-default">Tổng Coin đã nạp</label>
                                <input type="text" name="all_coin" class="form-control form-control-lg" id="all_coin" value="{{old('all_coin', isset($accountPayInfo) ? $accountPayInfo->all_coin : '')}}" readonly autofocus tabindex="1">
                              </div>

                               <div class="col-xl-4">
                                <label for="now_coin" class="form-label text-default">Coin hiện có</label>
                                <input type="text" name="now_coin" class="form-control form-control-lg" id="now_coin" value="{{old('now_coin', isset($accountPayInfo) ? $accountPayInfo->now_coin : '')}}" readonly tabindex="2">
                              </div>

                               <div class="col-xl-4">
                                <label for="coin" class="form-label text-default">Coin hiện có trong game: "Tình Kiếm Chi Mộng"</label>
                                <input type="text" name="coin" class="form-control form-control-lg" id="coin" value="{{old('coin', isset($tkcmInfo) ? $tkcmInfo->coin : '0')}}" readonly tabindex="3">
                              </div>

                              <div class="col-xl-4">
                                <label for="total" class="form-label text-default">Tổng tiền đã nạp</label>
                                <input type="text" name="total" class="form-control form-control-lg" id="total" value="{{old('total', number_format(isset($totalAmount) ? $totalAmount : '', 0, ',', '.') . ' đ')}}" readonly tabindex="4">
                              </div>

                              <div class="col-xl-4">
                                <label for="card_amount" class="form-label text-default">Tổng tiền nạp bằng thẻ</label>
                                <input type="text" name="card_amount" class="form-control form-control-lg" id="card_amount" value="{{old('card_amount', number_format(isset($totalAmountForTableCardLog) ? $totalAmountForTableCardLog : '', 0, ',', '.') . ' đ')}}" readonly tabindex="5">
                              </div>

                               <div class="col-xl-4">
                                <label for="card_amount" class="form-label text-default">Tổng tiền nạp bằng Ngân Lượng</label>
                                <input type="text" name="ngan_luong_amount" class="form-control form-control-lg" id="ngan_luong_amount" value="{{old('ngan_luong_amount', number_format(isset($totalAmountForTableNganLuong) ? $totalAmountForTableNganLuong : '', 0, ',', '.') . ' đ')}}" readonly tabindex="6">
                              </div>

                              <div class="col-xl-4">
                                <label for="transferCoin" class="form-label text-default">Số Coin đã chuyển vào game: "Tình Kiếm Chi Mộng"</label>
                                <input type="text" name="transferCoin" class="form-control form-control-lg" id="transferCoin" value="{{old('transferCoin', isset($transferCoin) ? $transferCoin : '')}}" readonly tabindex="7">
                              </div>
                            </div><br>

                            <div class="row">
                              <div class="col-xl-4">
                                <div class="card custom-card">
                                  <div class="card-header">
                                    <div class="card-title">Biểu đồ tổng tiền đã nạp</div>
                                  </div>
                                  <div class="card-body">
                                    <div id="pie-basic"></div>
                                  </div>
                                </div>
                              </div>
                              <div class="col-xl-4">
                                <div class="card custom-card">
                                  <div class="card-header">
                                    <div class="card-title">Biểu đồ Coin trong game</div>
                                  </div>
                                  <div class="card-body">
                                    <div id="column-stacked-coin"></div>
                                  </div>
                                </div>
                              </div>
                              <div class="col-xl-4">
                                <div class="card custom-card">
                                  <div class="card-header">
                                    <div class="card-title">Biểu đồ Coin đã chuyển vào game</div>
                                  </div>
                                  <div class="card-body">
                                    <div id="column-stacked-transfer-coin"></div>
                                  </div>
                                </div>
                              </div>
                            </div>

                            <div class="col-xl-12">
                              <a href="{{route('check_account_coin_info')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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
    <!-- Apex Charts JS -->
    <script src="{{asset('assets/libs/apexcharts/apexcharts.min.js')}}"></script>

    <script>
    // Chuyển dữ liệu PHP sang JS
      const totalCardAmount = {{ isset($totalAmountForTableCardLog) ? $totalAmountForTableCardLog : 0 }};
      const totalNganLuongAmount = {{ isset($totalAmountForTableNganLuong) ? $totalAmountForTableNganLuong : 0 }};
      const tkcmCoin = {{ isset($tkcmInfo) ? $tkcmInfo->coin : 0 }};
      const transferCoin = {{ isset($transferCoin) ? $transferCoin : 0 }};
    </script>

    <!-- Internal Apex Pie Charts JS -->
    <script src="{{asset('assets/js/apexcharts-pie.js')}}"></script>

     <!-- Internal Apex-Column-Charts JS -->
    <script src="{{asset('assets/js/apexcharts-column.js')}}"></script>
  @endpush
@endsection

