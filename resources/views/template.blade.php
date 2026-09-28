<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title')</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{asset('template/dist/assets/vendors/mdi/css/materialdesignicons.min.css')}}">
    <link rel="stylesheet" href="{{asset('template/dist/assets/vendors/ti-icons/css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{asset('template/dist/assets/vendors/css/vendor.bundle.base.css')}}">
    <link rel="stylesheet" href="{{asset('template/dist/assets/vendors/font-awesome/css/font-awesome.min.css')}}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{asset('template/dist/assets/vendors/font-awesome/css/font-awesome.min.css')}}" />
    <link rel="stylesheet" href="{{asset('template/dist/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css')}}">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{asset('template/dist/assets/css/style.css')}}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('logo_sembagi_old.jpg')}}" />
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
            @if (\Illuminate\Support\Facades\Auth::user()->role == 'admin')
                <a class="navbar-brand" href="/admin/dashboard"><img src="{{asset('logo_sembagi.png')}}" alt="logo" /></a>
            @endif
            @if (\Illuminate\Support\Facades\Auth::user()->role == 'pic')
                <a class="navbar-brand" href="/pic/dashboard"><img src="{{asset('logo_sembagi.png')}}" alt="logo" /></a>
            @endif
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-stretch">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
          </button>
          <div class="search-field d-none d-md-block">
            <form class="d-flex align-items-center h-100" action="#">
              <div class="input-group">
                <div class="input-group-prepend bg-transparent">
                  <i class="input-group-text border-0 mdi mdi-magnify"></i>
                </div>
                <input type="text" class="form-control bg-transparent border-0" placeholder="Search projects">
              </div>
            </form>
          </div>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            @if (\Illuminate\Support\Facades\Auth::user()->role == 'admin')
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">Admin</span>
                    <span class="text-secondary text-small">System Admin</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/admin/dashboard">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#asset-list" aria-expanded="false" aria-controls="asset-list">
                <span class="menu-title">Assets</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-package-variant"></i>
              </a>
              <div class="collapse" id="asset-list">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="{{ route(auth()->user()->role . '.assets-type.index') }}">Assets Type</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="{{ route(auth()->user()->role . '.assets.index') }}">Assets List</a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#inventory" aria-expanded="false" aria-controls="inventory">
                <span class="menu-title">Inventory</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-domain"></i>
              </a>
              <div class="collapse" id="inventory">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="/admin/incoming">Incoming Assets</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/admin/receipt">Reecipt Assets</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/admin/asset-tags">Asset Tag List</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/admin/workplace">Work Team</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/admin/assignment">Assets Assignment</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/admin/service">Service Asset List</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/admin/dispose">Dispose Assets</a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/admin/adjustment">
                <span class="menu-title">Adjustment</span>
                <i class="mdi mdi-swap-horizontal menu-icon"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/admin/users">
                <span class="menu-title">User Setting</span>
                <i class="mdi mdi-account-group menu-icon"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/logout">
                <span class="menu-title">Logout</span>
                <i class="mdi mdi-logout menu-icon"></i>
              </a>
            </li>
            @elseif (\Illuminate\Support\Facades\Auth::user()->role == 'pic')
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">PIC</span>
                    <span class="text-secondary text-small">{{auth()->user()->name}}</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/pic/dashboard">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#asset-list" aria-expanded="false" aria-controls="asset-list">
                <span class="menu-title">Assets</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-package-variant"></i>
              </a>
              <div class="collapse" id="asset-list">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/assets-type">Assets Type</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/assets">Assets List</a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#inventory" aria-expanded="false" aria-controls="inventory">
                <span class="menu-title">Inventory</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-domain"></i>
              </a>
              <div class="collapse" id="inventory">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/incoming">Incoming Assets</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/receipt">Reecipt Assets</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/asset-tags">Asset Tag List</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/workplace">Work Team</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/assignment">Assets Assignment</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/service">Service Asset List</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/pic/dispose">Dispose Assets</a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/pic/adjustment">
                <span class="menu-title">Adjustment</span>
                <i class="mdi mdi-swap-horizontal menu-icon"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/logout">
                <span class="menu-title">Logout</span>
                <i class="mdi mdi-logout menu-icon"></i>
              </a>
            </li>
            @elseif (\Illuminate\Support\Facades\Auth::user()->role == 'staff')
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">Staff</span>
                    <span class="text-secondary text-small">{{auth()->user()->name}}</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/staff/dashboard">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#asset-list" aria-expanded="false" aria-controls="asset-list">
                <span class="menu-title">Assets</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-package-variant"></i>
              </a>
              <div class="collapse" id="asset-list">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="/staff/assets">Assets List</a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#inventory" aria-expanded="false" aria-controls="inventory">
                <span class="menu-title">Inventory</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-domain"></i>
              </a>
              <div class="collapse" id="inventory">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="/asset/asset-tags">Asset Tag List</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/asset/assignment">Assets Assignment</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/asset/service">Service Asset List</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/asset/dispose">Dispose Assets</a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" data-bs-toggle="collapse" href="#staff-req" aria-expanded="false" aria-controls="staff-req">
                <span class="menu-title">Staff Request</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-account-tie"></i>
              </a>
              <div class="collapse" id="staff-req">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item">
                    <a class="nav-link" href="/staff/service-request">Service Request List</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/staff/dispose-request">Dispose Request List</a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/pic/adjustment">
                <span class="menu-title">Adjustment</span>
                <i class="mdi mdi-swap-horizontal menu-icon"></i>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="/logout">
                <span class="menu-title">Logout</span>
                <i class="mdi mdi-logout menu-icon"></i>
              </a>
            </li>
            @endif
          </ul>
        </nav>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> @yield('title')
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>
            <div class="row">
              @yield('content')
            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2026 Hafid, Andi, Wahyu, Wahyudhya, Syabid. All rights reserved.</span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{asset('template/dist/assets/vendors/js/vendor.bundle.base.js')}}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{asset('template/dist/assets/vendors/chart.js/chart.umd.js')}}"></script>
    <script src="{{asset('template/dist/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{asset('template/dist/assets/js/off-canvas.js')}}"></script>
    <script src="{{asset('template/dist/assets/js/misc.js')}}"></script>
    <script src="{{asset('template/dist/assets/js/settings.js')}}"></script>
    <script src="{{asset('template/dist/assets/js/todolist.js')}}"></script>
    <script src="{{asset('template/dist/assets/js/jquery.cookie.js')}}"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="{{asset('template/dist/assets/js/dashboard.js')}}"></script>
    <!-- End custom js for this page -->
  </body>
</html>