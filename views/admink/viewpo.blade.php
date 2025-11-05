@extends('admink.template')
@section('main')
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<link href="https://cdn.datatables.net/v/dt/dt-1.13.4/datatables.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">

 <style>
  
     .page-box {
         display: inline-block;
         padding: 8px 12px;
         margin: 2px;
         border: 1px solid #007bff;
         border-radius: 4px;
         background-color: #f8f9fa;
         color: #007bff;
         cursor: pointer;
         font-weight: bold;
         text-align: center;
         min-width: 32px;
     }

     .page-box:hover {
         background-color: #007bff;
         color: white;
     }
 </style>
<style>
  .table-container {
    max-height: 400px;
    overflow-y: auto;

    thead {
      position: sticky;
      top: 0;
      background-color: darkgray;
      z-index: 1;
    }
  }
   .modal-table-container {
    max-height: 500px;
    max-width: 1800px;
    overflow-y: auto;

    thead {
      position: sticky;
      top: 0;
      background-color: darkgray;
      z-index: 1;
    }
  }
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        button {
            font-size: 18px;
            padding: 5px 10px;
            margin: 5px;
            cursor: pointer;
        }
        .textbox-container {
            margin-bottom: 5px;
        }
    </style>
<div class="content-wrapper">


  <!-- Main content -->
  <section class="content">

    <div class="container">
      <div class="row">
        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12"><input type="hidden" value="{{$poitemno}}" id="poitemno"/>
            <input type="hidden" id="pono" value="{{$pono}}"/>
          <h4>Purchase Order No : {{$pono}} / Buying Plant :{{$plant}}- Plant Name / Vendor : {{$vendor_code}}-  {{$vendor_name}}</h4>
         
        </div>
          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">

          </div>

        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">


              <button class="btn btn-success" style="background-color: #9FAFD1;" onclick="history.back()" >Back</button>
        </div>
      </div>
      
      <ul class="nav nav-tabs">
        <li class="active"><a href="#home">Primary Data</a></li>
        <li><a href="#menu1">Text</a></li>
        <li><a href="#menu2">Address</a></li>
        <li><a href="#menu3">Amendment History</a></li>
        <li><a href="#menu4">PO Value with Tax & Duty</a></li>
      </ul>

      <div class="tab-content">
        <div style="height: 10px;"></div>
        {{-- First Tab        --}}
        <div id="home" class="tab-pane fade in active" style="height: 70px;">

          <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Payment Terms : </label>{{$paymenttermcode}} {{$paymenttermdesc}}
            </div>

            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Inco Terms : </label> {{$incoTerm}}
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
            </div>
          </div>
          <div style="height: 10px;"></div>
          <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Currency of PO : </label>{{$currency_code}}
            </div>

            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <label class="login2 pull-left pull-left-pro">PO Validity Date : </label> {{$validity_date}}
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
            </div>
          </div>


        </div>
        {{-- 2nd Tab        --}}
        <div id="menu1" class="tab-pane fade" style="height: 70px;">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <label class="login2 pull-left pull-left-pro"></label>&nbsp;{{ $potext }}
            </div>

          
          </div>
          <div style="height: 10px;"></div>
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro"></label>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro"> </label>
            </div>
          </div>

        </div>

        {{-- 3rd Tab        --}}
          <div id="menu2" class="tab-pane fade" style="height: 70px;">
              <div class="row">
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                      <label class="login2 pull-left pull-left-pro">Plant Code :  </label>{{$plant}}
                  </div>
                  <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                      <label class="login2 pull-left pull-left-pro">From Address :  </label>{{$fromaddname}},{{$fromadd}}
                  </div>

                  <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                      <label class="login2 pull-left pull-left-pro">To Address :  </label>{{$address}}
                  </div>


              </div>
              <div style="height: 10px;"></div>
              <div class="row">
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                      <label class="login2 pull-left pull-left-pro">Buyer Code :  </label>{{$buyer_code}}
                  </div>

                  <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                      <label class="login2 pull-left pull-left-pro">Buyer Name :  </label>{{$buyername}}
                  </div>

                  <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                      <label class="login2 pull-left pull-left-pro">Buyer Email ID : </label> {{$buyeremail}}
                  </div>
              </div>
          </div>
        {{-- 4th Tab       --}}
        <div id="menu3" class="tab-pane fade" style="height: 70px;">
          <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <?php
                $pono =trim( $_REQUEST['pono']);
                $data = DB::table('purchase_orders')->where('number', $pono)->first()->amendmentHistory;

                // Split by "/" to get each row
                $rows = explode("|", $data);

                echo "<table  class='table table-striped table-bordered'>";

                foreach ($rows as $row) {
                    echo "<tr>";
                    // Split by "," to get each column
                    $columns = explode(",", $row);
                    foreach ($columns as $col) {
                        echo "<td>" . htmlspecialchars($col) . "</td>";
                    }
                    echo "</tr>";
                }

                echo "</table>";
                ?>
            </div>


          </div>
          <div style="height: 10px;"></div>
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro"></label>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro"> </label>
            </div>
          </div>
        </div>

        {{-- 5th Tab        --}}
        <div id="menu4" class="tab-pane fade" style="height: 70px;">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Base PO Value :</label> {{$base_povalue}}
            </div>
              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label class="login2 pull-left pull-left-pro">PO Pending Value : </label>{{$pendingvalue}}
              </div>
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Tax Value : </label>{{$tax_value}}
            </div>
          </div>
          <div style="height: 10px;"></div>
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Duty Value :{{$duty_value}} </label>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Total PO Value : </label> {{$base_povalue+$tax_value}}
            </div>
              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              </div>
          </div>


        </div>
        <div style="height: 10px;"></div>
        <div class="container">

          <ul class="nav nav-tabs">
            <li class="active"><a href="#home1">Item Details</a></li>
          </ul>
