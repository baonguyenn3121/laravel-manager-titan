@extends('layouts.admin')
@section('title')
Quản lý tài khoản - Titan Studio
@endsection

{{-- @php
  $permissions = [
    'Check thông tin tài khoản',
    'Update thông tin tài khoản',
    'Check thông tin thẻ',
    'Check thông tin Coin tài khoản',
    'Add Coin tài khoản',
    'Check Doanh thu',
    'Check Log Ngân Lượng',
  ];
@endphp --}}

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">
@endpush

@section('content')

  <!-- Page -->
  <div class="page">
    @include('shared.admin_navigation')
    @include('shared.admin_sidebar')

     <!-- Start::app-content -->
    <div class="main-content app-content">
      <div class="container-fluid">

        <!-- PAGE-HEADER -->
        <div class="page-header">
          <h1 class="page-title my-auto">Check Log add Coin tài khoản</h1>
        </div>
        <!-- PAGE-HEADER END -->


        <!-- Start::row-1 -->
         @include('shared.alert')
        <div class="row">
          <div class="col-xl-12">
            <div class="card custom-card">
              <div class="card-header d-flex justify-content-between align-items-center">
                  <div class="card-title mb-0">Danh sách</div>
              </div>

              <div class="card-body">
                <table id="file-export" class="table table-bordered text-nowrap w-100">
                  <thead>
                    <tr>
                      <th >Username</th>
                      <th>Tên Game</th>
                      <th>Coin cũ</th>
                      <th>Coin mới</th>
                      <th>All Coin cũ</th>
                      <th>All Coin mới</th>
                      <th>Created_by</th>
                      <th>IP</th>
                      <th>Created_at</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($logs as $log)
                      <tr>
                        <td>{{$log->username}}</td>
                        <td>{{$log->game_name}}</td>
                        <td>{{$log->old_coin}}</td>
                        <td>{{$log->new_coin}}</td>
                        <td>{{$log->old_all_coin}}</td>
                        <td>{{$log->new_all_coin}}</td>
                        <td>{{$log->created_by}}</td>
                        <td>{{$log->ip}}</td>
                        <td>{{$log->created_at}}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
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