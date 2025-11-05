<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">

        <li class="{{ (Route::current()->uri() == 'admin/dashboard') ? 'active' : ''  }}"><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i><span>Dashboard</span></a></li>
          <li class="{{ (Route::current()->uri() == 'admin/vendorusers') ? 'active' : ''  }}"><a href="{{ url('admin/vendorusers') }}"><i class="fa fa-user"></i><span>Vendor Master</span></a></li>
          <li class="{{ (Route::current()->uri() == 'admin/buyerusers') ? 'active' : ''  }}"><a href="{{ url('admin/buyerusers') }}"><i class="fa fa-user"></i><span>Buyer Master</span></a></li>
          <li class="{{ (Route::current()->uri() == 'admin/announcement') ? 'active' : ''  }}"><a href="{{ url('admin/announcement') }}"><i class="fa fa-share"></i><span>Announcement</span></a></li>
          <li class="{{ (Route::current()->uri() == 'admin/qa') ? 'active' : ''  }}"><a href="{{ url('admin/qa') }}"><i class="fa fa-gear"></i><span>Quick Source</br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Setting</span></a></li>


{{--          <li class="treeview {{ (Route::current()->uri() == 'buyer/purchase_orders' || Route::current()->uri() == 'buyer/purchase_orders') ? 'active' : ''  }}">--}}
{{--            <a href="#">--}}
{{--              <i class="fa fa-plane"></i> <span>Purchase Order</span><i class="fa fa-angle-left pull-right"></i>--}}
{{--            </a>--}}
{{--            <ul class="treeview-menu">--}}
{{--              <li class="{{ (Route::current()->uri() == 'buyer/purchase_orders') ? 'active' : ''  }}"><a href="{{ url('buyer/purchase_orders') }}"><span>Acknowledge & Confirm<br>Date</span></a></li>--}}
{{--            </ul>--}}
{{--          </li>--}}

{{--           <li class="treeview {{ (Route::current()->uri() == 'buyer/asn_order' || Route::current()->uri() == 'buyer/asn_order') ? 'active' : ''  }}">--}}
{{--            <a href="#">--}}
{{--              <i class="fa fa-shopping-bag"></i> <span>Material Despatch<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Request</span><i class="fa fa-angle-left pull-right"></i>--}}
{{--            </a>--}}
{{--            <ul class="treeview-menu">--}}
{{--              <li class="{{ (Route::current()->uri() == 'buyer/asn_order') ? 'active' : ''  }}"><a href="{{ url('buyer/asn_order') }}"><span>Confirm ASN</span></a></li>--}}
{{--            </ul>--}}
{{--          </li>--}}



          <li class="{{ (Route::current()->uri() == 'admin/logout') ? 'active' : ''  }}"><a href="{{ url('admin/logout') }}"><i class="fa fa-lock"></i><span>Logout</span></a></li>

      </ul>
    </section>
    <!-- /.sidebar -->
</aside>
