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
          <h1 class="page-title my-auto">Log Ngân Lượng từ ngày {{\Carbon\Carbon::parse($data['from_date'])->format('d-m-Y')}} đến ngày {{\Carbon\Carbon::parse($data['to_date'])->format('d-m-Y')}}</h1>
        </div>
        <!-- PAGE-HEADER END -->


        <!-- Start::row-1 -->
        @include('shared.alert')
        <div class="row">
          <div class="col-xl-12">
            <div class="card custom-card">
              <div class="card-header">
                <div class="card-title">Thông tin Log Ngân Lượng</div>
              </div>
              <div class="card-body">
                <table id="file-export" class="table table-bordered text-nowrap w-100">
                  <thead>
                    <tr>
                      <th class="hidden-mobile">ID</th>
                      <th class="hidden-mobile">order_code</th>
                      <th>username</th>
                      <th>total_amount</th>
                      <th>pay_method</th>
                      <th>bank_code</th>
                      <th class="hidden-mobile">merchant_id</th>
                      <th class="hidden-mobile">ip_user</th>
                      <th>now_coin</th>
                      <th>real_coin</th>
                      <th>address</th>
                      <th>created_at</th>
                      <th>updated_at</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($nganLuongPayment as $nganLuong)
                    <tr>
                      <td class="hidden-mobile">{{$nganLuong->id}}</td>
                      {{-- <td>{{strtok($nganLuong->order_code, '_')}}</td> --}}
                      <td class="hidden-mobile">{{$nganLuong->order_code}}</td>
                      <td>{{$nganLuong->username}}</td>
                      <td>{{ number_format($nganLuong->total_amount) }}</td>
                      <td>{{$nganLuong->pay_method}}</td>
                      <td>{{$nganLuong->bank_code}}</td>
                      <td class="hidden-mobile">{{$nganLuong->merchant_id}}</td>
                      <td class="hidden-mobile">{{$nganLuong->ip_user}}</td>
                      <td>{{$nganLuong->now_coin}}</td>
                      <td>{{$nganLuong->real_coin}}</td>
                      <td>{{$nganLuong->accountInfo->address ?? 'N/A'}}</td>
                      <td>{{\Carbon\Carbon::parse($nganLuong->created_at)->format('H:i d-m-Y') }}</td>
                      <td>{{\Carbon\Carbon::parse($nganLuong->updated_at)->format('H:i d-m-Y') }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
                <div class="col-xl-12">
                  <a href="{{route('check_log_ngan_luong_info')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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
  <script src="{{asset('assets/js/datatables.js')}}"></script>
  @endpush
@endsection