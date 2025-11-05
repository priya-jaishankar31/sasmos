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



            <li class="{{ (Route::current()->uri() == 'vendor/dashboard') ? 'active' : ''  }}"><a href="{{ url('vendor/dashboard') }}" data-tooltip="Dashboard" class="tooltip-trigger"> <i class="fa fa-home"></i>   <span>Dashboard</span></a></li>



            <li class="treeview {{ (Route::current()->uri() == 'vendor/purchase-orders' || Route::current()->uri() == 'vendor/viewpo' || Route::current()->uri() == 'vendor/purchase_orders') ? 'active menu-open' : '' }}">
                <a href="#" class="parent-link tooltip-trigger" data-tooltip="Purchase > Acknowledge & Confirm Date">
                   <i class="fa fa-shopping-cart"></i>
                    <span>Purchase Order</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>

                <ul class="treeview-menu" style="{{ (Route::current()->uri() == 'vendor/purchase-orders' || Route::current()->uri() == 'vendor/viewpo' || Route::current()->uri() == 'vendor/purchase_orders') ? 'display:block;' : '' }}">
                    <li class="{{ (Route::current()->uri() == 'vendor/purchase_orders') ? 'active' : '' }}">
                        <a href="{{ url('vendor/purchase_orders') }}">
                            <span>Acknowledge & <br>Confirm Date</span>
                        </a>
                    </li>
                </ul>
            </li>
 

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const triggers = document.querySelectorAll(".tooltip-trigger");

                    triggers.forEach(el => {
                        let tooltip;

                        el.addEventListener("mouseenter", function(e) {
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

                        el.addEventListener("mousemove", function(e) {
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

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    document.querySelectorAll(".parent-link").forEach(function(link) {
                        link.addEventListener("click", function(e) {
                            let body = document.body;

                            // If sidebar is collapsed (icon-only) → go to page
                            if (body.classList.contains("sidebar-collapse")) {
                                window.location.href = "{{ url('vendor/purchase_orders') }}";
                            } else {
                                // Expanded mode → just toggle menu-open
                                e.preventDefault();
                                let parentLi = this.closest(".treeview");
                                parentLi.classList.toggle("menu-open");
                            }
                        });
                    });
                });
            </script>



            <li class="treeview {{ (Route::current()->uri() == 'vendor/asn_order' || Route::current()->uri() == 'vendor/viewmdr_asn') ? 'active menu-open' : '' }}">
                <a href="#" class="parent-link-asn tooltip-trigger" data-tooltip="Material Despatch Request > Confirm ASN">
                    <i class="fa fa-plane"></i>
                    <span>Material<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Despatch&nbsp;Request</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>

                <ul class="treeview-menu" style="{{ (Route::current()->uri() == 'vendor/asn_order') ? 'display:block;' : '' }}">
                    <li class="{{ (Route::current()->uri() == 'vendor/asn_order') ? 'active' : '' }}">
                        <a href="{{ url('vendor/asn_order') }}">
                            <span>
                                <font>Confirm ASN</font>
                            </span>
                        </a>
                    </li>
                </ul>
            </li>

            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    // Material Despatch Request parent
                    document.querySelectorAll(".parent-link-asn").forEach(function(link) {
                        link.addEventListener("click", function(e) {
                            let body = document.body;

                            if (body.classList.contains("sidebar-collapse")) {
                                window.location.href = "{{ url('vendor/asn_order') }}";
                            } else {
                                e.preventDefault();
                                let parentLi = this.closest(".treeview");
                                parentLi.classList.toggle("menu-open");
                            }
                        });
                    });
                });
            </script>

            <li class="{{ (Route::current()->uri() == 'vendor/logout') ? 'active' : ''  }}" ><a href="{{ url('vendor/logout') }}"  class="tooltip-trigger" data-tooltip="Logout"><i class="fa fa-lock"></i><span>Logout</span></a></li>

        </ul>
    </section>
    <!-- /.sidebar -->
</aside>