<style>
    #myTable tr {
      cursor: pointer;
    }

    /* Highlight selected row */
    #myTable tr.selected {
      background-color: #d1e7dd; /* Light green, change as needed */
    }
</style>

            <script>

                $(document).ready(function(){
                  $('#myTable tr').click(function(){
                    $('#myTable tr').removeClass('selected'); // remove from all rows
                    $(this).addClass('selected'); // add to clicked row
                  });
                });
            </script>
          <div class="tab-content">
            <div id="home1" class="tab-pane fade in active">

              <div class="table-container">
                <table id="myTable" class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>Item&nbsp;No</th>
                      <th scope="col">Category</th>
                      <th scope="col" style="width:200px;">Material</th>
                      <th scope="col">Material&nbsp;Description</th>
                      <th scope="col">PO&nbsp;Qty</th>
                      <th scope="col">Open&nbsp;Qty</th>
                        <th scope="col">Delivered&nbsp;Qty</th>
{{--                      <th scope="col">PO&nbsp;Open&nbsp;Qty</th>--}}
                      <th scope="col">Bun</th>
                      <th scope="col">Net&nbsp;Price</th>
                      <th scope="col">PER</th>
                      <th scope="col">Cur</th>
                      <th scope="col">Item&nbsp;Value</th>
                      <th scope="col">FOC</th>
                      <th scope="col">Return</th>
                      <th scope="col">Tax(%)</th>
                      <th scope="col">Duty(%)</th>
                      <th scope="col">Total&nbsp;Item&nbsp;Value</th>

                      <th scope="col">ASN&nbsp;Qty</th>

                      <th scope="col">Delivery&nbsp;Completed</th>

                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($itemlist as $list)
                    <tr>
                      <td  id="{{$list->po_item}}" onclick="showmaterial(this.id);"> <font color="blue">{{$list->po_item}}</font></td>

                      <td>
                        @if($list->po_item_cat=="0")
                        <label>Standard</label>
                        @elseif($list->po_item_cat=="3")
                        <label>Subcontract</label>
                        @elseif($list->po_item_cat=="9")
                        <label>Service</label>
                        @else($list->po_item_cat=="7")
                        <label>Stock Transfer</label>
                        @endif
                      </td>
                      <td > 
                       
                          <!-- <i class="fa fa-eye" style="font-size:15px;color:red"></i>  -->
                        {{$list->material_code}}</td>
                      <td>{{$list->shor_text}}</td>
                      <td>
                        <?php
                        $poitem = $list->po_item;
                        echo  $po_quantity = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->where('po_item', $poitem)->sum('po_quantity');
                        ?>
                      </td>
                        <td>
                            <?php
                            $poitem = $list->po_item;
                            echo  $openqty = DB::table('purchase_order_items')->where('purchase_order_number', $pono)->where('po_item', $poitem)->sum('openQty');
                            ?>
                        </td>
                        <td>
                            <?php


                            echo  $deliveredqty =  $po_quantity-$openqty;

                            ?>
                        </td>

                      <td>{{$list->uom}}</td>
                      <td>{{$list->net_price}}</td>
                      <td>{{$list->pr_no}}</td>
                      <td>
                        <?php
                        echo  $currency = DB::table('purchase_orders')->where('number', $pono)->first()->currency_code;
                        ?>
                      </td>
                      <td>
                        <?php

                        $poitem = $list->po_item;
                        echo  $item_amt = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('po_item', $poitem)->sum('item_amt');

                        ?>

                      </td>
                      <td>
                        <?php
                        echo  $foc = DB::table('purchase_orders')->where('number', $pono)->first()->po_class;
                        ?>
                      </td>
                      <td></td>
                      <td>{{$list->taxper}}</td>
                        <td>{{$list->dutyPer}}</td>
                      <td>
                        <?php

                        $poitem = $list->po_item;
                        echo  $item_amt = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('po_item', $poitem)->sum('item_amt');

                        ?>

                      </td>

                      <td>
                        <?php

                        $poitem = $list->po_item;
                        echo  $asnqty = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('po_item', $poitem)->sum('asn_quantity');

                        ?>

                      </td>

                      <td>{{ $list->po_status}}</td>

                    </tr>
                    @endforeach
                  </tbody>

                </table>
              </div>
            </div>

          </div>

        </div>
       
        <div class="row" >
          <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">

          </div>
          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <select name="poitem" id="poitem" value="poitem" class="form-control" onchange="showmaterial(this.value);">
            
              @foreach ($itemlist as $list)
              <option data-icon-class="icon-star-alt" value="{{$list->po_item}}">{{$list->po_item}} {{$list->material_code}},{{$list->shor_text}}</option>
              @endforeach
            </select>
          </div>
          <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">

          </div>
        </div>
        <div style="height: 10px;"></div>
        <div class="container">
          <ul class="nav nav-tabs">
            <li class="active"><a href="#home2">Delivery Dates </a></li>
            <li><a href="#home3">Material Receipt Status</a></li>
            <li><a href="#home4">SUBCON / RMA Issued Parts</a></li>
          </ul>

          <div class="tab-content">
            <div id="home2" class="tab-pane fade in active">


              <div class="table-container">
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>ItemNo</th>
                        <th width="30%">Status</th>
                        <th width="30%">Delivery&nbsp;Line&nbsp;Status</th>
                      <th scope="col">Material</th>
                      <th scope="col">Description</th>
                      <th scope="col">Schedule&nbsp;Line&nbsp;No</th>
                      <th scope="col">Delivery&nbsp;Date</th>
                      <th scope="col">Consolidated&nbsp;Delivery&nbsp;Date</th>
                      <th scope="col">Confirmation&nbsp;Date</th>
                      <th width="15%">Shedule&nbsp;Line&nbsp;Qty</th>
                      <th width="30%">Open&nbsp;Qty</th>
                      <th width="30%">Delivered&nbsp;Qty</th>
                      <th width="30%">ASN&nbsp;Qty</th>
                      <!-- <th width="30%">GR&nbsp;Qty</th> -->
                      <th width="30%">Vendor&nbsp;Confirmation&nbsp;Qty(Latest)</th>
                      <th width="30%">Vendor&nbsp;ProposedDate(latest)</th>
                      <th width="30%">Buyer&nbsp;Confirmation&nbsp;Qty(Latest)</th>
                      <th width="30%">Buyer&nbsp;Proposed&nbsp;Date(Latest)</th>

                    </tr>
                  </thead>
                  <tbody id="result">
                  </tbody>

                </table>
              </div>

            </div>
            <div id="home3" class="tab-pane fade">


              <div class="table-container">
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>Invoice&nbsp;Reference</th>
                      <th scope="col">GRN&nbsp;Number</th>
                      <th scope="col">GRN&nbsp;Date</th>
                      <th scope="col">GRN&nbsp;Qty</th>
                      <th scope="col">IR&nbsp;Date</th>
                      <th scope="col">Advance&nbsp;Payment&nbsp;Date</th>
                      <th scope="col">Advance&nbsp;Payment&nbsp;Value</th>
                      <th width="15%">Advance&nbsp;Payment&nbsp;Reference</th>
                    </tr>
                  </thead>
                    <tbody id="matrecstatus">

                    </tbody>


                </table>
              </div>

            </div>
            <div id="home4" class="tab-pane fade">


              <div class="table-container">
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                     
                      <th>Item No</th>
                      <th scope="col">Material</th>
                      <th scope="col">Desc</th>
                      <th scope="col">UOM</th>
                      <th scope="col">Qty</th>
                      <th scope="col">Date&nbsp;of&nbsp;Supply</th>
                      <th scope="col">Batch&nbsp;Number</th>
                      <th width="15%">Despatch&nbsp;Reference</th>
                    </tr>
                  </thead>
                    <tbody id="subcondata">

                  </tbody>

                </table>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>




  </section>

  <div class="modal fade" tabindex="-1" id="confirmModal"
         data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:300px;">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">Confirmation For Acknowledge</h4>
                   
                </div>
                <div class="modal-body">
                    <div class="form-group-inner input-with-success">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm12 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">Are you sure Acknowledge?</label>
                            </div>
                            <input type="hidden" id="statusid" name="statusid" >
                        </div>
                    </div>

                    <div class="form-group-inner input-with-success" style="height: 10px;">

                    </div>
                    <div class="form-group-inner input-with-success">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label class="login2 pull-left pull-left-pro"></label>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-select-list">
                                    <button type="button" class="btn btn-sm btn-warning login-submit-cs" value="{{ $pono }}" onclick="confirm(this.value);">Yes</button>
                                    <input type="button" value="No" style="background-color:blue;" onclick="closek();" class="btn btn-sm btn-primary login-submit-cs"  />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="confirmdeleteModal"
         data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:300px;">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">Confirmation For Delete</h4>
                   
                </div>
                <div class="modal-body">
                    <div class="form-group-inner input-with-success">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm12 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">Are you sure delete?</label>
                            </div>
                            <input type="hidden" id="statusid" name="statusid" >
                        </div>
                    </div>

                    <div class="form-group-inner input-with-success" style="height: 10px;">

                    </div>
                    <div class="form-group-inner input-with-success">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label class="login2 pull-left pull-left-pro"></label>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-select-list">
                                    <button type="button" class="btn btn-sm btn-warning login-submit-cs" onclick="confirmdelete();">Yes</button>
                                    <input type="button" value="No" style="background-color:blue;" onclick="opendatamodal();" class="btn btn-sm btn-primary login-submit-cs"  />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

 <div class="modal fade" tabindex="-1" id="notifyModal"
      data-keyboard="false" data-backdrop="static">
     <div class="modal-dialog modal-lg" style="width:1000px;">
         <div class="modal-content">
             <div class="modal-header">
                         <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                             <label class="login2 pull-left pull-left-pro"><font color="blue" >PO NO : {{$pono}}</font></label>
                         </div>
                         <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                             <label class="login2 pull-left pull-left-pro">Are you sure to send Notification?</label>
                         
                              <button type="button" class="btn btn-sm btn-warning login-submit-cs" value="{{$pono}}" onclick="confirmnotify(this.value);">Yes</button>
                        
                             <input type="button" value="No" style="background-color:blue;" onclick="closek();" class="btn btn-sm btn-primary login-submit-cs"  />
                         </div>
                         <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                          <img src="../assets/close.png" onclick="closek();" width="30" height="30" />
                         </div>
                           <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                         </div>
                
             </div>
             
             <div class="modal-body">
                 <div class="form-group-inner input-with-success">
                     <div class="row" id="notifyid">
                      

                     </div>
                 </div>
             
             </div>
         </div>
     </div>
 </div>
