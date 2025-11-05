@extends('admink.template')
@section('main')
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<div class="content-wrapper">


  <!-- Main content -->
  <section class="content">




    <div class="row">
      <div class="col-md-12">

        <!-- LINE CHART -->
        <div class="box box-info">
          <div class="box-header with-border">

            <div class="row">
              <div class="col-lg-8" >
                <div class="button-row-container">

                  <button class="btn btn-info">Download To Excel</button>
                  <button class="btn btn-success">Upload From Excel</button>
                  <button class="btn btn-success" value="{{$pono}}" onclick="uploadvendordoc(this.value)">Attachment</button>
                </div>
              </div>
              <div class="col-lg-2" >
                <div class="button-row-container1">
{{--                  @if($po_notifytoconfirm=="0" )--}}
{{--                    <button class="btn btn-danger w-50 h-10" value="{{$pono}}" onclick="mdrnotifyconfirmtovendor(this.value);" >Confirm Vendor</button>--}}
{{--                  @else--}}
{{--                    <button class="btn btn-success w-50 h-10"  >Confirmed  Vendor</button>--}}
{{--                  @endif--}}
{{--                  @if($po_notifytovendor=="0" )--}}
{{--                    <button class="btn btn-danger w-50 h-10" value="{{$pono}}" onclick="mdrnotifytovendor(this.value);" >Notify To Vendor</button>--}}
{{--                  @else--}}
{{--                    <button class="btn btn-success w-50 h-10"  >Notified To Vendor</button>--}}
{{--                  @endif--}}
{{--                  <!-- @if($po_acknowledge_date=="NULL" || $po_acknowledge_date=="" )--}}
{{--                    <button class="btn btn-primary w-50 h-10" value="{{ $pono }}" onclick="openconfirm(this.value);">Acknowledge</button>--}}
{{--                  @else--}}
{{--                    <button class="btn btn-warning w-50 h-10" >Acknowledged : {{$ackdate}}</button>--}}
{{--                  @endif -->--}}
{{--                  @if($opencnt<$closedcnt)--}}
{{--                    <button class="btn btn-info" onclick="confirmits()">Confirm</button>--}}
{{--                  @endif--}}
{{--                  <button class="btn btn-info" value="{{$pono}}" onclick="historythis(this.value)">History</button>--}}
{{--                   @if($pocheck>0 )--}}
{{--                  <button class="btn btn-warning" onclick="collectBuyerData()">Save</button>--}}
{{--                    @endif--}}
                  <button class="btn btn-success" style="background-color: #9FAFD1;" onclick="history.back()" >Back</button>
                </div>
                </div>


              </div>
            </div>
            <div class="row" id="vendorupload" style="display: none; padding: 15px; background-color: #eef; margin-top: 10px; border: 1px solid #ccc;">
 <form name="hi" method="post" action="buyerpostattach" enctype="multipart/form-data">
<div class="row" >
              <div class="col-lg-10" ><font color="blue"> <h4>Upload Attachments  </h4></font>  </div>
              <div class="col-lg-1" > <img src="../assets/close.png" onclick="closeattachment();" width="30" height="30" /></div>
              <div class="col-lg-1" >  <input type="hidden"  name="pono" value="{{$pono}}"  class="form-control" /> </div>
            </div>
            <div style="height:5px;"></div> 
