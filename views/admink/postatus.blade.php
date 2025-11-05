@extends('admink.template')
@section('main')
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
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
      border: 3px solid green; /* Green border */
      border-radius: 10px; /* Rounded corners */
      background-color: lightyellow; /* Background colour */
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

                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label><font color="green" >Status :</font><font color="blue" >{{$status}}</font></label>
                </div>
                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                  <button class="btn btn-success" style="background-color: #9FAFD1;" onclick="history.back()" >Back</button>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <button class="btn btn-warning btn-sm" id="filtershowbtn" style="margin-top: 30px;" onclick="showfilter()">Show Filter</button>
                  <button class="btn btn-info btn-sm" id="filterhidebtn" style="margin-top: 30px;display:none;" onclick="hidefilter()">Hide Filter</button>
                </div>

              </div>
            </div>
            <div style="height:10px;"></div>
            <div class="container" id="filtersection" style="display:none;">
              <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>P.O No</strong></label>
                  <input type="text" class="form-control" name="phone" placeholder="Enter P.O No" >
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>P.O Date</strong></label>
                  <input type="text" id="dateRangepo" placeholder="Select From Date → To Date" class="ms-2 form-control w-auto">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>RM Inhouse Date</strong></label>
                  <input type="text" id="dateRangerm" placeholder="From Date → To Date" class="ms-2 form-control w-auto" >

                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>Consolid Delivery Date</strong></label>
                  <input type="text" id="dateRangeconsolid" placeholder="From Date → To Date" class="ms-2 form-control w-auto" >
                </div>


              </div>
              <div style="height: 5px;"></div>
              <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>Confirmation Date</strong></label>
                  <input type="text" id="dateRangeconfirm" placeholder="From Date → To Date" class="ms-2 form-control w-auto" >
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>Delivery Location</strong></label>
                  <div class="ms-dropdown" id="dropdown1">
                    <div class="dropdown-btn" onclick="toggleDropdown('dropdown1')">
                      <span id="selected-text1">Select Options</span> ▼
                    </div>
                    <div class="dropdown-content">
                      <input type="text" id="searchBox1" placeholder="Search..."
                             onkeyup="filterOptions('searchBox1', 'options-list1')">
                      <div id="options-list1">
                        @foreach ($recordlist as $list)
                          <label ><input type="checkbox" value="{{$list->storage_loc}}"
                                         onchange="updateSelection('selected-text1', 'options-list1')">{{$list->storage_loc}}</label>
                        @endforeach
                      </div>
                    </div>
                  </div>

                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>Divisions</strong></label>
                  <div class="ms-dropdown" id="dropdown2">
                    <div class="dropdown-btn" onclick="toggleDropdown('dropdown2')">
                      <span id="selected-text2">Select Options</span> ▼
                    </div>
                    <div class="dropdown-content">
                      <input type="text" id="searchBox2" placeholder="Search..."
                             onkeyup="filterOptions('searchBox2', 'options-list2')">
                      <div id="options-list2">
                        @foreach ($recordlist as $list)
                          <label><input type="checkbox" value="{{$list->materialDivisionId }}"
                                        onchange="updateSelection('selected-text2', 'options-list2')">{{$list->materialDivisionId}}</label>
                        @endforeach
                      </div>
                    </div>
                  </div>





                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>Material Groups</strong></label>

                  <div class="ms-dropdown" id="dropdown3">
                    <div class="dropdown-btn" onclick="toggleDropdown('dropdown3')">
                      <span id="selected-text3">Select Options</span> ▼
                    </div>
                    <div class="dropdown-content">
                      <input type="text" id="searchBox3" placeholder="Search..."
                             onkeyup="filterOptions('searchBox3', 'options-list3')">
                      <div id="options-list3">
                        @foreach ($recordlist as $list)
                          <label><input type="checkbox" value="{{$list->material_group_id}}"
                                        onchange="updateSelection('selected-text3', 'options-list3')"> {{$list->material_group_id}}</label>
                        @endforeach
                      </div>
                    </div>
                  </div>


                </div>
              </div>
              <div style="height: 5px;"></div>
              <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>Material</strong></label>
                  <div class="ms-dropdown" id="dropdown4">
                    <div class="dropdown-btn" onclick="toggleDropdown('dropdown4')">
                      <span id="selected-text4">Select Options</span> ▼
                    </div>

                    <div class="dropdown-content">
                      <input type="text" id="searchBox4"     placeholder="Search..."
                             onkeyup="filterOptions('searchBox4', 'options-list4')">
                      @foreach ($recordlist as $list)
                        <label><input type="checkbox" value="{{$list->material_code}}-{{$list->shor_text}}"
                                      onchange="updateSelection('selected-text4', 'options-list4')"> {{$list->material_code}}-{{$list->shor_text}}</label>
                    @endforeach
                    <!-- <label><input type="checkbox"   value="Option 1" onchange="updateSelection('selected-text4', 'options-list4')"> Option 1</label>
                        <label><input type="checkbox" value="Option 2" onchange="updateSelection('selected-text4', 'options-list4')"> Option 2</label>
                        <label><input type="checkbox" value="Option 3" onchange="updateSelection('selected-text4', 'options-list4')"> Option 3</label>
                        <label><input type="checkbox" value="Option 4" onchange="updateSelection('selected-text4', 'options-list4')"> Option 4</label> -->
                      <div id="materialsid">


                      </div>
                    </div>
                  </div>

                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>Status</strong></label><br>
                  <select class="form-control" name="role" aria-label="Default select example">
                    <option value="">--All Status--</option>
                    <option value="">Pending</option>
                    <option value="">Acknowledge</option>
                    <option value="">Confirmed</option>
                    <option value="">Rejected</option>
                    <option value="">Amended</option>
                    <option value="">Amended Acknowledge</option>
                    <option value="">Amended Confirmed</option>
                    <option value="">Amended Rejected</option>
                    <option value="">Partially Confirmed</option>
                    <option value="">Request for Change</option>
                  </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <label for="inputSelectCountry" class="form-label"><strong>View</strong></label><br>
                  <select class="form-control" name="role" aria-label="Default select example">
                    <option value="">3 Month PO's</option>
                    <option value="">All PO's</option>

                  </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                  <button class="btn btn-warning btn-sm" style="margin-top: 30px;">Filter</button><button class="btn btn-info btn-sm" style="margin-top: 30px;margin-left: 10px;" >Reset</button>
                </div>


              </div>
            </div>
            <div style="height: 10px;"></div>
            <div class="box-body">

              <div style="overflow-x: auto;">
                <table id="dtBasicExample" class="table table-striped table-bordered" cellspacing="0" width="100%">
                  <thead>
                  <tr>
                    <th>Slno</th>
                    <th width="15%">Status</th>
                    <th scope="col">Company&nbsp;Code</th>
                    <th scope="col">P.O&nbsp;No</th>
                    <th scope="col">P.O&nbsp;Date</th>
                    <th scope="col">Delivery&nbsp;Location/PurchaseOrg</th>

                    <th scope="col">Vendor&nbsp;Code</th>
                    <th scope="col">Vendor&nbsp;Name</th>
                    <th scope="col">Buyer&nbsp;Code</th>
                    <th scope="col">Buyer&nbsp;Name</th>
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
                    <th scope="col">P.O.&nbsp;Validity&nbsp;Date</th>
                    <th scope="col">P.O.&nbsp;BuyerGroup&nbsp;ID</th>
                    <th scope="col">P.O.&nbsp;BuyerGroup&nbsp;Name</th>
                    <th scope="col">P.O.&nbsp;Release&nbsp;Date</th>
                    <th scope="col">Last&nbsp;Ammend&nbsp;Date</th>
                    <th scope="col">PO&nbsp;Version </th>

                    <th  width="30%">Actions</th>

                  </tr>
                  </thead>
                  <tbody>
                  @foreach ($recordlist as $list)
                    <tr>
                      <td>{{$i++}}</td>

                      <td>{{$list->postatus}}</td>
                      <td>{{$list->company_code}}</td>
                      <td><a href="viewpo?pono={{$list->purchase_order_number}}"> {{$list->purchase_order_number}}</a></td>
                      <td>{{$list->created_date}}</td>
                      <td>{{$list->purorg  }}</td>

                                           <td>{{$list->vendor_id  }}</td>


                      <td>{{$list->suppName}}</td>
                      <td>{{$list->buyerCode  }}</td>


                      <td>{{$list->buyerName}}</td>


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

                      <td>
                        <?php

                        echo $buyerdelqty=\App\Models\Po_history::where( 'purchase_order_number',$list->purchase_order_number)->where( 'status','1')->sum('buyer_delivery_qty');


                        ?>
                      </td>

                      <td>{{$list->openQty}}</td>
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
                      <td>{{$list->validity_date}}</td>
                      <td>{{$list->purchase_group_id}}</td>

                      <td>{{$list->buyerGroupname}}</td>


                      <td>
                          <?php

                          echo $poreldate=\App\Models\PurchaseOrderItems::where( 'purchase_order_number',$list->number)->first()->init_po_rel_date;

                          ?>
                      </td>
                      <td>{{$list->last_ammend_date}}</td>
                      <td>{{$list->poVersion}}</td>

                      <td></td>


                    </tr>
                  @endforeach
                  </tbody>

                </table>
              </div>
              <script>
                $(document).ready(function () {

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
