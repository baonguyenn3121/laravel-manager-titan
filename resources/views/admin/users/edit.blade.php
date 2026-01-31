@extends('layouts.admin')
@section('title')
Quản lý tài khoản - Titan Studio
@endsection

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
          <h1 class="page-title my-auto">Phân quyền cho user: {{ $user->username }}</h1>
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
                          <form id="signup-form" action="{{ route('admin_users_update', $user->id) }}" method="post">
                            @csrf
                             @method('PUT')
                            <div class="row gy-3">
                              <div class="col-xl-12">
                                @foreach($permissions as $permission)
                                  <div class="form-check form-check-lg form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="permissions[]" value="{{ $permission->name }}" {{ in_array($permission->id, $userPermissions) ? 'checked' : '' }} id="perm_{{$permission->id}}">
                                    <label class="form-check-label" for="perm_{{$permission->id}}">
                                      {{ $permissionLabels[$permission->name] ?? $permission->name }}
                                    </label>
                                  </div><br>
                                 @endforeach
                              </div>

                              <div class="col-xl-12">
                                <button type="submit" class="btn btn-primary btn-wave waves-effect waves-light">Cập nhật</button>
                                <a href="{{route('admin_users_index')}}" class="btn btn-light btn-wave waves-effect waves-light">Bỏ qua</a>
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