<div class="modal fade" tabindex="-1" id="showdataModal"
         data-keyboard="false" data-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="width:1800px;">
        
            <div class="modal-content">
                <div class="modal-header">

                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"><input type="hidden" id="pageid"/>
                                <h4 class="modal-title">Vendor - Update Delivery Dates & Qty</h4>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                               <select name="poitem1" id="poitem1" value="poitem1" class="form-control" onchange="getpolineitem(this.value);" >
             <option data-icon-class="icon-star-alt" value="">--Select--</option>
              @foreach ($itemlist as $list)
              <option data-icon-class="icon-star-alt" value="{{$list->po_item}}">{{$list->po_item}} {{$list->material_code}},{{$list->shor_text}}</option>
              @endforeach
            </select>
{{--                                <div id="pagination-links"> {{ $pagelist2->links() }}</div>--}}
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                              <input type="hidden" id="itemids" />
                                <button type="button"   class="btn btn-success" onclick="poshowhistory();">Show History</button>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                            <a href="viewpo?pono={{$pono}}&page=0"><img src="../assets/close.png" width="30" height="30" /></a>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">

                            </div>
                        </div>
                    <div class="row">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="table-container">
                                <!-- <div class="row" ><div class="col-lg-1"  ></div> <div class="col-lg-8"  ><font color="blue"> Current Po All Material Schedule Line </font> </div><div class="col-lg-2"  >  </div> </div>
                                <div class="row" ><div class="col-lg-1"  >    </div><div class="col-lg-10"   id="showotheritemdata">    </div><div class="col-lg-1"  >  </div> </div> -->
                                <div class="row" ><div class="col-lg-1"  ></div> <div class="col-lg-8"  ><font color="blue"> Current Material All Schedule Line </font> </div><div class="col-lg-2"  >  </div> </div>
                                <div class="row" ><div class="col-lg-1"  >    </div><div  class="col-lg-10"   id="showpagedata">    </div><div class="col-lg-1"  >  </div> </div>
                            </div>
                        </div>

                    </div>

                    <div class="row" >
                        <div class="col-lg-1" >     </div>
                        <div class="col-lg-10"   id="historydiv">     </div>
                        <div class="col-lg-1" >     </div>
                    </div>
                   
                </div>
                <div class="modal-body">
                    <div class="form-group-inner input-with-success">
                    <div class="table-container">

                    <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                     
                      <th>ItemNo</th>
                      <th scope="col">Material</th>
                      <th scope="col">Description</th>
                      <th scope="col">Schedule&nbsp;Line&nbsp;No</th>
                      <th scope="col">Delivery&nbsp;Date</th>
                      <th width="15%">Schedule&nbsp;Line&nbsp;Qty</th>
                        <th width="30%">Open&nbsp;Qty</th>
                      <th scope="col">Consolidated&nbsp;Delivery&nbsp;Date</th>
                      <th scope="col">Confirmation&nbsp;Date</th>
                      

                      <th width="30%">Delivered&nbsp;Qty</th>
                      <th width="30%">ASN&nbsp;Qty</th>
                      <!-- <th width="30%">GR&nbsp;Qty</th> -->
                      <th width="30%">Vendor&nbsp;Confirmation&nbsp;Qty(Latest)</th>
                      <th width="30%">Vendor&nbsp;ProposedDate(latest)</th>
                      <th width="30%">Buyer&nbsp;Confirmation&nbsp;Qty(Latest)</th>
                      <th width="30%">Buyer&nbsp;Proposed&nbsp;Date(Latest)</th>
                      <th width="30%">Buyer&nbsp;Acceptance&nbsp;Status</th>
                      <th width="30%">Delivery&nbsp;Line&nbsp;Status</th>
                    </tr>
                  </thead>
                  <tbody id="showresult">
                  </tbody>

                </table>
              </div>
              <div class="table-container">
                    <table class="table table-striped table-bordered">
                  <thead style="background-color: yellowgreen;">
                    <tr >
                     
                      <th>Slno</th>
                      <th scope="col">Action</th>
                      <th scope="col">Vendor&nbsp;Proposed&nbsp;Date</th>
                      <th scope="col">Vendor&nbsp;Proposed&nbsp;Qty</th>
                      <th scope="col">Vendor&nbsp;Comments</th>
                      <th scope="col">Vendor&nbsp;CreatedAt</th>
                      <th scope="col">Buyer&nbsp;Proposed&nbsp;Date</th>
                      <th scope="col">Buyer&nbsp;Proposed&nbsp;Qty</th>
                      <th scope="col">Buyer&nbsp;Comments</th>
                      <th scope="col">Buyer&nbsp;CreatedAt</th>
                     
                    </tr>
                  </thead>
                  <tbody id="showresultdata">
                  </tbody>

                </table>
              </div>
                    </div>

                    <div class="form-group-inner input-with-success" style="height: 10px;"> </div>
                    <div class="form-group-inner input-with-success">
                   
                    <div class="row" id="editdiv" style="display: none;">
                      
                    <div class="row">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                      
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <button type="button"  id="closediv" class="btn btn-success" onclick="closedivd();">Close</button>
                    </div>
                    </div>
                    <div class="row" style="height:10px;"></div>
                    <div class="row">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                    </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <input type="hidden" id="editid" name="editid"  />
                                <h5 class="modal-title">Vendor Confirmed Date :</h5>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <input type="date" required name="vconfirmdt"  id="vconfirmdt" class="form-control"/>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            </div>
                     </div>
                     <div class="row" style="height:10px;"></div>
                     <div class="row">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                    </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <h5 class="modal-title">Vendor Proposal Qty :</h5>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <input type="text" required name="vqty" id="vqty" class="form-control"/>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            </div>
                     </div>
                     <div class="row" style="height:10px;"></div>
                     <div class="row">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                    </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <h5 class="modal-title">Comments:</h5>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <textarea  rows="2" class="form-control" required name="vcomments"  id="vcomments"></textarea>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            </div>
                     </div>
                     <div class="row" style="height:10px;"></div>
                     <div class="row">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                    </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <button type="button" onclick="updatepoitem();"  class="btn btn-info" >Update</button>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            </div>
                     </div>

                     
                    </div>
                    <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <form id="contactForm"  >
                    <div class="row" id="recorddiv" >
                    
                    <table class="table table-bordered" id="dynamicTable">  

