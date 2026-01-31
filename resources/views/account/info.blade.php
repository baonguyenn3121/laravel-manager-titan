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
          <h1 class="page-title my-auto">
            Dữ liệu đã được tải thành công cho:
              <span style="color: #666cff;">
                {{ $data['game'] }}
                @if(!empty($data['username']))
                  - {{ $data['username'] }}
                @elseif(!empty($data['email']))
                  - {{ $data['email'] }}
                @elseif(!empty($data['phone']))
                  - {{ $data['phone'] }}
                @elseif(!empty($data['cccd']))
                  - {{ $data['cccd'] }}
                @endif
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
                <div class="card-title">Thông tin dữ liệu</div>
              </div>
              <div class="card-body">
                <table id="file-export" class="table table-bordered text-nowrap w-100">
                  <thead>
                    <tr>
                      <th>Username</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <th>id_country_id</th>
                      <th>date_country_id</th>
                      <th>address_country_id</th>
                    </tr>
                  </thead>
                  <tbody>
                   @foreach($result as $r)
                    <tr>
                      <td>{{ $r->loginName}}</td>
                      <td>{{ $r->email}}</td>
                      <td>{{ $r->phone}}</td>
                      <td>{{ $r->accountInfos?->id_country_id}}</td>
                      <td>{{ $r->accountInfos?->date_country_id}}</td>
                      <td>{{ $r->accountInfos?->address_country_id}}</td>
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