@extends('layouts.admin')
@section('title')
Quản lý tài khoản - Titan Studio
@endsection

@php
  $fields = [
    'username' => 'Username',
    'old_password' => 'Password cũ',
    'new_password' => 'Password mới',
    'old_password2' => 'Password 2 cũ',
    'new_password2' => 'Password 2 mới',
    'old_email' => 'Email cũ',
    'new_email' => 'Email mới',
    'old_phone' => 'Phone cũ',
    'new_phone' => 'Phone mới',
    'old_birthday' => 'Birthday cũ',
    'new_birthday' => 'Birthday mới',
    'old_gender' => 'Gender cũ',
    'new_gender' => 'Gender mới',
    'old_fullname' => 'Fullname cũ',
    'new_fullname' => 'Fullname mới',
    'old_cccd_id' => 'cccd_id cũ',
    'new_cccd_id' => 'cccd_id mới',
    'old_cccd_date' => 'cccd_date cũ',
    'new_cccd_date' => 'cccd_date mới',
    'old_cccd_place' => 'cccd_place cũ',
    'new_cccd_place' => 'cccd_place mới',
    'old_address' => 'Address cũ',
    'new_address' => 'Address mới',
    'created_by' => 'Created_by',
    'ip' => 'IP',
    'created_at' => 'Created_at',
  ];

  // Lọc các field có ít nhất 1 dòng không null
  $visibleFields = [];
  foreach ($fields as $key => $label) {
      foreach ($logs as $log) {
          if (!empty($log->$key)) {
              $visibleFields[$key] = $label;
              break;
          }
      }
  }
@endphp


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
          <h1 class="page-title my-auto">Check Log update thông tin tài khoản</h1>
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
                      @foreach($visibleFields as $label)
                        <th>{{ $label }}</th>
                      @endforeach
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($logs as $log)
                      <tr>
                        @foreach($visibleFields as $key => $label)
                          <td>{{ $log->$key }}</td>
                        @endforeach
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