<div class="row" >
              <div class="col-lg-2" > Invoice Numbers :   </div><div class="col-lg-4" > <input type="text" value="{{$invnos}}" autocomplete="off" required name="invnos"  class="form-control" />  </div>
              <div class="col-lg-2" > Invoice Dates :   </div><div class="col-lg-4" > <input type="date" value="{{$invdts}}" autocomplete="off" required name="invdts"  class="form-control" />  </div>

            </div>
            <div style="height:5px;"></div>
            <div class="row" >
              <div class="col-lg-2" > AWB Number  :   </div><div class="col-lg-4" > <input type="text"  value="{{$awbno}}"  required autocomplete="off" name="awbno"  class="form-control" />  </div>
              <div class="col-lg-2" > AWB Date :   </div><div class="col-lg-4" > <input type="date" value="{{$awbdt}}"  required autocomplete="off" name="awbdt"  class="form-control" />  </div>

            </div>
             <div style="height:5px;"></div>
             <div class="row" >
              <div class="col-lg-2" > Freight Forwarder Name  :   </div><div class="col-lg-4" > <input type="text" value="{{$freightname}}" autocomplete="off" required name="freightname"  class="form-control" />  </div>
              <div class="col-lg-4" > Physical Shipment Handover Date to Freight Forwarder :   </div><div class="col-lg-2" > <input type="text" value="{{$shipmentdt}}" autocomplete="off" required name="shipmentdt"  class="form-control" />  </div>

            </div>
             <div style="height:5px;"></div>
             <div class="row" >
              <div class="col-lg-2" > AWB Docs :   </div><div class="col-lg-4" > <input type="file" name="awb" multiple   class="form-control" />
              @if($awb!="")<a href="../upload/{{$awb}}" download><i class="fa fa-download"></i> </a> @endif
             </div>
              <div class="col-lg-2" > INVOICE Docs :   </div><div class="col-lg-4" > <input type="file" name="inv" multiple   class="form-control" />  @if($inv!="")<a href="../upload/{{$inv}}" download><i class="fa fa-download"></i> </a> @endif </div>
            </div>
             <div style="height:5px;"></div>
             <div class="row" >
              <div class="col-lg-2" > COC  Docs :   </div><div class="col-lg-4" > <input type="file" name="coc" multiple   class="form-control" /> @if($coc!="")<a href="../upload/{{$coc}}" download><i class="fa fa-download"></i> </a> @endif  </div>
              <div class="col-lg-2" > PACKING LIST Docs :   </div><div class="col-lg-4" > <input type="file" name="packing" multiple   class="form-control" /> @if($packing!="")<a href="../upload/{{$packing}}" download><i class="fa fa-download"></i> </a> @endif  </div>
            </div>
             <div style="height:5px;"></div>
             <div class="row" >
              <div class="col-lg-2" > Other Documents :   </div><div class="col-lg-4" > <input type="file" name="other" multiple   class="form-control" />@if($other!="")<a href="../upload/{{$other}}" download><i class="fa fa-download"></i> </a> @endif  </div>
              <div class="col-lg-2" > <input type="submit" value="Save" style="background-color:green;"  class="btn btn-sm btn-primary login-submit-cs"  /></div><div class="col-lg-4" >   </div>
            </div>
 </form>
</div>
<div class="row" id="infoBox" style="display: none; padding: 15px; background-color: #eef; margin-top: 10px; border: 1px solid #ccc;">
  <div id="mdrresult"></div>
</div>

<script>
  function toggleInfo() {
    const box = document.getElementById('infoBox');
    box.style.display = box.style.display === 'none' ? 'block' : 'none';
  }
