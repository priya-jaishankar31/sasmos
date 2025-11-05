<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu">

            <style>
                .skin-blue .treeview-menu>li.active>a {
                    background-color: #186ab3 !important;
                    margin: 8px 0 8px 32px !important;
                    border-radius: 10px !important;
                }

                .skin-blue .treeview-menu>li.active>a span font {
                    color: #fff !important;
                }
            </style>

            <li class="{{ (Route::current()->uri() == 'buyer/dashboard') ? 'active' : ''  }}"><a href="{{ url('buyer/dashboard') }}" data-tooltip="Dashboard" class="tooltip-trigger"><i class="fa fa-home"></i> <span>Dashboard</span></a></li>



            {{-- <li class="treeview {{ (Route::current()->uri() == 'buyer/purchase_orders' || Route::current()->uri() == 'buyer/purchase_orders') ? 'active' : ''  }}">--}}
            {{-- <a href="#">--}}
            {{-- <i class="fa fa-plane"></i> <span>Purchase Order</span><i class="fa fa-angle-left pull-right"></i>--}}
            {{-- </a>--}}
            {{-- <ul class="treeview-menu">--}}
            {{-- <li class="{{ (Route::current()->uri() == 'buyer/purchase_orders') ? 'active' : ''  }}"><a href="{{ url('buyer/purchase_orders') }}"><span>Acknowledge & Confirm<br>Date</span></a></li>--}}
            {{-- </ul>--}}
            {{-- </li>--}}

            {{-- <li class="treeview {{ (Route::current()->uri() == 'buyer/asn_order' || Route::current()->uri() == 'buyer/asn_order') ? 'active' : ''  }}">--}}
            {{-- <a href="#">--}}
            {{-- <i class="fa fa-shopping-bag"></i> <span>Material Despatch<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Request</span><i class="fa fa-angle-left pull-right"></i>--}}
            {{-- </a>--}}
            {{-- <ul class="treeview-menu">--}}
            {{-- <li class="{{ (Route::current()->uri() == 'buyer/asn_order') ? 'active' : ''  }}"><a href="{{ url('buyer/asn_order') }}"><span>Confirm ASN</span></a></li>--}}
            {{-- </ul>--}}
            {{-- </li>--}}



            <li class="treeview {{ (Route::current()->uri() == 'buyer/purchase_orders'|| Route::current()->uri() == 'buyer/viewpo') ? 'active menu-open' : '' }}">
                <a href="#" class="parent-link tooltip-trigger" data-tooltip="Purchase > Acknowledge & Confirm Date">
                     <i class="fa fa-shopping-cart"></i>
                    <span>Purchase Order</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>

                <ul class="treeview-menu" style="{{ (Route::current()->uri() == 'buyer/purchase_orders') ? 'display:block;' : '' }}">
                    <li class="{{ (Route::current()->uri() == 'buyer/purchase_orders') ? 'active' : '' }}">
                        <a href="{{ url('buyer/purchase_orders') }}">
                            <span style="color:black;">Acknowledge & <br>Confirm Date</span>
                        </a>
                    </li>
                </ul>
            </li>

            <style>
                .js-tooltip {
                    position: absolute;
                    background: #333;
                    color: #fff;
                    padding: 6px 10px;
                    border-radius: 4px;
                    font-size: 12px;
                    white-space: nowrap;
                    z-index: 999999;
                    opacity: 0;
                    transition: opacity 0.2s;
                    pointer-events: none;
                }

                .js-tooltip.show {
                    opacity: 1;
                }
            </style>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    // Sidebar toggle logic
                    document.querySelectorAll(".parent-link").forEach(function(link) {
                        link.addEventListener("click", function(e) {
                            let body = document.body;

                            // If sidebar is collapsed (icon-only) → go to page
                            if (body.classList.contains("sidebar-collapse")) {
                                window.location.href = "{{ url('buyer/purchase_orders') }}";
                            } else {
                                // Expanded mode → just toggle menu-open
                                e.preventDefault();
                                let parentLi = this.closest(".treeview");
                                parentLi.classList.toggle("menu-open");
                            }
                        });
                    });

                    // Tooltip logic (only when sidebar collapsed)
                    document.querySelectorAll(".tooltip-trigger").forEach(el => {
                        let tooltip;

                        el.addEventListener("mouseenter", function() {
                            if (!document.body.classList.contains("sidebar-collapse")) return;

                            tooltip = document.createElement("div");
                            tooltip.className = "js-tooltip";
                            tooltip.innerHTML = el.getAttribute("data-tooltip");
                            document.body.appendChild(tooltip);

                            const rect = el.querySelector("i").getBoundingClientRect();
                            tooltip.style.top = rect.top + window.scrollY - tooltip.offsetHeight - 8 + "px";
                            tooltip.style.left = rect.left + "px";

                            requestAnimationFrame(() => tooltip.classList.add("show"));
                        });

                        el.addEventListener("mousemove", function() {
                            if (tooltip) {
                                const rect = el.querySelector("i").getBoundingClientRect();
                                tooltip.style.top = rect.top + window.scrollY - tooltip.offsetHeight - 8 + "px";
                                tooltip.style.left = rect.left + "px";
                            }
                        });

                        el.addEventListener("mouseleave", function() {
                            if (tooltip) {
                                tooltip.remove();
                                tooltip = null;
                            }
                        });
                    });
                });
            </script>




            <li class="treeview {{ (Route::current()->uri() == 'buyer/asn_order' || Route::current()->uri() == 'buyer/viewmdr_asn') ? 'active menu-open' : '' }}">
                <a href="#"
                    class="parent-link tooltip-trigger"
                    data-tooltip="Material Despatch > Confirm ASN"
                    data-href="{{ url('buyer/asn_order') }}">
                    <i class="fa fa-plane"></i>
                    <span>Material<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Despatch&nbsp;Request</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>

                <ul class="treeview-menu" style="{{ (Route::current()->uri() == 'buyer/asn_order') ? 'display:block;' : '' }}">
                    <li class="{{ (Route::current()->uri() == 'buyer/asn_order') ? 'active' : '' }}">
                        <a href="{{ url('buyer/asn_order') }}">
                            <span style="color:black;">Confirm ASN</span>
                        </a>
                    </li>
                </ul>
            </li>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    document.querySelectorAll(".parent-link").forEach(function(link) {
                        link.addEventListener("click", function(e) {
                            let body = document.body;
                            let parentLi = this.closest(".treeview");
                            let targetUrl = this.dataset.href; // <-- link defined in data-href

                            if (body.classList.contains("sidebar-collapse")) {
                                // Sidebar collapsed → go directly to page
                                if (targetUrl) {
                                    window.location.href = targetUrl;
                                }
                            } else {
                                // Sidebar expanded → toggle submenu
                                e.preventDefault();
                                parentLi.classList.toggle("menu-open");
                            }
                        });
                    });
                });
            </script>




            <li class="{{ (Route::current()->uri() == 'buyer/logout') ? 'active' : ''  }}"><a href="{{ url('buyer/logout') }}"  class="tooltip-trigger" data-tooltip="Logout"><i class="fa fa-lock"></i><span>Logout</span></a></li>

        </ul>
    </section>
    <!-- /.sidebar -->
</aside>