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
                                        <h3 class="box-title">Quick Sourcing</h3>
                                    </div>



                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">

                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">

                                    </div>
                                </div>
                                <div style="height:20px;"></div>


                                <div class="filter-component" id="filtersection"  >
                                    <div class="row">
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <button class="btn btn-success" style="width: 200px;" value="" onclick="uploadvendordoc(this.value)"><i class="fa fa-download"></i> Download Template</button>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <button class="btn btn-warning" style="width: 200px;" value="" onclick="uploadvendordoc(this.value)"><i class="fa fa-paperclip"></i>Upload Template</button>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <button class="btn btn-info" style="width: 200px;" value="" onclick="uploadvendordoc(this.value)"><i class="fa fa-pencil"></i> Review Upload Data</button>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <button class="btn btn-warning" style="width: 200px;" value="" onclick="uploadvendordoc(this.value)"><i class="fa fa-globe"></i> Quick Source</button>
                                        </div>


                                    </div>
                                    <div style="height: 5px;"></div>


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
                                        <th width="15%">Customer&nbsp;Part&nbsp;NO</th>
                                        <th scope="col">SMHET&nbsp;Part</th>
                                        <th scope="col">Mfgr&nbsp;Part&nbsp;No</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Manufacturer</th>
                                        <th scope="col">Commodity</th>
                                        <th scope="col">UOM</th>
                                        <th scope="col">Qty&nbsp;/&nbsp;Set</th>
                                        <th scope="col">Project&nbsp;Qty</th>
                                        <th scope="col">Project&nbsp;Code</th>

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
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                   </tr>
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
