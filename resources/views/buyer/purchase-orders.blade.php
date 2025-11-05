@extends('buyer.template')
@section('main')
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


  {{--  <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>--}}
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

  <link href="https://cdn.datatables.net/v/dt/dt-1.13.4/datatables.min.css" rel="stylesheet"/>
  <link  href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">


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

    a{
       width: 100%;
    }
  }

  .filter-btns-main {
    margin-top: 27px;
    margin-bottom: 0 !important;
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
                      >     Acknowledge & Confirm Date</h3>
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
                      <select class="form-control" value="pono" name="pono" onchange="getpoversion(this.value);"   aria-label="Default select example">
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
                      <label for="inputSelectCountry" class="form-label"><strong>Delivery Date – Weekly Consolidated</strong></label>
                      <input type="text" id="dateRangeconsolid" name="dateRangeconsolid" placeholder="From Date → To Date" class="ms-2 form-control w-auto">
                    </div>
                      <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                          <label for="inputSelectCountry" class="form-label"><strong>Confirmation Date Accepted by Buyer</strong></label>
                          <input type="text" id="dateRangeconfirm" name="dateRangeconfirm"  placeholder="From Date → To Date" class="ms-2 form-control w-auto">
                      </div>

                  </div>
                  <div style="height: 5px;"></div>
                  <div class="row">

                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">

                      <label for="inputSelectCountry" class="form-label"><strong>Deliver To Address / Plant</strong></label>
                      <select class="form-control" name="deliveryaddress"    aria-label="Default select example">
                        <option value="">--------Select Address / Plant-------</option>
                        @foreach ($purlist as $list)
                          <option value="{{$list->purorg}}"> {{$list->purorg}}</option>
                        @endforeach
                      </select>


                    </div>
                      <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                          <label for="inputSelectCountry" class="form-label"><strong>Material</strong></label>
                          <select class="form-control" name="materials"    aria-label="Default select example">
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
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                      <label for="inputSelectCountry" class="form-label"><strong>PO&nbsp;Category</strong></label>
                      <select class="form-control" name="category" aria-label="Default select example">
                        <option value="">--All Category--</option>
                        <option value="0">Standard</option>
                        <option value="3">Subcontract</option>
                        <option value="9">Service</option>
                        <option value="1">Return</option>
                        <option value="1">Asset</option>

                      </select>



                        <div id="versionresult" style="display: none;"></div>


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
            </div>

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

            <div class="box-body">

              <div style="overflow-x: auto;">
                <table id="dtBasicExample" class="table table-striped table-bordered" cellspacing="0" width="100%">
                  <thead>
                  <tr>
                    <th>Slno</th>
                    <th width="15%">Status</th>
                    <th scope="col" style="display: none;">Company&nbsp;Code</th>
                    <th scope="col">PO&nbsp;No</th>
                    <th scope="col">Revision&nbsp;No</th>
                    <th scope="col">Original&nbsp;PO&nbsp;Date</th>
                    <th scope="col">Delivery&nbsp;Location/PurchaseOrg</th>

                    <th scope="col">Vendor&nbsp;No</th>
                    <th scope="col">Vendor&nbsp;Name</th>
{{--                    <th scope="col">Payment&nbsp;Terms&nbsp;Code</th>--}}
                    <th scope="col">Payment&nbsp;Terms&nbsp;Desc</th>
                    <th scope="col">Inco&nbsp;Terms&nbsp;Code</th>

                    <th scope="col">Material</th>
                    <th scope="col">Material&nbsp;Desc</th>
{{--                    <th  width="2%">Item&nbsp;Qty</th>--}}
                    <th  width="2%">Received&nbsp;Qty</th>
                    <th  width="2%">Open&nbsp;Qty</th>
                    <th  width="2%">Vendor&nbsp;Confirmed&nbsp;Qty</th>
{{--                    <th  width="2%">Vendor&nbsp;PendingTo&nbsp;Confirm&nbsp;Qty</th>--}}
{{--                    <th  width="2%">Vendor&nbsp;Conf.&nbsp;Qty</th>--}}
{{--                    <th  width="2%">Vendor&nbsp;To&nbsp;be&nbsp;Conf.&nbsp;Qty</th>--}}
                    <th  width="2%">Buyer&nbsp;Confirmed.&nbsp;Qty</th>
{{--                    <th  width="2%">Buyer&nbsp;To&nbsp;be&nbsp;conf.&nbsp;Qty</th>--}}
                      <th  width="2%">UOM</th>
                      <th scope="col">PO&nbsp;Validity&nbsp;Date</th>
                      <th scope="col">PO&nbsp;BuyerGroup&nbsp;ID</th>
                      <th scope="col">PO&nbsp;BuyerGroup&nbsp;Name</th>
                      <th scope="col">PO&nbsp;Release&nbsp;Date</th>
                      <th scope="col">Last&nbsp;Ammend&nbsp;Date</th>
                      <th scope="col">PO&nbsp;Status</th>
                      <th scope="col">Project&nbsp;ID</th>
                      <th scope="col">Requitioner</th>

{{--                      <th  width="30%">Actions</th>--}}

                  </tr>
                  </thead>
                  <tbody>
                  @foreach ($recordlist as $list)
                    <?php  $ponoor= $list->number;
                    $cntt = \App\Models\PurchaseOrders::where( 'number', $ponoor )->count();
                    if($cntt>1) {
                        $maxxid = \App\Models\PurchaseOrders::where('number', $ponoor)->max('id');
                        $poLatestVersion = DB::table('purchase_orders')->where('id', $maxxid)->first()->poVersion;
                       
                            $newlist = DB::table('purchase_orders')
                                ->join('purchase_order_items', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                                ->join('vendor_users', 'vendor_users.vendor_id', '=', 'purchase_orders.vendor_id')
                                ->where('purchase_orders.buyerid', $buyerid)
                                ->where('purchase_orders.id', $maxxid)
                                ->where(function ($query) {
                                    $query->where('purchase_order_items.po_status', 'Pending')
                                        ->orWhere('purchase_order_items.postatus', 'Amended');
                                })
                                ->groupBy('purchase_orders.number')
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
                      <td style="display: none;">{{$list->company_code}}</td>
                      <td><a href="viewpo?pono={{$list->purchase_order_number}}&version={{$list->poVersion}}"> {{$list->purchase_order_number}}</a></td>
                      <td>{{$list->poVersion}}</td>
                      <td>
                        {{ \Carbon\Carbon::parse($list->poDate)->format('d-M-Y') }}
                      </td>
                      <td>{{$list->purorg  }}-   {{$list->plantAddress}}</td>
                      <td>
                        {{$list->vendor_id}}

                      </td>
                      <td>  {{$list->suppName}}

                      </td>
{{--                      <td>{{$list->payment_term_code}}</td>--}}
                      <td>
                        {{$list->payment_term_code   }}
                      </td>
                      <td>{{$list->inco_term_code  }}</td>


                      <td>
                          <?php

                          echo $materialname=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$list->number)->first()->material_code;
                          ?>

                      </td>
                      <td>
                          <?php

                          echo $materialdesc=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$list->number)->first()->shor_text;
                          ?>

                      </td>
                        <td>{{$list->deliveredqty  }}</td>
                        <td>{{$list->openqty  }}</td>

                      <td>
                        <?php
                        echo $vendordelqty=\App\Models\PurchaseOrderItemsUpdate::where( 'purchase_order_number',$list->purchase_order_number)->sum('delivery_qty');
                        ?>
                      </td>
                      <td>
                      <?php
                        echo $buyerdelqty=\App\Models\PurchaseOrderItemsUpdate::where( 'purchase_order_number',$list->purchase_order_number)->where( 'status','1')->sum('buyer_delivery_qty');
                        ?>
                      </td>
                      <td>{{$list->uom}}</td>
                      <td>
                        {{ \Carbon\Carbon::parse($list->validity_date)->format('d-M-Y') }}
                      </td>

                      <td>{{$list->purchase_group_id}}</td>

                      <td>{{$list->buyerGroupname}}
                        - <?php echo $buyername = DB::table( 'buyer_users' )->where( 'id', $buyerauthid )->first()->username;?></td>


                      <td>
                          <?php

                           $poreldate=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$list->number)->first()->init_po_rel_date;

                          ?>
                          {{ \Carbon\Carbon::parse($poreldate)->format('d-M-Y') }}

                      </td>
                      <td>
                        {{ \Carbon\Carbon::parse($list->last_ammend_date)->format('d-M-Y') }}
                      </td>
                        <td>{{$list->status }}</td>
                        <td>
                           <?php
                              echo  $ProjectID=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$list->number)->first()->ProjectID;
                             ?>
                            </td>
                        <td><?php
                                echo  $Requistionaer=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$list->number)->first()->Requistionaer;
                                ?>
                            </td>

