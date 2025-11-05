@extends('buyer.template')
@section('main')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        #historydiv {
            overflow: auto !important;
        }
    </style>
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
    </style>


    <div class="content-wrapper">
        <script>
            function showupldbtn() {
                document.getElementById('two').style.display = 'none';
                document.getElementById('one').style.display = 'block';
                document.getElementById('three').style.display = 'block';
            }
        </script>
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
                            <div class="purchase-view-top-box">
                                <div class="purchase-view-header">


                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-2">
                                                <h4 style="color: #186ab3;">
                                                    <strong>Purchase&nbsp;Order&nbsp;No&nbsp;:</strong> <span
                                                        style="color: #000;">{{ $pono }}</span>
                                                </h4>
                                            </div>
                                            <div class="col-sm-12 col-md-4">
                                                <h4 style="color: #186ab3;"><strong> Buying Plant :</strong> <span
                                                        style="color: #000;">{{ $plant }} -<h5>{{ $plantaddress }}
                                                        </h5> </span> </h4>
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
                                    <form method="GET" action="{{ route('buyer_download-asn-data') }}">
                                        <input type="hidden" name="pono" value="{{ $pono }}"><input
                                            type="hidden" id="mdrnos" name="mdrnos" value="{{ $mdrno }}">
                                        <button id="downloadExcel" class="btn btn-info"><i class="fa fa-download"></i>
                                            Download Excel</button>
                                    </form>

                                    <form method="POST" action="{{ route('buyer_upload-asn-data') }}"
                                        enctype="multipart/form-data" style="display: flex; align-items: center;">
                                        <input type="file" id="one" class="btn btn-info"
                                            style="height: 35px; display: none;" name="excel_file" required>&nbsp;
                                        <button type="button" id="two" onclick="showupldbtn();"
                                            class="btn btn-info"><i class="fa fa-download"></i> Upload Excel</button>
                                        <button type="submit" id="three" style="display: none;" class="btn btn-info"><i
                                                class="fa fa-download"></i> Upload Excel</button>
                                    </form>

                                    <button class="btn btn-warning" style="height: 35px;" value="{{ $pono }}"
                                        onclick="uploadvendordoc(this.value)"><i class="fa fa-paperclip"></i> Update
                                        Shipment Details</button>

                                    @if ($po_notifytoconfirm == '0')
                                        <button class="btn btn-danger" style="height: 35px;" value="{{ $pono }}"
                                            onclick="mdrnotifyconfirmtovendor(this.value);"><i
                                                class="fa fa-check-circle"></i> Confirm Vendor</button>
                                    @else
                                        <button class="btn btn-success" style="height: 35px;">Confirmed Vendor</button>
                                    @endif

                                    @if ($po_notifytovendor == '0')
                                        <button class="btn btn-danger" style="height: 35px;" value="{{ $pono }}"
                                            onclick="mdrnotifytovendor(this.value);"><i class="fa fa-bell"></i> Notify To
                                            Vendor</button>
                                    @else
                                        <button class="btn btn-success" style="height: 35px;"><i class="fa fa-bell"></i>
                                            Notified To Vendor</button>
                                    @endif

                                    {{--                    @if ($pocheck > 0) --}}
                                    {{--                      <button class="btn btn-info" onclick="confirmits()"><i class="fa fa-check-circle"></i> Confirm</button> --}}
                                    {{--                      @endif --}}

                                    <button class="btn btn-info" style="height: 35px;" value="{{ $pono }}"
                                        onclick="historythis(this.value)"><i class="fa fa-history"></i> History</button>

                                    @if ($po_notifytovendor == '0')
                                        <button class="btn btn-warning" style="height: 35px;" onclick="collectBuyerData()"
                                            style="background-color:#186ab3 !important;"> <i class="fa fa-floppy-o"></i>
                                            Save</button>
                                    @endif


                                </div>

                            </div>

                        </div>
                    </div>
                </div>
                <style>
                    #loadingMessage {
                        display: none !important;
                        /* force hidden */
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(0, 0, 0, 0.6);
                        color: #fff;
                        font-size: 20px;
                        font-weight: bold;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        z-index: 9999;
                    }

                    /* hidden by default, shown only when we add .active */
                    #loadingMessage.active {
                        display: flex !important;
                    }

                    .spinner {
                        border: 6px solid #f3f3f3;
                        border-top: 6px solid #3498db;
                        border-radius: 50%;
                        width: 50px;
                        height: 50px;
                        animation: spin 1s linear infinite;
                        margin-bottom: 15px;
                    }

                    @keyframes spin {
                        0% {
                            transform: rotate(0deg);
                        }

                        100% {
                            transform: rotate(360deg);
                        }
                    }
                </style>

                <!-- Overlay (hidden initially) -->
                <div id="loadingMessage">
                    <div class="spinner"></div>
                    Please wait... Mail sending.
                </div>
                <div style="height: 198px;"></div>
                <div class="row" id="vendorupload"
                    style="display: none; padding: 15px; background-color: #eef; margin-top: 10px; border: 1px solid #ccc;    margin: 20px;
    border-radius: 12px;">
                    <form name="hi" method="post" action="buyerpostattach" enctype="multipart/form-data">
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-10">
                                <font color="blue">
                                    <h4>Update Shipment Details </h4>
                                </font>
                            </div>
                            <div class="col-lg-1"> <input type="hidden" name="pono" value="{{ $pono }}"
                                    class="form-control" /> <input type="hidden" name="mdrno"
                                    value="{{ $mdrno }}" class="form-control" /></div>
                            <div class="col-lg-1"> <button style="background-color:red;width: 80px;"
                                    class="btn btn-bg-danger text-dark w-100 h-100" onclick="closeattachment();">
                                    <font color="white"> Close</font>
                                </button> </div>
                        </div>
                        <div style="height:5px;"></div>
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> Invoice Numbers : </div>
                            <div class="col-lg-4"> <input type="text" value="{{ $invnos }}" autocomplete="off"
                                    required name="invnos" class="form-control" /> </div>
                            <div class="col-lg-2"> Invoice Dates : </div>
                            <div class="col-lg-4"> <input type="date" value="{{ $invdts }}" autocomplete="off"
                                    required name="invdts" class="form-control" min="{{ date('Y-m-d') }}"
                                    max="2035-12-31" oninput="checkDateLimit(this)" /> </div>

                        </div>
                        <div style="height:5px;"></div>
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> AWB Number : </div>
                            <div class="col-lg-4"> <input type="text" value="{{ $awbno }}" required
                                    autocomplete="off" name="awbno" class="form-control" /> </div>
                            <div class="col-lg-2"> AWB Date : </div>
                            <div class="col-lg-4"> <input type="date" value="{{ $awbdt }}" required
                                    autocomplete="off" name="awbdt" class="form-control" min="{{ date('Y-m-d') }}"
                                    max="2035-12-31" oninput="checkDateLimit(this)" /> </div>

                        </div>
                        <div style="height:5px;"></div>
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> Freight Forwarder Name : </div>
                            <div class="col-lg-4"> <input type="text" value="{{ $freightname }}" autocomplete="off"
                                    required name="freightname" class="form-control" /> </div>
                            <div class="col-lg-4"> Physical Shipment Handover Date to Freight Forwarder : </div>
                            <div class="col-lg-2"> <input type="date" id="shipmentDate" name="shipmentdt"
                                    value="{{ $shipmentdt }}" class="form-control" autocomplete="off" required
                                    min="{{ date('Y-m-d') }}" max="2035-12-31" oninput="checkDateLimit(this)" />
                            </div>
                        </div>
                        <div style="height:5px;"></div>
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> AWB Docs : </div>
                            <div class="col-lg-4"> <input type="file" name="awb" multiple class="form-control" />
                                @if ($awb != '')
                                    <a href="../upload/{{ $awb }}" download><i class="fa fa-download"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="col-lg-2"> INVOICE Docs : </div>
                            <div class="col-lg-4"> <input type="file" name="inv" multiple class="form-control" />
                                @if ($inv != '')
                                    <a href="../upload/{{ $inv }}" download><i class="fa fa-download"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div style="height:5px;"></div>
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> COC Docs : </div>
                            <div class="col-lg-4"> <input type="file" name="coc" multiple class="form-control" />
                                @if ($coc != '')
                                    <a href="../upload/{{ $coc }}" download><i class="fa fa-download"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="col-lg-2"> PACKING LIST Docs : </div>
                            <div class="col-lg-4"> <input type="file" name="packing" multiple class="form-control" />
                                @if ($packing != '')
                                    <a href="../upload/{{ $packing }}" download><i class="fa fa-download"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div style="height:5px;"></div>
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-lg-2"> Other Documents : </div>
                            <div class="col-lg-4"> <input type="file" name="other" multiple class="form-control" />
                                @if ($other != '')
                                    <a href="../upload/{{ $other }}" download><i class="fa fa-download"></i>
                                    </a>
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
                    style="display: none; padding: 15px; background-color: #eef; margin-top: 10px; border: 1px solid #ccc;">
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
                        {{--              <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css"> --}}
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




                            /* keep header row on top */
                            table th {
                                top: 0;
                            }
                        </style>

                        <div class="table-responsive">
                            <table id="dtBasicExample" class="table table-striped table-bordered">
                                <thead style="background-color:#dff1ff; ">
                                    <tr>

                                        <th style="background-color: #dff1ff;">Slno</th>
                                        <th width="15%" style="background-color: #dff1ff;">PO&nbsp;NO</th>
                                        <th scope="col" style="background-color: #dff1ff;">Material</th>
                                        <th scope="col" style="background-color: #dff1ff;">Material&nbsp;Desc</th>

                                        <th width="2%" style="background-color: #dff1ff;">Schd&nbsp;Qty</th>
                                        <th scope="col" style="background-color: #dff1ff;">UOM</th>
                                        <th width="2%" style="background-color: #dff1ff;">Buyer&nbsp;Proposed&nbsp;Qty
                                        </th>
                                        <th width="2%" style="background-color: #dff1ff;">
                                            Buyer&nbsp;Proposed&nbsp;Date</th>
                                        <th width="15%" style="background-color: #dff1ff;">Buyer&nbsp;Message</th>
                                        <th width="2%" style="background-color: #dff1ff;">
                                            Supplier&nbsp;Proposed&nbsp;Qty</th>
                                        <th width="2%" style="background-color: #dff1ff;">
                                            Supplier&nbsp;Proposed&nbsp;Date</th>
                                        <th width="30px;" style="background-color: #dff1ff;">Supplier&nbsp;Message</th>



                                        <th width="15%" style="background-color: #dff1ff;">DL Status</th>
                                        {{--                      <th scope="col">PO&nbsp;Ack&nbsp;Date</th> --}}


                                        <th scope="col" style="background-color: #dff1ff;">Delivery&nbsp;Date</th>

                                        {{--                      <th width="2%">Delivered&nbsp;Qty</th> --}}
                                        <th width="2%" style="background-color: #dff1ff;">Buyer&nbsp;MDR&nbsp;Qty</th>
                                        <th width="2%" style="background-color: #dff1ff;">Vendor&nbsp;Asn&nbsp;Qty
                                        </th>



                                        <th width="15%" style="background-color: #dff1ff;">Status</th>
                                        <th scope="col" style="background-color: #dff1ff;">Confirm&nbsp;Date</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recordlist as $list)
                                        <?php $pono = $list->mdr_po_no;
                                        $tomorrow = date('Y-m-d', strtotime('+1 day'));
                                        $mdrno = $list->mdr_no;
                                        $asn = DB::table('mdr_asn')->where('mdr_po_no', $pono)->where('mdr_no', $mdrno)->first();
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


                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td style="color:blue;"><a
                                                    href="viewpo?pono={{ $pono }}&page=0&version={{ $poversion }}">{{ $list->mdr_po_no }}&nbsp;/&nbsp;{{ $list->po_items }}&nbsp;/&nbsp;{{ $list->sch_line_no }}</a>
                                            </td>
                                            <td> {{ $list->material }}</td>
                                            <td> {{ $list->material_desc }}</td>

                                            <td>{{ $list->schd_qty }}</td>
                                            <td>{{ $list->uom }}</td>
                                            <td><input type="hidden" class="buyer-id"
                                                    value="{{ $list->id }}" /><input type="text"
                                                    class="form-control buyer-qty"
                                                    value="{{ $list->buyer_proposed_qty }}"
                                                    style="border: 1px solid blue; width: 150px;"
                                                    oninput="
           // Allow only digits and one dot
           this.value = this.value
               .replace(/[^0-9.]/g, '')      // allow only numbers and dot
               .replace(/(\..*)\./g, '$1');  // prevent multiple dots

           // Disallow 0, 00, .0, .00, .000, etc.
           if (/^0+(\.0+)?$/.test(this.value) || /^\.(0+)?$/.test(this.value)) {
               this.value = '';
           }

           // Limit value to scheduled qty
           if (parseFloat(this.value) > {{ $list->schd_qty }}) {
               this.value = {{ $list->schd_qty }};
           }
       "
                                                    @if ($list->vendor_proposed_qty == '0.00')
                                                readonly
                                    @endif
                                    />
                                    </td>
                                    <td><input type="date" class="form-control buyer-date" max="2035-12-31"
                                            oninput="checkDateLimit(this)" value="{{ $list->buyer_proposed_date }}"
                                            min="{{ $tomorrow }}" style="border: 1px solid blue;"
                                            @if ($list->vendor_proposed_qty == '0.00') readonly @endif /></td>
                                    <td>
                                        <textarea class="form-control buyer-message" style="width: 200px;border: 1px solid blue;" rows="1"
                                            value="" placeholder="Type your message..." @if ($list->vendor_proposed_qty == '0.00') readonly @endif>{{ $buyer_message }}</textarea>
                                    </td>
                                    <td>{{ $list->vendor_proposed_qty }}</td>
                                    <td>
                                        @if ($list->vendor_proposed_date)
                                            {{ \Carbon\Carbon::parse($list->vendor_proposed_date)->format('d-M-Y') }}
                                        @endif
                                    </td>
                                    <td style="width:30px;">
                                        <textarea class="form-control" readonly style="width: 200px;" rows="1" value=""
                                            placeholder="Type your message...">{{ $vendor_message }}</textarea>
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
                                    {{--                        <td>{{ $list->po_acknowledge_date ? \Carbon\Carbon::parse($list->po_acknowledge_date)->format('d-M-Y') : '' }}</td> --}}

                                    <td>
                                        @if ($list->delivery_date != '0000-00-00')
                                            {{ $list->delivery_date ? \Carbon\Carbon::parse($list->delivery_date)->format('d-M-Y') : '' }}
                                        @endif
                                    </td>
                                    {{--                        <td>{{ $list->delivered_qty  }}</td> --}}
                                    <td>{{ $list->buyer_mdr_qty }}</td>
                                    <td>{{ $list->vendor_asn_qty }}</td>
                                    <td>{{ $asn ? $asn->status : '' }}</td>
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
                                    <button type="button" class="btn btn-sm btn-warning login-submit-cs" value=""
                                        onclick="confirm(this.value);">Yes</button>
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
    <script>
        function checkDateLimit(input) {
            const maxDate = new Date('2035-12-31');
            const selectedDate = new Date(input.value);

            if (selectedDate > maxDate) {
                alert("Date should not be greater than 31-Dec-2035.");
                input.value = ''; // clear invalid date
            }
        }
        document.addEventListener('input', function(e) {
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
                input.addEventListener("change", function() {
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
            if (confirm("Are you sure confirm to send Notification?")) {
                document.getElementById('loadingMessage').classList.add('active');
                const rows = document.querySelectorAll('tr');
                const dataArray = [];

                rows.forEach(row => {
                    const id = row.querySelector('.buyer-id')?.value;
                    const qty = row.querySelector('.buyer-qty')?.value;
                    const date = row.querySelector('.buyer-date')?.value;
                    const message = row.querySelector('.buyer-message')?.value;
                    if (id && qty && date) {
                        dataArray.push({
                            id: id,
                            qty: qty,
                            date: date,
                            message: message
                        });
                    }
                });

                console.log(dataArray);

                // Send to server
                sendToServernew(dataArray);
            } else {}
        }

        function sendToServernew(dataArray) {
            fetch('../buyer/save-buyer-data-confirm', {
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
                    if (result['message'] == "Buyer data saved successfully") {
                        document.getElementById('loadingMessage').classList.add('active');
                        // alert("Notification Mail sent Successfully");

                        setTimeout(function() {
                            window.location.reload();
                        }, 4000);
                    } else if (result['message'] == "Item Qty Must Be Lessthan or Equal Schd Qty") {
                        document.getElementById('loadingMessage').classList.remove('active');
                        alert("Item Qty Must Be Lessthan or Equal Schd Qty");
                    } else if (result['message'] == "Proposed Date Must Be Greaterthan Current Date") {
                        document.getElementById('loadingMessage').classList.remove('active');
                        alert("Proposed Date Must Be Greaterthan Current Date");
                    } else if (result['message'] == "Please fill the message") {
                        document.getElementById('loadingMessage').classList.remove('active');
                        alert("Please fill the message");
                    }
                })
                .catch(error => {
                    console.error('Error saving data:', error);
                });
        }

        function confirmthis(val) {

            if (confirm("Are you sure to confirm?")) {
                $.ajax({
                    type: 'post',
                    url: '{{ url('buyer/confirmbyid') }}',
                    data: {

                        val: val,
                        '_token': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        alert('Successfully Confirmed!');
                        setTimeout(function() {
                            window.location.reload();
                        }, 3000);
                    }
                });
            } else {}
        }

        function showhistory(val) { //alert(val);
            //
            var mdrno = document.getElementById('mdrnos').value;
            $.ajax({
                type: 'post',
                url: '{{ url('buyer/getbuyerasnhistorybyid') }}',
                data: {

                    val: val,
                    mdrno: mdrno,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;    overflow: auto;");

                }
            });
        }

        function historythis(val) { //alert(val);
            var mdrno = document.getElementById('mdrnos').value; //alert(mdrno);
            $.ajax({
                type: 'post',
                url: '{{ url('buyer/getbuyerasnhistorybypo') }}',
                data: {

                    val: val,
                    mdrno: mdrno,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;    overflow: auto;");

                }
            });
        }
        $(function() {
            console.log("jQuery Loaded");

            // Delegated binding to body works even if rows are loaded dynamically
            $('body').on('click', '.save-row', function() {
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
        // ✅ Collect Buyer Data
        // function collectBuyerData() {
        //     const rows = document.querySelectorAll('tr');
        //     const dataArray = [];

        //     rows.forEach(row => {
        //         const id = row.querySelector('.buyer-id')?.value;
        //         const qty = row.querySelector('.buyer-qty')?.value;
        //         const date = row.querySelector('.buyer-date')?.value;
        //         const message = row.querySelector('.buyer-message')?.value;

        //         if (id && qty && date) {
        //             dataArray.push({
        //                 id: id,
        //                 qty: qty,
        //                 date: date,
        //                 message: message
        //             });
        //         }
        //     });

        //     console.log(dataArray);
        //     sendToServer(dataArray);
        // }

        function collectBuyerData() {
            const rows = document.querySelectorAll('tr');
            const dataArray = [];

            rows.forEach(row => {
                const id = row.querySelector('.buyer-id')?.value?.trim();
                const qty = row.querySelector('.buyer-qty')?.value?.trim();
                const date = row.querySelector('.buyer-date')?.value?.trim();
                const message = row.querySelector('.buyer-message')?.value?.trim();

                // ✅ Only collect rows where all fields are filled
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
                alert('No complete Buyer rows found. Please fill Qty, Date, and Message for at least one row.');
            }
        }

        // ✅ Send buyer data to server
        function sendToServer(dataArray) {
            fetch('../buyer/save-buyer-data', {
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
                    if (result['message'] == "Buyer data saved successfully") {
                        alert("Saved Successfully");
                    } else if (result['message'] == "Item Qty Must Be Lessthan or Equal Schd Qty") {
                        alert("Item Qty Must Be Lessthan or Equal Schd Qty");
                    } else if (result['message'] == "Proposed Date Must Be Greaterthan Current Date") {
                        alert("Proposed Date Must Be Greaterthan Current Date");
                    } else if (result['message'] == "Please fill the message") {
                        alert("Please fill the message");
                    } else if (result['message'] == "Vendor Not yet Qty,Date Entered") {
                        alert("Wait, Vendor Not yet Qty,Date Entered");
                    }
                })
                .catch(error => {
                    console.error('Error saving data:', error);
                });
        }

        // ✅ Load details for expand row
        function loadDetails(rowData, callback) {
            const pono = rowData[2];
            const mdrno = rowData[3];
            const materialcode = rowData[5];

            $.ajax({
                type: 'POST',
                url: '../buyer/poasndetails',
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

        // ✅ Buyer notification functions
        function mdrnotifytovendor(val) {
            $("#historydiv").fadeOut();
            if (confirmits()) {
                $.ajax({
                    type: 'post',
                    url: "{{ url('/buyer/showmdrnotifydata') }}",
                    data: {
                        pono: val,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        $("#mdrresult").html(data);
                        toggleInfo();
                    }
                });
            }
        }

        function noti(val) {
            var mdrno = document.getElementById('mdrnos').value;
            $.ajax({
                type: 'post',
                url: "{{ url('buyer/mdrnotifytovendor') }}",
                data: {
                    pono: val,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    // window.location.reload();
                    window.location.href = "viewmdr_asn?pono=" + val + "&mdrno=" + mdrno;
                }
            });
        }

        function mdrnotifyconfirmtovendor(val) {
            if (confirm("Are you sure confirm to vendor?")) {
                var mdrno = document.getElementById('mdrnos').value;

                // Show overlay
                document.getElementById('loadingMessage').classList.add('active');

                $.ajax({
                    type: 'post',
                    url: "{{ url('buyer/mdrnotifyconfirmtovendor') }}",
                    data: {
                        pono: val,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        // Hide overlay
                        document.getElementById('loadingMessage').classList.remove('active');

                        window.location.href = "viewmdr_asn?pono=" + val + "&mdrno=" + mdrno;
                    },
                    error: function(xhr, status, error) {
                        // Hide overlay
                        document.getElementById('loadingMessage').classList.remove('active');

                        if (xhr.responseText) {
                            alert("Error: " + xhr.responseText);
                        } else {
                            alert("Something went wrong: " + error);
                        }
                    }
                });
            }
        }
        // function mdrnotifyconfirmtovendor(val) {
        //     if (confirm("Are you sure confirm to vendor?")) {
        //         var mdrno = document.getElementById('mdrnos').value;
        //         $.ajax({
        //             type: 'post',
        //             url: "{{ url('buyer/mdrnotifyconfirmtovendor') }}",
        //             data: {
        //                 pono: val,
        //                 _token: '{{ csrf_token() }}'
        //             },
        //             success: function(data) {
        //                 //alert(data);
        //                 // window.location.reload();
        //                 window.location.href = "viewmdr_asn?pono=" + val + "&mdrno=" + mdrno;
        //             },
        //             error: function(xhr, status, error) {
        //                 // Show server response if available
        //                 if (xhr.responseText) {
        //                     alert("Error: ");
        //                 } else {
        //                     alert("Something went wrong: " + error);
        //                 }
        //             }
        //         });
        //     }
        // }

        $(document).on("input", ".buyer-qty", function() {
            this.value = this.value.replace(/[^0-9.]/g, ''); // allow digits and dot
            // Prevent multiple dots
            if ((this.value.match(/\./g) || []).length > 1) {
                this.value = this.value.substring(0, this.value.length - 1);
            }
        });

        function asnnotifyclose() {
            document.getElementById('infoBox').style.display = 'none';
        }

        function allasnhistoryclose() {
            $("#historydiv").fadeOut();
        }

        function uploadvendordoc(val) {
            document.getElementById('vendorupload').style.display = 'block';
        }

        function closeattachment() {
            $("#vendorupload").fadeOut();
        }

        // ✅ DataTable Initialization (merged for buyer view)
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

            // Expand/Collapse details row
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
        });
    </script>


@stop
