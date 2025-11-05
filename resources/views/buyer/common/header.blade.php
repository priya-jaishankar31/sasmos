<header class="main-header">
    <!-- Logo -->

  <style>
    .main-header .sidebar-toggle {
        margin-top: 6px !important;
        margin-left: 10px !important;
    }

    .logo-title-sidebar {
        color: #186ab3 !important;
        font-size: 36px !important;
        text-transform: uppercase;
    }

    .sidebar-mini.sidebar-collapse .main-header .logo-title-sidebar {
        display: none !important;
    }

    /* .sidebar-mini.sidebar-collapse .main-header .logo {
        width: 215px !important;
    } */

    .sidebar-mini.sidebar-collapse .main-header .logo>.logo-mini {
        margin: 0 !important;
    }

    .home-btn-top {
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 16px;
        background: #337bbbf5;
        padding: 8px !important;
        border-radius: 8px;
        color: #fff !important;
    }

    .go-to-home-btn {
        margin-right: 0 !important;
        width: 100%;
        background: #186ab3 !important;
        color: #fff !important;
        margin-top: 10px !important;
    }

    .navbar-static-top {
        display: flex;
        justify-content: space-between;
    }
</style>

    <!-- Logo -->
{{--    <a href="{{URL::to('https://sasmos.com')}}" class="logo logo-title-sidebar" target="_blank">--}}
{{--        <h2 style="margin-top: 20px !important;--}}
{{--    margin-bottom: 0 !important;--}}
{{--    font-size: 22px;--}}
{{--    font-weight: 700;">Buyer Portal</h2>--}}
{{--    </a>--}}

 <a href="https://sasmos.com/" class="logo" target="_blank">
        <span class="logo-mini">
          <img src="../images/logo.png" alt="Logo" style="height: 40px;">
        </span>
            <span class="logo-lg">
          <img src="../images/logo.png" alt="Logo"  >
        </span>
        </a>

    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">

    <div style="width: 100%;display: flex;align-items: center;">

 <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>
        <a href="" style="max-width: fit-content; margin-left: 50px;  background: transparent !important;  !important;">

        </a>
        <h3 class="box-title" style="margin: 0;">
            <span style="color: #186ab3;;"><h3><strong>BUYER PORTAL</strong></h3></span>
        </h3>

        <a href="" style="max-width: fit-content; margin-left: 80px;  background: transparent !important;  !important;">


        <a href="{{ url('buyer/dashboard') }}" class="btn btn-default btn-flat go-to-home-btn"  style="color: #186ab3 !important;max-width: fit-content; margin-left: 5px;     @if(Route::current()->uri() == 'buyer/dashboard')    background: #e2f1ff !important; @else background: #ffffff !important; @endif     border: 3px solid #186ab321 !important;display: flex;flex-direction: column;    margin-top: 0px !important;">
                       <i class="fa fa-home"></i> Dashboard
                    </a>

          <a href="{{ url('buyer/purchase_orders') }}" class="btn btn-default btn-flat go-to-home-btn"  style="color: #186ab3 !important;max-width: fit-content; margin-left: 5px;      @if(Route::current()->uri() == 'buyer/purchase-orders' || Route::current()->uri() == 'buyer/viewpo' || Route::current()->uri() == 'buyer/postatus'  || Route::current()->uri() == 'buyer/purchase_orders')    background: #e2f1ff !important; @else background: #ffffff !important; @endif       border: 3px solid #186ab321 !important;display: flex;flex-direction: column;    margin-top: 0px !important;">
                        <i class="fa fa-shopping-cart"></i> Purchase Order
                    </a>
                    <a href="{{ url('buyer/asn_order') }}" class="btn btn-default btn-flat go-to-home-btn"  style="color: #186ab3 !important;max-width: fit-content; margin-left: 5px;      @if(Route::current()->uri() == 'buyer/asn_order' || Route::current()->uri() == 'buyer/viewmdr_asn')    background: #e2f1ff !important; @else background: #ffffff !important; @endif     border: 3px solid #186ab321 !important;display: flex;flex-direction: column;    margin-top: 0px !important;">
                     <i class="fa fa-plane"></i> Material Despatch Request
                    </a>
        </a>

        <a href="{{ url('buyer/quicksource') }}" class="btn btn-default btn-flat go-to-home-btn"  style="color: #186ab3 !important;max-width: fit-content; margin-left: 5px;      @if(Route::current()->uri() == 'buyer/quicksource' )    background: #e2f1ff !important; @else background: #ffffff !important; @endif       border: 3px solid #186ab321 !important;display: flex;flex-direction: column;    margin-top: 0px !important;">
            <i class="fa fa-shopping-bag"></i> Quick Sourcing
        </a>

    </div>




        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav d-flex align-items-center" style="display: flex; align-items: center;gap: 5px;">



                <li class="dropdown user user-menu">

                    <a href="logout" class="btn btn-default btn-flat go-to-home-btn" style="color: #212121 !important;background: transparent !important;font-size: 14px !important;">
                        <i class="fa fa-sign-out"></i> Logout
                    </a>
                    <ul class="dropdown-menu">
                        <li class="user-header">
                            <img src="../backend/dist/img/Supplier1.png" alt="Vendor" class="img-circle">
                            <p>
                                <!-- Optional text here -->
                            </p>
                        </li>
                        <li class="user-footer">
                            <div class="">
                                <a href="{{ url('vendor/dashboard') }}" class="home-btn-top go-to-home-btn" style="color: #fff !important;"><i class="fa fa-home"></i><span>Home</span></a>
                            </div>
                            <div class="">
                                <a href="{{URL::to('/')}}/vendor/logout" class="btn btn-default btn-flat go-to-home-btn">
                                    Sign out
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
<div class="flash-container">
    @if(Session::has('message'))
        <div class="alert {{ Session::get('alert-class') }} text-center" style="margin-bottom:0px;" role="alert">
            {{ Session::get('message') }}
            <a href="#" style="float:right;" class="alert-close" data-dismiss="alert">&times;</a>
        </div>
    @endif
    <div class="alert alert-success text-center" id="success_message_div" style="margin-bottom:0px;display:none;" role="alert">
        <a href="#" style="float:right;" class="alert-close" data-dismiss="alert">&times;</a>
        <p id="success_message"></p>

    </div>
    <div class="alert alert-danger text-center" id="error_message_div" style="margin-bottom:0px;display:none;" role="alert">
        <p><a href="#" style="float:right;" class="alert-close" data-dismiss="alert">&times;</a></p>
        <p id="error_message"></p>
    </div>
</div>