{{--                      <td></td>--}}


                    </tr>
                    @else
                      @foreach ($newlist as $listt)
                        <tr>
                          <td>{{$i++}}</td>

                          <td>{{$listt->postatus}}</td>
                          <td style="display: none;">{{$listt->company_code}}</td>
                          <td><a href="viewpo?pono={{$listt->purchase_order_number}}&version={{$listt->poVersion}}"> {{$list->purchase_order_number}}</a></td>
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
                          <td>
                            {{ \Carbon\Carbon::parse($listt->created_date)->format('d-M-Y') }}
                          </td>

                          <td>{{$listt->purorg  }}-   {{$listt->plantAddress}}</td>
                          <td>
                            {{$list->vendor_id}}

                          </td>
                          <td>  {{$list->suppName}}

                          </td>

                          </td>
                          {{--                      <td>{{$list->payment_term_code}}</td>--}}
                          <td>
                            {{$listt->payment_term_code   }}
                          </td>
                          <td>
                            <?php

                            echo $inco_term_code=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->where( 'poVersion',$poLatestVersion)->first()->inco_term_code;
                            ?>

                          </td>


                          <td>
                            <?php

                            echo $materialname=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->first()->material_code;
                            ?>

                          </td>
                          <td>
                            <?php

                            echo $materialdesc=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$ponoor)->first()->shor_text;
                            ?>

                          </td>

                            <td>{{$list->deliveredqty  }}</td>
                            <td>{{$list->openqty  }}</td>
                          <td>
                            <?php
                            echo $vendordelqty=\App\Models\Po_history::where( 'purchase_order_number',$list->purchase_order_number)->where( 'status','1')->sum('delivery_qty');
                            ?>
                          </td>
                          <td>
                            <?php
                            echo $buyerdelqty=\App\Models\Po_history::where( 'purchase_order_number',$list->purchase_order_number)->where( 'status','1')->sum('buyer_delivery_qty');
                            ?>
                          </td>
                          <td>{{$list->uom}}</td>
                          <td>
                            {{ \Carbon\Carbon::parse($list->validity_date)->format('d-M-Y') }}
                          </td>
                          <td>{{$list->purchase_group_id}}</td>

                          <td>{{$list->buyerGroupname}} -
                            <?php echo $buyername = DB::table( 'buyer_users' )->where( 'buyer_id', $list->buyerCode )->first()->username;?>-
                            <?php echo $purgroup = DB::table( 'buyer_users' )->where( 'buyer_id', $list->buyerCode )->first()->file;?></td>
                          </td>


                          <td>
                            <?php

                             $poreldate=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$list->number)->first()->init_po_rel_date;

                            ?>
                              {{ \Carbon\Carbon::parse($poreldate)->format('d-M-Y') }}

                          </td>
                          <td>
                            {{ \Carbon\Carbon::parse($list->last_ammend_date)->format('d-M-Y') }}
                          </td>
                            <td>{{$list->status }}</td>
                            <td>
                                    <?php
                                    echo  $ProjectID=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$listt->number)->first()->ProjectID;
                                    ?>
                            </td>
                            <td><?php
                                    echo  $Requistionaer=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$listt->number)->first()->Requistionaer;
                                    ?>
                            </td>
{{--                          <td></td>--}}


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
      mode: "range",  // Enables selection of From & To Date
      dateFormat: "Y-m-d",  // Format of the selected date
      allowInput: true,  // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function (selectedDates, dateStr, instance) {
        instance.clear();  // Clears selection when reopened
      }
    });
    flatpickr("#dateRangerm", {
      mode: "range",  // Enables selection of From & To Date
      dateFormat: "Y-m-d",  // Format of the selected date
      allowInput: true,  // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function (selectedDates, dateStr, instance) {
        instance.clear();  // Clears selection when reopened
      }
    });
    flatpickr("#dateRangeconsolid", {
      mode: "range",  // Enables selection of From & To Date
      dateFormat: "Y-m-d",  // Format of the selected date
      allowInput: true,  // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function (selectedDates, dateStr, instance) {
        instance.clear();  // Clears selection when reopened
      }
    });
    flatpickr("#dateRangeconfirm", {
      mode: "range",  // Enables selection of From & To Date
      dateFormat: "Y-m-d",  // Format of the selected date
      allowInput: true,  // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function (selectedDates, dateStr, instance) {
        instance.clear();  // Clears selection when reopened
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
    document.addEventListener("click", function (event) {
      if (!event.target.closest(".ms-dropdown")) {
        document.querySelectorAll('.ms-dropdown').forEach(dropdown => {
          dropdown.classList.remove('open');
        });
      }
    });
  </script>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script>
    $(document).ready(function(){
      $("#searchBox4").on("input", function(){
        //    alert($(this).val());
        $.ajax({
          type: 'post',
          url: '{{url('/vendor/getmaterials')}}',
          data: {
            value     : $(this).val(),
            '_token': '{{csrf_token()}}'
          },
          success: function (data) {

            $("#options-list4").html(data);
          }
        });
      });
    });

    function getpoversion(val)
    {
      if(val!="")
      {
        $.ajax({
          type: 'post',
          url: "{{url('/buyer/getpoversion')}}",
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
@stop
<!-- Date JS -->