<tr>

    <th>Delivery Date</th>

    <th>Delivery Qty</th>

    <th>Description</th>

    <th>Action</th>

</tr>

<tr>  

    <td><input type="hidden" name="porecid" id="porecordsid"/>
    <input type="date" required name="addmore[0][dates]" class="form-control" /></td>  

    <td><input type="text" required onkeypress="return event.charCode &gt;= 48 &amp;&amp; event.charCode &lt;= 57"   name="addmore[0][qty]" placeholder="Enter Qty" class="form-control" /></td>  

    <td><textarea  rows="6" cols="120" class="form-control" required  name="addmore[0][comments]"></textarea></td>  

    <td><button type="submit" id="savebtn"  class="btn btn-sm btn-info login-submit-cs"  >Save</button><button type="button" name="add" id="add" class="btn btn-sm btn-success login-submit-cs">Add More</button>  </td>

</tr>  

</table> 
                    </div>
                    <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                               
                            
                               
                            </div>
                      </div>
                      </form>
                      </div>
                      <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                
                                </div>
                    </div>
                  
                </div>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="deleteid"/><input type="hidden" id="porec"/>
{{-- <input type="hidden" id="pageshowid" value="{{$page}}"/>--}}

<script>
function setMinDateForAllDateInputs() {
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1); // add 1 day

    // Format date to YYYY-MM-DD
    const minDate = tomorrow.toISOString().split('T')[0];

    // Apply to all date inputs
    document.querySelectorAll('input[type="date"]').forEach(function (input) {
        input.setAttribute('min', minDate);
    });
}

