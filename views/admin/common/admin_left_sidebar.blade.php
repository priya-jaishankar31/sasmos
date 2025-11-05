<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">

        <li class="{{ (Route::current()->uri() == 'admin/dashboard') ? 'active' : ''  }}"><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i><span>Dashboard</span></a></li>



          <li class="treeview {{ (Route::current()->uri() == 'vendor/purchase-orders' || Route::current()->uri() == 'vendor/purchase-orders') ? 'active' : ''  }}">
            <a href="#">
              <i class="fa fa-plane"></i> <span>Purchase Order</span><i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu">
              <li class="{{ (Route::current()->uri() == 'vendor/purchase_orders') ? 'active' : ''  }}"><a href="{{ url('vendor/purchase_orders') }}"><span>Purchase Orders</span></a></li>
            </ul>
          </li>
          <li class="treeview {{ (Route::current()->uri() == 'vendor/asn_order' || Route::current()->uri() == 'vendor/asn_order') ? 'active' : ''  }}">
            <a href="#">
              <i class="fa fa-shopping-bag"></i> <span>MDR-ASN Order</span><i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu">
              <li class="{{ (Route::current()->uri() == 'vendor/asn_order') ? 'active' : ''  }}"><a href="{{ url('vendor/asn_order') }}"><span>MDR-Asn Order</span></a></li>
            </ul>
          </li>

          <li class="{{ (Route::current()->uri() == 'admin/logout') ? 'active' : ''  }}"><a href="{{ url('admin/logout') }}"><i class="fa fa-lock"></i><span>Logout</span></a></li>

      </ul>
    </section>
    <!-- /.sidebar -->
</aside>