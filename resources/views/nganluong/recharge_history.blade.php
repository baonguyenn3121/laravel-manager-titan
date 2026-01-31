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
          <h1 class="page-title my-auto">Lịch sử nạp qua Ngân Lượng của tài khoản: 
            <span style="color: #666cff;">
              {{$data['username']}} (Từ ngày {{\Carbon\Carbon::parse($data['from_date'])->format('d-m-Y')}} đến ngày {{\Carbon\Carbon::parse($data['to_date'])->format('d-m-Y')}})  
            </span>
          </h1>
        </div>
        <!-- PAGE-HEADER END -->


        <!-- Start::row-1 -->
        @include('shared.alert')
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
                      <th class="hidden-mobile">Tài khoản</th>
                      <th>Tình trạng</th>
                      <th>Mã giao dịch</th>
                      <th>Ngân hàng</th>
                      <th>Phương thức</th>
                      <th>Mệnh giá</th>
                      <th>Coin trước khi nạp</th>
                      <th>Coin nhận được</th>
                      <th class="hidden-mobile">Coin sau khi nạp</th>
                      <th>Thời gian</th>
                      <th class="hidden-mobile">IP</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($cardLog as $card)
                    <tr>
                      <td class="hidden-mobile">{{$card->username}}</td>
                      <td>
                        @if($card->status == 'pending')
                          <strong style="color: red">{{ $card->status = 'Pending' }}</strong>
                        {{-- <form action="{{ route('recheck') }}" method="POST">
                          @csrf
                          <input type="hidden" name="order_code" value="{{ $card->order_code }}">
                          <button type="submit" class="btn btn-sm btn-warning">Recheck</button>
                        </form> --}}
                        @elseif($card->status == 'OK')
                          {{ $card->status = 'thành công' }}
                        @else
                          {{ $card->status }}
                        @endif
                      </td>
                      <td>{{strtok($card->order_code, '_')}}</td>
                      <td>{{$card->bank_code}}</td>
                      <td>{{$card->pay_method}}</td>
                      <td>{{number_format($card->total_amount)}}</td>
                      <td>{{$card->now_coin}}</td>
                      <td>{{$card->real_coin}}</td>
                      <td class="hidden-mobile">{{$card->now_coin + $card->real_coin}}</td>
                      <td>{{\Carbon\Carbon::parse($card->created_at)->format('H:i d/m/Y') }}</td>
                      <td class="hidden-mobile">{{$card->ip_user}}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
                <div class="col-xl-12">
                  <a href="{{route('check_ngan_luong_recharge_history_info')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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