document.addEventListener("DOMContentLoaded", function () {
    setMinDateForAllDateInputs();

    document.getElementById("add").addEventListener("click", function () {
        let lastRow = document.querySelector("table tr:last-child");
        let newRow = lastRow.cloneNode(true);

        // Clear input values
        newRow.querySelectorAll("input, textarea").forEach(el => el.value = '');

        // Append new row
        lastRow.parentNode.appendChild(newRow);

        // Re-apply min date
        setMinDateForAllDateInputs();
    });
});
</script>


<script>
     

   

var i = 0;

   

$("#add").click(function(){



    ++i;



    $("#dynamicTable").append('<tr><td><input type="date" required name="addmore['+i+'][dates]" class="form-control" /></td><td><input type="text" required onkeypress="return event.charCode &gt;= 48 &amp;&amp; event.charCode &lt;= 57" name="addmore['+i+'][qty]"  class="form-control" /></td><td><textarea  rows="6" cols="120" class="form-control" required  name="addmore['+i+'][comments]"></textarea></td><td><button type="button" class="btn btn-sm btn-danger login-submit-cs  remove-tr" >Remove</button></td></tr>');

});



$(document).on('click', '.remove-tr', function(){  

     $(this).parents('tr').remove();

});  



</script>
  

<script>
    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth' // optional for smooth animation
        });
    }
    function poshowhistorybyid(val){
        $.ajax({
            type: 'post',
            url: '{{url('vendor/poshowhistorybyid')}}',
            data: {

                val     : val,
                '_token': '{{csrf_token()}}'
            },
            success: function (data) {
                scrollToTop();
                $("#historydiv").html(data).attr("style", "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;");
                document.getElementById("recorddiv").style.display="none";
            }
        });
    }
    function poshowhistory(){
        var val=document.getElementById("itemids").value;
        $.ajax({
            type: 'post',
            url: '{{url('vendor/poshowhistory')}}',
            data: {

                val     : val,po:document.getElementById("pono").value,
                '_token': '{{csrf_token()}}'
            },
            success: function (data) {
                scrollToTop();
                $("#historydiv").html(data).attr("style", "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;");

            }
        });
    }
    function allhistoryclose(){
        $("#historydiv").fadeOut();
    }
   

   function updatepoitem()
        {
         var editid= document.getElementById("editid").value;
         var vconfirmdt=  document.getElementById("vconfirmdt").value;
         var vqty= document.getElementById("vqty").value;
         var vcomments= document.getElementById("vcomments").value;
         
          $.ajax({
      type: 'post',
      url: "{{url('/vendor/updatevpo')}}",
      data: {
        editid: editid, vconfirmdt: vconfirmdt, vqty: vqty, vcomments: vcomments,
        '_token': '{{csrf_token()}}'
      },
              success: function(data) {
                  if (data.message === 'ok') {
                      alert('Update successful!');
                      window.location.reload();
                  } else {
                      alert(data.message);
                  }
              }
    });

        }
        function editthis(val)
        { 
          $('#savebtn').hide();
          document.getElementById("editid").value=val;
          document.getElementById("recorddiv").style.display="none";
          document.getElementById("editdiv").style.display="block";
          $.ajax({
      type: 'post',
      url: "{{url('/vendor/getitemdetails')}}",
      data: {
        po_itemid: val,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        var aa = data.split('/');
        document.getElementById("vconfirmdt").value= aa[0];
        document.getElementById("vqty").value= aa[1];
        document.getElementById("vcomments").value= aa[2];
      }
    });

        }
        function closedivd()
        {
          $('#savebtn').show();
          document.getElementById("editdiv").style.display="none";
          document.getElementById("recorddiv").style.display="block";
        }
        function delthis1(val)
        {
          document.getElementById("deleteid").value=val;
          $("#showdataModal").modal('hide');
          $("#confirmdeleteModal").modal('show');
        }
        function opendatamodal()
        {
          $("#showdataModal").modal('show');
        }
        function openconfirm()
        {
          $("#confirmModal").modal('show');
        }
        function closek()
        {
          
          $("#confirmModal").modal('hide');
          $("#showdataModal").modal('hide');
        }
        function closekk()
        {
          
          $("#confirmModal").modal('hide');
          $("#showdataModal").modal('hide');
        }
        function opendata(val)
        {
        document.getElementById('pageid').value=val;

                $("#showdataModal").modal('show');

          $.ajax({
      type: 'post',
      url: "{{url('/vendor/showmaterialdetailsupdate')}}",
      data: {
        po_itemid: val, pono:document.getElementById("pono").value,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {//alert(data);
          var aa = data.split('kk');
        $("#showresult").html(aa[0]);
          $("#showpagedata").html(aa[1]);
          $("#showotheritemdata").html(aa[2]);
        document.getElementById("porecordsid").value=val;
      }
    });

        }

        function getpoupdatedata(val)
        {
          document.getElementById("porec").value =val;
     
          $.ajax({
      type: 'post',
      url: "{{url('/vendor/getpoupdatedata')}}",
      data: {
        po_itemid: val, 
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        $("#showresultdata").html(data);
      }
    });

        }
        
      </script>

<script>
  $(document).ready(function() {

    $('#dtBasicExample').DataTable();
    $('.dataTables_length').addClass('bs-select');
  });

  $('#dtBasicExample').DataTable({
    responsive: true // Enable automatic column adjustments
  });
</script>
<script>
  $(document).ready(function() {
    $(".nav-tabs a").click(function() {
      $(this).tab('show');
    });
  });
</script>
<script>
  function confirm(val) {
    
    $.ajax({
      type: 'post',
      url: "{{url('/vendor/updatepo')}}",
      data: {
        pono: val,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
       window.location.href="viewpo?pono="+val+"&page=0";
      }
    });
  }
  function confirmdelete() {
    var val=document.getElementById("pono").value;
    $.ajax({
      type: 'post',
      url: "{{url('/vendor/deletelineitem')}}",
      data: {
        pono: document.getElementById("deleteid").value,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        $("#showdataModal").modal('show');
        getpoupdatedata(document.getElementById("porec").value);
       //window.location.href="viewpo?pono="+val;
      }
    });
  }
 function showmaterialnew(val) {
  alert(val);
 }
  function showmaterial(val) {
 document.getElementById("itemids").value= val;
     var pono= document.getElementById("pono").value;
    $.ajax({
      type: 'post',
      url: "{{url('/admin/showmaterialdetails')}}",
      data: {
        po_item: val, pono: pono,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {//alert(data);
        var aa = data.split('qq');
        $("#result").html(aa[0]);
        $("#subcondata").html(aa[1]);
        $("#matrecstatus").html(aa[2]);
        $('#poitem option').filter(function() {
      return $(this).text() === aa[3];
    }).prop('selected', true);

     $('#poitem1 option').filter(function() {

      return $(this).text() === aa[3];
    }).prop('selected', true);

      }
    });
  }
</script>
<script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>

    <script>
    $( document ).ready(function() {
      var poitemno=document.getElementById('poitemno').value;
      $.ajax({
      type: 'post',
      url: "{{url('/admin/showmaterialdetails')}}",
      data: {
        po_item: poitemno, pono: document.getElementById("pono").value,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        $("#result").html(data);

      }
    });
    });
 
    $('#contactForm').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: "{{url('/admin/postupdate')}}",
        method: 'POST',
        data: $(this).serialize(),
        // success: function (response) {
        //   $('#contactForm')[0].reset();
        //   $("#showdataModal").modal('show');
        //   getpoupdatedata(document.getElementById("porec").value);
        // }
        success: function(data) {
            alert('Successfully saved');

                  $('#contactForm')[0].reset();
                  $("#showdataModal").modal('show');
                  getpoupdatedata(document.getElementById("porec").value);

        },
        error: function(xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                alert(xhr.responseJSON.message); // e.g. "NotSaved"
            } else {
                alert('Item Qty Must Be Lessthan or Equal Open Qty!');
                // setTimeout(function() {
                //     window.location.reload();
                // }, 1000);
            }
        }
    });
});
 function notifyclose(){
      window.location.reload();
    }

    function notifytobuyer(val) {
        $("#notifyModal").modal('show');
  $.ajax({
      type: 'post',
      url: "{{url('/admin/getnotifydata')}}",
      data: {
        pono: document.getElementById("pono").value,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {//alert(data);
        
      
          $("#notifyid").html(data);
        
        
      }
    });
    }
    function confirmnotify(val) {

        $.ajax({
            type: 'POST',
            url: "{{ url('/vendor/notifytobuyer') }}",
            data: {
                pono: val,
                _token: '{{ csrf_token() }}'
            },
            success: function(data) {
                setTimeout(function() {
                    window.location.reload();
                }, 1000);
            },
            error: function(xhr, status, error) {
                alert('Error: ' + error);
            }
        });

    }
     function getpolineitem(val) {
document.getElementById("itemids").value=val;
        $.ajax({
      type: 'post',
      url: "{{url('/vendor/getpolineitem')}}",
      data: {
        po_itemid: val, pono: document.getElementById("pono").value,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {//alert(data);
        
      
          $("#showpagedata").html(data);
        
        
      }
    });

    }
function closek()
{
    $("#notifyModal").modal('hide');
}
    </script>
@stop