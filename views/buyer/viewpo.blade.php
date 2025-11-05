@extends('buyer.template')
@section('main')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
                                                                                                                                                                                                            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


                                                                                                                                                                                                            {{-- <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script> --}}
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
            max-height: 300px !important;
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
            padding: 10px !important;
            font-size: 15px;
            font-weight: 600;
        }

        #myTable tbody td {
            padding: 6px 7px !important;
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
            <div class="">
                <div class="purchase-view-top-box">
                    <div class="purchase-view-header">

                        <input type="hidden" value="{{ $poitemno }}" id="poitemno" />
                        <input type="hidden" id="pono" value="{{ $pono }}" />
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-sm-12 col-md-2">
                                    <h4 style="color: #186ab3;"><strong>Purchase&nbsp;Order&nbsp;No&nbsp;:</strong> <span
                                            style="color: #000;">{{ $pono }}</span></h4>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                    <h4 style="color: #186ab3;"><strong> Buying Plant :</strong> <span
                                            style="color: #000;">{{ $plant }} -<h5>{{ $plantaddress }}</h5> </span>
                                    </h4>
                                </div>
                                <div class="col-sm-12 col-md-3">
                                    <h4 style="color: #186ab3;"><strong> Supplier :</strong> <span
                                            style="color: #000;">{{ $vendor_code }} - <h5>
                                                {{ $vendor_name }}-{{ $vendor_address }}</h5></span></h4>
                                </div>
                                <div class="col-sm-12 col-md-3">
                                    <h4 style="color: #186ab3;"><strong>Buyer&nbsp;Code&nbsp;/&nbsp;Name&nbsp;:</strong>
                                        <span
                                            style="color: #000;">{{ $buyer_code }}&nbsp;/&nbsp;{{ $buyername }}</span>
                                    </h4>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="purchase-view-top-box purchase-btns-group-top">
                    <div class="btn-top-items" style="max-width: fit-content;">
                        <a href="purchase_orders"> <button class="btn btn-secondary"
                                style="background-color: #ffffffff;border: 1px solid #186ab3 !important;color: #186ab3;"><i
                                    class="fa fa-arrow-left"></i> </button></a>
                    </div>
                    @if ($po_acknowledge_date == 'NULL' || $po_acknowledge_date == '')
                    @else
                        <div class="Back-btn">
                            <button class="btn btn-success w-50 h-10"><i class="fa fa-check-circle"></i> &nbsp;Acknowledged
                                Date : {{ \Carbon\Carbon::parse($po_acknowledge_date)->format('d-M-Y') }}</button>
                        </div>
                    @endif
                    <div class="Notified-btn">
                        @if ($po_notifytovendor == '0')
                            <button class="btn btn-danger w-50 h-10" value="{{ $pono }}"
                                onclick="notifytovendor(this.value);"><i class="fa fa-bell"></i> &nbsp;Notify To
                                Vendor</button>
                        @else
                            <button class="btn btn-success w-50 h-10"><i class="fa fa-bell"></i> &nbsp;Notified To
                                Vendor</button>
                        @endif
                    </div>
                    <div class="btn-top-items">
                        @if ($po_notifytoconfirm == '0')
                            <button class="btn btn-danger w-50 h-10" value="{{ $pono }}"
                                onclick="notifyconfirmtovendor(this.value);"><i class="fa fa-bell"></i> &nbsp;Notify To
                                Confirm</button>
                        @else
                            <button class="btn btn-success w-50 h-10"><i class="fa fa-check-circle"></i> &nbsp;Confirmed To
                                Vendor</button>
                        @endif
                    </div>


                    <div class="btn-top-items">
                        <form action="{{ route('buyer_upload-po-data') }}" method="POST" enctype="multipart/form-data"
                            style="display: flex; align-items: center;">
                            <input type="file" id="one" class="btn btn-warning"
                                style="height: 35px; display: none;" name="excel_file" required>&nbsp;
                            <button type="button" id="two" onclick="showupldbtn();" class="btn btn-warning"><i
                                    class="fa fa-upload"></i> &nbsp;Upload Excel</button>
                            <button type="submit" id="three" style="display: none;" class="btn btn-warning"><i
                                    class="fa fa-upload"></i> &nbsp;Upload Excel</button>
                        </form>
                    </div>

                    <div class="btn-top-items">
                        <form method="GET" action="{{ route('buyer_download-po-data') }}">
                            <input type="hidden" name="pono" value="{{ $pono }}"><input type="hidden"
                                name="poversion" value="{{ $poversion }}">
                            <button id="downloadExcel" class="btn btn-info"><i class="fa fa-download"></i> &nbsp;Download
                                Excel</button>
                        </form>
                    </div>


                </div>

                <div class="purchase-view-tab">
                    <ul class="nav nav-tabs custom-tab-menu">
                        <li class="active"><a href="#home">Primary Data</a>
                            <div class="tab-arrow"></div>
                        </li>
                        <li><a href="#menu1">Text</a>
                            <div class="tab-arrow"></div>
                        </li>
                        <li><a href="#menu2">Address</a>
                            <div class="tab-arrow"></div>
                        </li>
                        <li><a href="#menu3">Amendment History</a>
                            <div class="tab-arrow"></div>
                        </li>
                        <li><a href="#menu4">PO Value with Tax & Duty</a>
                            <div class="tab-arrow"></div>
                        </li>
                    </ul>

                    <div class="tab-content">

                        {{-- First Tab        --}}
                        <div id="home" class="tab-pane fade in active">

                            <div class="purchase-tab-box-item-box">
                                <div class="purchase-tab-box-items" style="width: 250px;">
                                    <label class="login2 pull-left pull-left-pro">Payment Terms : </label>
                                    <span>{{ $paymenttermcode }} {{ $paymenttermdesc }}</span>
                                </div>

                                <div class="purchase-tab-box-items" style="width: 250px;">
                                    <label class="login2 pull-left pull-left-pro">Inco Terms : </label>
                                    <span> {{ $incoTerm }} {{ $incodesc }}</span>
                                </div>


                                <div class="purchase-tab-box-items" style="width: 250px;">
                                    <label class="login2 pull-left pull-left-pro">Currency of PO : </label>
                                    <span>{{ $currency_code }}</span>
                                </div>

                                <div class="purchase-tab-box-items" style="width: 250px;">
                                    <label class="login2 pull-left pull-left-pro">PO Validity Date : </label>
                                    <span>{{ \Carbon\Carbon::parse($validity_date)->format('d-M-Y') }}</span>
                                </div>
                                <div class="purchase-tab-box-items" style="width: 250px;">
                                    <label class="login2 pull-left pull-left-pro">PO Status : </label>
                                    <span>{{ $postatus }}</span>
                                </div>

                            </div>




                        </div>
                        {{-- 2nd Tab        --}}
                        <div id="menu1" class="tab-pane fade">
                            <div class="purchase-tab-box-item-box">
                                <div class="purchase-tab-box-items" style="width: 1500px;">
                                    <label class="login2 pull-left pull-left-pro">PO Text :</label>
                                    <span>{{ $potext }}</span>
                                </div>


                            </div>

                        </div>

                        {{-- 3rd Tab        --}}
                        <div id="menu2" class="tab-pane fade">
                            <div class="purchase-tab-box-item-box">
                                <div class="purchase-tab-box-items">
                                    <label class="login2 pull-left pull-left-pro">Plant Code : </label>
                                    <span>{{ $plant }}</span>
                                </div>
                                <div class="purchase-tab-box-items">
                                    <label class="login2 pull-left pull-left-pro">From Address : </label>
                                    <span>{{ $fromaddname }},{{ $fromadd }}</span>
                                </div>

                                <div class="purchase-tab-box-items">
                                    <label class="login2 pull-left pull-left-pro">To Address : </label>
                                    <span>{{ $toaddress }}</span>
                                </div>

                                <div class="purchase-tab-box-items">
                                    <label class="login2 pull-left pull-left-pro">Buyer Code :
                                        <span>{{ $buyer_code }}</span></label>
                                    <label class="login2 pull-left pull-left-pro">Buyer Name :
                                        <span>{{ $buyername }}</span></label>
                                    <label class="login2 pull-left pull-left-pro">Buyer Email ID :
                                        <span>{{ $buyeremail }}</span></label>
                                </div>




                            </div>


                        </div>
                        {{-- 4th Tab       --}}
                        <div id="menu3" class="tab-pane fade">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <?php
                                    use Carbon\Carbon;
                                    
                                    $pono = trim($_REQUEST['pono']);
                                    $data = DB::table('purchase_orders')->where('number', $pono)->first()->amendmentHistory;
                                    
                                    // Split by "|" to get each row
                                    $rows = explode('|', $data);
                                    
                                    echo "<style>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                table.amendment-table thead tr {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    background-color: #f2f2f2;   /* light gray header */
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    color: #000;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                table.amendment-table th,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                table.amendment-table td {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    padding: 4px 8px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    font-size: 13px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </style>";
                                    
                                    echo "<table class='table table-striped table-bordered amendment-table'>";
                                    
                                    echo "<thead>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <tr>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      <th><strong>PO Version</strong></th>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      <th>Date</th>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      <th>Description</th>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  </thead>";
                                    
                                    echo '<tbody>';
                                    foreach ($rows as $row) {
                                        echo '<tr>';
                                        $columns = explode(',', $row);
                                    
                                        foreach ($columns as $index => $col) {
                                            // If this is the second column (index 1), try to parse as date
                                            if ($index === 1 && !empty($col)) {
                                                try {
                                                    $col = Carbon::parse($col)->format('d-M-Y');
                                                } catch (Exception $e) {
                                                    // If parsing fails, just show original value
                                                }
                                            }
                                            echo '<td>' . htmlspecialchars($col) . '</td>';
                                        }
                                    
                                        echo '</tr>';
                                    }
                                    echo '</tbody>';
                                    
                                    echo '</table>';
                                    ?>
                                </div>


                            </div>

                        </div>

                        {{-- 5th Tab        --}}
                        <div id="menu4" class="tab-pane fade">
                            <div class="purchase-tab-box-item-box">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="width: 190px;">
                                    <div class="purchase-tab-box-items">
                                        <label class="login2 pull-left pull-left-pro">Currency of PO : </label>
                                        <span> {{ $currency_code }}</span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="width: 190px;">
                                    <div class="purchase-tab-box-items">
                                        <label class="login2 pull-left pull-left-pro">Base PO Value :</label>
                                        <span>{{ number_format($totalValue, 2) }}</span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="width: 190px;">
                                    <div class="purchase-tab-box-items">
                                        <label class="login2 pull-left pull-left-pro">PO Pending Value : </label>
                                        <span>{{ number_format($totalPendingValue, 2) }}</span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="width: 190px;">
                                    <div class="purchase-tab-box-items">
                                        <label class="login2 pull-left pull-left-pro">Tax Value : </label>
                                        <span> {{ $tax_value }}</span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="width: 190px;">
                                    <div class="purchase-tab-box-items">
                                        <label class="login2 pull-left pull-left-pro">Duty Value : </label>
                                        <span>{{ $duty_value }}</span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="width: 190px;">
                                    <div class="purchase-tab-box-items">
                                        <label class="login2 pull-left pull-left-pro">Total PO Value : </label>
                                        <span><?php echo number_format($totalValue, 2); ?></span>
                                    </div>
                                </div>

                            </div>



                        </div>
                    </div>
                </div>

                <style>
                    .income-table>li.active>.table-tab-income {
                        background: #ffffff !important;
                        color: #000000 !important;
                        font-size: 16px;
                        font-weight: 600;
                        text-align: justify;
                        padding: 0 !important;
                        border: 0 !important;
                        margin-bottom: 20px !important;
                    }

                    .table-tab-income {
                        background: #ffffff !important;
                        color: #000000 !important;
                        font-size: 16px;
                        font-weight: 600;
                        text-align: justify;
                        padding: 0 !important;
                        border: 0 !important;
                        margin-bottom: 20px !important;
                    }

                    #myTable tr {
                        cursor: pointer;
                    }

                    /* Highlight selected row */
                    #myTable tr.selected {
                        background-color: #e5eeff;
                        /* Light green, change as needed */
                    }

                    .table-bordered>tbody>tr>td {
                        text-wrap-mode: nowrap;
                        padding: 6px 7px;
                    }

                    .table>thead:first-child>tr:first-child>th {
                        padding: 6px 7px;
                    }

                    .purchase-tabel-choose-drobdown {
                        margin: 40px 0 !important;
                        justify-content: end !important;
                        display: flex;
                    }

                    .purchase-tabel-header {
                        background-color: #eef4ff !important;
                    }

                    .badge {
                        border: 1px solid gray !important;
                        padding: 6px !important;
                    }
                </style>

                <script>
                    $(document).ready(function() {
                        $('#myTable tr').click(function() {
                            $('#myTable tr').removeClass('selected'); // remove from all rows
                            $(this).addClass('selected'); // add to clicked row
                        });
                    });
                </script>



                <style>
                    .viewpo-second-table-sticky-responsive {
                        max-height: 400px !important;
                        position: relative !important;
                        overflow: auto !important;
                        /* allow vertical + horizontal scroll */
                    }

                    .viewpo-second-table-sticky {
                        border-collapse: collapse;
                        width: 100%;
                    }

                    .viewpo-second-table-sticky thead {
                        background-color: #eef4ff !important;
                    }

                    .viewpo-second-table-sticky th,
                    .viewpo-second-table-sticky td {
                        background: #fff !important;
                        white-space: nowrap !important;
                        border: 1px solid #ddd;
                        padding: 8px 12px;
                    }


                    .viewpo-second-table-sticky tr:nth-child(odd) td {
                        background: #f9f9f9 !important;
                    }


                    .viewpo-second-table-sticky th {
                        position: sticky !important;
                        top: 0 !important;
                        z-index: 5 !important;
                        background: #eef4ff !important;
                    }

                    /* ===== Sticky First 5 Columns ===== */


                    .viewpo-second-table-sticky th:nth-child(1) {
                        background: #eef4ff !important;
                    }

                    .viewpo-second-table-sticky th:nth-child(1),
                    .viewpo-second-table-sticky td:nth-child(1) {
                        position: sticky !important;
                        left: 1px !important;
                        /* z-index: 6 !important; */
                    }

                    /* Column 2 */
                    .viewpo-second-table-sticky th:nth-child(2) {
                        background: #eef4ff !important;
                    }

                    .viewpo-second-table-sticky th:nth-child(2),
                    .viewpo-second-table-sticky td:nth-child(2) {
                        position: sticky !important;
                        left: 81px !important;
                        /* z-index: 6 !important; */
                        /* min-width: 120px; */
                    }

                    /* Column 3 */
                    .viewpo-second-table-sticky th:nth-child(3) {
                        background: #eef4ff !important;
                    }

                    .viewpo-second-table-sticky th:nth-child(3),
                    .viewpo-second-table-sticky td:nth-child(3) {
                        position: sticky !important;
                        left: 218px !important;
                        /* z-index: 6 !important; */
                        /* min-width: 130px; */
                    }

                    /* Column 4 */
                    .viewpo-second-table-sticky th:nth-child(4) {
                        background: #eef4ff !important;
                    }

                    .viewpo-second-table-sticky th:nth-child(4),
                    .viewpo-second-table-sticky td:nth-child(4) {
                        position: sticky !important;
                        left: 248px !important;
                        /* z-index: 6 !important; */
                        /* min-width: 150px; */
                    }

                    /* Column 5 */
                    /* .viewpo-second-table-sticky th:nth-child(5){
                                                                                                                                                                                                              background: #eef4ff !important;
                                                                                                                                                                                                            }
                                                                                                                                                                                                            .viewpo-second-table-sticky th:nth-child(5),
                                                                                                                                                                                                            .viewpo-second-table-sticky td:nth-child(5) {
                                                                                                                                                                                                              position: sticky !important;
                                                                                                                                                                                                             left: 700px !important;
                                                                                                                                                                                                              min-width: 150px;
                                                                                                                                                                                                            } */

                    /* Headers above cells */
                    .viewpo-second-table-sticky th:nth-child(-n+4) {
                        z-index: 7 !important;
                    }
                </style>

                <div class="purchase-view-tab">
                    <div class="">

                        <ul class="nav nav-tabs income-table">
                            <li class="active"><a href="#home1" class="table-tab-income">Item Details</a>
                            </li>
                        </ul>


                        <script>
                            $(document).ready(function() {
                                $('#myTable tr').click(function() {
                                    $('#myTable tr').removeClass('selected'); // remove from all rows
                                    $(this).addClass('selected'); // add to clicked row
                                });
                            });
                        </script>
                        <style>
                            #myTable tbody tr.highlight-row,
                            #myTable tbody tr.highlight-row td {
                                background-color: #d1ecf1 !important;
                                /* light blue */
                            }
                        </style>
                        <div class="tab-content">
                            <div id="home1" class="tab-pane fade in active">

                                <div class="table-container">
                                    <table id="myTable"
                                        class="table table-striped table-bordered viewpo-second-table-sticky">
                                        <thead class="purchase-tabel-header">
                                            <tr>
                                                <th>Item&nbsp;No</th>
                                                <th>Delivery&nbsp;Status</th>
                                                <th>A</th>
                                                <th>Material</th>
                                                <th>Material&nbsp;Description</th>
                                                <th>PO&nbsp;Qty</th>
                                                <th>Open&nbsp;Qty</th>
                                                <th>Bun</th>
                                                <th>Net&nbsp;Price</th>
                                                <th>PER</th>
                                                <th>Cur</th>
                                                <th>Item&nbsp;Value</th>
                                                <th>FOC</th>
                                                <th>Return</th>
                                                <th>Tax(%)</th>
                                                <th>Duty(%)</th>
                                                <th>Delivered&nbsp;Qty</th>
                                                <th>ASN&nbsp;Qty</th>
                                                <th>Category</th>
                                                {{-- <th>Deleted&nbsp;Status</th> --}}
                                                <th>Reqmt&nbsp;number</th>
                                                <th>Requisitioner</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($itemlist as $list)
                                                <tr id="{{ $list->po_item }}" onclick="showmaterial(this.id);">
                                                    <td>
                                                        <font color="blue">{{ $list->po_item }}</font>
                                                    </td>
                                                    <td>
                                                        @if ($list->poItemStatus == 'O')
                                                            <button class="badge bg-warning text-dark w-100 h-100"
                                                                style="background-color:orange;width:80px;">Open</button>
                                                        @elseif($list->poItemStatus == 'C')
                                                            <button class="badge bg-warning text-dark w-100 h-100"
                                                                style="background-color:green;width:80px;">Completed</button>
                                                        @elseif($list->poItemStatus == 'D')
                                                            <button class="badge bg-warning text-dark w-100 h-100"
                                                                style="background-color:red;width:80px;">Deleted</button>
                                                        @endif
                                                    </td>
                                                    <td>{{ $list->po_accz_ass }}</td>
                                                    <td>{{ $list->material_code }}</td>
                                                    <td>{{ $list->shor_text }}</td>
                                                    <td>{{ number_format($list->po_quantity, 2) }}</td>
                                                    <td>{{ number_format($list->openQty, 2) }}</td>
                                                    <td>{{ $list->uom }}</td>
                                                    <td>{{ number_format($list->net_price, 3) }}</td>
                                                    <td>{{ number_format($list->rate_per_unit, 3) }}</td>
                                                    <td>{{ $list->currency_code }}</td>
                                                    <td>
                                                        @if ($list->openQty == 0)
                                                            0
                                                        @else
                                                            {{ number_format($list->totalValue, 2) }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $list->foc ?? '' }}</td>
                                                    <td>{{ $list->return_qty ?? '' }}</td>
                                                    <td>{{ $list->taxper }}</td>
                                                    <td>{{ $list->dutyPer }}</td>
                                                    <td>
                                                        @if ($list->openQty == 0)
                                                            0
                                                        @else
                                                            {{ $list->quantity - $list->openQty }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $list->asn_quantity }}</td>
                                                    <td>
                                                        @if ($list->po_item_cat == '0')
                                                            <label>Standard</label>
                                                        @elseif($list->po_item_cat == '3')
                                                            <label>Subcontract</label>
                                                        @elseif($list->po_item_cat == '9')
                                                            <label>Service</label>
                                                        @elseif($list->po_item_cat == '7')
                                                            <label>Stock Transfer</label>
                                                        @endif
                                                    </td>
                                                    {{-- <td>{{ $list->deleted_status ?? '' }}</td> --}}
                                                    <td>{{ $list->ProjectID ?? '' }}</td>
                                                    <td>{{ $list->Requistionaer ?? '' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                    </div>


                </div>

                <div class="row purchase-tabel-choose-drobdown">

                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <select name="poitem" id="poitem" value="poitem" class="form-control"
                            onchange="showmaterial(this.value);">

                            @foreach ($itemlist as $list)
                                <option data-icon-class="icon-star-alt" value="{{ $list->po_item }}">
                                    {{ $list->po_item }} {{ $list->material_code }},{{ $list->shor_text }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">

                        <strong>Item No:</strong>
                        <font color="blue"> <span id="itemx1">{{ $poitemy }}</span></font> <strong> Material
                            Code:</strong>
                        <font color="blue"> <span id="itemx2">{{ $materialcode }}</span></font> <strong> Material
                            Description:</strong>
                        <font color="blue"> <span id="itemx3">{{ $materialdesc }}</span></font>

                    </div>

                </div>

                <div class="purchase-view-tab">
                    <div class="">

                        <ul class="nav nav-tabs custom-tab-menu">
                            <li class="active"><a href="#home2">Delivery Dates </a>
                                <div class="tab-arrow"></div>
                            </li>
                            <li><a href="#home3">PO History</a>
                                <div class="tab-arrow"></div>
                            </li>
                            <li><a href="#home4">SUBCON / RMA Issued Parts</a>
                                <div class="tab-arrow"></div>
                            </li>
                        </ul>

                        <style>
                            .purchase-tabel-header {
                                background-color: #eef4ff !important;
                            }
                        </style>


                        <style>
                            .viewpo-second-table-sticky-responsive {
                                max-height: 400px !important;
                                position: relative !important;
                                overflow: auto !important;
                                /* allow vertical + horizontal scroll */
                            }

                            .viewpo-four-table-sticky {
                                border-collapse: collapse;
                                width: 100%;
                            }

                            .viewpo-four-table-sticky thead {
                                background-color: #eef4ff !important;
                            }

                            .viewpo-four-table-sticky th,
                            .viewpo-four-table-sticky td {
                                background: #fff !important;
                                white-space: nowrap !important;
                                border: 1px solid #ddd;
                                padding: 8px 12px;
                            }


                            .viewpo-four-table-sticky tr:nth-child(odd) td {
                                background: #f9f9f9 !important;
                            }


                            .viewpo-four-table-sticky th {
                                position: sticky !important;
                                top: 0 !important;
                                z-index: 5 !important;
                                background: #eef4ff !important;
                            }

                            /* ===== Sticky First 5 Columns ===== */


                            .viewpo-four-table-sticky th:nth-child(1) {
                                background: #eef4ff !important;
                            }

                            .viewpo-four-table-sticky th:nth-child(1),
                            .viewpo-four-table-sticky td:nth-child(1) {
                                position: sticky !important;
                                left: 1px !important;
                                /* z-index: 6 !important; */
                            }

                            /* Column 2 */
                            .viewpo-four-table-sticky th:nth-child(2) {
                                background: #eef4ff !important;
                            }

                            .viewpo-four-table-sticky th:nth-child(2),
                            .viewpo-four-table-sticky td:nth-child(2) {
                                position: sticky !important;
                                left: 126px !important;
                                /* z-index: 6 !important; */
                                min-width: 120px;
                            }

                            /* Column 3 */
                            .viewpo-four-table-sticky th:nth-child(3) {
                                background: #eef4ff !important;
                            }

                            .viewpo-four-table-sticky th:nth-child(3),
                            .viewpo-four-table-sticky td:nth-child(3) {
                                position: sticky !important;
                                left: 246px !important;
                                /* z-index: 6 !important; */
                                min-width: 130px;
                            }

                            /* Column 4 */
                            .viewpo-four-table-sticky th:nth-child(4) {
                                background: #eef4ff !important;
                            }

                            .viewpo-four-table-sticky th:nth-child(4),
                            .viewpo-four-table-sticky td:nth-child(4) {
                                position: sticky !important;
                                left: 550px !important;
                                /* z-index: 6 !important; */
                                min-width: 150px;
                            }

                            /* Column 5 */
                            /* .viewpo-four-table-sticky th:nth-child(5){
                                                                                                                                                                                                              background: #eef4ff !important;
                                                                                                                                                                                                            }
                                                                                                                                                                                                            .viewpo-four-table-sticky th:nth-child(5),
                                                                                                                                                                                                            .viewpo-four-table-sticky td:nth-child(5) {
                                                                                                                                                                                                              position: sticky !important;
                                                                                                                                                                                                             left: 700px !important;
                                                                                                                                                                                                              min-width: 150px;
                                                                                                                                                                                                            } */

                            /* Headers above cells */
                            .viewpo-four-table-sticky th:nth-child(-n+4) {
                                z-index: 7 !important;
                            }
                        </style>

                        <div class="tab-content">
                            <div id="home2" class="tab-pane fade in active">


                                <div class="table-container">
                                    <table class="table table-striped table-bordered viewpo-four-table-sticky">
                                        <thead class="purchase-tabel-header ">
                                            <tr>
                                                <th>Action</th>
                                                <th>ItemNo</th>
                                                <th width="30%">Status</th>

                                                <th scope="col">Material</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">Sch&nbsp;Line&nbsp;No</th>
                                                <th scope="col">Delivery&nbsp;Date</th>
                                                <th scope="col">Delivery&nbsp;Date&nbsp;at&nbsp;Plant&nbsp;(weekly)
                                                </th>
                                                <th scope="col">Confirmation&nbsp;Date</th>
                                                <th width="15%">Sch&nbsp;Line&nbsp;Qty</th>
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


                                <style>
                                    .viewpo-second-table-sticky-responsive {
                                        max-height: 400px !important;
                                        position: relative !important;
                                        overflow: auto !important;
                                        /* allow vertical + horizontal scroll */
                                    }

                                    .viewpo-third-table-sticky {
                                        border-collapse: collapse;
                                        width: 100%;
                                    }

                                    .viewpo-third-table-sticky thead {
                                        background-color: #eef4ff !important;
                                    }

                                    .viewpo-third-table-sticky th,
                                    .viewpo-third-table-sticky td {
                                        background: #fff !important;
                                        white-space: nowrap !important;
                                        border: 1px solid #ddd;
                                        padding: 8px 12px;
                                    }

                                    .viewpo-third-table-sticky tr:nth-child(odd) td {
                                        background: #f9f9f9 !important;
                                    }

                                    .viewpo-third-table-sticky th {
                                        position: sticky !important;
                                        top: 0 !important;
                                        z-index: 5 !important;
                                        background: #eef4ff !important;
                                    }

                                    /* ===== Sticky First 5 Columns ===== */
                                    .viewpo-third-table-sticky th:nth-child(1) {
                                        background: #eef4ff !important;
                                    }

                                    .viewpo-third-table-sticky th:nth-child(1),
                                    .viewpo-third-table-sticky td:nth-child(1) {
                                        position: sticky !important;
                                        left: 1px !important;
                                    }

                                    .viewpo-third-table-sticky th:nth-child(2) {
                                        background: #eef4ff !important;
                                    }

                                    .viewpo-third-table-sticky th:nth-child(2),
                                    .viewpo-third-table-sticky td:nth-child(2) {
                                        position: sticky !important;
                                        left: 50px !important;
                                    }

                                    .viewpo-third-table-sticky th:nth-child(3) {
                                        background: #eef4ff !important;
                                    }

                                    .viewpo-third-table-sticky th:nth-child(3),
                                    .viewpo-third-table-sticky td:nth-child(3) {
                                        position: sticky !important;
                                        left: 140px !important;
                                    }

                                    .viewpo-third-table-sticky th:nth-child(4) {
                                        background: #eef4ff !important;
                                    }

                                    .viewpo-third-table-sticky th:nth-child(4),
                                    .viewpo-third-table-sticky td:nth-child(4) {
                                        position: sticky !important;
                                        left: 282px !important;
                                    }

                                    /* Optional 5th column (disabled in your code) */
                                    /*
                                                                                                                                                                                                            .viewpo-third-table-sticky th:nth-child(5) {
                                                                                                                                                                                                              background: #eef4ff !important;
                                                                                                                                                                                                            }
                                                                                                                                                                                                            .viewpo-third-table-sticky th:nth-child(5),
                                                                                                                                                                                                            .viewpo-third-table-sticky td:nth-child(5) {
                                                                                                                                                                                                              position: sticky !important;
                                                                                                                                                                                                              left: 700px !important;
                                                                                                                                                                                                              min-width: 150px;
                                                                                                                                                                                                            }
                                                                                                                                                                                                            */

                                    .viewpo-third-table-sticky th:nth-child(-n+4) {
                                        z-index: 7 !important;
                                    }
                                </style>

                                <div class="table-container">
                                    <table class="table table-striped table-bordered viewpo-third-table-sticky">
                                        <thead class="purchase-tabel-header ">
                                            <tr>
                                                <th>SlNo</th>
                                                <th>SchLine&nbsp;No</th>
                                                <th>Invoice&nbsp;Reference</th>
                                                <th scope="col">GRN&nbsp;Number</th>
                                                <th scope="col">GRN&nbsp;Date</th>
                                                <th scope="col">GRN&nbsp;Qty</th>
                                                <th scope="col">IR&nbsp;Date</th>
                                                <th scope="col">Payment&nbsp;Date</th>
                                                <th scope="col">Payment&nbsp;Value</th>
                                                <th width="15%">Payment&nbsp;Reference</th>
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
                                        <thead class="purchase-tabel-header ">
                                            <tr>
                                                <th>SlNo</th>

                                                <th>Item No</th>
                                                <th scope="col">Material</th>
                                                <th scope="col">Desc</th>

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
                                            value="{{ $pono }}" onclick="confirmitsss(this.value);">Yes</button>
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
    <div class="modal fade" tabindex="-1" id="notifyModal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:1000px;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <label class="login2 pull-left pull-left-pro">
                            <font color="blue">PO NO : {{ $pono }}</font>
                        </label>
                    </div>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <label class="login2 pull-left pull-left-pro">Are you sure to send Notification?</label>

                        <button type="button" class="btn btn-sm btn-warning login-submit-cs"
                            value="{{ $pono }}" onclick="confirmnotify(this.value);">Yes</button>

                        <input type="button" value="No" style="background-color:blue;" onclick="closek();"
                            class="btn btn-sm btn-primary login-submit-cs" />
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <img src="../images/close.png" onclick="closek();" width="30" height="30" />
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                    </div>

                </div>

                <div class="modal-body">
                    <div class="form-group-inner input-with-success">
                        <div id="loader" style="display:none; text-align:center; width:100%;">
                            <img src="{{ asset('assets/loader.gif') }}" width="60" height="60" alt="Loading...">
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
                        <div class="row" id="notifyid" style="width:100%;">


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" id="notifyconfirmModal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:300px;">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">Confirmation For Notification </h4>

                </div>
                <div class="modal-body">
                    <div class="form-group-inner input-with-success">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm12 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">Are you sure to send Confirm
                                    Notification?</label>
                            </div>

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
                                        value="{{ $pono }}"
                                        onclick="confirmnotifytovendor(this.value);">Yes</button>
                                    <input type="button" value="No" style="background-color:blue;"
                                        onclick="closekkk();" class="btn btn-sm btn-primary login-submit-cs" />
                                </div>
                            </div>
                            <div id="loader1" style="display:none; text-align:center; width:100%;">
                                <img src="{{ asset('assets/loader.gif') }}" width="60" height="60"
                                    alt="Loading...">
                                <h4>
                                    <p>
                                        <font color="red">Sending notification, please wait...</font>
                                    </p>
                                </h4>
                            </div>
                            <div id="loaderclose1" style="display:none; text-align:center; width:100%;">
                                <h3>
                                    <p>
                                        <font color="blue">Mail Sent Successfully...</font>
                                    </p>
                                </h3>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="showdataModal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:100%;">

            <style>
                .vendor-delivery-modal {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;

                    .vendor-delivery-modal-items {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 8px;

                        .modal-title {
                            font-size: 18px;
                            color: #186ab3;
                            font-weight: 600;
                        }

                        button {
                            margin: 0;
                        }
                    }
                }
            </style>

            <div class="modal-content">
                <div class="modal-header">

                    <div class="vendor-delivery-modal">
                        <div class="vendor-delivery-modal-items">
                            <input type="hidden" id="pageid" />
                            <h4 class="modal-title">Buyer - Update Delivery Dates & Qty</h4>
                        </div>
                        <div class="vendor-delivery-modal-items">
                            <select name="poitem1" id="poitem1" value="poitem1" class="form-control"
                                onchange="getpolineitem(this.value);">
                                <option data-icon-class="icon-star-alt" value="">--Select Line Item--</option>
                                @foreach ($itemlistnew as $list)
                                    <option data-icon-class="icon-star-alt" value="{{ $list->po_item }}">
                                        {{ $list->po_item }} {{ $list->material_code }},{{ $list->shor_text }}</option>
                                @endforeach
                            </select>

                            <div class="show-history-btn" style="display: flex;gap: 10px;">
                                <button type="button" id="wholeconfirm" class="btn btn-info"
                                    onclick="pobuyerconfirm();">Confirm</button>
                                <input type="hidden" id="itemids" />
                                <button type="button" class="btn btn-success" onclick="pobuyershowhistory();">Show
                                    History</button>
                            </div>

                        </div>
                        <div class="vendor-delivery-modal-items">
                            <a href="viewpo?pono={{ $pono }}&version={{ $poversion }}"><button type="button"
                                    class="btn btn-info" style="height: 33px; padding: 0 10px;">Close</button></a>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="table-container">
                                <div class="row">

                                    <div class="col-lg-8">
                                        <h5 class="modal-title" style="margin-left: 22px;">
                                            <font color="blue">Pending Schedule Lines </font>
                                        </h5>
                                    </div>

                                </div>
                                <div class="row" style="margin: 5px 0;">

                                    <div class="col-lg-10" id="showpagedata"
                                        style="margin-left: 22px;margin-top: -10px;"> </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row" style="margin: 5px 0;">
                        <div class="col-lg-1"> </div>
                        <div class="col-lg-10" id="historydiv"> </div>
                        <div class="col-lg-1"> </div>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="form-group-inner input-with-success">
                        <div class="purchase-view-tab">
                            <div class="table-container">
                                <table class="table table-striped table-bordered">
                                    <thead class="purchase-tabel-header">
                                        <tr>

                                            <th>ItemNo</th>
                                            <th scope="col">Material</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Schedule&nbsp;Line&nbsp;No</th>
                                            <th scope="col">Delivery&nbsp;Date</th>

                                            <th width="30%">Open&nbsp;Qty</th>
                                            <th scope="col">Delivery&nbsp;Date&nbsp;at&nbsp;Plant&nbsp;(weekly)</th>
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
                        </div>

                        <div class="form-group-inner input-with-success">
                            <div class="purchase-view-tab">
                                <div class="table-container">
                                    <table class="table table-striped table-bordered">
                                        <thead class="purchase-tabel-header">
                                            <tr>
                                                <th scope="col">Update</th>
                                                <th>Slno</th>
                                                <th scope="col">Vendor&nbsp;Proposed&nbsp;Date</th>
                                                <th scope="col">Vendor&nbsp;Proposed&nbsp;Qty</th>
                                                <th scope="col">Vendor&nbsp;Comments</th>

                                                <th scope="col">Buyer&nbsp;Proposed&nbsp;Date</th>
                                                <th scope="col">Buyer&nbsp;Proposed&nbsp;Qty</th>
                                                <th scope="col">Buyer&nbsp;Comments</th>
                                                <th>Status</th>
                                                <th>ConfirmDate</th>
                                            </tr>
                                        </thead>
                                        <tbody id="showresultdata">
                                        </tbody>

                                    </table>
                                </div>
                            </div>

                        </div>

                        <div class="form-group-inner input-with-success" style="height: 30px;"> </div>
                        <hr>
                        <div class="form-group-inner input-with-success" id="editdiv"
                            style="display:none;height: 300px;">

                            <div class="row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <h4 class="modal-title"><strong>Buyer - Updates</strong></h4>
                                    <input type="hidden" id="recid" />
                                </div>

                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <button type="button" class="btn btn-info" onclick="showdata();">Save &
                                        Close</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                    <div class="table-container1">
                                        <table class="table table-striped table-bordered">

                                            <tr style="background-color:white;">
                                                <th>Vendor Date:<input type="date" readonly id="vendordate"></th>
                                                <td style="background-color:white;">Buyer Date:<input type="date"
                                                        id="buyerdate" max="2035-12-31"></td>
                                            </tr>
                                            <tr style="background-color:white;">
                                                <th>Vendor Qty:<input type="text" readonly id="vendorqty"></th>
                                                <td style="background-color:white;">Buyer Qty:<input type="text"
                                                        id="buyerqty" class="form-control"
                                                        onkeypress="return isNumberKey(event)" /></td>
                                            </tr>
                                            <tr style="background-color:white;">
                                                <th>Vendor Comments:
                                                    <textarea rows="5" cols="150" class="form-control" readonly id="vendorcomments"></textarea>
                                                </th>
                                                <td style="background-color:white;">Buyer Comments:
                                                    <textarea rows="5" cols="150" class="form-control" required id="buyercomments"></textarea>
                                                </td>
                                            </tr>
                                            {{-- <tr style="background-color:white;">
                                                <th></th>
                                                <td style="background-color:white;"> <button type="button"
                                                        class="btn btn-primary" onclick="showdata();">Save </button></td>
                                            </tr> --}}

                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                </div>

                            </div>




                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="poversion" value="{{ $poversion }}" />
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const buyerDate = document.getElementById("buyerdate");

            // Set min date = today (prevents choosing past dates)
            const today = new Date().toISOString().split("T")[0];
            buyerDate.min = today;

            buyerDate.addEventListener("change", function() {
                const val = this.value.trim();

                // Check basic format (YYYY-MM-DD)
                const formatCheck = /^\d{4}-\d{2}-\d{2}$/.test(val);
                if (!formatCheck) {
                    alert("Invalid date format! Please use YYYY-MM-DD.");
                    this.value = "";
                    return;
                }

                // Convert to date safely
                const parts = val.split("-");
                const year = parseInt(parts[0], 10);
                const month = parseInt(parts[1], 10);
                const day = parseInt(parts[2], 10);
                const selectedDate = new Date(year, month - 1, day);

                // Check if the date components make sense
                if (
                    selectedDate.getFullYear() !== year ||
                    selectedDate.getMonth() + 1 !== month ||
                    selectedDate.getDate() !== day
                ) {
                    alert("Invalid date! Please select a valid date.");
                    this.value = "";
                    return;
                }

                // Check if selected date < today
                const now = new Date();
                now.setHours(0, 0, 0, 0);
                if (selectedDate < now) {
                    alert("Date cannot be earlier than today!");
                    this.value = "";
                    return;
                }
            });
        });
    </script>
    <style>
        /* make sure it wins over other styles */
        #myTable tbody tr.selected-row {
            background-color: #d4edda !important;
            /* light green */
        }
    </style>

    <script>
        $(document).ready(function() {
            // find first VISIBLE row
            var $first = $('#myTable tbody tr:visible').first();
            if ($first.length) {
                // add CSS class
                $first.addClass('selected-row');

                // trigger native click so inline onclick="showmaterial(this.id)" runs
                // use DOM click to ensure inline onclick is invoked
                $first.get(0).click();
            }
        });
    </script>
    <script>
        function isNumberKey(evt) {
            const charCode = evt.which ? evt.which : evt.keyCode;
            const input = evt.target.value;

            // Allow: backspace, tab, delete, enter, escape
            if ([8, 9, 13, 27, 46].includes(charCode)) {
                // Block '.' as first character
                if (charCode === 46 && input.length === 0) return false;
                // Allow only one '.'
                if (charCode === 46 && input.includes('.')) return false;
                return true;
            }

            // Allow digits (0–9)
            if (charCode >= 48 && charCode <= 57) {
                // Block '0' as first character
                if (input.length === 0 && charCode === 48) return false;
                // Block if number starts with '.' and first digit is 0 (like .0 or .00)
                if (input.startsWith('.') && input === '.0') return false;
                return true;
            }

            // Block everything else
            return false;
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
        function showupldbtn() {
            document.getElementById('two').style.display = 'none';
            document.getElementById('one').style.display = 'block';
            document.getElementById('three').style.display = 'block';
        }
    </script>
    <script>
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth' // optional for smooth animation
            });
        }

        function pobuyershowhistorybyid(val) {
            $.ajax({
                type: 'post',
                url: '{{ url('buyer/pobuyershowhistorybyid') }}',
                data: {
                    val: val,
                    poversion: document.getElementById("poversion").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;");
                }
            });
        }

        function pobuyershowhistory() {
            var itemids = document.getElementById("itemids").value; //alert(itemids);
            var schdid = document.getElementById('pageid').value;

            if (document.getElementById("itemids").value == "") {
                alert("Please select Line Item");
                document.getElementById("itemids").focus();
                document.getElementById("itemids").style.border = "2px solid red";
                return false;
            }
            $.ajax({
                type: 'post',
                url: '{{ url('buyer/pobuyershowhistory') }}',
                data: {

                    val: itemids,
                    po: document.getElementById("pono").value,
                    schdid: schdid,
                    poversion: document.getElementById("poversion").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;");

                }
            });
        }

        function closeeditdiv() {
            document.getElementById("editdiv").style.display = "none";

        }

        function buyerupdate(val) {
            document.getElementById("recid").value = val;
            document.getElementById("editdiv").style.display = "block";


            var val = document.getElementById("recid").value;
            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/getdata') }}",
                data: {
                    po_itemid: val,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    res = data.split('/');
                    document.getElementById("vendordate").value = res[0];
                    document.getElementById("vendorqty").value = res[1];
                    document.getElementById("vendorcomments").value = res[2];
                    document.getElementById("buyerdate").value = res[3];
                    if (res[4] == 0.00) {
                        document.getElementById("buyerqty").value = "";
                    } else {
                        document.getElementById("buyerqty").value = res[4];
                    }

                    document.getElementById("buyercomments").value = res[5];
                }
            });
        }

        function showdata() {
            $("#showdataModal").modal('show');
            $("#recordModal").modal('hide');
            var buyerdate = document.getElementById("buyerdate").value;
            if (buyerdate === "") {
                alert("Please select a valid date.");
                return;
            } else {
                // 1️⃣ Check format (YYYY-MM-DD)
                var formatCheck = /^\d{4}-\d{2}-\d{2}$/.test(buyerdate);
                if (!formatCheck) {
                    alert("Invalid date format! Please use YYYY-MM-DD.");
                } else {
                    // 2️⃣ Parse safely
                    var parts = buyerdate.split("-");
                    var year = parseInt(parts[0], 10);
                    var month = parseInt(parts[1], 10);
                    var day = parseInt(parts[2], 10);
                    var selectedDate = new Date(year, month - 1, day);

                    // Validate actual date (e.g. not 2025-13-45)
                    if (
                        selectedDate.getFullYear() !== year ||
                        selectedDate.getMonth() + 1 !== month ||
                        selectedDate.getDate() !== day
                    ) {
                        alert("Invalid date! Please enter a real date.");
                    } else {
                        // 3️⃣ Check not before today
                        var today = new Date();
                        today.setHours(0, 0, 0, 0);

                        if (selectedDate < today) {
                            alert("Date cannot be earlier than today!");
                        } else {
                            // alert("Valid date: " + buyerdate);
                        }
                    }
                }
            }
            var buyerqty = document.getElementById("buyerqty").value;
            var buyercomments = document.getElementById("buyercomments").value;
            var val = document.getElementById("recid").value;
            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/postupddata') }}",
                data: {
                    po_itemid: val,
                    buyerdate: buyerdate,
                    buyerqty: buyerqty,
                    buyercomments: buyercomments,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {

                    getpoupdatedata(data.pid);
                    closeeditdiv();
                    alert('Successfully Saved');
                },
                error: function(xhr) {
                    // This runs for HTTP 400, 500 etc.
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        alert(xhr.responseJSON.message);
                    } else {
                        alert('Item Qty Must Be Lessthan or Equal Schd Qty!');
                    }
                }

            });
        }

        function openconfirm() {
            $("#confirmModal").modal('show');
        }

        function closek() {

            $("#confirmModal").modal('hide');
            $("#showdataModal").modal('hide');
        }

        function closekk() {

            $("#confirmModal").modal('hide');
            $("#showdataModal").modal('hide');
        }

        function opendata(val) {
            document.getElementById('pageid').value = val;
            $("#showdataModal").modal('show');
            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/showmaterialdetailsupdate') }}",
                data: {
                    po_itemid: val,
                    pono: document.getElementById("pono").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);
                    var aa = data.split('xx');
                    $("#showresult").html(aa[0]);
                    $("#showpagedata").html(aa[1]);
                    $("#showotheritemdata").html(aa[2]);
                    document.getElementById("porecordsid").value = val;
                }
            });

        }

        function getpoupdatedata(val) {


            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/getpoupdatedata') }}",
                data: {
                    po_itemid: val,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);
                    res = data.split('aaa');
                    $("#showresultdata").html(res[0]);
                    if (res[1] == '1') {
                        $('#wholeconfirm').hide();
                    }
                }
            });

        }

        function opendata1(val) {
            // Reset modal content right away
            $("#showresult").empty().append('<div class="text-center">Loading...</div>');
            $("#showpagedata").empty();
            $("#showotheritemdata").empty();
            document.getElementById("porecordsid").value = '';
            document.getElementById('pageid').value = val;

            // Make sure modal is visible
            if (!$("#showdataModal").hasClass('show')) {
                $("#showdataModal").modal('show');
            }

            // Fetch fresh data
            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/showmaterialdetailsupdate') }}",
                data: {
                    po_itemid: val,
                    pono: document.getElementById("pono").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    // Keep loader visible at least 1s
                    setTimeout(function() {
                        var aa = data.split('xx');
                        $("#showresult").html(aa[0]);
                        $("#showpagedata").html(aa[1]);
                        $("#showotheritemdata").html(aa[2]);
                        document.getElementById("porecordsid").value = val;
                    }, 10);
                }
            });
        }

        function getpoupdatedata1(val) {


            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/getpoupdatedata1') }}",
                data: {
                    po_itemid: val,
                    pono: document.getElementById("pono").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);
                    res = data.split('aaa');
                    $("#showresultdata").html(res[0]);
                    if (res[1] == '1') {
                        $('#wholeconfirm').hide();
                    }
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
        function confirmitsss(val) {

            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/updatepo') }}",
                data: {
                    pono: val,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    window.location.href = "viewpo?pono=" + val;
                }
            });
        }

        function allhistoryclose() {
            $("#historydiv").fadeOut();
        }

        function showmaterial(val) {
            // set hidden input
            $("#itemids").val(val);

            const $tbody = $("#myTable tbody");


            $tbody.find("tr").removeClass("highlight-row");


            const $row = $tbody.find("tr[id='" + val + "']");
            $row.addClass("highlight-row");


            document.getElementById('itemx1').innerHTML = $row.find("td:eq(0)").text().trim();
            document.getElementById('itemx2').innerHTML = $row.find("td:eq(3)").text().trim();
            document.getElementById('itemx3').innerHTML = $row.find("td:eq(4)").text().trim();

            // ajax
            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/showmaterialdetails') }}",
                data: {
                    po_item: val,
                    pono: $("#pono").val(),
                    poversion: $("#poversion").val(),
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    var aa = String(data).split('xx');
                    $("#result").html(aa[0] || '');
                    $("#subcondata").html(aa[1] || '');
                    $("#matrecstatus").html(aa[2] || '');

                    var val = $.trim(aa[3]); // remove extra spaces
                    $('#poitem option').prop('selected', false)
                        .filter(function() {
                            var optText = $.trim($(this).text()); // remove spaces in option text
                            console.log('Comparing:', optText, '===', val);
                            return optText === val; // safe comparison
                        })
                        .prop('selected', true);

                    $('#poitem1 option').prop('selected', false)
                        .filter(function() {
                            var optText = $.trim($(this).text());
                            console.log('#poitem1 compare:', JSON.stringify(optText), JSON.stringify(val));
                            return optText === val;
                        })
                        .prop('selected', true);
                }
            });
        }
    </script>
    <script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
    <script>
        $(document).ready(function() {
            var poitemno = document.getElementById('poitemno').value; //alert(poitemno);
            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/showmaterialdetails') }}",
                data: {
                    po_item: poitemno,
                    pono: document.getElementById("pono").value,
                    poversion: document.getElementById("poversion").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    var aa = data.split('xx');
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
        });

        function pobuyerconfirmbyid(val) {


            if (confirm("Are you sure  confirm?")) {
                $.ajax({
                    type: 'post',
                    url: '{{ url('buyer/pobuyerconfirmbyid') }}',
                    data: {

                        val: val,
                        '_token': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        alert('Successfully Confirmed!');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    },
                    error: function(xhr) {
                        if (xhr.status === 400) {
                            alert('Qty and Date Mismatched!');
                        } else if (xhr.status === 401) {
                            alert('Go to Edit option where as enter your confirm qty and date!');
                        } else {
                            alert('An unexpected error occurred.');
                            console.error(xhr.responseText);
                        }
                    }
                });
            } else {}
        }

        function pobuyerconfirm() {
            var val = document.getElementById('pageid').value; //alert(val);

            if (confirm("Are you sure  confirm?")) {
                $.ajax({
                    type: 'post',
                    url: '{{ url('buyer/pobuyerconfirm') }}',
                    data: {

                        val: val,
                        '_token': '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        if (data === 'ok') {
                            alert('Successfully Confirmed!');
                            setTimeout(function() {
                                window.location.reload();
                            }, 2000);
                        } else if (data === 'fail') {
                            alert('Qty, Date are Missing, Please Fill !');
                            setTimeout(function() {
                                window.location.reload();
                            }, 2000);
                        }
                    }
                });
            } else {}
        }

        function notifytovendor(val) {
            $("#notifyModal").modal('show');
            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/getnotifydata') }}",
                data: {
                    pono: {{ $pono }},
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);


                    $("#notifyid").html(data);


                }
            });

        }

        function confirmnotify(val) {
            $("#loader").show();
            $.ajax({
                type: 'POST',
                url: "{{ url('/buyer/notifytovendor') }}",
                data: {
                    pono: val,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    $("#loader").hide();
                    $("#loaderclose").show();
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                },
                error: function(xhr, status, error) {
                    alert('Error: ' + error);
                }
            });

        }

        function closekk() {
            $("#notifyModal").modal('hide');
        }

        function notifyconfirmtovendor(val) {
            $("#notifyconfirmModal").modal('show');

        }

        function confirmnotifytovendor(val) {
            $("#loader1").show();
            $.ajax({
                type: 'POST',
                url: "{{ url('/buyer/confirmnotifytovendor') }}",
                data: {
                    pono: val,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    $("#loader1").hide();
                    $("#loaderclose1").show();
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
            document.getElementById("itemids").value = val;
            $.ajax({
                type: 'post',
                url: "{{ url('/buyer/getpolineitem') }}",
                data: {
                    po_itemid: val,
                    pono: document.getElementById("pono").value,
                    poversion: document.getElementById("poversion").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);


                    $("#showpagedata").html(data);


                }
            });

        }

        function closekkk() {
            $("#notifyconfirmModal").modal('hide');
        }

        function closek() {
            $("#notifyModal").modal('hide');
        }
    </script>
@stop
