<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>VIKING</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{asset('viking_icon.png')}}" rel="icon">
  <link href="{{asset('viking_icon.png')}}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/quill/quill.snow.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/quill/quill.bubble.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/simple-datatables/style.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Template Main CSS File -->
  <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">


</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{url('/admin/dashboard')}}" class="logo d-flex align-items-center">
        <img src="{{asset('viking.png')}}" alt="">
        <!-- <span class="d-none d-lg-block">VIKING</span> -->
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <!-- <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div> -->
    <!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number">{{$sortedData2->count()}}</span>
          </a><!-- End Notification Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
            <li class="dropdown-header">
              @lang('public.You_have') {{$sortedData2->count()}} @lang('Unseen_orders')
              <a href="{{ route('dashboard') }}#order"><span class="badge rounded-pill bg-primary p-2 ms-2">@lang('public.View_all')</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            @foreach($sortedData as $item)
            <li class="notification-item">
              <i class="bi bi-check-circle text-success"></i>
              <div>
                <h4>{{$item->user->email}}</h4>
                <p>
                  @php
                  $encrypted_id = Crypt::encryptString($item->id);
                  @endphp
                  @if ($item instanceof App\Models\Confeg_pdf)
                  <a href="{{url('admin/Confegration/Order')}}">@lang('public.Uploaded_Confegration')</a>
                  @elseif ($item instanceof App\Models\Immediately_orders)
                  <a href="/admin/Immediately/Order/Details/{{$encrypted_id}}">@lang('public.Immediately')</a>
                  @elseif ($item instanceof App\Models\Inquiry_data)
                  <a href="/admin/Inquiry/Order/Details/{{$encrypted_id}}">@lang('public.Inquiry_Request')</a>
                  @elseif ($item instanceof App\Models\v_room_order)
                  <a href="/admin/V-Room/Order/Details/{{$encrypted_id}}">@lang('public.V-Room')</a>
                  @elseif ($item instanceof App\Models\After_sales_order)
                  <a href="/admin/Service/Order/Details/{{$encrypted_id}}">@lang('public.After_Sales_Service')</a>
                  @elseif ($item instanceof App\Models\Confeg_order)
                  <a href="/admin/Confegration/Order/Details/{{$encrypted_id}}">@lang('public.Confegration_Orders')</a>
                  @endif
                </p>
                <p>{{ $item->created_at->diffForHumans() }}</p>
              </div>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            @endforeach

            <li class="dropdown-footer">
              <a href="{{ route('dashboard') }}#order">@lang('public.Show_all_notifications')</a>
            </li>
          </ul><!-- End Notification Dropdown Items -->

        </li><!-- End Notification Nav -->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-chat-left-text"></i>
            <span class="badge bg-success badge-number">{{ $today_mails->count() }}</span>
          </a><!-- End Messages Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
            <li class="dropdown-header">
              @lang('public.You_have') {{ $today_mails->count() }} @lang('public.new_messages');
              <a href="{{ route('dashboard') }}#mail"><span class="badge rounded-pill bg-primary p-2 ms-2">@lang('public.View_all')</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            @foreach($today_mails as $item)
            <li class="message-item">
              <a href="#">
                <img src="assets/img/messages-3.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>{{$item->email}}</h4>
                  <!-- <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p> -->
                  <p>{{ $item->created_at->diffForHumans() }}</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            @endforeach
            <li class="dropdown-footer">
              <a href="{{ route('dashboard') }}#mail">@lang('public.Show_all_messages')</a>
            </li>

          </ul><!-- End Messages Dropdown Items -->

        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="https://t4.ftcdn.net/jpg/02/27/45/09/360_F_227450952_KQCMShHPOPebUXklULsKsROk5AvN6H1H.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{auth()->user()->name}}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{auth()->user()->name}}</h6>
              <span>Admin</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <select id="basic" class="form-control selectpicker show-tick form-control" onchange="location = this.value;">
                <option value="/locale/en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>EN</option>
                <option value="/locale/ar" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>AR</option>
              </select>
            </li>

            <!-- <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li> -->

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{url('/logout')}}">
                <i class="bi bi-box-arrow-right"></i>
                <span>@lang('public.Logout')</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as == $role)
    <a class="nav-link" href="{{url('/admin/dashboard')}}">
        <i class="bi bi-grid"></i>
        <span>@lang('public.Dashboard')</span>
    </a>
@else
    <a class="nav-link isDisabled" href="javascript:void(0);" onclick="showAlert()">
        <i class="bi bi-grid"></i>
        <span>@lang('public.Dashboard')</span>
    </a>
