@extends('buyer.template')
@section('main')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">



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
                background-color: #eef4ff !important;
                z-index: 1;
            }
        }
    </style>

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

        #myTable thead th {
            padding: 6px 16px !important;
            font-size: 15px;
            font-weight: 600;
        }

        #myTable tbody td {
            padding: 4px 6px !important;
            font-size: 15px;
        }

        .purchase-view-top-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .purchase-view-top-box .purchase-view-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .purchase-view-top-box .purchase-view-header h4 span {
            color: #186ab3;
            font-weight: normal;
        }

        .purchase-view-top-box .purchase-view-header h5 {
            font-size: 16px;
        }

        .purchase-view-top-box .purchase-view-header h5 span {
            font-size: 18px;
            color: #919191;
            font-weight: normal;
        }

        .purchase-view-top-box button {
            margin: 0 !important;
        }

        .custom-tab-menu {
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .custom-tab-menu li {
            width: 100%;
            position: relative;
        }

        .custom-tab-menu li a {
            text-align: center;
            background: #efefef !important;
        }

        .custom-tab-menu li .tab-arrow {
            width: 0;
            height: 0;
            border-top: 12px solid transparent;
            border-bottom: 12px solid transparent;
            border-right: 16px solid #efefef;
            border-radius: 0px;
            position: absolute;
            left: 50%;
            transform: translate(-50%, -50%);
            bottom: -8px;
            rotate: 270deg;
            visibility: hidden;
        }

        .custom-tab-menu>li.active {
            border: 0 !important;
        }

        .custom-tab-menu>li.active .tab-arrow {
            width: 0;
            height: 0;
            border-top: 12px solid transparent;
            border-bottom: 12px solid transparent;
            border-right: 16px solid #186ab3;
            border-radius: 0px;
            position: absolute;
            left: 50%;
            transform: translate(-50%, -50%);
            bottom: -8px;
            rotate: 270deg;
            visibility: visible;
        }

        .custom-tab-menu>li.active>a {
            background: #186ab3 !important;
            border: 0;
            color: #fff !important;
        }

        .custom-tab-menu>li.active>a:hover {
            border: 0 !important;
        }

        .purchase-view-tab {
            padding: 23px;
            border: 1px solid #cecece;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .purchase-view-tab .tab-content .purchase-tab-box-item-box {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .purchase-view-tab .tab-content .purchase-tab-box-item-box .purchase-tab-box-items {
            padding: 10px;
            background: #fafcff;
            border: 1px solid #dddddd;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            width: 408px;
            max-width: 100%;
            gap: 5px;
        }

        .purchase-view-tab .tab-content .purchase-tab-box-item-box .purchase-tab-box-items label {
            margin: 0;
            font-size: 14px;
            color: gray;
        }

        .purchase-view-tab .tab-content .purchase-tab-box-item-box .purchase-tab-box-items span {
            font-size: 16px;
            font-weight: 600;
        }

        .tab-table td {
            padding: 18px !important;
            border-radius: 8px;
            background: #fafcff;
            font-size: 16px !important;
            font-weight: 600 !important;
        }

        .purchase-btns-group-top {
            padding: 10px 20px;
            border-radius: 12px;
            border: 1px solid #b2b2b2;
            gap: 10px;
        }

        .purchase-btns-group-top .Back-btn {
            width: 100%;
        }

        .purchase-btns-group-top .Back-btn button {
            width: 100%;
        }

        .purchase-btns-group-top .Notified-btn {
            width: 100%;
        }

        .purchase-btns-group-top .Notified-btn button {
            width: 100%;
        }

        .purchase-btns-group-top .btn-top-items {
            width: 100%;
        }

        .purchase-btns-group-top .btn-top-items button {
            width: 100%;
        }
    </style>


    <div class="content-wrapper">

        <style>
            .button-row-container {
                display: flex;
                flex-wrap: wrap;
                /* use nowrap if you don't want it to wrap at all */
                gap: 10px;
                align-items: center;
                margin-bottom: 10px;
            }

            .button-row-container button {
                white-space: nowrap;
            }
        </style>
        <style>
            .custom-table {
                border: 2px solid gray;
                /* Blue border */
                border-radius: 8px;
                /* Rounded corners */
                overflow: hidden;
                /* Ensures border radius applies to inner elements */
                width: 100%;
                border-collapse: separate;
                /* Needed for rounded corners */
                border-spacing: 0;
                /* Remove default spacing */
            }

            .custom-table th,
            .custom-table td {
                border: 1px solid #add8e6;
                /* Light blue inner borders */
                padding: 8px 12px;
            }

            .custom-table th {
                background: #f0f8ff;
                /* Very light blue header background */
                text-align: left;
            }




            .expand-table {
                max-height: 300px;
                width: 1075px;
                overflow-y: auto;

                box-sizing: border-box;
            }



            @media (min-width: 1228px) and (max-width: 1300px) {
                .expand-table {
                    width: 910px;
                    /* screen - 125% */
                }
            }


            @media (min-width: 1396px) and (max-width: 1450px) {
                .expand-table {
                    width: 1075px !important;
                    /* screen - 110% */
                }
            }


            @media (min-width: 1396px) and (max-width: 1560px) {
                .expand-table {
                    width: 1220px;
                    /* screen - 100% */
                }
            }

            @media (min-width: 1560px) and (max-width: 1710px) {
                .expand-table {
                    width: 1385px;
                    /* screen - 90% */
                }
            }

            @media (min-width: 1710px) and (max-width: 1930px) {
                .expand-table {
                    width: 1595px;
                    /* screen - 80% */
                }
            }

            @media (min-width: 1930px) and (max-width: 2050px) {
                .expand-table {
                    width: 1720px;
                    /* screen - 75% */
                }
            }



            /* Small screens (phones < 768px) */
            @media (max-width: 767px) {
                .expand-table {
                    width: 100%;
                    /* full width on mobiles */
                }
            }

            .dt {
                white-space: nowrap;
            }
        </style>
        <!-- Main content -->
        <section class="content">






            <div class="row">
                <div class="col-md-12">

                    <!-- LINE CHART -->


                    <div class="row">
                        <div class=" ">
                            @if (session('success'))
                                <script>
                                    alert(@json(session('success')));
                                </script>
                            @endif
                            @if (session('error'))
                                <script>
                                    alert(@json(session('error')));
                                </script>
                            @endif
                            <div class="purchase-view">

                                <div class="container-fluid">
                                    <div class="container">

                                        <div class="col-sm-12 col-md-2">
                                            <h4 class="text-primary mb-0">
                                                <strong>RFQ NO :</strong> <span
                                                    style="color: #000;">{{ $rfqNo }}</span>
                                            </h4>
                                        </div>
                                        <div class="col-sm-12 col-md-5">
                                            <h4 class="text-primary mb-0"><strong>Buyer Code / Name / Email ID:</strong>
                                                <span
                                                    style="color: #000;">{{ $buyercode }}&nbsp;/&nbsp;{{ $buyername }}
                                                    / {{ $buyeremail }}</span>
                                            </h4>
                                        </div>
                                        <div class="col-sm-12 col-md-5">
                                            <h4 class="text-primary mb-0"><strong>Quick Sourcing Date :</strong><span
                                                    class="dt" style="color: #000;">{{ $today }}</span></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="purchase-view-header">


                                </div>
                            </div>



                            <style>
                                .purchase-btns-group-top {
                                    padding: 10px 20px;
                                    /* background: #ededed; */
                                    border-radius: 12px;
                                    border: 1px solid #b2b2b2;
                                    gap: 10px;
                                    display: flex;
                                    overflow: auto;

                                    .Back-btn {
                                        width: 100%;

                                        button {
                                            width: 100%;
                                        }
                                    }

                                    .Notified-btn {
                                        width: 100%;

                                        button {
                                            width: 100%;
                                        }
                                    }

                                    .btn-top-items {
                                        width: 100%;

                                        button {
                                            width: 100%;
                                        }
                                    }
                                }

                                .buyer-btns-grp {
                                    display: flex;
                                    gap: 10px;
                                }
                            </style>

                            <div class="purchase-btns-group-top" style="margin: 0px 20px;">
                                <div class="btn-top-items buyer-btns-grp">
                                    <div class="btn-top-items" style="max-width: fit-content;">
                                        <button class="btn btn-secondary"
                                            style="background-color: #ffffffff;border: 1px solid #186ab3 !important;color: #186ab3;"
                                            onclick="history.back()"><i class="fa fa-arrow-left"></i> </button>
                                    </div>
                                    <div style="width: 30px;"></div>
                                    <label>
                                        <h4 class="text-primary mb-0"><strong>Part No :</strong><span class="dt"
                                                style="color: #000;">{{ $partno }}</span></h4>
                                    </label>




                                </div>

                            </div>






                            <div class="box-body">

                                <div style="overflow-x: auto;">


                                    <style>
                                        #dtBasicExample {
                                            width: 100% !important;
                                            min-width: 1200px;
                                            /* prevent columns from squishing */
                                            white-space: nowrap;
                                            /* keep long text in one line */
                                        }

                                        .dataTables_wrapper {
                                            width: 100%;
                                            overflow-x: auto;
                                            /* add horizontal scroll if needed */
                                        }

                                        /* Sticky filter header background */
                                        #dtBasicExample thead tr.filters th {
                                            background: #f1f8ff;
                                            position: sticky;
                                            top: 40px;
                                            /* sits under first header */
                                            z-index: 9;
                                        }
                                    </style>
                                    <div id="showid" class="container-fluid mt-3">
                                        <div class="row align-items-center border rounded p-2 bg-light">
                                            <!-- Left side: selected values -->
                                            <div class="col-md-8 col-sm-6">
                                                <strong>Selected Values:</strong> <span id="selectedvalue"></span>
                                            </div>

                                            <!-- Right side: download button -->
                                            <div class="col-md-4 col-sm-6 d-flex justify-content-end">
                                                <form action="{{ url('/buyer/download-quicksource') }}" method="GET">
                                                    <input type="hidden" name="partnox" value="{{ $partno }}" />
                                                    <input type="hidden" name="selectedids" value="" />
                                                    <input type="hidden" name="recordid" value="{{ $id }}" />
                                                    <button class="btn btn-primary btn-sm" type="submit"><i
                                                            class="fa fa-download"></i>&nbsp;Download Excel</button>
                                                </form>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table id="dtBasicExample" class="table table-striped table-bordered"
                                            cellspacing="0" width="100%">
                                            <thead>
                                                <tr>
                                                    <th style="background-color: #dff1ff;width: 2%;"></th>
                                                    <th style="display:none;background-color: #dff1ff;width: 2%;">Slno</th>
                                                    <th style="display:none;background-color: #dff1ff;width: 2%;">Slno</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Search&nbsp;Term</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Manufacturer</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Moq</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Packaging</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Unit&nbsp;Break</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Unit&nbsp;Price</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Unit&nbsp;Break</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Unit&nbsp;Price</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Source&nbsp;Currency
                                                    </th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Qty&nbsp;In&nbsp;Stock
                                                    </th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Part&nbsp;Number</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Buy&nbsp;Now&nbsp;Url
                                                    </th>
                                                    <th style="background-color: #dff1ff;width: 10%;">
                                                        Lead&nbsp;Time&nbsp;Weeks</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Datasheet&nbsp;Url
                                                    </th>
                                                    <th style="background-color: #dff1ff;width: 10%;">Distributor&nbsp;Name
                                                    </th>
                                                    <th style="background-color: #dff1ff;width: 10%;">
                                                        Distributor&nbsp;CommonName</th>
                                                    <th style="background-color: #dff1ff;width: 10%;">
                                                        Distributor&nbsp;Country</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($recordlist as $list)
                                                    <tr>
                                                        <td> <input class="form-check-input" type="checkbox"></td>
                                                        <td style="display:none;"> {{ $list->id }}</td>
                                                        <td style="display:none;"> {{ $i++ }}</td>
                                                        <td>{{ $list->customer_partno }}</td>
                                                        <td>{{ $list->manufacturer }}</td>
                                                        <td>{{ $list->moq }}</td>
                                                        <td>{{ $list->packaging }}</td>
                                                        <td>{{ $list->unit_break }}</td>
                                                        <td>{{ $list->unit_price }}</td>
                                                        <td>{{ $list->unit_break }}</td>
                                                        <td>{{ $list->unit_price }}</td>
                                                        <td>{{ $list->source_currency }}</td>
                                                        <td>{{ $list->quantity_in_stock }}</td>
                                                        <td>{{ $list->part_number }}</td>
                                                        <td>{{ $list->buy_now_url }}</td>
                                                        <td>{{ $list->lead_time_weeks }}</td>
                                                        <td>{{ $list->datasheet_url }}</td>
                                                        <td>{{ $list->distributor_name }}</td>
                                                        <td>{{ $list->distributor_common_name }}</td>
                                                        <td>{{ $list->distributor_country }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>

                                        </table>
                                    </div>
                                </div>


                            </div>
                            <!-- /.box-body -->
                        </div>
                        <!-- /.box -->
                    </div>
                </div>



                <!-- /.content -->

                <div class="modal fade" tabindex="-1" id="confirmModal" data-keyboard="false" data-backdrop="static">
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
                                        <input type="hidden" id="statusid" name="statusid">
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
                                                <button type="button" class="btn btn-sm btn-warning login-submit-cs"
                                                    value="" onclick="confirm(this.value);">Yes</button>
                                                <input type="button" value="No" style="background-color:blue;"
                                                    onclick="closek();" class="btn btn-sm btn-primary login-submit-cs" />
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


@stop

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(function() {
        let selectedValues = [];
        const maxLimit = 5;

        if ($.fn.DataTable.isDataTable("#dtBasicExample")) {
            $("#dtBasicExample").DataTable().clear().destroy();
        }

        let table = $("#dtBasicExample").DataTable({
            paging: true,
            searching: true,
            ordering: true,
            scrollX: true,
            scrollY: "300px"
        });

        // ✅ Function to update div
        function updateSelectedValues() {
            if (selectedValues.length > 0) {
                $("#selectedvalue").text(selectedValues.join(", "));
                $("input[name='selectedids']").val(selectedValues.join(",")); // update input value
            } else {
                $("#selectedvalue").text(""); // clear display text
                $("input[name='selectedids']").val(""); // clear input value
            }

            // Keep #showid always visible
            $("#showid").show();
        }

        // Checkbox change event with limit
        $("#dtBasicExample").on("change", ".form-check-input", function() {
            let row = $(this).closest("tr");
            let value = row.find("td:eq(1)").text().trim();
            // let value = row.find("td:eq(2)").text().trim();

            if ($(this).is(":checked")) {
                if (selectedValues.length >= maxLimit) {
                    // limit reached → undo selection and alert
                    $(this).prop("checked", false);
                    alert(" You can select only up to " + maxLimit + " items.");
                    return;
                }
                if (!selectedValues.includes(value)) {
                    selectedValues.push(value);
                }
            } else {
                selectedValues = selectedValues.filter(v => v !== value);
            }

            updateSelectedValues();
        });

        // Reapply selections when DataTable redraws
        table.on("draw", function() {
            $("#dtBasicExample .form-check-input").each(function() {
                let row = $(this).closest("tr");
                let value = row.find("td:eq(1)").text().trim();

                if (selectedValues.includes(value)) {
                    $(this).prop("checked", true);
                }
            });
        });

        updateSelectedValues();
    });
    $(document).ready(function() {
        $("#downloadBtn").on("click", function() {

            var selectedValues = $("#selectedvalue").text().split(",").map(v => v.trim());
            //alert(selectedValues);
            if (selectedValues == "") {
                var count = '0';
            } else {
                var count = 'x';
            }
            // alert(count);

            $.ajax({
                url: "{{ url('/buyer/qacount') }}", // ✅ controller/action
                type: "POST",
                data: {
                    ids: selectedValues,
                    cnt: count
                }, // ✅ send as form-data
                success: function(response) {
                    // console.log("Success:", response);
                    // alert("Downloaded successfully!");
                },
                error: function(xhr, status, error) {
                    // console.log("Error:", xhr.responseText);
                    // alert("Error Downloaded data!");
                }
            });
        });
    });
</script>