</script>
          <div class="row" >
            <div class="col-lg-1" >     </div>
            <div class="col-lg-10"   id="historydiv">     </div>
            <div class="col-lg-1" >     </div>
          </div>

            <style>
              .button-row-container {
                border: 2px solid #ccc;
                border-radius: 8px;
                padding: 15px;
                background-color: #f9f9f9;
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: flex-start;
              }
              .button-row-container1 {
                border: 2px solid white;
                border-radius: 8px;
                padding: 15px;
                background-color: #f9f9f9;
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: flex-start;
              }

              /* Optional: Make all buttons same width */
              .button-row-container .btn {
                min-width: 60px;
                text-align: center;
              }
              .button-row-container1 .btn {
                min-width: 70px;
                text-align: center;
              }
            </style>


            <div style="height: 10px;"></div>
            <div class="box-body">

              <div style="overflow-x: auto;">
                {{--              <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">--}}
                <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
                <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>




                <table id="example" class="table table-striped table-bordered" cellspacing="0" width="100%">
                  <thead>
                    <tr>
                       <th></th> 
                      <th>Slno</th>
                      <th width="15%">PO&nbsp;Number</th>
                        <th width="15%">Status</th>
                        <th width="15%">Delivery Line Status</th>
                      <th scope="col">PO&nbsp;Acknowledge&nbsp;Date</th>
                      <th scope="col">Purchase&nbsp;Doc.&nbsp;Item</th>

                      <th scope="col">Material</th>
                      <th scope="col">Material&nbsp;Desc</th>
                      <th scope="col">UOM</th>
                      <th scope="col">Delivery&nbsp;Date</th>
                      <th scope="col">Weekly&nbsp;Consolidated&nbsp;Date</th>
                      <th width="2%">Schd&nbsp;Qty</th>
                      <th width="2%">Delivered&nbsp;Qty</th>
                      <th width="2%">Buyer&nbsp;MDR&nbsp;Qty</th>
                      <th width="2%">Vendor&nbsp;Asn&nbsp;Qty</th>


                      <th width="2%">Vendor&nbsp;Proposed&nbsp;Qty</th>
                      <th width="2%">Vendor&nbsp;Proposed&nbsp;Date</th>
                      <th width="2%">Buyer&nbsp;Proposed&nbsp;Qty</th>
                      <th width="2%">Buyer&nbsp;Proposed&nbsp;Date</th>
                      <th width="2%">Confirm&nbsp;Date</th>

                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($recordlist as $list)
                    <?php $pono=$list->mdr_po_no;?>
                    <tr><td class="details-control"> <button type="button" class="btn btn-sm btn-warning login-submit-cs" >Expand</button></td>
                      <td>{{$i++}}</td>
                      <td style="color:red;">{{$list->mdr_po_no}}</td>
                        <td >
                            <?php $pono=$list->mdr_po_no;
                            echo $status = DB::table('mdr_asn')->where('mdr_po_no', $list->mdr_po_no)->first()->status;
                            ?>
                        </td>
                        <td style="color:blue;">{{$list->buyer_accepted}}</td>
                      <td> {{$list->po_acknowledge_date}}</td>
                      <td><?php
                      echo $purchase_doc_item = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->sum('purchase_doc_item');
                      ?>
                      </td>

                      <td> {{$list->material}}</td>
                      <td>{{$list->material_desc}}</td>
                      <td>{{$list->uom}}</td>
                      <td>{{$list->delivery_date}}</td>
                      <td>{{$list->weekly_consolidated_date }}</td>
                      <td><?php
                      echo $schd_qty = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->sum('schd_qty');
                      ?>
                      </td>
                      <td><?php
                      echo $delivered_qty = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->sum('delivered_qty');
                      ?>
                      </td>
                      <td><?php
                      echo $buyer_mdr_qty = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->sum('buyer_mdr_qty');
                      ?>
                      </td>
                      <td><?php
                      echo $vendor_asn_qty = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->sum('vendor_asn_qty');
                      ?>
                      </td>


                      <td><?php
                      echo $vendor_proposed_qty = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->sum('vendor_proposed_qty');
                      ?>
                      </td>
                      <td>{{$list->vendor_proposed_date}}</td>
                      <td><?php
                      echo $buyer_proposed_qty = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->sum('buyer_proposed_qty');
                      ?>
                      </td>
                      <td>{{$list->buyer_proposed_date}}</td>
                      <td>{{$list->confirm_date}}</td>

                   </tr>
                    @endforeach
                  </tbody>

                </table>
              </div>
             

            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
      </div>

      <!-- /.content -->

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
                      <button type="button" class="btn btn-sm btn-warning login-submit-cs" value="" onclick="confirm(this.value);">Yes</button>
                      <input type="button" value="No" style="background-color:blue;" onclick="closek();" class="btn btn-sm btn-primary login-submit-cs"  />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

  </section>
  <!-- /.content -->
</div>
<script>

document.addEventListener('input', function (e) {
    if (e.target.classList.contains('only-numbers')) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    }
});

function enforceBuyerDateValidation() {
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    const minDateStr = tomorrow.toISOString().split('T')[0];

    document.querySelectorAll("input.buyer-date").forEach(function(input) {
        input.min = minDateStr;

        // Clear value if less than tomorrow
        input.addEventListener("change", function () {
            if (input.value < minDateStr) {
                alert("Please select a date greater than today.");
                input.value = '';
            }
        });
    });
}

// Run on page load
document.addEventListener("DOMContentLoaded", enforceBuyerDateValidation);

// If you're adding rows via AJAX or JS later, call enforceBuyerDateValidation() again.
</script>
<script>
  function scrollToTop() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth' // optional for smooth animation
    });
  }
  function confirmits() {
    if (confirm("Are you sure to confirm?")) {
      const rows = document.querySelectorAll('tr');
      const dataArray = [];

      rows.forEach(row => {
        const id = row.querySelector('.buyer-id')?.value;
        const qty = row.querySelector('.buyer-qty')?.value;
        const date = row.querySelector('.buyer-date')?.value;
        const message = row.querySelector('.vendor-message')?.value;
        if (id && qty && date) {
          dataArray.push({id: id, qty: qty, date: date, message: message});
        }
      });

      console.log(dataArray);

      // Send to server
      sendToServernew(dataArray);
    }else{}
  }
  function sendToServernew(dataArray) {
    fetch('../buyer/save-buyer-data-confirm', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ vendorData: dataArray })
    })
            .then(response => response.json())
            .then(result => {

              console.log(result['message']);
              if(result['message']=="Buyer data saved successfully")
              {
                alert("Saved Successfully");
                setTimeout(function() {
                  window.location.reload();
                }, 3000);
              }else if(result['message']=="Item Qty Must Be Lessthan or Equal Schd Qty"){
                alert("Item Qty Must Be Lessthan or Equal Schd Qty");
              }
              else if(result['message']=="Proposed Date Must Be Greaterthan Current Date"){
                alert("Proposed Date Must Be Greaterthan Current Date");
              }
              else if(result['message']=="Please fill the message"){
                alert("Please fill the message");
              }
            })
            .catch(error => {
              console.error('Error saving data:', error);
            });
  }
  function confirmthis(val)
  {

    if (confirm("Are you sure to confirm?")) {
      $.ajax({
        type: 'post',
        url: '{{url('buyer/confirmbyid')}}',
        data: {

          val: val,
          '_token': '{{csrf_token()}}'
        },
        success: function (data) {
          alert('Successfully Confirmed!');
          setTimeout(function() {
            window.location.reload();
          }, 3000);
        }
      });
    }else{}}
  function showhistory(val)
  {//alert(val);
    //
    $.ajax({
      type: 'post',
      url: '{{url('buyer/getbuyerasnhistorybyid')}}',
      data: {

        val     : val,
        '_token': '{{csrf_token()}}'
      },
      success: function (data) {
        scrollToTop();
        $("#historydiv").html(data).attr("style", "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;");

      }
    });
  }
  function historythis(val)
  {//alert(val);
    //
    $.ajax({
      type: 'post',
      url: '{{url('buyer/getbuyerasnhistorybypo')}}',
      data: {

        val     : val,
        '_token': '{{csrf_token()}}'
      },
      success: function (data) {
        scrollToTop();
        $("#historydiv").html(data).attr("style", "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;");

      }
    });
  }
  $(function () {
    console.log("jQuery Loaded");

    // Delegated binding to body works even if rows are loaded dynamically
    $('body').on('click', '.save-row', function () {
      console.log("💾 Save row clicked");

      let $row = $(this).closest('tr');
      let id = $row.data('id');
      let qty = $row.find('.buyer-qty').val();
      let date = $row.find('.buyer-date').val();
      let message = $row.find('.vendor-message').val();
      $.ajax({
        url: "../buyer/save-row-data",
        type: "POST",
        data: {
          id: id,
          qty: qty,
          date: date,message: message,
          _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
          if (data.message === "Saved") {
            alert('Saved');
          } else {
            alert('Not Saved');
          }
        },
        error: function(xhr) {
          if (xhr.responseJSON && xhr.responseJSON.message) {
            alert(xhr.responseJSON.message); // e.g. "NotSaved"
          } else {
            alert('Something went wrong!');
          }
        }
      });
    });
  });