@endif
      </li>
      <script>
        function showAlert() {
          alert("@lang('public.errorAlert')!");
        }
      </script>

      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link " href="{{url('/admin/Brand/list')}}">
          <i class="bi bi-tag-fill"></i>
          <span>@lang('public.Brand_List')</span>
        </a>
        @else
        <a class="nav-link " href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-tag-fill"></i>
          <span>@lang('public.Brand_List')</span>
        </a>
        @endif
      </li>
      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link " href="{{url('/admin/configratin/list')}}">
          <i class="bi bi-grid-3x3-gap"></i>
          <span>@lang('public.Confegration_Brand')</span>
        </a>
        @else
        <a class="nav-link " href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-grid-3x3-gap"></i>
          <span>@lang('public.Confegration_Brand')</span>
        </a>
        @endif
      </li>

      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link " href="{{url('/admin/cars/list')}}">
          <i class="bx bxs-car-garage"></i>
          <span>@lang('public.Car_List')</span>
        </a>
        @else
        <a class="nav-link " href="javascript:void(0);" onclick="showAlert()">
          <i class="bx bxs-car-garage"></i>
          <span>@lang('public.Car_List')</span>
        </a>
        @endif
      </li>

      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link " href="{{url('/admin/add/new/car')}}">
          <i class="bi bi-car-front"></i>
          <span>@lang('public.Add_New_Car')</span>
        </a>
        @else
        <a class="nav-link " href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-car-front"></i>
          <span>@lang('public.Add_New_Car')</span>
        </a>
        @endif
      </li>

      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link " href="{{url('/admin/User/List')}}">
          <i class="ri-account-pin-circle-fill"></i>
          <span>@lang('public.Users')</span>
        </a>
        @else
        <a class="nav-link " href="javascript:void(0);" onclick="showAlert()">
          <i class="ri-account-pin-circle-fill"></i>
          <span>@lang('public.Users')</span>
        </a>
        @endif
      </li>

      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('admin/Mails/Reports')}}">
          <i class="ri-mail-settings-fill"></i>
          <span>@lang('public.Mails_Report')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="ri-mail-settings-fill"></i>
          <span>@lang('public.Mails_Report')</span>
        </a>
        @endif
      </li>

      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('/admin/top/selling/report')}}">
          <i class="bi bi-file-bar-graph-fill"></i>
          <span>@lang('public.Top_Selling_Reports')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-file-bar-graph-fill"></i>
          <span>@lang('public.Top_Selling_Reports')</span>
        </a>
        @endif
      </li>
      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('admin/Confegration/Order')}}">
          <i class="bi bi-filetype-pdf"></i>
          <span>@lang('public.Uploaded_Confegration')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-filetype-pdf"></i>
          <span>@lang('public.Uploaded_Confegration')</span>
        </a>
        @endif
      </li>
      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('admin/Confegrations/Order/Data')}}">
          <i class="bx bx-export"></i>
          <span>@lang('public.Confegration_Order')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="bx bx-export"></i>
          <span>@lang('public.Confegration_Order')</span>
        </a>
        @endif
      </li>
      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('admin/Immedatly/Order')}}">
          <i class="bi bi-lightning-fill"></i>
          <span>@lang('public.Immedatly_Order')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-lightning-fill"></i>
          <span>@lang('public.Immedatly_Order')</span>
        </a>
        @endif
      </li>
      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('admin/V-Room/Order')}}">
          <i class="bi bi-gem"></i>
          <span>@lang('public.V-Room_Order')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-gem"></i>
          <span>@lang('public.V-Room_Order')</span>
        </a>
        @endif
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{url('admin/add/new/shipping/request')}}">
          <i class="bi bi-box"></i>
          <span>@lang('public.AddNewShippment')</span>
        </a>

      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{url('admin/shipping/data')}}">
          <i class="bi bi-truck"></i>
          <span>@lang('public.Shippment_Order')</span>
        </a>

      </li>
      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('admin/Inquiry/Request')}}">
          <i class="bi bi-question-circle"></i>
          <span>@lang('public.Inquiry_Request')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-question-circle"></i>
          <span>@lang('public.Inquiry_Request')</span>
        </a>
        @endif
      </li>
      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('admin/After/Sales/Services')}}">
          <i class="bi bi-wrench"></i>
          <span>@lang('public.After_Sales_Service')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-wrench"></i>
          <span>@lang('public.After_Sales_Service')</span>
        </a>
        @endif
      </li>
      <li class="nav-item">
      @if(auth()->check() && auth()->user()->role_as === $role)
        <a class="nav-link" href="{{url('admin/login/info')}}">
          <i class="bi bi-lock-fill"></i>
          <span>@lang('public.LoginHistory')</span>
        </a>
        @else
        <a class="nav-link" href="javascript:void(0);" onclick="showAlert()">
          <i class="bi bi-lock-fill"></i>
          <span>@lang('public.LoginHistory')</span>
        </a>
        @endif
      </li>
      <!-- End Blank Page Nav -->

    </ul>

  </aside>

  @yield("layout")

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>VIKING</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
      Designed by <a href="#">icanforsoftware</a>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
  <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('assets/vendor/chart.js/chart.umd.js')}}"></script>
  <script src="{{asset('assets/vendor/echarts/echarts.min.js')}}"></script>
  <script src="{{asset('assets/vendor/quill/quill.min.js')}}"></script>
  <script src="{{asset('assets/vendor/simple-datatables/simple-datatables.js')}}"></script>
  <script src="{{asset('assets/vendor/tinymce/tinymce.min.js')}}"></script>
  <script src="{{asset('assets/vendor/php-email-form/validate.js')}}"></script>

  <!-- Template Main JS File -->
  <script src="{{asset('assets/js/main.js')}}"></script>

</body>

</html>