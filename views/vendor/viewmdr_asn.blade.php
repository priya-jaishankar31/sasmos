@extends('admin.template')
@section('main')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <script>
        function showupldbtn() {
            document.getElementById('two').style.display = 'none';
            document.getElementById('one').style.display = 'block';
            document.getElementById('three').style.display = 'block';
        }
    </script>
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
            max-height: 200px;
            overflow-y: auto;

            thead {
                position: sticky;
                top: 0;
                background-color: darkgray;
                z-index: 1;
            }
        }

        .table-container1 {
            max-height: 300px;
            overflow-y: auto;

            thead {
                position: sticky;
                top: 0;
                background-color: darkgray;
                z-index: 1;
            }
        }

        #myTable thead th {
            position: sticky;
            top: 0;
            background: #f8f9fa;
            /* same as Bootstrap table header bg */
            z-index: 2;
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
            color: #186ab3;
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
            width: 288px;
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




        .badge {
            border: 1px solid gray !important;
            padding: 6px !important;
        }
    </style>

    <div class="content-wrapper">


        <!-- Main content -->
        <section class="content">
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
            <div class="row">
                <div class="col-md-12">

                    <!-- LINE CHART -->

                    <div class="">

                        <div class="purchase-view-top-box">
                            <div class="purchase-view-header">


                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-2">
                                            <h4 style="color: #186ab3;"><strong>Purchase&nbsp;Order&nbsp;No&nbsp;:</strong>
                                                <span style="color: #000;">{{ $pono }}</span>
                                            </h4>
                                        </div>
                                        <div class="col-sm-12 col-md-4">
                                            <h4 style="color: #186ab3;"><strong> Buying Plant :</strong> <span
                                                    style="color: #000;">{{ $plant }} -<h5>{{ $plantaddress }} </h5>
                                                </span> </h4>
                                        </div>
                                        <div class="col-sm-12 col-md-3">
                                            <h4 style="color: #186ab3;"><strong> Supplier :</strong> <span
                                                    style="color: #000;">{{ $vendor_code }} - <h5>
                                                        {{ $vendor_name }}-{{ $vendor_address }}</h5></span></h4>
                                        </div>
                                        <div class="col-sm-12 col-md-3">
                                            <h4 style="color: #186ab3;">
                                                <strong>Buyer&nbsp;Code&nbsp;/&nbsp;Name&nbsp;:</strong> <span
                                                    style="color: #000;">{{ $buyer_code }}&nbsp;/&nbsp;{{ $buyername }}</span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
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
                        </style>

                        <div class="purchase-btns-group-top">
                            <div class="btn-top-items" style="max-width: fit-content;">
                                <button class="btn btn-secondary"
                                    style="background-color: #ffffffff;border: 1px solid #186ab3 !important;color: #186ab3;"
                                    onclick="history.back()"><i class="fa fa-arrow-left"></i> </button>
                            </div>
                            <div class="btn-top-items">
                                <form method="GET" action="{{ route('download-asn-data') }}">
                                    <input type="hidden" name="pono" value="{{ $pono }}"><input type="hidden"
                                        id="mdrnos" name="mdrnos" value="{{ $mdrno }}">
                                    <button id="downloadExcel" class="btn btn-info"><i class="fa fa-download"></i> Download
                                        Excel</button>
                                </form>
                            </div>


                            <div class="btn-top-items">
                                <form method="POST" action="{{ route('upload-asn-data') }}" enctype="multipart/form-data"
                                    style="display: flex; align-items: center;">
                                    <input type="file" id="one" class="btn btn-warning"
                                        style="height: 35px; display: none;" name="excel_file" required>&nbsp;
                                    <button type="button" id="two" onclick="showupldbtn();" class="btn btn-info"><i
                                            class="fa fa-download"></i> Upload Excel</button>
                                    <button type="submit" id="three" style="display: none;" class="btn btn-info"><i
                                            class="fa fa-download"></i> Upload Excel</button>
                                </form>
                            </div>


                            <div class="btn-top-items">
                                <button class="btn btn-warning" style="background-color: deeppink;"
                                    value="{{ $pono }}" onclick="uploadvendordoc(this.value)"><i
                                        class="fa fa-paperclip"></i> Update Shipment Details</button>

                            </div>

                            <div class="btn-top-items">
                                @if ($po_notifytobuyer == '0')
                                    <button class="btn btn-danger" value="{{ $pono }}"
                                        onclick="notifytobuyer(this.value)"><i class="fa fa-bell"></i> Notify To
                                        Buyer</button>
                                @else
                                    <button class="btn btn-success"><i class="fa fa-bell"></i> Notified To Buyer</button>
                                @endif
                            </div>


                            <div class="btn-top-items">
                                <button class="btn btn-info" style="background-color: #00c0ef;" value="{{ $pono }}"
                                    onclick="showasnhistory(this.value)"><i class="fa fa-history"></i> Show History</button>

                            </div>

                            <div class="btn-top-items">
                                @if ($po_notifytobuyer == 0)
                                    <button class="btn btn-success" style="background-color:#186ab3;"
                                        onclick="collectVendorData()"><i class="fa fa-floppy-o"></i> Save</button>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
                <div style="height: 200px;"></div>
                <div class="row" id="vendorupload"
                    style="display: none; padding: 10px; background-color: #eef; margin-top: 100px; border: 1px solid #ccc;    margin: 20px;
    border-radius: 12px;">
                    <form name="hi" method="post" action="postattach" enctype="multipart/form-data">
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-10">
                                <font color="blue">
                                    <h4>Update Shipment Details</h4>
                                </font>
                            </div>
                            <div class="col-lg-1"> <input type="hidden" name="pono" value="{{ $pono }}"
                                    class="form-control" /> <input type="hidden" name="mdrno"
                                    value="{{ $mdrno }}" class="form-control" /> </div>
                            <div class="col-lg-1"> <button style="background-color:red;width: 80px;"
                                    class="btn btn-bg-danger text-dark w-100 h-100" onclick="closeattachment();">
                                    <font color="white"> Close</font>
                                </button> </div>
                        </div>

                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> Invoice Numbers : </div>
                            <div class="col-lg-4"> <input type="text" value="{{ $invnos }}" autocomplete="off"
                                    required name="invnos" class="form-control" /> </div>
                            <div class="col-lg-2"> Invoice Dates : </div>
                            <div class="col-lg-4"> <input type="date" value="{{ $invdts }}" autocomplete="off"
                                    required name="invdts" class="form-control" min="{{ date('Y-m-d') }}"
                                    max="2035-12-31" oninput="checkDateLimit(this)" /> </div>

                        </div>

                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> AWB Number : </div>
                            <div class="col-lg-4"> <input type="text" value="{{ $awbno }}" required
                                    autocomplete="off" name="awbno" class="form-control" /> </div>
                            <div class="col-lg-2"> AWB Date : </div>
                            <div class="col-lg-4"> <input type="date" value="{{ $awbdt }}" required
                                    autocomplete="off" name="awbdt" class="form-control" max="2035-12-31"
                                    oninput="checkDateLimit(this)" min="{{ date('Y-m-d') }}" /> </div>

                        </div>

                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> Freight Forwarder Name : </div>
                            <div class="col-lg-4"> <input type="text" value="{{ $freightname }}" autocomplete="off"
                                    required name="freightname" class="form-control" /> </div>
                            <div class="col-lg-4"> Physical Shipment Handover Date to Freight Forwarder : </div>
                            <div class="col-lg-2"> <input type="date" min="{{ date('Y-m-d') }}"
                                    value="{{ $shipmentdt }}" autocomplete="off" required name="shipmentdt"
                                    class="form-control" /> </div>

                        </div>

                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> AWB Docs : </div>
                            <div class="col-lg-4"> <input type="file" name="awb" multiple class="form-control" />
                                @if ($awb != '')
                                    <a href="../upload/{{ $awb }}" download><i class="fa fa-download"></i> </a>
                                @endif
                            </div>
                            <div class="col-lg-2"> INVOICE Docs : </div>
                            <div class="col-lg-4"> <input type="file" name="inv" multiple class="form-control" />
                                @if ($inv != '')
                                    <a href="../upload/{{ $inv }}" download><i class="fa fa-download"></i> </a>
                                @endif
                            </div>
                        </div>

                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> COC Docs : </div>
                            <div class="col-lg-4"> <input type="file" name="coc" multiple class="form-control" />
                                @if ($coc != '')
                                    <a href="../upload/{{ $coc }}" download><i class="fa fa-download"></i> </a>
                                @endif
                            </div>
                            <div class="col-lg-2"> PACKING LIST Docs : </div>
                            <div class="col-lg-4"> <input type="file" name="packing" multiple class="form-control" />
                                @if ($packing != '')
                                    <a href="../upload/{{ $packing }}" download><i class="fa fa-download"></i> </a>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-2"> Other Documents : </div>
                            <div class="col-lg-4"> <input type="file" name="other" multiple class="form-control" />
                                @if ($other != '')
                                    <a href="../upload/{{ $other }}" download><i class="fa fa-download"></i> </a>
                                @endif
                            </div>
                            <div class="col-lg-6">
                                @if ($poconfirm == 0)
                                    <input type="submit" value="Save" style="background-color:#186ab3;width:100%;"
                                        class="btn btn-sm btn-primary login-submit-cs" />
                                @endif
                            </div>

                        </div>
                    </form>
                </div>
                <div class="row" id="infoBox"
                    style="display: none; padding: 15px; background-color: #ffffff; margin-top: 10px; border: 1px solid #ccc;">
                    <div>
                        <div class="form-group-inner input-with-success">
                            <div class="row" id="notifyid" style="width:100%;">
                                <!-- Loader (hidden by default) -->
                                <div id="loader" style="display:none; text-align:center; width:100%;">
                                    <img src="{{ asset('images/loader.gif') }}" width="60" height="60"
                                        alt="Loading...">
                                    <h4>
                                        <p>
                                            <font color="red">Sending notification, please wait...</font>
                                        </p>
                                    </h4>
                                </div>
                                <div id="loaderclose" style="display:none; text-align:center; width:100%;">
                                    <h3>
                                        <p>
                                            <font color="blue">Mail Sent Successfully...</font>
                                        </p>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="mdrresult"></div>
                </div>

                <script>
                    function toggleInfo() {
                        const box = document.getElementById('infoBox');
                        box.style.display = box.style.display === 'none' ? 'block' : 'none';
                    }
                </script>
                <div class="row">
                    <div class="col-lg-1"> </div>
                    <div class="col-lg-10" id="historydiv"> </div>
                    <div class="col-lg-1"> </div>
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
                        min-width: 120px;
                        text-align: center;
                    }

                    .button-row-container1 .btn {
                        min-width: 100px;
                        text-align: center;
                    }
                </style>


                <div style="height: 10px;"></div>
                <div class="box-body">

                    <div style="overflow-x: auto;">
                        {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css"> --}}
                        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
                        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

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

                            table.dataTable tbody td {
                                padding: 6px 7px !important;
                            }

                            .table-striped>tbody>tr:nth-of-type(odd) {
                                background-color: #ffffffff;
                            }

                            .table-striped>tbody>tr:nth-of-type(even) {
                                background-color: #f9f9f9;
                            }



                            .expand-table {
                                max-height: 400px;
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
                        </style>
                        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
                        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

                        <script>
                            $(document).ready(function() {
                                // Clone thead row to use for filters
                                $('#dtBasicExample').DataTable({
                                    responsive: false, // turn OFF responsive (it hides/breaks cols)
                                    scrollX: true, // enable horizontal scroll
                                    scrollY: "300px", // (optional) vertical scroll
                                    scrollCollapse: true,
                                    autoWidth: false,
                                    fixedHeader: true,
                                    orderCellsTop: true,
                                    columnDefs: [{
                                        targets: "_all",
                                        className: "text-center align-middle"
                                    }],
                                    initComplete: function() {
                                        var api = this.api();

                                        // Add filter inputs in cloned header
                                        api.columns().eq(0).each(function(colIdx) {
                                            var cell = $('.filters th').eq(
                                                $(api.column(colIdx).header()).index()
                                            );
                                            var title = $(cell).text();
                                            $(cell).html('<input type="text" placeholder="Search ' + title +
                                                '" style="width:100%;"/>');

                                            $('input', cell).on('keyup change', function() {
                                                api.column(colIdx).search(this.value).draw();
                                            });
                                        });
                                    }
                                });
                            });
                        </script>

                        <style>
                            #dtBasicExample tbody tr {
                                min-height: 10px;
                                /* row won’t go below 50px */
                            }

                            #dtBasicExample tbody td {
                                vertical-align: middle;
                                /* centre content vertically */
                                padding: 2px 1px;
                            }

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
                                top: 20px;
                                /* sits under first header */
                                z-index: 9;
                            }

                            #dtBasicExample tbody tr {
                                height: 10px;
                                /* fixed row height */
                            }

                            /* Ensure cells don’t expand taller */
                            #dtBasicExample tbody td {
                                vertical-align: middle;
                                /* center content vertically */
                                padding-top: 0;
                                padding-bottom: 0;
                                line-height: 1.2;
                            }

                            /* If you want header row same height: */
                            #dtBasicExample thead tr {
                                height: 10px;
                            }

                            #dtBasicExample thead th {
                                vertical-align: middle;
                            }

                            .sticky-col {
                                position: -webkit-sticky;
                                position: sticky;
                                background-color: white;
                            }

                            .first-col {
                                width: 40px;
                                min-width: 40px;
                                max-width: 40px;
                                left: 0px;
                            }

                            .second-col {
                                width: 150px;
                                min-width: 150px;
                                max-width: 150px;
                                left: 100px;
                            }
                        </style>

                        <style>
                            .table-responsive {
                                max-height: 400px;
                                position: relative;
                                overflow: hidden;
                            }

                            /* Common styling */
                            table th,
                            table td {
                                background: #fff;
                                white-space: nowrap;
                            }

                            /* Freeze only first 4 HEADER columns */
                            table th:nth-child(1) {
                                position: sticky;
                                left: 0;
                                z-index: 3;
                            }

                            table th:nth-child(2) {
                                position: sticky;
                                left: 50px;
                                /* adjust based on actual width */
                                z-index: 3;
                            }

                            table th:nth-child(3) {
                                position: sticky;
                                left: 198px;
                                z-index: 3;
                            }

                            table th:nth-child(4) {
                                position: sticky;
                                left: 338px;
                                z-index: 3;
                            }



                            table td:nth-child(1) {
                                position: sticky !important;
                                left: 0;
                                z-index: 3;
                            }

                            table td:nth-child(2) {
                                position: sticky !important;
                                left: 50px;
                                /* adjust based on actual width */
                                z-index: 3;
                            }

                            table td:nth-child(3) {
                                position: sticky !important;
                                left: 198px;
                                z-index: 3;
                            }

                            table td:nth-child(4) {
                                position: sticky !important;
                                left: 280px !important;
                                z-index: 3 !important;
                            }

                            table th:nth-child(4) {
                                position: sticky !important;
                                left: 280px !important;
                                z-index: 3 !important;
                            }

                            .material-col {
                                position: sticky !important;
                                left: 280px !important;
                                z-index: 3 !important;
                            }



                            /* keep header row on top */
                            table th {
                                top: 0;
                            }
                        </style>

                        <div class="table-responsive">
                            <table id="dtBasicExample" class="table table-striped table-bordered">
                                <thead>
                                    <tr>

                                        <th width="15%">Slno</th>

                                        <th width="15%">PO&nbsp;/&nbsp;Item&nbsp;/&nbsp;LineNo</th>
                                        <th scope="col">Material</th>
                                        <th width="15%" class="material-col">Material&nbsp;Desc</th>
                                        <th width="2%">Schd&nbsp;Qty</th>

                                        <th scope="col">UOM</th>
                                        <th width="2%">Supplier&nbsp;Proposed&nbsp;Qty</th>
                                        <th width="2%">Supplier&nbsp;Proposed&nbsp;Date</th>
                                        <th width="15%">
                                            Supplier&nbsp;Message&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        </th>
                                        <th width="15%">DL&nbsp;Status</th>
                                        <th width="15%">Status</th>
                                        <th width="2%">Buyer&nbsp;Proposed&nbsp;Qty</th>
                                        <th width="2%">Buyer&nbsp;Proposed&nbsp;Date</th>
                                        <th width="15%">Buyer&nbsp;Message</th>
                                        <th width="2%">Schd&nbsp;Date</th>

                                        {{--                            <th width="2%">Delivered&nbsp;Qty</th> --}}
                                        {{--                            <th width="2%">Delivery&nbsp;Date</th> --}}
                                        <th width="2%">Buyer&nbsp;MDR&nbsp;Qty</th>
                                        <th width="2%">Vendor&nbsp;Asn&nbsp;Qty</th>




                                        <th scope="col">Weekly&nbsp;Consolidated&nbsp;Date</th>

                                        <th scope="col">Confirm&nbsp;Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recordlist as $list)
                                        <?php
                                        $pono = $list->mdr_po_no;
                                        $tomorrow = date('Y-m-d', strtotime('+1 day'));
                                        $mdrno = $list->mdr_no;
                                        
                                        // fetch ASN item once (instead of multiple queries per column)
                                        $asnItem = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->where('material', $list->material)->first();
                                        
                                        // fetch ASN (status)
                                        $asn = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first();
                                        
                                        // scheduled qty (needs sum, not first)
                                        $schd_qty = DB::table('mdr_asn_items')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->where('material', $list->material)->sum('schd_qty');
                                        $vendor_history = DB::table('vendor_asn_history')
                                            ->where('user', 'Supplier.png')
                                            ->where('mdr_key_id', $list->id)
                                            ->orderBy('id', 'desc') // highest id
                                            ->first();
                                        $vendor_message = $vendor_history ? $vendor_history->message : null;
                                        $vendor_history1 = DB::table('vendor_asn_history')
                                            ->where('user', 'Buyer.png')
                                            ->where('mdr_key_id', $list->id)
                                            ->orderBy('id', 'desc') // highest id
                                            ->first();
                                        $buyer_message = $vendor_history1 ? $vendor_history1->message : null;
                                        ?>
                                        <tr style="height: 50px;" data-id="{{ $list->id }}">
                                            <td>{{ $i++ }}</td>

                                            <td style="color:blue;"><a
                                                    href="viewpo?pono={{ $pono }}&page=0&version={{ $poversion }}">{{ $list->mdr_po_no }}&nbsp;/&nbsp;{{ $list->po_items }}&nbsp;/&nbsp;{{ $list->sch_line_no }}</a>
                                            </td>

                                            <td>{{ $list->material }}</td>
                                            <td style="width:100px;" class="material-col">{{ $list->material_desc }}</td>
                                            <td>{{ $list->schd_qty }}</td>
                                            <td>{{ $list->uom }}</td>
                                            <td><input type="hidden" class="vendor-id"
                                                    value="{{ $list->id }}" /><input type="text"
                                                    class="form-control vendor-qty" style="border: 1px solid blue;"
                                                    @if ($list->vendor_proposed_qty == 0.0) value=""
       @else
           value="{{ $list->vendor_proposed_qty }}" @endif
                                                    oninput="
           // Allow only digits and one dot
           this.value = this.value
               .replace(/[^0-9.]/g, '')      // remove invalid chars
               .replace(/(\..*)\./g, '$1');  // prevent multiple dots

           // Disallow 0, 00, .0, .00, .000, etc.
           if (/^0+(\.0+)?$/.test(this.value) || /^\.(0+)?$/.test(this.value)) {
               this.value = '';
           }

           // Limit to scheduled qty
           if (parseFloat(this.value) > {{ $list->schd_qty }}) {
               this.value = {{ $list->schd_qty }};
           }
       ">
                                            </td>
                                            <td>
                                                {{-- @if ($list->vendor_proposed_date)
                                                    {{ \Carbon\Carbon::parse($list->vendor_proposed_date)->format('d-M-Y') }}
                                                @else --}}
                                                <input type="date" class="form-control vendor-date"
                                                    style="border: 1px solid blue;"
                                                    value="{{ $list->vendor_proposed_date }}" min="{{ $tomorrow }}"
                                                    max="2035-12-31" oninput="checkDateLimit(this)" />
                                                {{-- @endif --}}
                                            </td>
                                            <td>
                                                <textarea class="form-control vendor-message" style="border: 1px solid blue;" style="width: 300px;" rows="1"
                                                    value="" placeholder="Type your message...">{{ $vendor_message }}</textarea>
                                            </td>
                                            <td>
                                                @if ($list->buyer_accepted == 'Confirmed')
                                                    <button style="background-color: #00a157;"
                                                        class="badge bg-primary w-100 h-100">Confirmed</button>
                                                @else
                                                    <button style="background-color: orange;"
                                                        class="badge bg-warning text-dark w-100 h-100">InProgress</button>
                                                @endif
                                            </td>
                                            <td>{{ $asn ? $asn->status : '' }}</td>

                                            <td>{{ $list->buyer_proposed_qty }}</td>
                                            <td>
                                                @if ($list->buyer_proposed_date)
                                                    {{ \Carbon\Carbon::parse($list->buyer_proposed_date)->format('d-M-Y') }}
                                                @endif
                                            </td>
                                            <td>
                                                <textarea class="form-control" readonly style="width: 230px;" rows="1" value=""
                                                    placeholder="Type your message...">{{ $buyer_message }}</textarea>
                                            </td>

                                            <td>
                                                @if ($list->delivery_date != '0000-00-00')
                                                    {{ $list->delivery_date ? \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y') : '' }}
                                                @endif
                                            </td>

                                            {{--                                <td>{{ $list->delivered_qty  }}</td> --}}
                                            {{--                                    <td>@if ($list->delivery_date != '0000-00-00'){{ $list->delivery_date ? \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y') : '' }}@endif</td> --}}

                                            <td>{{ $list->buyer_mdr_qty }}</td>
                                            <td>{{ $list->vendor_asn_qty }}</td>



                                            <td>
                                                @if ($list->weekly_consolidated_date != '0000-00-00')
                                                    {{ $list->weekly_consolidated_date ? \Carbon\Carbon::parse($list->weekly_consolidated_date)->format('d-M-Y') : '' }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($list->confirm_date != '0000-00-00')
                                                    {{ $list->confirm_date ? \Carbon\Carbon::parse($list->confirm_date)->format('d-M-Y') : '' }}
                                                @endif
                                            </td>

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



    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">History</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="historydivv"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>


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
                                        value="{{ $pono }}" onclick="confirm(this.value);">Yes</button>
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
    </div>
    </section>
    <!-- /.content -->
    </div>
    <script>
        function checkDateLimit(input) {
            const maxDate = new Date('2035-12-31');
            const selectedDate = new Date(input.value);

            if (selectedDate > maxDate) {
                alert("Date should not be greater than 31-Dec-2035.");
                input.value = ''; // clear invalid date
            }
        }

        function setMinDateForAllDateInputs() {
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(today.getDate() + 1); // add 1 day

            // Format date to YYYY-MM-DD
            const minDate = tomorrow.toISOString().split('T')[0];

            // Apply to all date inputs
            document.querySelectorAll('input[type="date"]').forEach(function(input) {
                input.setAttribute('min', minDate);
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            setMinDateForAllDateInputs();

            document.getElementById("add").addEventListener("click", function() {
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
        function enforceMinDate() {
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(today.getDate() + 1);
            const minDateStr = tomorrow.toISOString().split('T')[0];

            document.querySelectorAll("input.vendor-date").forEach(function(input) {
                input.min = minDateStr;

                // If the current value is before tomorrow, clear it
                if (input.value && input.value < minDateStr) {
                    input.value = '';
                }
            });
        }

        // Run this after inserting the HTML (e.g., after AJAX)
        document.addEventListener("DOMContentLoaded", enforceMinDate);
    </script>
    <script>
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth' // optional for smooth animation
            });
        }

        function showhistory(val) {
            var mdrno = document.getElementById('mdrnos').value;
            $.ajax({
                type: 'post',
                url: "{{ url('vendor/getvendorasnhistorybyid') }}",
                data: {
                    val: val,
                    mdrno: mdrno,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;overflow: auto;");
                }
            });
        }

        function showasnhistory(val) {
            var mdrno = document.getElementById('mdrnos').value;
            $.ajax({
                type: 'post',
                url: "{{ url('vendor/getvendorasnhistory') }}",
                data: {
                    val: val,
                    mdrno: mdrno,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;overflow: auto;");
                }
            });
        }

        $(function() {
            console.log("jQuery Loaded");

            $('body').off('click', '.save-row').on('click', '.save-row', function() {
                let $table = $(this).closest('table');
                let id = $table.data('id');
                let qty = $table.find('.vendor-qty').val();
                let date = $table.find('.vendor-date').val();
                let message = $table.find('.vendor-message').val();

                $.ajax({
                    url: "{{ url('vendor/save-row-data') }}",
                    type: "POST",
                    data: {
                        id: id,
                        qty: qty,
                        date: date,
                        message: message,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        alert(data.message === "Saved" ? "Saved" : " Not Saved");
                    },
                    error: function(xhr) {
                        // alert(xhr.responseJSON?.message || "Something went wrong!");
                    }
                });
            });
        });
    </script>
    <script>
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth' // optional for smooth animation
            });
        }

        function showhistory(val) {
            var mdrno = document.getElementById('mdrnos').value;
            $.ajax({
                type: 'post',
                url: "{{ url('vendor/getvendorasnhistorybyid') }}",
                data: {
                    val: val,
                    mdrno: mdrno,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;overflow: auto");
                }
            });
        }

        function showasnhistory(val) {
            var mdrno = document.getElementById('mdrnos').value;
            $.ajax({
                type: 'post',
                url: "{{ url('vendor/getvendorasnhistory') }}",
                data: {
                    val: val,
                    mdrno: mdrno,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;overflow: auto");
                }
            });
        }

        $(function() {
            console.log("jQuery Loaded");

            $('body').on('click', '.save-row', function() {
                console.log("💾 Save row clicked");

                let $row = $(this).closest('tr');
                let id = $row.data('id');
                let qty = $row.find('.vendor-qty').val();
                let date = $row.find('.vendor-date').val();
                let message = $row.find('.vendor-message').val();

                $.ajax({
                    url: "{{ url('vendor/save-row-data') }}",
                    type: "POST",
                    data: {
                        id: id,
                        qty: qty,
                        date: date,
                        message: message,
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
                            alert(xhr.responseJSON.message);
                        } else {
                            alert('Something went wrong!');
                        }
                    }
                });
            });
        });
    </script>

    <script>
        // ✅ Collect Vendor Data
        function collectVendorData() {
            const rows = document.querySelectorAll('tr');
            const dataArray = [];

            rows.forEach(row => {
                const id = row.querySelector('.vendor-id')?.value?.trim();
                const qty = row.querySelector('.vendor-qty')?.value?.trim();
                const date = row.querySelector('.vendor-date')?.value?.trim();
                const message = row.querySelector('.vendor-message')?.value?.trim();

                // ✅ Only push rows where all values exist
                if (id && qty && date && message) {
                    dataArray.push({
                        id: id,
                        qty: qty,
                        date: date,
                        message: message
                    });
                }
            });

            if (dataArray.length > 0) {
                console.log(dataArray);
                sendToServer(dataArray);
            } else {
                alert('No complete rows found. Please fill Qty, Date, and Message for at least one row.');
            }
        }

        // ✅ Send data to server
        function sendToServer(dataArray) {
            fetch('../vendor/save-vendor-data', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        vendorData: dataArray
                    })
                })
                .then(response => response.json())
                .then(result => {
                    console.log(result['message']);
                    if (result['message'] == "Vendor data saved successfully") {
                        alert("Saved Successfully");
                    } else if (result['message'] == "Item Qty Must Be Lessthan or Equal Schd Qty") {
                        alert("Item Qty Must Be Lessthan or Equal Schd Qty");
                    } else if (result['message'] == "Proposed Date Must Be Greaterthan Current Date") {
                        alert("Proposed Date Must Be Greaterthan Current Date");
                    } else if (result['message'] == "Please fill the message") {
                        alert("Please fill the message");
                    }
                })
                .catch(error => {
                    console.error('Error saving data:', error);
                });
        }

        // ✅ Load expanded details via AJAX
        function loadDetails(rowData, callback) {
            const pono = rowData[2];
            const mdrno = rowData[3];
            const materialcode = rowData[5];
            $.ajax({
                type: 'POST',
                url: '../vendor/poasndetails',
                data: {
                    pono: pono,
                    mdrno: mdrno,
                    materialcode: materialcode,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    callback(data);
                },
                error: function() {
                    callback('<div style="padding:10px;color:red;">Error loading data</div>');
                }
            });
        }

        // ✅ Vendor related functions
        function openconfirm(val) {
            if (confirm("Are you sure you want to Acknowledge?")) {
                var mdrno = document.getElementById('mdrnos').value;
                $.ajax({
                    type: 'post',
                    url: "{{ url('/vendor/mdracknowledgepo') }}",
                    data: {
                        pono: val,
                        '_token': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        window.location.href = "viewmdr_asn?pono=" + val + "&mdrno=" + mdrno;
                    }
                });
            }
        }

        function mdrnotifytobuyer(val) {
            $("#loader").show();
            var mdrno = document.getElementById('mdrnos').value;
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/mdrnotifytobuyer') }}",
                data: {
                    pono: val,
                    mdrno: mdrno,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    $("#loader").hide();
                    $("#loaderclose").show();
                    setTimeout(function() {
                        window.location.reload();
                    }, 4000);
                },
                error: function(xhr, status, error) {
                    alert('Error: ' + error);
                }
            });
        }

        function notifytobuyer(val) {
            closeattachment();
            $("#historydiv").fadeOut();
            $("#vendorupload").fadeOut();
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/showmdrnotifydata') }}",
                data: {
                    pono: val,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#mdrresult").html(data).attr("style",
                        "height:300px;border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;overflow: auto;"
                    );

                    toggleInfo();
                }
            });
        }

        function allasnhistoryclose() {
            $("#historydiv").fadeOut();
        }

        function closeattachment() {
            $("#vendorupload").fadeOut();
        }

        function asnnotifyclose() {
            document.getElementById('infoBox').style.display = 'none';
        }

        function uploadvendordoc(val) {
            document.getElementById('vendorupload').style.display = 'block';
        }

        // ✅ DataTable Initialization (merged)
        $(document).ready(function() {
            let table = $('.vendor-view-tabel-inside');

            // Destroy if already initialized
            if ($.fn.DataTable.isDataTable(table)) {
                table.DataTable().clear().destroy();
            }

            // Initialize DataTable
            table = table.DataTable({
                responsive: true,
                autoWidth: false,
                scrollX: true,
                destroy: true,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                order: [
                    [1, 'asc']
                ],
                columnDefs: [{
                        orderable: false,
                        className: 'details-control',
                        targets: 0
                    },
                    {
                        targets: "_all",
                        className: "text-center align-middle"
                    }
                ]
            });

            // Expand/Collapse row details
            $('.vendor-view-tabel-inside tbody').on('click', 'td.details-control', function() {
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

                    loadDetails(row.data(), function(html) {
                        row.child(html).show();
                    });
                }
            });

            // If another table exists (like #mdrRowScroll), reset it
            if ($.fn.DataTable.isDataTable('#mdrRowScroll')) {
                $('#mdrRowScroll').DataTable().destroy();
            }
        });
    </script>



    <script>
        $('#downloadExcel').on('click', function() {
            // Example parameter value coming from Laravel
            var pono = "{{ $pono }}"; // Blade will output the value as a string

            // Build the URL with query string
            var downloadUrl = "{{ url('/vendor/mdrasndownload') }}" + "?pono=" + pono;

            // Set it to iframe src to trigger download
            $('#download_iframe').attr('src', downloadUrl);
        });
    </script>

@stop
