@extends('buyer.template')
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

      <div class="row">
        <div class="col-md-12">

          <!-- LINE CHART -->
          <div class="box box-info">
            <div class="box-header with-border">
              <form name="hi" method="post" enctype="multipart/form-data" action="asn_order">
                <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <h3 class="box-title"><span>Material Despatch Request</span> <i class="fa fa-chevron-right"></i> <font color="orange">Status :  {{$status}}</font> </h3></h3>
                  </div>


                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                    <button type="button" class="btn btn-warning btn-sm" id="filtershowbtn" onclick="showfilter()"><i class="fa fa-eye"></i> Show Filter</button>
                    <button type="button" class="btn btn-info btn-sm" id="filterhidebtn" style="display:none;" onclick="hidefilter()"><i class="fa fa-eye-slash"></i> Hide Filter</button>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <button type="submit" class="btn btn-warning btn-sm" style="margin-top: 1px;width: 100px;"><i class="fa fa-filter"></i> Filter</button>
                    <button type="button" class="btn btn-info btn-sm" style="margin-top: 1px;;width: 100px; margin-left: 10px;" onclick="resetForm();"><i class="fa fa-refresh"></i> Reset</button>

                  </div>
                </div>


                  <div class="filter-component" id="filtersection" style="display:none;">

                      <div class="container" id="filtersection" >
                          <div class="row">
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                  <label for="inputSelectCountry" class="form-label"><strong>MDR Plant</strong></label>
                                  <select class="form-control" name="mdrplant"    aria-label="Default select example">
                                      <option value="">--------Select -------</option>
                                      @foreach ($mdrplant as $list)
                                          <option value="{{$list->mdr_plant}}">{{$list->mdr_plant}}</option>
                                      @endforeach
                                  </select>
                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                  <label for="inputSelectCountry" class="form-label"><strong>Vendor Code & Name</strong></label>
                                  <select class="form-control" name="mdrbuyernamek"    aria-label="Default select example">
                                      <option value="">--------Select -------</option>
                                      @foreach ($vendorlist as $list)
                                          <option value="{{$list->vendor_id}}" >{{$list->vendor_id}}--{{$list->username}}</option>
                                      @endforeach
                                  </select>
                              </div>
                              {{--                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">--}}
                              {{--                      <label for="inputSelectCountry" class="form-label"><strong>MDR Buyer Name</strong></label>--}}
                              {{--                      <select class="form-control" name="mdrbuyernamek"    aria-label="Default select example">--}}
                              {{--                        <option value="">--------Select -------</option>--}}
                              {{--                        @foreach ($mdr_buyer_name as $list)--}}
                              {{--                          <option value="{{$list->mdr_buyer_name}}">{{$list->mdr_buyer_name}}</option>--}}
                              {{--                        @endforeach--}}
                              {{--                      </select>--}}
                              {{--                    </div>--}}
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                  <label for="inputSelectCountry" class="form-label"><strong>MDR Number</strong></label>
                                  <select class="form-control" name="mdrno"    aria-label="Default select example">
                                      <option value="">--------Select -------</option>
                                      @foreach ($recordlist as $list)
                                          <option value="{{$list->mdr_no}}">{{$list->mdr_no}}</option>
                                      @endforeach
                                  </select>

                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                  <label for="inputSelectCountry" class="form-label"><strong>MDR Date</strong></label>
                                  <input type="text" id="mdrdate" name="mdrdate" placeholder="From Date → To Date" class="ms-2 form-control w-auto">
                              </div>


                          </div>
                          <div style="height: 5px;"></div>
                          <div class="row">
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                  <label for="inputSelectCountry" class="form-label"><strong>MDR Status</strong></label>
                                  <select class="form-control" name="mdrstatus" aria-label="Default select example">
                                      <option value="">--All Status--</option>
                                      <option value="Vendor To Confirm MDR">Vendor To Confirm MDR</option>
                                      <option value="Buyer to Confirm / Accept MDR">Buyer to Confirm / Accept MDR</option>
                                      <option value="MDR Confirmed By Buyer As ASN">MDR Confirmed By Buyer As ASN</option>
                                      <option value="ASN Details Update Pending with Vendor">ASN Details Update Pending with Vendor</option>
                                      <option value="ASN Details Updated">ASN Details Updated</option>
                                  </select>
                              </div>

                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                  <label for="inputSelectCountry" class="form-label"><strong>Shipment Date</strong></label>
                                  <input type="text" id="shipmentdate" name="shipmentdate" placeholder="From Date → To Date" class="ms-2 form-control w-auto">


                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                  <label for="inputSelectCountry" class="form-label"><strong>Asn Confirmation Date</strong></label>
                                  <input type="text" id="asnconfirmdate" name="asnconfirmdate" placeholder="Select From Date → To Date" class="ms-2 form-control w-auto">




                              </div>
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">

                                  <label for="inputSelectCountry" class="form-label"><strong>ASN Number</strong></label>
                                  <select class="form-control" name="asnno"    aria-label="Default select example">
                                      <option value="">--------Select -------</option>
                                      @foreach ($asnno as $list)
                                          <option value="{{$list->asn_no}}">{{$list->asn_no}}</option>
                                      @endforeach
                                  </select>


                              </div>
                              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                  <label for="inputSelectCountry" class="form-label"><strong>Asn&nbsp;Status</strong></label><br>
                                  <select class="form-control" style="width: 80px;" name="asnstatus" aria-label="Default select example">
                                      <option value="">--Select--</option>
                                      <option value="InProgress">InProgress</option>
                                      <option value="Approved">Approved</option>
                                      <option value="Completed">Completed</option>

                                  </select>


                              </div>
                          </div>
                          <div style="height: 5px;"></div>
                          <div class="row">

                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">


                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">

                              </div>
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                              </div>


                          </div>
                      </div>
              </form>
            </div>


            <style>
              #dtBasicExample {
                min-width: 1200px;
                /* ensures horizontal scroll */
                white-space: nowrap;
                /* prevent wrapping */
              }

              .dataTables_wrapper {
                width: 100%;
              }


              .table>thead:first-child>tr:first-child>th {
                background: #e6f3ff;


              }

              table.dataTable tbody td{
                padding: 18px !important;
              }

              .table-striped>tbody>tr:nth-of-type(odd) {
                background-color: #ffffffff;
              }

              .table-striped>tbody>tr:nth-of-type(even) {
                background-color: #f9f9f9;
              }
            </style>



            <div class="box-body">

              <div style="overflow-x: auto;">
                <table id="dtBasicExample" class="table table-striped table-bordered" cellspacing="0" width="100%">
                  <thead>
                  <tr>
                    <th>Slno</th>

                    <th width="15%">MDR&nbsp;Plant</th>
                    <th scope="col">MDR&nbsp;Buyer&nbsp;Name</th>
                    <th scope="col">MDR&nbsp;Buyer&nbsp;MailId</th>
                    <th scope="col">MDR&nbsp;Number</th>
                    <th scope="col">MDR&nbsp;Date</th>
                    <th scope="col">MDR&nbsp;Currency</th>
                    <th scope="col">MDR&nbsp;Value</th>
                    {{-- <th scope="col">MDR&nbsp;PO&nbsp;Nos</th>--}}
                    <th scope="col">MDR&nbsp;Status</th>
                    {{-- <th width="2%">Asn&nbsp;Number</th>--}}
                    <th width="2%">Asn&nbsp;Confirmation&nbsp;Date</th>
                    <th width="2%">Asn&nbsp;Currency</th>
                    <th width="2%">Asn&nbsp;Value</th>
                    <th width="2%">Asn&nbsp;Status</th>
                    <th width="2%">Shipment&nbsp;Date</th>
                  </tr>
                  </thead>
                  <tbody>
                  @foreach ($recordlist as $list)
                    <tr>
                      <td>{{$i++}}</td>

                      <td>{{$list->mdr_plant}}</td>
                      <td> {{$list->mdr_buyer_name}}</td>
                      <td>{{$list->mdr_buyer_mailid}}</td>
                      <td><a href="viewmdr_asn?pono={{$list->mdr_po_no}}&mdrno={{$list->mdr_no}}"> {{$list->mdr_no}}</a></td>
                      <td> {{$list->mdr_date}}</td>
                      <td>{{$list->mdr_currency}}</td>
                      <td>{{$list->mdr_value}}</td>
                      {{-- <td><a href="viewmdr_asn?pono={{$list->mdr_po_no}}">{{$list->mdr_po_no}}</a></td>--}}
                      <td>{{$list->status}}</td>
                      {{-- <td><a href="viewmdr_asn?pono={{$list->mdr_po_no}}">{{$list->asn_no}}</a></td>--}}
                      <td>{{$list->asn_confirm_date}}</td>
                      <td>{{$list->asn_currency}}</td>
                      <td>{{$list->asn_value}}</td>
                      <td>{{$list->asn_status}}</td>
                      <td>{{$list->shipment_date}}</td>
                    </tr>
                  @endforeach
                  </tbody>

                </table>
              </div>
              <script>
                $('#dtBasicExample').DataTable({
                  responsive: true,
                  autoWidth: false,
                  scrollX: true,
                  columnDefs: [{
                    targets: '_all',
                    className: 'text-center align-middle'
                  }]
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
    flatpickr("#asnconfirmdate", {
      mode: "range", // Enables selection of From & To Date
      dateFormat: "Y-m-d", // Format of the selected date
      allowInput: true, // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function(selectedDates, dateStr, instance) {
        instance.clear(); // Clears selection when reopened
      }
    });
    flatpickr("#shipmentdate", {
      mode: "range", // Enables selection of From & To Date
      dateFormat: "Y-m-d", // Format of the selected date
      allowInput: true, // Allows manual input
      clickOpens: true, // Open calendar on click
      onOpen: function(selectedDates, dateStr, instance) {
        instance.clear(); // Clears selection when reopened
      }
    });
    flatpickr("#mdrdate", {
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

      if (selectedTextId == "selected-text1") {
        document.getElementById("first").value = selectedOptions.length > 0 ? selectedOptions.join(', ') : "Select Options";
      }
      if (selectedTextId == "selected-text4") {
        document.getElementById("second").value = selectedOptions.length > 0 ? selectedOptions.join(', ') : "Select Options";
      }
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
    $(document).ready(function() {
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
@stop
<!-- Date JS -->