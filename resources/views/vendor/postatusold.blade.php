@extends('admin.template')
@section('main')
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


  {{-- <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>--}}
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

  <link href="https://cdn.datatables.net/v/dt/dt-1.13.4/datatables.min.css" rel="stylesheet" />
  <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">


  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <style>
    #suggestions {
      border: 1px solid #ccc;
      max-height: 150px;
      overflow-y: auto;
      width: 250px;

    }
  </style>
  <style>
    input {
      padding: 8px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 4px;
      text-align: center;
    }

    .ms-dropdown {
      position: relative;
      width: 250px;
      font-family: Arial, sans-serif;
    }

    .dropdown-btn {
      padding: 10px;
      background: #f0f0f0;
      border: 1px solid #ccc;
      cursor: pointer;
      text-align: center;
      border-radius: 5px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      width: 100%;
      background: white;
      border: 1px solid #ccc;
      box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      border-radius: 5px;
      padding: 10px;
    }

    .dropdown-content input[type="text"] {
      width: 100% !important;
      padding: 5px;
      margin-bottom: 5px;
      border: 1px solid #ccc;
      border-radius: 3px;
    }

    .ms-dropdown.open .dropdown-content {
      display: block;
    }

    .dropdown-content label {
      display: block;
      padding: 5px;
      cursor: pointer;
    }

    .dropdown-content label:hover {
      background-color: #f0f0f0;
    }

    .dropdown-content input {
      width: unset !important;
    }

    table {
      border: 1px solid #dfdfdf;
    }

    thead th {
      font-size: 16px;
      color: #000000 !important;
      font-weight: 900;
    }

    .filtersection {
      border: 3px solid green;
      /* Green border */
      border-radius: 10px;
      /* Rounded corners */
      background-color: lightyellow;
      /* Background colour */
      padding: 15px;
      width: 250px;
    }
  </style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">


    <!-- Main content -->
    <section class="content">



      <div class="row">
        <div class="col-md-12">

          <!-- LINE CHART -->
          <div class="box box-info">
            <div class="box-header with-border">
              <div class="row">
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                  <h3 class="box-title">Purchase Order </h3>
                  <h5 style="margin-top: -18px;margin-left:150px;">>     Acknowledge & Confirm Date</h5>
                </div>
                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                  <h4 class="box-title"><font color="blue" >Status:</font> </h4>

              </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <h5 class="box-title"><font color="orange" >{{$status}}</font> </h5>

                </div>


                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                  <button class="btn btn-warning btn-sm" id="filtershowbtn" style="margin-top: 30px;" onclick="showfilter()">Show Filter</button>
                  <button class="btn btn-info btn-sm" id="filterhidebtn" style="margin-top: 30px;display:none;" onclick="hidefilter()">Hide Filter</button>
                </div>
                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                  <button class="btn btn-success" style="background-color: #9FAFD1;" onclick="history.back()" >Back</button>
                </div>
                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">

                </div>


              </div>
              <div style="height:10px;"></div>

              <form name="hi" method="post" enctype="multipart/form-data" action="purchase_orders">
                <div class="container" id="filtersection" >
                  <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Purchase Order Number</strong></label>
                      <select class="form-control" id="ponos" value="pono" name="pono" onchange="getpoversion(this.value);"   aria-label="Default select example">
                        <option value="">--------Select Po-------</option>
                        @foreach ($recordlistnew as $list)
                          <option value="{{$list->number}}"> {{$list->number}}</option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Purchase Order Date</strong></label>
                      <input type="text" id="dateRangepo" name="podate" placeholder="Select From Date → To Date" class="ms-2 form-control w-auto">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Delivery Date at Plant</strong></label>
                      <input type="text" id="dateRangerm" name="podateRangerm" placeholder="From Date → To Date" class="ms-2 form-control w-auto">

                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Delivery Date at Plant(Weekly)</strong></label>
                      <input type="text" id="dateRangeconsolid" name="dateRangeconsolid" placeholder="From Date → To Date" class="ms-2 form-control w-auto">
                    </div>


                  </div>
                  <div style="height: 5px;"></div>
                  <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Confirmation Date Accepted by Buyer</strong></label>
                      <input type="text" id="dateRangeconfirm" name="dateRangeconfirm"  placeholder="From Date → To Date" class="ms-2 form-control w-auto">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">

                      <label for="inputSelectCountry" class="form-label"><strong>Deliver To Address / Plant</strong></label>
                      <select class="form-control" id="deliveryaddress"  name="deliveryaddress"    aria-label="Default select example">
                        <option value="">--------Select Address / Plant-------</option>
                        @foreach ($purlist as $list)
                          <option value="{{$list->purorg}}"> {{$list->purorg}}</option>
                        @endforeach
                      </select>


                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Purchase Order Category</strong></label>
                      <select class="form-control" id="category"  name="category" aria-label="Default select example">
                        <option value="">--All Category--</option>
                        <option value="0">Standard</option>
                        <option value="3">Subcontract</option>
                        <option value="9">Service</option>
                        <option value="1">Return</option>
                        <option value="1">Asset</option>

                      </select>






                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Po Version</strong></label>
                      <div id="versionresult"></div>



                    </div>
                  </div>
                  <div style="height: 5px;"></div>
                  <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Material</strong></label>
                      <select class="form-control"  id="materials" name="materials"    aria-label="Default select example">
                        <option value="">--------Select Material-------</option>
                        @foreach ($materiallist as $list)
                          <option value="{{$list->material_code}}">{{$list->material_code}}-{{$list->shor_text}}</option>
                        @endforeach
                      </select>


                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Purchase Order Status</strong></label><br>
                      <select class="form-control" name="postatus" aria-label="Default select example">
                        <option value="">--All Status--</option>
                        <option value="PO Acknowledgement Pending By Vendor">PO Acknowledgement Pending By Vendor</option>
                        <option value="PO Acknowledged By Vendor">PO Acknowledged By Vendor</option>
                        <option value="Vendor To Update PO Delivery Date">Vendor To Update PO Delivery Date</option>
                        <option value="Buyer to Confirm / Accept PO Delivery Date">Buyer to Confirm / Accept PO Delivery Date</option>
                        <option value="PO Confirmed By Buyer">PO Confirmed By Buyer</option>

                      </select>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>View</strong></label><br>
                      <select class="form-control" name="view" aria-label="Default select example">
                        <option value="all">All PO's</option>
                        <option value="3month">3 Month PO's</option>


                      </select>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <button type="submit" class="btn btn-warning btn-sm" style="margin-top: 30px;">Filter</button><button type="button" class="btn btn-info btn-sm" style="margin-top: 30px; margin-left: 10px;" onclick="resetForm();">Reset</button>
                    </div>


                  </div>
                </div>
              </form>


              <div style="height: 10px;"></div>
              <div class="box-body">

                <div style="overflow-x: auto;">
                  <table id="dtBasicExample" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                    <tr>
                      <th>Slno</th>
                      <th width="15%">Status</th>
                      <th scope="col">P.O&nbsp;No</th>
                      <th scope="col">PO&nbsp;Version </th>
                      <th scope="col">P.O&nbsp;Date</th>
                      <th scope="col">Delivery&nbsp;Location&nbsp;/&nbsp;PurchaseOrg</th>

                      <th scope="col">Vendor&nbsp;No</th>
                      <th scope="col">Vendor&nbsp;Name</th>

                      <th scope="col">Payment&nbsp;Terms&nbsp;Desc</th>

                      <th scope="col">Inco&nbsp;Terms&nbsp;Desc</th>




                      {{--                      <th width="2%">Open&nbsp;Qty</th>--}}
                      {{--                      <th width="2%">Vendor&nbsp;Confirmed&nbsp;Qty</th>--}}
                      {{--                      <th width="2%">Buyer&nbsp;Confirmed&nbsp;Qty</th>--}}

                      <th scope="col">P.O.&nbsp;Validity&nbsp;Date</th>

                      <th scope="col">P.O.&nbsp;BuyerGroup&nbsp;Name</th>

                      <th scope="col">Last&nbsp;Ammend&nbsp;Date</th>

                      <th scope="col">PO&nbsp;Currency </th>
                      <th scope="col">PO&nbsp;Total&nbsp;Value </th>
                      <th scope="col">PO&nbsp;Pending&nbsp;Value </th>

                      <th scope="col">Ammendment&nbsp;Date </th>
                      <th scope="col">Ammendment&nbsp;Reason  </th>
                      {{--                      <th scope="col">PO&nbsp;Text  </th>--}}
                      {{--                      <th scope="col">ProjectID  </th>--}}
                      {{--                      <th scope="col">Requistionaer  </th>--}}
                      {{--                      <th scope="col">PriceUnit  </th>--}}
                      <th scope="col">POCategory  </th>
                      <th scope="col">Taxper(%)  </th>


                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($recordlist as $list)
                      <?php  $ponoor= $list->number;
                      echo $cntt = \App\Models\PurchaseOrders::where( 'number', $ponoor )->count();
                      if($cntt>1)
                      {
                        $maxxid = \App\Models\PurchaseOrders::where( 'number', $ponoor )->max('id');
                        $poLatestVersion = DB::table( 'purchase_orders' )->where( 'id', $maxxid )->first()->poVersion;
                        $newlist = DB::table('purchase_orders')
                                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                                ->where('purchase_orders.vendor_id', $vendorid)
                                ->where('purchase_orders.id', $maxxid)
                                ->where(function($query) {
                                  $query->where('purchase_order_items.po_status', 'Pending')
                                          ->orWhere('purchase_order_items.postatus', 'Amended');
                                })
                                ->select(
                                        'purchase_orders.*',
                                        'purchase_order_items.*',
                                        DB::raw('SUM((purchase_order_items.openQty * purchase_order_items.net_price) / purchase_order_items.rate_per_unit) AS pending_value')
                                )
                                ->groupBy('purchase_orders.number', 'purchase_orders.document_date', 'purchase_order_items.postatus')
                                ->orderBy('purchase_orders.id', 'desc')
                                ->orderBy('purchase_order_items.postatus', 'asc')
                                ->orderBy('purchase_orders.document_date', 'desc')
                                ->get();
                      }
                      ?>
                      @if($cntt==1)
                        <tr>
                          <td>{{$i++}}</td>
                          <td>{{$list->postatus}}</td>


                          <td><a href="viewpo?pono={{$list->purchase_order_number}}&page=0&version={{$list->poVersion}}"> {{$list->purchase_order_number}}</a></td>
                          <td>

                            {{$list->poVersion}}

                          </td>
                          <td>
                            {{ \Carbon\Carbon::parse($list->created_date)->format('d-m-Y') }}
                          </td>
                          <td>{{$list->purorg  }}</td>

                          <td>
                            {{$vendorid}}

                          </td>
                          <td>{{$list->suppName  }}</td>

                          <td>
                            {{$list->payment_term_code   }}
                          </td>

                          <td>{{$list->inco_term_code  }}</td>






                          <td> {{ \Carbon\Carbon::parse($list->validity_date)->format('d-m-Y') }}</td>

                          <td>{{$list->buyerGroupname}}</td>

                          <td>{{ \Carbon\Carbon::parse($list->last_ammend_date)->format('d-m-Y') }}</td>


                          <td>{{$list->currency_code}}</td>
                          <td>
                            <?php

                            echo $povalue=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$list->purchase_order_number)->sum('ass_value');


                            ?>
                          </td>
                          <td>{{$list->pending_value}}</td>

                          <td>@if($list->postatus!='New'){{$list->ammendmentDate}}@endif</td>
                          <td>{{$list->ammendmentReas}}</td>

                          <td>{{$list->POcat}}</td>
                          <td>{{$list->taxper }}</td>



                        </tr>
                      @else
                        @foreach ($newlist as $listt)
                          <tr>
                            <td>{{$i++}}</td>
                            <td>{{$listt->postatus}}</td>


                            <td><a href="viewpo?pono={{$listt->purchase_order_number}}&page=0&version={{$listt->poVersion}}"> {{$listt->purchase_order_number}}</a></td>
                            <td>
                              <?php
                              $pono=$listt->purchase_order_number;
                              $cnt = \App\Models\PurchaseOrders::where( 'number', $pono )->count();
                              if($cnt==1){echo $listt->poVersion;}
                              else{
                                $versionlist = DB::table('purchase_orders')->where('number', $pono)->orderBy('id', 'desc')->get();
                                $maxid = \App\Models\PurchaseOrders::where( 'number', $pono )->max('id');
                              }
                              ?>
                              @if($cnt>1)

                                  @foreach ($versionlist as $listt)
                                    @if($listt->id==$maxid)

                                          {{$listt->poVersion}}
                                    @else

                                    @endif

                                  @endforeach

                              @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($list->created_date)->format('d-m-Y') }}</td>
                            <td>{{$listt->purorg  }}</td>

                            <td>
                              {{$vendorid}}

                            </td>
                            <td>{{$list->suppName  }}</td>

                            <td>
                              {{$listt->payment_term_code   }}
                            </td>

                            <td>
                              <?php

                              echo $inco_term_code=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->where( 'poVersion',$poLatestVersion)->first()->inco_term_code;
                              ?>

                            </td>






                            <td>
                            {{ \Carbon\Carbon::parse($list->validity_date)->format('d-m-Y') }}
                            <!--                          --><?php
                              //                          echo $validity_date=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->where( 'poVersion',$poLatestVersion)->first()->validity_date;
                              //                          ?>

                            </td>

                            <td>{{$listt->buyerGroupname}}</td>

                            <td>{{ \Carbon\Carbon::parse($list->last_ammend_date)->format('d-m-Y') }}</td>


                            <td>{{$listt->currency_code}}</td>
                            <td>
                              <?php

                              echo $povalue=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->where( 'poVersion',$poLatestVersion)->sum('ass_value');


                              ?>
                            </td>
                            <td>{{$list->pending_value}}</td>

                            <td>@if($list->postatus!='New'){{$list->ammendmentDate}}@endif</td>
                            <td>{{$listt->ammendmentReas}}</td>

                            <td>
                              <?php

                              echo $POcat=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->where( 'poVersion',$poLatestVersion)->first()->POcat;
                              ?>

                            </td>
                            <td>
                              <?php

                              echo $taxper=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->where( 'poVersion',$poLatestVersion)->first()->taxper;
                              ?>
                            </td>



                          </tr>
                        @endforeach
                      @endif
                    @endforeach
                    </tbody>

                  </table>
                </div>
                <script>
                  $(document).ready(function() {

                    $('#dtBasicExample').DataTable();
                    $('.dataTables_length').addClass('bs-select');
                  });

                  $('#dtBasicExample').DataTable({
                    responsive: true // Enable automatic column adjustments
                  });
                </script>

              </div>
              <!-- /.box-body -->
            </div>
            <!-- /.box -->
          </div>
        </div>

        <!-- /.content -->



    </section>
    <!-- /.content -->
  </div>


  <!-- /.content-wrapper -->

  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script>
    flatpickr("#dateRangepo", {
      mode: "range", // Enables selection of From & To Date
      dateFormat: "Y-m-d", // Format of the selected date
      allowInput: true, // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function(selectedDates, dateStr, instance) {
        instance.clear(); // Clears selection when reopened
      }
    });
    flatpickr("#dateRangerm", {
      mode: "range", // Enables selection of From & To Date
      dateFormat: "Y-m-d", // Format of the selected date
      allowInput: true, // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function(selectedDates, dateStr, instance) {
        instance.clear(); // Clears selection when reopened
      }
    });
    flatpickr("#dateRangeconsolid", {
      mode: "range", // Enables selection of From & To Date
      dateFormat: "Y-m-d", // Format of the selected date
      allowInput: true, // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function(selectedDates, dateStr, instance) {
        instance.clear(); // Clears selection when reopened
      }
    });
    flatpickr("#dateRangeconfirm", {
      mode: "range", // Enables selection of From & To Date
      dateFormat: "Y-m-d", // Format of the selected date
      allowInput: true, // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function(selectedDates, dateStr, instance) {
        instance.clear(); // Clears selection when reopened
      }
    });
  </script>

  <script>
    function toggleDropdown(dropdownId) {
      document.querySelectorAll(".ms-dropdown").forEach(dropdown => {
        if (dropdown.id !== dropdownId) {
          dropdown.classList.remove("open");
        }
      });
      document.getElementById(dropdownId).classList.toggle("open");
    }

    function updateSelection(selectedTextId, optionsListId) {

      let selectedOptions = [];
      let checkboxes = document.querySelectorAll(`#${optionsListId} input[type="checkbox"]:checked`);

      checkboxes.forEach((checkbox) => {
        selectedOptions.push(checkbox.value);
      });

      let selectedText = document.getElementById(selectedTextId);
      selectedText.innerHTML = selectedOptions.length > 0 ? selectedOptions.join(', ') : "Select Options";

      if(selectedTextId=="selected-text1"){document.getElementById("first").value=selectedOptions.length > 0 ? selectedOptions.join(', ') : "Select Options";}
      if(selectedTextId=="selected-text4"){document.getElementById("second").value=selectedOptions.length > 0 ? selectedOptions.join(', ') : "Select Options";}
    }

    function filterOptions(searchBoxId, optionsListId) {
      let searchValue = document.getElementById(searchBoxId).value.toLowerCase();
      let options = document.querySelectorAll(`#${optionsListId} label`);

      options.forEach(option => {
        let text = option.textContent.toLowerCase();
        option.style.display = text.includes(searchValue) ? "block" : "none";
      });
    }

    // Close dropdown when clicking outside
    document.addEventListener("click", function(event) {
      if (!event.target.closest(".ms-dropdown")) {
        document.querySelectorAll('.ms-dropdown').forEach(dropdown => {
          dropdown.classList.remove('open');
        });
      }
    });
  </script>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script>
    $(document).ready(function() {
      $("#searchBox4").on("input", function() {
        //    alert($(this).val());
        $.ajax({
          type: 'post',
          url: "{{url('/vendor/getmaterials')}}",
          data: {
            value: $(this).val(),
            '_token': '{{csrf_token()}}'
          },
          success: function(data) {

            $("#options-list4").html(data);
          }
        });
      });

    });
  </script>

  <script>
    function showfilter() {
      document.getElementById('filtersection').style.display = "block";
      document.getElementById('filtershowbtn').style.display = "none";
      document.getElementById('filterhidebtn').style.display = "block";
    }

    function hidefilter() {
      document.getElementById('filtersection').style.display = "none";
      document.getElementById('filtershowbtn').style.display = "block";
      document.getElementById('filterhidebtn').style.display = "none";

    }
  </script>
  <script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
  <script>
    $( document ).ready(function() {
      // $.ajax({
      //   type: 'post',
      //   url: "{{url('/vendor/getmaterialslist')}}",
      //   data: {
      //     value: $(this).val(),
      //     '_token': '{{csrf_token()}}'
      //   },
      //   success: function(data) {

      //     $("#materialsid").html(data);
      //   }
      // });
    });


  </script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script>
    $(document).ready(function () {
      $('#search-box').on('keyup', function () {
        let query = $(this).val();

        if (query.length > 1) {
          $.ajax({
            url: "{{url('/vendor/autocomplete')}}",
            type: "GET",
            data: { query: query },
            success: function (data) {
              let suggestionList = '';
              data.forEach(item => {
                suggestionList += `<div class="suggestion-item" style="padding:5px; cursor:pointer;background-color:lightblue;">${item}</div>`;
              });

              $('#suggestions').html(suggestionList).fadeIn();
            }
          });
        } else {
          $('#suggestions').fadeOut();
        }
      });

      $(document).on('click', '.suggestion-item', function () {
        $('#search-box').val($(this).text());
        $('#suggestions').fadeOut();
      });
    });

    function getpoversion(val)
    {
      if(val!="")
      {
        $.ajax({
          type: 'post',
          url: "{{url('/vendor/getpoversion')}}",
          data: {
            value: val,
            '_token': '{{csrf_token()}}'
          },
          success: function(data) {

            $("#versionresult").html(data);
          }
        });
      }
    }
  </script>
  <script>
    function resetForm() {
      document.getElementById('ponos').value="";
      document.getElementById('deliveryaddress').value="";
      document.getElementById('materials').value="";
      document.getElementById('category').value="";
      window.location.reload();
    }
  </script>
@stop
<!-- Date JS -->