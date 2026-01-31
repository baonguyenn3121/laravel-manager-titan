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
          <h1 class="page-title my-auto">Dữ liệu đã được tải thành công cho game: {{$transferCoin['game_name']}}</h1>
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
                                <h1 class="page-title my-auto">Thông tin Coin của game: {{$transferCoin['game_name']}}</h1>
                              </div>
                              <div class="col-xl-6">
                                <label for="all_coin" class="form-label text-default">Tổng số TP Coin đã chuyển vào {{$transferCoin['game_name']}} từ ngày {{\Carbon\Carbon::parse($data['from_date'])->format('d-m-Y')}} đến ngày {{\Carbon\Carbon::parse($data['to_date'])->format('d-m-Y')}}</label>
                                <input type="text" name="coin_transfer" class="form-control form-control-lg" id="coin_transfer" value="{{old('coin_transfer', isset($transferCoin) ? $transferCoin['total_coin'] : '')}}" readonly tabindex="1">
                              </div>

                               <div class="col-xl-6">
                                <label for="now_coin" class="form-label text-default">Tổng số Coin hiện còn trong SQL game: {{$transferCoin['game_name']}}</label>
                                <input type="text" name="now_coin" class="form-control form-control-lg" id="now_coin" value="{{old('now_coin', isset($coinGameTKCM) ? $coinGameTKCM : '')}}" readonly tabindex="2">
                              </div>

                                <div class="col-xl-12">
                                <a href="{{route('check_revenue_info')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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

