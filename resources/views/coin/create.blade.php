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
          <h1 class="page-title my-auto">Add Coin tài khoản</h1>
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
                          <form id="create-account-coin" action="{{route('add_account_coin')}}" method="post">
                            @csrf
                            <div class="row gy-3">
                              <div class="col-xl-12">
                                <label for="game" class="form-label text-default">Game</label>
                                <select class="form-control" data-trigger id="choices-single-default" name="game">
                                  <option value="" disabled {{ old('game') == '' ? 'selected' : '' }}>Chọn Game</option>
                                  <option value="0" {{ old('game') == '1' ? 'selected' : '' }}>TP Coin</option>
                                  <option value="1" {{ old('game') == '2' ? 'selected' : '' }}>Tình Kiếm Chi Mộng</option>
                                </select>
                              </div>
                              <div class="col-xl-12">
                                <label for="username" class="form-label text-default">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" id="username" value="{{old('username')}}" placeholder="Nhập Username" autofocus tabindex="1">
                              </div>
                              <div class="col-xl-12">
                                <label for="coin" class="form-label text-default">Coin</label>
                                <input type="number" name="coin" class="form-control form-control-lg" id="coin" value="{{old('coin')}}" placeholder="Nhập số Coin" tabindex="2">
                              </div>
                              <div class="col-xl-12">
                                <button type="submit" class="btn btn-primary btn-wave waves-effect waves-light">Cập nhật</button>
                                <a href="{{route('create_account_coin')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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