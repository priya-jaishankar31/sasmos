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
  <style>
    .box-title {
      font-size: 16px !important;
      font-weight: 600 !important;
      display: flex !important;
      align-items: center;
      gap: 8px;
      color: #0967ba;

    i {
      color: #0967ba;
      font-size: 12px;
    }
    }

    .purchase-order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 5px 0px;
      margin-bottom: 28px;
    }

    .filter-component {
      display: block;
      padding: 20px;
      margin: 20px 10px;
      border: 1px solid #d6d6d6;
      border-radius: 15px;
      margin-top: 0;
    }

    .purchase-filter-inputs .col-lg-3 {
      margin-bottom: 30px !important;
    }

    .filter-btns {
      display: flex;
      gap: 10px;
      align-items: center;
      justify-content: flex-start;
      height: 100%;
      margin: 0 !important;

    button {
      width: 100%;
      background: #ff892a;
    }
    }

    .filter-btns-main {
      margin-top: 27px;
      margin-bottom: 0 !important;
    }
  </style>
  <style>
    /* Make DataTable horizontally scrollable and clean */
    #dtBasicExample {
      width: 100%;
      min-width: 1600px;
      white-space: nowrap;
      border-collapse: collapse;
    }

    /* Keep the scroll aligned */
    .dataTables_scrollHeadInner,
    .dataTables_scrollBody table {
      width: 100% !important;
    }

    /* Header styling */
    .table > thead > tr > th {
      background: #e6f3ff !important;
      font-weight: 600;
      text-align: center;
      vertical-align: middle;
      border: 1px solid #ddd;
      padding: 8px;
      white-space: nowrap;
    }

    /* Alternate row colors */
    .table-striped > tbody > tr:nth-of-type(odd) {
      background-color: #ffffff !important;
    }
    .table-striped > tbody > tr:nth-of-type(even) {
      background-color: #f9f9f9 !important;
    }

    /* Tidy cell text */
    .table td {
      vertical-align: middle;
      text-overflow: ellipsis;
      overflow: hidden;
      padding: 8px;
    }

    /* Responsive scroll wrapper */
    .dataTables_wrapper {
      width: 100%;
      overflow-x: auto !important;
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
              <form name="hi" method="post" enctype="multipart/form-data" action="purchase_orders">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                      <h3 class="box-title">Purchase Order
                        >   Acknowledge & Confirm Date</h3>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                    <button type="button" class="btn btn-warning btn-sm" id="filtershowbtn" onclick="showfilter()"><i class="fa fa-eye"></i> Show Filter</button>
                    <button type="button" class="btn btn-info btn-sm" id="filterhidebtn" style="display:none;" onclick="hidefilter()"><i class="fa fa-eye-slash"></i> Hide Filter</button>
                  </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <button type="submit" class="btn btn-warning btn-sm" style="margin-top: 1px;width: 100px;"><i class="fa fa-filter"></i> View</button>
                    <button type="button" class="btn btn-info btn-sm" style="margin-top: 1px;;width: 100px; margin-left: 10px;" onclick="resetForm();"><i class="fa fa-refresh"></i> Reset</button>

                  </div>
                </div>
                <div style="height:10px;"></div>

                <div class="filter-component" id="filtersection" style="display: none;" >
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
                      <label for="inputSelectCountry" class="form-label"><strong>Delivery&nbsp;Date&nbsp;Weekly&nbsp;Consolidated</strong></label>
                      <input type="text" id="dateRangeconsolid" name="dateRangeconsolid" placeholder="From Date → To Date" class="ms-2 form-control w-auto">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>Buyer&nbsp;Accepted&nbsp;Confirmation&nbsp;Dt</strong></label>
                      <input type="text" id="dateRangeconfirm" name="dateRangeconfirm"  placeholder="From Date → To Date" class="ms-2 form-control w-auto">
                    </div>

                  </div>
                  <div style="height: 5px;"></div>
                  <div class="row">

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
                      <label for="inputSelectCountry" class="form-label"><strong>Material / Part Number</strong></label>
                      <select class="form-control"  id="materials" name="materials"    aria-label="Default select example">
                        <option value="">--------Select Material-------</option>
                        @foreach ($materiallist as $list)
                          <option value="{{$list->material_code}}">{{$list->material_code}}-{{$list->shor_text}}</option>
                        @endforeach
                      </select>

                        <div id="versionresult"  style="display: none;"></div>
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

                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label for="inputSelectCountry" class="form-label"><strong>PO Category</strong></label>
                        <select class="form-control" id="category"  name="category" aria-label="Default select example">
                            <option value="">--All Category--</option>
                            <option value="0">Standard</option>
                            <option value="3">Subcontract</option>
                            <option value="9">Service</option>
                            <option value="1">Return</option>
                            <option value="1">Asset</option>
                        </select>

                    </div>
                      <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                          <label for="inputSelectCountry" class="form-label"><strong>View</strong></label><br>
                          <select class="form-control" name="view" aria-label="Default select example">
                              <option value="all">All PO's</option>
                              <option value="3month">3 Month PO's</option>


                          </select>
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
                      <th scope="col">PO&nbsp;No</th>
                      <th scope="col">Revision&nbsp;No</th>
                      <th scope="col">Original&nbsp;PO&nbsp;Date</th>
                      <th scope="col">Delivery&nbsp;Location&nbsp;/&nbsp;PurchaseOrg</th>

                      <th scope="col">Vendor&nbsp;No</th>
                      <th scope="col">Vendor&nbsp;Name</th>

                      <th scope="col">Payment&nbsp;Terms&nbsp;Desc</th>

                      <th scope="col">Inco&nbsp;Terms&nbsp;Desc</th>




                      {{--                      <th width="2%">Open&nbsp;Qty</th>--}}
                      {{--                      <th width="2%">Vendor&nbsp;Confirmed&nbsp;Qty</th>--}}
                      {{--                      <th width="2%">Buyer&nbsp;Confirmed&nbsp;Qty</th>--}}

                      <th scope="col">PO&nbsp;Validity&nbsp;Date</th>

                      <th scope="col">PO&nbsp;BuyerGroup&nbsp;Name</th>

                      <th scope="col">PO&nbsp;First&nbsp;Release</th>

                      <th scope="col">Currency </th>
                      <th scope="col">PO&nbsp;Total&nbsp;Value </th>
                      <th scope="col">PO&nbsp;Pending&nbsp;Value </th>

                      <th scope="col">Ammendment&nbsp;Date </th>
                      <th scope="col">Ammendment&nbsp;Reason  </th>
                      {{--                      <th scope="col">PO&nbsp;Text  </th>--}}
                      {{--                      <th scope="col">ProjectID  </th>--}}
                      {{--                      <th scope="col">Requistionaer  </th>--}}
                      {{--                      <th scope="col">PriceUnit  </th>--}}
                        <th scope="col">PO&nbsp;Status</th>
                      <th scope="col">POCategory  </th>
                      <th scope="col">Taxper(%)  </th>


                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($recordlist as $list)
                      <?php  $ponoor= $list->number;
                      $cntt = \App\Models\PurchaseOrders::where( 'number', $ponoor )->count();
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
                              <?php
                              $polist = \App\Models\PurchaseOrderItems::where('purchase_order_number', $ponoor)
                                //  ->where('openQty', '!','0.000')
                                  ->orderBy('id', 'asc')
                                  ->orderBy('po_item', 'asc')
                                  ->get();

// declare totals outside loop
                              $totalPendingValuex = 0;
                              $totalValuex = 0;

                              foreach ($polist as $item) {
                                  // calculate balance
                                  $balance = $item->quantity - $item->openQty;

                                  // accumulate pending value
                                  $totalPendingValuex += ($item->net_price / $item->rate_per_unit) * $balance;

                                  // accumulate total value
                                  $totalValuex += ($item->net_price / $item->rate_per_unit) * $item->quantity;
                              }

// Debug / print final totals
//                              echo "Total Pending Value: {$totalPendingValuex}<br>";
//                              echo "Total Value: {$totalValuex}<br>";
                              ?>
                        <tr>
                          <td>{{$i++}}</td>
                          <td>{{$list->postatus}}</td>


                          <td><a href="viewpo?pono={{$list->purchase_order_number}}&page=0&version={{$list->poVersion}}"> {{$list->purchase_order_number}}</a></td>
                          <td>

                            {{$list->poVersion}}

                          </td>
                          <td>
                            {{ \Carbon\Carbon::parse($list->poDate)->format('d-M-Y') }}
                          </td>
                          <td>{{$list->purorg  }}-   {{$list->plantAddress}}</td>

                          <td>
                            {{$vendorid}}

                          </td>
                          <td>{{$list->suppName  }}</td>

                          <td>
                            {{$list->payment_term_code   }}
                          </td>

                          <td>{{$list->inco_term_id  }}</td>






                          <td> {{ \Carbon\Carbon::parse($list->validity_date)->format('d-M-Y') }}</td>

                          <td>{{$list->buyerGroupname}}-{{$list->buyerCode}}

                          </td>

                          <td>{{ \Carbon\Carbon::parse($list->poFirstRelease)->format('d-M-Y') }}</td>


                          <td>{{$list->currency_code}}
                          </td>
                          <td>{{ number_format($list->totalvalue, 2) }}</td>
                          <td>{{ number_format($list->pendingvalue, 2) }}</td>

                          <td>@if($list->postatus!='New'){{ \Carbon\Carbon::parse($list->ammendmentDate)->format('d-M-Y') }}@endif</td>
                          <td>{{$list->ammendmentReas}}</td>
                            <td>{{$list->status }}</td>
                          <td>{{$list->POcat}}</td>
                          <td>{{$list->taxper }}</td>



                        </tr>
                      @else
                        @foreach ($newlist as $listt)
                          @php $totalPendingValue=0; $totalValue = 0;
                        $ponoor = $listt->number;

                        $item = DB::table('purchase_order_items')
                            ->where('purchase_order_number', $ponoor)
                            ->where('openQty', '!=','0.000')
                            ->select('openQty', 'net_price', 'rate_per_unit','quantity')
                            ->first();

                        if ($item) {
                            $pendingvalue = ( $item->net_price / $item->rate_per_unit)*($item->quantity-$item->openQty);
                            $totalPendingValue += $pendingvalue;
                        } else {
                            $totalPendingValue = 0;
                        }
                        if ($item) {
                            $totvalue = ( $item->net_price / $item->rate_per_unit)*$item->quantity;
                            $totalValue += $totvalue;
                        } else {
                            $totalValue = 0;
                        }
                          @endphp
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
                            <td>{{ \Carbon\Carbon::parse($list->poDate)->format('d-M-Y') }}</td>
                            <td>{{$listt->purorg  }}-   {{$listt->plantAddress}}</td>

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
                              echo $inco_term_id=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->where( 'poVersion',$poLatestVersion)->first()->inco_term_id;
                              ?>

                            </td>






                            <td>
                            {{ \Carbon\Carbon::parse($list->validity_date)->format('d-M-Y') }}
                            <!--                          --><?php
                              //                          echo $validity_date=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->where( 'poVersion',$poLatestVersion)->first()->validity_date;
                              //                          ?>

                            </td>

                            <td>{{$listt->buyerGroupname}}
                            </td>

                            <td>{{ \Carbon\Carbon::parse($list->poFirstRelease)->format('d-M-Y') }}</td>


                            <td>{{$listt->currency_code}}</td>
                              <td>{{ number_format($list->totalvalue, 2) }}</td>
                              <td>{{ number_format($list->pendingvalue, 2) }}</td>

                            <td>@if($list->postatus!='New'){{ \Carbon\Carbon::parse($list->ammendmentDate)->format('d-M-Y') }}@endif</td>
                            <td>{{$listt->ammendmentReas}}</td>
                              <td>{{$list->status }}</td>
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
                  $(document).ready(function () {
                    var table = $('#dtBasicExample').DataTable({
                      scrollX: true,
                      autoWidth: true,
                      responsive: false,
                      scrollCollapse: true,
                      ordering: false,
                      paging: true,
                      info: true,
                      columnDefs: [
                        { targets: '_all', className: 'text-center align-middle' }
                      ]
                    });

                    // Keep header and body widths synced when resizing or zooming
                    function fixTableAlignment() {
                      table.columns.adjust();
                      $('.dataTables_scrollHeadInner').css('width', '100%');
                      $('.dataTables_scrollBody table').css('width', '100%');
                    }

                    $(window).on('resize', fixTableAlignment);
                    $(window).on('load', fixTableAlignment);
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
      window.location.href="purchase_orders";
    }
  </script>
  <script>
    $(document).ready(function () {
      $('#dtBasicExample').DataTable({
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "pageLength": -1,  // load with All
        "dom": 'lfrtip'
      });
    });
  </script>
@stop
<!-- Date JS -->