</script>
<script>
  function collectBuyerData() {
    const rows = document.querySelectorAll('tr');
    const dataArray = [];

    rows.forEach(row => {
      const id = row.querySelector('.buyer-id')?.value;
      const qty = row.querySelector('.buyer-qty')?.value;
      const date = row.querySelector('.buyer-date')?.value;
      const message = row.querySelector('.vendor-message')?.value;
      if (id && qty && date) {
        dataArray.push({ id: id, qty: qty, date: date, message: message });
      }
    });

    console.log(dataArray);

    // Send to server
    sendToServer(dataArray);
  }
  function sendToServer(dataArray) {
    fetch('../buyer/save-buyer-data', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ vendorData: dataArray })
    })
            .then(response => response.json())
            .then(result => {

              console.log(result['message']);
              if(result['message']=="Buyer data saved successfully")
              {
                alert("Saved Successfully");
              }else if(result['message']=="Item Qty Must Be Lessthan or Equal Schd Qty"){
                alert("Item Qty Must Be Lessthan or Equal Schd Qty");
              }
              else if(result['message']=="Proposed Date Must Be Greaterthan Current Date"){
                alert("Proposed Date Must Be Greaterthan Current Date");
              }
              else if(result['message']=="Please fill the message"){
                alert("Please fill the message");
              }
            })
            .catch(error => {
              console.error('Error saving data:', error);
            });
  }

  function loadDetails(rowData, callback) {
  const id = rowData[2]; // Column index for ID

  $.ajax({
    type: 'POST',
    url: '../admin/poasndetails', // Laravel route to fetch expanded row data
    data: {
      value: id,
      _token: $('meta[name="csrf-token"]').attr('content')
    },
    success: function (data) {
      const html = data;
      callback(html);
    },
    error: function () {
      callback('<div style="padding:10px;color:red;">Error loading data</div>');
    }
  });
}
 function asnnotifyclose(){//alert('sdfs');
       document.getElementById('infoBox').style.display='none';
    }
