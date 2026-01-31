@extends('layouts.user')
@section('title')
Quản lý tài khoản - Titan Studio
@endsection

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">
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
          <h1 class="page-title my-auto">Lịch sử nạp thẻ của tài khoản: 
            <span style="color: #666cff;">
              {{$data['username']}} (Từ ngày {{\Carbon\Carbon::parse($data['from_date'])->format('d-m-Y')}} đến ngày {{\Carbon\Carbon::parse($data['to_date'])->format('d-m-Y')}}) 
            </span>
          </h1>
        </div>
        <!-- PAGE-HEADER END -->


        <!-- Start::row-1 -->
        <div class="row">
          <div class="col-xl-12">
            <div class="card custom-card">
              <div class="card-header">
                <div class="card-title">Thông tin</div>
              </div>
              <div class="card-body">
                <table id="file-export" class="table table-bordered text-nowrap w-100">
                  <thead>
                    <tr>
                      <th>Tài khoản</th>
                      <th >Serial</th>
                      <th>Mã thẻ</th>
                      <th>Mệnh giá</th>
                      <th>Coin trước khi nạp</th>
                      <th>Coin nhận được</th>
                      <th>Thời gian</th>
                      <th class="hidden-mobile">IP</th>
                      <th>Tình trạng</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($cardLog as $card)
                    <tr>
                      <td>{{$card->username}}</td>
                      <td>{{$card->seri}}</td>
                      <td>{{$card->code}}</td>
                      <td>{{number_format($card->amount)}}</td>
                      <td>{{$card->coin_before}}</td>
                      <td>{{$card->real_amount}}</td>
                      <td>{{\Carbon\Carbon::parse($card->time_used)->format('H:i d/m/Y') }}</td>
                      <td class="hidden-mobile">{{$card->ip}}</td>
                      <td>{{ $card->status ? 'Thành công' : 'Thất bại' }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
                <div class="col-xl-12">
                  <a href="{{route('check_card_recharge_history_info')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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
  <!-- Datatables Cdn -->
  <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

  <!-- Internal Datatables JS -->
  <script src="./assets/js/datatables.js"></script>
  @endpush
@endsection