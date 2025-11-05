@extends('buyer.template')
@section('main')
 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


{{-- <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>--}}
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script> -->

<link href="https://cdn.datatables.net/v/dt/dt-1.13.4/datatables.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">

<style>
  .table-container {
    max-height: 200px;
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
        <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12"><input type="hidden" value="{{$poitemno}}" id="poitemno"/>
          <h4>Purchase Order No : {{$pono}} / Vendor ID : {{$vendorid}}/ Vendor Code : {{$vendor_code}}/ Vendor Name : {{$vendor_name}}</h4>
        </div>


        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
          @if($po_acknowledge_date=="NULL" || $po_acknowledge_date=="" )
           
           @else
           <button class="btn btn-warning w-50 h-10" >Acknowledged Date : {{$po_acknowledge_date}}</button>
           @endif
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
              <label class="login2 pull-left pull-left-pro">Inco Terms : </label> {{$incoTerm}} {{$incodesc}}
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
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro"></label> Terst test
            </div>

            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro"></label>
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
              <label class="login2 pull-left pull-left-pro">Plant Code : </label>{{$plant}}
            </div>
            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
              <label class="login2 pull-left pull-left-pro">From Address : </label>{{$fromaddname}},{{$fromadd}}
            </div>

            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
              <label class="login2 pull-left pull-left-pro">To Address : </label>
            </div>


          </div>
          <div style="height: 10px;"></div>
          <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Buyer Code : </label>{{$buyer_code}}
            </div>

            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Buyer Name : </label>{{$buyer_description}}
            </div>

            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Buyer Email ID :</label> {{$buyer_email}}
            </div>
          </div>
        </div>
        {{-- 4th Tab       --}}
        <div id="menu3" class="tab-pane fade" style="height: 70px;">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro"></label> Test test
            </div>

            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro"></label>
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
              <label class="login2 pull-left pull-left-pro">Tax Value : </label>{{$tax_value}}
            </div>
          </div>
          <div style="height: 10px;"></div>
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Duty Value : </label>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
              <label class="login2 pull-left pull-left-pro">Total PO Value : </label> {{$base_povalue+$tax_value}}
            </div>
          </div>


        </div>
        <div style="height: 10px;"></div>
        <div class="container">

          <ul class="nav nav-tabs">
            <li class="active"><a href="#home1">Item Details</a></li>


          </ul>

          <div class="tab-content">
            <div id="home1" class="tab-pane fade in active">

              <div class="table-container">
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>Item&nbsp;No</th>
                      <th scope="col">A</th>
                      <th scope="col">K</th>
                      <th scope="col">Material</th>
                      <th scope="col">Material&nbsp;Description</th>
                      <th scope="col">PO&nbsp;Qty</th>
                      <th scope="col">PO&nbsp;Open&nbsp;Qty</th>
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
                      <th scope="col">Delivered&nbsp;Qty</th>
                      <th scope="col">ASN&nbsp;Qty</th>
                      <th scope="col">Open&nbsp;Qty</th>
                      <th scope="col">Delivery&nbsp;Completed</th>
                      <th scope="col">Deleted</th>
                      <th scope="col">Reqmt&nbsp;no(only&nbsp;Buyer)</th>
                      <th scope="col">Requisitioner(only&nbsp;Buyer)</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($itemlist as $list)
                    <tr>
                      <td>{{$list->po_item}}</td>

                      <td>{{$list->po_accz_ass}}</td>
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
                      <td>{{$list->material_code}}</td>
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
                        echo  $grn_quantity = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('po_item', $poitem)->sum('grn_quantity');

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
                      <td>{{$list->tax_amt}}</td>
                      <td></td>
                      <td>
                        <?php

                        $poitem = $list->po_item;
                        echo  $item_amt = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('po_item', $poitem)->sum('item_amt');

                        ?>

                      </td>
                      <td></td>
                      <td>
                        <?php

                        $poitem = $list->po_item;
                        echo  $asnqty = DB::table('purchase_order_items')->where('purchase_order_items.purchase_order_number', $pono)->where('po_item', $poitem)->sum('asn_quantity');

                        ?>

                      </td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                    </tr>
                    @endforeach
                  </tbody>

                </table>
              </div>
            </div>

          </div>

        </div>
       
        <div class="row">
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
            <li><a href="#home3">PO History</a></li>
            <li><a href="#home4">SUBcon / RMA Issued Parts</a></li>
          </ul>

          <div class="tab-content">
            <div id="home2" class="tab-pane fade in active">


              <div class="table-container">
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>ItemNo</th>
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
                      <th width="30%">Buyer&nbsp;Acceptance&nbsp;Status</th>
                      <th width="30%">Delivery&nbsp;Line&nbsp;Status</th>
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
                  <tbody>
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                    </tr>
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
                  <tbody>
                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                    </tr>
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

    <div class="modal fade" id="recordModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="width:400px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Buyer - Update Delivery Dates & Qty</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body"><input type="hidden" id="recid" />
      <div class="table-container">
                <table class="table table-striped table-bordered">
                
                    <tr style="background-color:white;width:180px;"><th>Vendor Date:<input type="date"  readonly id="vendordate"></th> <td style="background-color:white;width:250px;">Buyer Date:<input type="date" id="buyerdate"></td> </tr>
                    <tr style="background-color:white;width:180px;"><th>Vendor Qty:<input type="text" readonly id="vendorqty"></th> <td style="background-color:white;width:250px;">Buyer Qty:<input type="text" id="buyerqty"></td> </tr>
                    <tr style="background-color:white;width:180px;"><th>Vendor Comments:<textarea  rows="2" class="form-control" readonly  id="vendorcomments"></textarea></th> <td style="background-color:white;width:250px;">Buyer Comments:<textarea  rows="2" class="form-control" required  id="buyercomments"></textarea></td> </tr>
                 

                </table>
              </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="showdata();">Save </button>
      </div>
    </div>
  </div>
</div>
</div>


<div class="modal fade" tabindex="-1" id="showdataModal"
         data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:1200px;height:1200px;">
            <div class="modal-content">
                <div class="modal-header">

                        <div class="row">
                            <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                <h4 class="modal-title">Buyer - Update Delivery Dates & Qty</h4>
                            </div>
                           
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <a href="viewpo?pono={{$pono}}"><input type="button" value="Close" style="background-color:blue;" class="btn btn-sm btn-primary login-submit-cs"  /></a>
                            </div>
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
                      <th width="15%">Shedule&nbsp;Line&nbsp;Qty</th>
                      <th scope="col">Consolidated&nbsp;Delivery&nbsp;Date</th>
                      <th scope="col">Confirmation&nbsp;Date</th>
                      
                      <th width="30%">Open&nbsp;Qty</th>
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
              <div class="form-group-inner input-with-success">
              <div class="table-container">
                    <table class="table table-striped table-bordered">
                  <thead style="background-color: lightblue;">
                    <tr >
                    <th scope="col">Update</th>
                      <th>Slno</th>
                      <th scope="col">Vendor&nbsp;Confirmed&nbsp;Date</th>
                      <th scope="col">Vendor&nbsp;Proposal&nbsp;Qty</th>
                      <th scope="col">Vendor&nbsp;Comments</th>
                      <th scope="col">CreatedAt</th>
                      <th scope="col">Buyer&nbsp;Confirmed&nbsp;Date</th>
                      <th scope="col">Buyer&nbsp;Proposal&nbsp;Qty</th>
                      <th scope="col">Buyer&nbsp;Comments</th>
                      
                    </tr>
                  </thead>
                  <tbody id="showresultdata">
                  </tbody>

                </table>
              </div>
                    </div>

                    <div class="form-group-inner input-with-success" style="height: 10px;"> </div>
                    <div class="form-group-inner input-with-success">
                   
                    <!-- <form name="postform" action="postupdate" method="post" enctype="multipart/form-data">
                    <div class="row">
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

    <td><input type="text" required onkeypress="return event.charCode &gt;= 48 &amp;&amp; event.charCode &lt;= 57"   name="addmore[0][qty]" placeholder="Enter your Qty" class="form-control" /></td>  

    <td><textarea  rows="2" class="form-control" required  name="addmore[0][comments]"></textarea></td>  

    <td><button type="button" name="add" id="add" class="btn btn-success">Add More</button></td>  

</tr>  

</table> 
                    </div>
                    <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                               
                                    <button type="submit" id="savebtn"  class="btn btn-sm btn-success login-submit-cs"  >Save</button>
                               
                            </div>
                      </div>
                      </form> -->
                    </div>
                  
                </div>
            </div>
        </div>
    </div>
</div>
<script>
     

   

var i = 0;

   

$("#add").click(function(){



    ++i;



    $("#dynamicTable").append('<tr><td><input type="date" required name="addmore['+i+'][dates]" class="form-control" /></td><td><input type="text" required onkeypress="return event.charCode &gt;= 48 &amp;&amp; event.charCode &lt;= 57" name="addmore['+i+'][qty]"  class="form-control" /></td><td><textarea  rows="2" class="form-control" required  name="addmore['+i+'][comments]"></textarea></td><td><button type="button" class="btn btn-danger remove-tr">Remove</button></td></tr>');

});



$(document).on('click', '.remove-tr', function(){  

     $(this).parents('tr').remove();

});  



</script>
  

<script>
  function buyerupdate(val)
        {
          document.getElementById("recid").value=val;
          $("#showdataModal").modal('hide');
          $("#recordModal").modal('show');
          var val= document.getElementById("recid").value;
          $.ajax({
      type: 'post',
      url: "{{url('/buyer/getdata')}}",
      data: {
        po_itemid: val, 
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        res = data.split('/');
        document.getElementById("vendordate").value= res[0];
        document.getElementById("vendorqty").value= res[1];
        document.getElementById("vendorcomments").value= res[2];
        document.getElementById("buyerdate").value= res[3];
        document.getElementById("buyerqty").value= res[4];
        document.getElementById("buyercomments").value= res[5];
      }
    });
        }
        function showdata()
        {
          $("#showdataModal").modal('show');
          $("#recordModal").modal('hide');
         var buyerdate=  document.getElementById("buyerdate").value;
         var buyerqty=  document.getElementById("buyerqty").value;
         var buyercomments=  document.getElementById("buyercomments").value;
         var val= document.getElementById("recid").value;
         $.ajax({
      type: 'post',
      url: "{{url('/buyer/postupddata')}}",
      data: {
        po_itemid: val,  buyerdate: buyerdate,  buyerqty: buyerqty,  buyercomments: buyercomments, 
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        getpoupdatedata(data);
      }
    });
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
        
          $("#showdataModal").modal('show');
          $.ajax({
      type: 'post',
      url: "{{url('/buyer/showmaterialdetailsupdate')}}",
      data: {
        po_itemid: val, pono: {{$pono}},
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        $("#showresult").html(data);
        document.getElementById("porecordsid").value=val;
      }
    });

        }

        function getpoupdatedata(val)
        {
        
     
          $.ajax({
      type: 'post',
      url: "{{url('/buyer/getpoupdatedata')}}",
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
      url: "{{url('/buyer/updatepo')}}",
      data: {
        pono: val,
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
       window.location.href="viewpo?pono="+val;
      }
    });
  }

  function showmaterial(val) {

    $.ajax({
      type: 'post',
      url: "{{url('/buyer/showmaterialdetails')}}",
      data: {
        po_item: val, pono: {{$pono}},
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        $("#result").html(data);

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
      url: "{{url('/buyer/showmaterialdetails')}}",
      data: {
        po_item: poitemno, pono: {{$pono}},
        '_token': '{{csrf_token()}}'
      },
      success: function(data) {
        $("#result").html(data);

      }
    });
    });
 
   
    </script>
@stop