$(document).ready(function () {
  const table = $('#example').DataTable({
    order: [[1, 'asc']],
    columnDefs: [
      { orderable: false, className: 'details-control', targets: 0 }
    ]
  });

  $('#example tbody').on('click', 'td.details-control', function () {
    const tr = $(this).closest('tr');
    const row = table.row(tr);

    if (row.child.isShown()) {
      row.child.hide();
      tr.removeClass('shown');
      $(this).find('i').removeClass('fa-arrow-down').addClass('fa-arrow-right');
    } else {
      row.child('<div>Loading...</div>').show();
      tr.addClass('shown');
      $(this).find('i').removeClass('fa-arrow-right').addClass('fa-arrow-down');

      loadDetails(row.data(), function (html) {
        row.child(html).show();
      });
    }
  });
});
  function mdrnotifytovendor(val)
  {

      $("#historydiv").fadeOut();
      $.ajax({
        type: 'post',
        url: "{{url('/buyer/showmdrnotifydata')}}",
        data: {
          pono: val,
          '_token': '{{csrf_token()}}'
        },
        success: function(data) {
           $("#mdrresult").html(data);
          toggleInfo(); 
         // window.location.href="viewmdr_asn?pono="+val;
        }
      });

   
  }
  //  function mdrnotifytobuyernew(val)
  // {

    

  //  // if (confirm("Are you sure notify to vendor?")) {
  //     // $.ajax({
  //     //   type: 'post',
  //     //   url: '{{url('buyer/mdrnotifytovendor')}}',

  //     //   data: {
  //     //     pono: val,
  //     //     '_token': '{{csrf_token()}}'
  //     //   },
  //     //   success: function(data) {
  //     //     window.location.href="viewmdr_asn?pono="+val;
  //     //   }
  //     // });
  //  // }
  // }
  function noti(val)
  {
   // alert('sdfsdf');
      $.ajax({
        type: 'post',
        url: '{{url('buyer/mdrnotifytovendor')}}',

        data: {
          pono: val,
          '_token': '{{csrf_token()}}'
        },
        success: function(data) {
          window.location.href="viewmdr_asn?pono="+val;
        }
      });
    }
   function allasnhistoryclose(){//alert('sdfs');
        $("#historydiv").fadeOut();
    }
     function uploadvendordoc(val){//alert('sdfs');
       document.getElementById('vendorupload').style.display='block';
    }
  function mdrnotifyconfirmtovendor(val)
  {
      if (confirm("Are you sure confirm to vendor?")) {
          $.ajax({
              type: 'post',
              url: '{{url('buyer/mdrnotifyconfirmtovendor')}}',

              data: {
                  pono: val,
                  '_token': '{{csrf_token()}}'
              },
              success: function(data) {
                  window.location.href="viewmdr_asn?pono="+val;
              }
          });
      }
  }
</script>
@stop




