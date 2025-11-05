@extends('admin.template')
@section('main')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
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
            max-height: 500px;
            overflow-y: auto;
        }

        .table-container thead {
            position: sticky;
            top: 0;
            background-color: darkgray;
            z-index: 1;
        }

        .table-container1 {
            max-height: 300px;
            overflow-y: auto;
        }

        .table-container1 thead {
            position: sticky;
            top: 0;
            background-color: darkgray;
            z-index: 1;
        }

        #myTable thead th {
            position: sticky;
            top: 0;
            background: #f8f9fa;
            /* same as Bootstrap table header bg */
            z-index: 2;
        }

        .modal-table-container {
            max-height: 300px !important;
            max-width: 1800px;
            overflow-y: auto;
        }

        .modal-table-container thead {
            position: sticky;
            top: 0;
            background-color: #eef4ff !important;
            z-index: 1;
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
            padding: 6px 7px !important;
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
            width: 300px;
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

                        {{--          <h5>/ Buying Plant : <span>{{$plant}} - </span> Plant Name :<span>{{$plant}} - </span> </h5> --}}
                        {{--          <h5>/ Vendor : <span>{{$vendor_code}} - {{$vendor_name}}</span></h5> --}}
                        {{--          <div class=" "> --}}
                        {{--            <button class="btn btn-success" style="background-color: #ffffffff;border: 1px solid #186ab3 !important;color: #186ab3;" onclick="history.back()"><i class="fa fa-arrow-left"></i> </button> --}}
                        {{--          </div> --}}
                    </div>

                </div>
                <div class="purchase-view-top-box purchase-btns-group-top">
                    <div class="btn-top-items" style="max-width: fit-content;">
                        <a href="purchase_orders"> <button class="btn btn-secondary"
                                style="background-color: #ffffffff;border: 1px solid #186ab3 !important;color: #186ab3;"><i
                                    class="fa fa-arrow-left"></i> </button></a>
                    </div>
                    <div class="Back-btn">

                        @if ($po_acknowledge_date == 'NULL' || $po_acknowledge_date == '')
                            <button class="btn btn-danger w-50 h-10" onclick="openconfirm();"><i
                                    class="fa fa-calendar-o"></i> &nbsp; Acknowledge</button>
                        @else
                            <button class="btn btn-success w-50 h-10"><i class="fa fa-check-circle"></i> &nbsp;Acknowledged
                                Date:{{ \Carbon\Carbon::parse($po_acknowledge_date)->format('d-M-Y') }}</button>
                        @endif

                    </div>

                    <div class="Notified-btn">
                        @if ($po_notifytobuyer == '2')
                        @endif
                        @if ($po_notifytobuyer == '0')
                            <button class="btn btn-danger w-50 h-10" value="{{ $pono }}"
                                onclick="notifytobuyer(this.value);"><i class="fa fa-bell"></i> &nbsp;Notify To
                                Buyer</button>
                        @endif
                        @if ($po_notifytobuyer == '1')
                            <button class="btn btn-success w-50 h-10" onclick="notifysent();"><i class="fa fa-bell"></i>
                                &nbsp;Notified To Buyer</button>
                        @endif
                    </div>



                    <div class="btn-top-items">

                        <form method="POST" action="{{ route('upload-po-data') }}" enctype="multipart/form-data"
                            style="display: flex; align-items: center;">
                            <input type="file" id="one" class="btn btn-warning"
                                style="height: 35px; display: none;" name="excel_file" required>&nbsp;
                            <button type="button" id="two" onclick="showupldbtn();" class="btn btn-warning"><i
                                    class="fa fa-upload"></i> Upload Excel</button>
                            <button type="submit" id="three" style="display: none;" class="btn btn-warning"><i
                                    class="fa fa-upload"></i> Upload Excel</button>
                        </form>
                    </div>
                    <div class="btn-top-items">
                        <form method="GET" action="{{ route('download-po-data') }}">
                            <input type="hidden" name="pono" value="{{ $pono }}"><input type="hidden"
                                name="poversion" value="{{ $poversion }}">
                            <button id="downloadExcel" class="btn btn-info"><i class="fa fa-download"></i> &nbsp;Download
                                Excel</button>
                        </form>
                    </div>
                    @if ($popdfdoc == '1')
                        <div class="Notified-btn">

                            <a href="{{ url('vendor/download-po-doc/' . $pono) }}" target="_blank"> <button
                                    class="btn btn-warning w-50 h-10"><i class="fa fa-download"></i> &nbsp;Download Po
                                    Doc</button> </a>

                        </div>
                    @endif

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
                                    <span>{{ $incoTerm }}</span>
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
                                <div class="purchase-tab-box-items" style="width: 1500px; overflow: auto;height: 100px;">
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
                                    <label class="login2 pull-left pull-left-pro">Buyer Code / Name : </label>
                                    <span>{{ $buyer_code }} / {{ $buyername }}</span>
                                    <label class="login2 pull-left pull-left-pro">Buyer Email ID : </label>
                                    <span>{{ $buyeremail }}</span>
                                </div>




                            </div>

                        </div>
                        {{-- 4th Tab       --}}
                        <div id="menu3" class="tab-pane fade">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="tab-table">
                                        <div class="purchase-tab-box-items">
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
                    .viewpo-first-table-sticky-responsive {
                        max-height: 400px !important;
                        position: relative !important;
                        overflow: hidden !important;
                    }

                    /* .viewpo-first-table-sticky thead{
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          background-color: #eef4ff !important;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          */

                    .viewpo-first-table-sticky td {
                        background: #fff !important;
                        white-space: nowrap !important;
                    }


                    .viewpo-first-table-sticky tr:nth-child(odd) td {
                        background: #f9f9f9 !important;
                        /* light gray */
                    }


                    /* Freeze only first 4 HEADER columns */
                    .viewpo-first-table-sticky th:nth-child(1) {
                        position: sticky !important;
                        left: 1px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky th:nth-child(2) {
                        position: sticky !important;
                        left: 75px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky th:nth-child(3) {
                        position: sticky !important;
                        left: 206px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky th:nth-child(4) {
                        position: sticky !important;
                        left: 357px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky th:nth-child(5) {
                        position: sticky !important;
                        left: 528px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky td:nth-child(1) {
                        position: sticky !important;
                        left: 1px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky td:nth-child(2) {
                        position: sticky !important;
                        left: 75px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky td:nth-child(3) {
                        position: sticky !important;
                        left: 206px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky td:nth-child(4) {
                        position: sticky !important;
                        left: 357px !important;
                        z-index: 3 !important;
                    }

                    .viewpo-first-table-sticky td:nth-child(5) {
                        position: sticky !important;
                        left: 528px !important;
                        z-index: 3 !important;
                    }

                    /* keep header row on top */
                    .viewpo-first-table-sticky th {
                        top: 0 !important;
                    }
                </style>

                <style>
                    #myTable tbody tr.highlight-row,
                    #myTable tbody tr.highlight-row td {
                        background-color: #d1ecf1 !important;
                        /* light blue */
                    }
                </style>


                <div class="tab-content purchase-view-tab">
                    <div class="">

                        <ul class="nav nav-tabs income-table">
                            <li class="active"><a href="#home1" class="table-tab-income">Item Details</a>
                            </li>
                        </ul>


                        <div class="tab-content">
                            <div id="home1" class="tab-pane fade in active">

                                <div class="table-container1">
                                    <table id="myTable"
                                        class="table table-striped table-bordered viewpo-first-table-sticky">
                                        <thead class="purchase-tabel-header">
                                            <tr>
                                                <th style="background-color:#E6F7FF;">Item&nbsp;No</th>
                                                <th style="background-color:#E6F7FF;">Delivery&nbsp;Status</th>
                                                <th style="background-color:#E6F7FF;width:200px;">Material</th>
                                                <th style="background-color:#E6F7FF;">Material&nbsp;Description</th>
                                                <th style="background-color:#E6F7FF;">PO&nbsp;Qty</th>
                                                <th style="background-color:#E6F7FF;">Open&nbsp;Qty</th>
                                                <th style="background-color:#E6F7FF;">Delivered&nbsp;Qty</th>
                                                <th style="background-color:#E6F7FF;">Bun</th>
                                                <th style="background-color:#E6F7FF;">Net&nbsp;Price</th>
                                                <th style="background-color:#E6F7FF;">PER</th>
                                                <th style="background-color:#E6F7FF;">Cur</th>
                                                <th style="background-color:#E6F7FF;">Item&nbsp;Value</th>
                                                <th style="background-color:#E6F7FF;">FOC</th>
                                                <th style="background-color:#E6F7FF;">Return</th>
                                                <th style="background-color:#E6F7FF;">Tax(%)</th>
                                                <th style="background-color:#E6F7FF;">Duty(%)</th>
                                                <th style="background-color:#E6F7FF;">Open&nbsp;Item&nbsp;Value</th>
                                                <th style="background-color:#E6F7FF;">ASN&nbsp;Qty</th>
                                                <th style="background-color:#E6F7FF;">Category</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($itemlist as $list)
                                                @php
                                                    $totalPendingValuex = 0;
                                                    $totalValuex = 0;
                                                    $po_item = $list->po_item;
                                                    $pono = $list->purchase_order_number;

                                                    $item = DB::table('purchase_order_items')
                                                        ->where('po_item', $po_item)
                                                        ->where('purchase_order_number', $pono)
                                                        ->select('openQty', 'net_price', 'rate_per_unit', 'quantity')
                                                        ->first();

                                                    $balance = 0;
                                                    if ($item) {
                                                        $balance = $item->quantity - $item->openQty;
                                                        $totalPendingValuex =
                                                            ($item->net_price / $item->rate_per_unit) * $balance;
                                                        $totalValuex =
                                                            ($item->net_price / $item->rate_per_unit) * $item->quantity;
                                                    }
                                                @endphp

                                                <tr id="{{ $list->po_item }}" onclick="showmaterial(this.id);">
                                                    <td>
                                                        <font color="blue">{{ $list->po_item }}</font>
                                                    </td>

                                                    <td>
                                                        @if ($list->poItemStatus == 'O')
                                                            <button style="background-color:orange;width: 80px;"
                                                                class="badge bg-warning text-dark w-100 h-100">Open</button>
                                                        @elseif($list->poItemStatus == 'C')
                                                            <button style="background-color:green;width: 80px;"
                                                                class="badge bg-warning text-dark w-100 h-100">Completed</button>
                                                        @elseif($list->poItemStatus == 'D')
                                                            <button style="background-color:red;width: 80px;"
                                                                class="badge bg-warning text-dark w-100 h-100">Deleted</button>
                                                        @endif
                                                    </td>

                                                    <td>{{ $list->material_code }}</td>
                                                    <td>{{ $list->shor_text }}</td>

                                                    <td>
                                                        @php
                                                            $po_quantity = DB::table('purchase_order_items')
                                                                ->where('purchase_order_number', $pono)
                                                                ->where('po_item', $list->po_item)
                                                                ->where('openQty', '!=', '0.000')
                                                                ->sum('po_quantity');
                                                        @endphp
                                                        {{ $po_quantity }}
                                                    </td>

                                                    <td>
                                                        @php
                                                            $openqty = DB::table('purchase_order_items')
                                                                ->where('purchase_order_number', $pono)
                                                                ->where('po_item', $list->po_item)
                                                                ->where('openQty', '!=', '0.000')
                                                                ->sum('openQty');
                                                        @endphp
                                                        {{ number_format($openqty, 2) }}
                                                    </td>

                                                    <td>{{ $po_quantity - $openqty }}</td>

                                                    <td>{{ $list->uom }}</td>
                                                    <td>{{ number_format($list->net_price, 3) }}</td>
                                                    <td>{{ number_format($list->net_price, 3) }}</td>

                                                    <td>
                                                        @php
                                                            $currency = DB::table('purchase_orders')
                                                                ->where('number', $pono)
                                                                ->value('currency_code');
                                                        @endphp
                                                        {{ $currency }}
                                                    </td>

                                                    <td>
                                                        @if ($item)
                                                            {{ number_format($totalValuex, 2) }}
                                                        @else
                                                            0
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @php
                                                            $foc = DB::table('purchase_orders')
                                                                ->where('number', $pono)
                                                                ->value('po_class');
                                                        @endphp
                                                        {{ $foc != 0 ? $foc : '' }}
                                                    </td>

                                                    <td></td>

                                                    <td>{{ $list->taxper }}</td>
                                                    <td>{{ $list->dutyPer }}</td>

                                                    <td>
                                                        @if ($item)
                                                            {{ number_format($totalPendingValuex, 2) }}
                                                        @else
                                                            0
                                                        @endif
                                                    </td>

                                                    <td>{{ $po_quantity - $openqty }}</td>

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
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>


                <div class="row purchase-tabel-choose-drobdown" style="margin-top: 10px;">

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


                <div class="purchase-view-tab" style="margin-bottom: 0;">


                    <ul class="nav nav-tabs custom-tab-menu">
                        <li class="active"><a href="#home2">Delivery Dates </a>
                            <div class="tab-arrow"></div>
                        </li>
                        <li><a href="#home3">Material Receipt Status</a>
                            <div class="tab-arrow"></div>
                        </li>
                        <li><a href="#home4">SUBCON / RMA Issued Parts</a>
                            <div class="tab-arrow"></div>
                        </li>
                    </ul>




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
                            left: 126px !important;
                            /* z-index: 6 !important; */
                            min-width: 120px;
                        }

                        /* Column 3 */
                        .viewpo-second-table-sticky th:nth-child(3) {
                            background: #eef4ff !important;
                        }

                        .viewpo-second-table-sticky th:nth-child(3),
                        .viewpo-second-table-sticky td:nth-child(3) {
                            position: sticky !important;
                            left: 246px !important;
                            /* z-index: 6 !important; */
                            min-width: 130px;
                        }

                        /* Column 4 */
                        .viewpo-second-table-sticky th:nth-child(4) {
                            background: #eef4ff !important;
                        }

                        .viewpo-second-table-sticky th:nth-child(4),
                        .viewpo-second-table-sticky td:nth-child(4) {
                            position: sticky !important;
                            left: 550px !important;
                            /* z-index: 6 !important; */
                            min-width: 150px;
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


                    <div class="tab-content">
                        <div id="home2" class="tab-pane fade in active">


                            <div class="table-container1">
                                <table class="table table-striped table-bordered viewpo-second-table-sticky">
                                    <thead class="purchase-tabel-header">
                                        <tr>
                                            <th>Action</th>
                                            <th>ItemNo</th>
                                            <th width="250px;">Status</th>
                                            <th scope="col">Material</th>
                                            <th scope="col">Description</th>

                                            <th scope="col">SchLine&nbsp;No</th>
                                            <th scope="col">Delivery&nbsp;Date</th>
                                            <th scope="col">Delivery&nbsp;Date&nbsp;at&nbsp;Plant&nbsp;(weekly)</th>
                                            <th scope="col">Confirmation&nbsp;Date</th>
                                            <th width="15%">Shedule&nbsp;Line&nbsp;Qty</th>
                                            <th width="30%">Open&nbsp;Qty</th>
                                            <th width="30%">Delivered&nbsp;Qty</th>
                                            <th width="30%">ASN&nbsp;Qty</th>
                                            <!-- <th width="30%">GR&nbsp;Qty</th> -->
                                            <th width="30%">Supplier&nbsp;Confirmation&nbsp;Qty(Latest)</th>
                                            <th width="30%">Supplier&nbsp;ProposedDate(latest)</th>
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

                            <div class="table-container1">
                                <table class="table table-striped table-bordered viewpo-third-table-sticky">
                                    <thead class="purchase-tabel-header">
                                        {{--                  <tr> --}}
                                        {{--                    <th>Invoice&nbsp;Reference</th> --}}
                                        {{--                    <th scope="col">GRN&nbsp;Number</th> --}}
                                        {{--                    <th scope="col">GRN&nbsp;Date</th> --}}
                                        {{--                    <th scope="col">GRN&nbsp;Qty</th> --}}
                                        {{--                    <th scope="col">IR&nbsp;Date</th> --}}
                                        {{--                    <th scope="col">Payment&nbsp;Date</th> --}}
                                        {{--                    <th scope="col">Payment&nbsp;Value</th> --}}
                                        {{--                    <th width="15%">Payment&nbsp;Reference</th> --}}
                                        {{--                  </tr> --}}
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
                                    <thead class="purchase-tabel-header">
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



    <div style="height: 100px;"></div>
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
                                        value="{{ $pono }}" onclick="confirm(this.value);">Yes</button>
                                    <input type="button" value="No" style="background-color:blue;"
                                        onclick="closek1();" class="btn btn-sm btn-primary login-submit-cs" />
                                </div>
                            </div>
                            <div style="height:15px; "></div>
                            <div class="modal-footer text-center">
                                <div id="loader" style="display:none;">
                                    <img src="{{ asset('images/loader.gif') }}" width="60" height="60"
                                        alt="Loading...">
                                    <span>
                                        <font color="red"> Mail sending, Please Wait...</font>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="confirmdeleteModal" data-keyboard="false" data-backdrop="static">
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
                                        onclick="confirmdelete();">Yes</button>
                                    <input type="button" value="No" style="background-color:blue;"
                                        onclick="opendatamodal();" class="btn btn-sm btn-primary login-submit-cs" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" tabindex="-1" id="notifysentModal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:300px;">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title">Notification Sent</h4>

                </div>
                <div class="modal-body">
                    <div class="form-group-inner input-with-success">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm12 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">Notification sent to Buyer</label>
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
                                    <input type="button" value="Close" style="background-color:blue;"
                                        onclick="clsoesentnotify();" class="btn btn-sm btn-primary login-submit-cs" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    </div>

    <style>
        .notifi-modal-header {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 20px;
            position: relative;

            .close-btn-notification {
                position: absolute;
                top: 15px;
                right: 15px;
            }
        }
    </style>

    <div class="modal fade" tabindex="-1" id="notifyModal" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-xl" style="width:80%;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="notifi-modal-header">
                        <div class="close-btn-notification">
                            <img src="../images/close.png" onclick="closek();" width="30" height="30" />
                        </div>
                        <label class="login2 pull-left pull-left-pro">
                            <font color="blue">PO NO : {{ $pono }}</font>&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; Are
                            you sure to send Notification?&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; <button type="button"
                                class="btn btn-sm btn-primary login-submit-cs" value="{{ $pono }}"
                                onclick="confirmnotify(this.value);">Yes</button>
                            <button type="button" value="No" onclick="closek();"
                                class="btn btn-sm  btn-warning login-submit-cs" />No</button>
                        </label>

                    </div>
                </div>
                <div class="modal-body">


                    <div id="loaderx" style="display:none; text-align:center; width:100%;">
                        <img src="{{ asset('images/loader.gif') }}" width="60" height="60" alt="Loading...">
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

                    <div class="form-group-inner input-with-success">
                        <div class="row" id="notifyid">

                        </div>
                    </div>

                </div>

                <div class="modal-body">
                    <div class="form-group-inner input-with-success">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="showdataModal" data-keyboard="false" data-backdrop="static"
        aria-hidden="true">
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
                            <h4 class="modal-title">Supplier - Update Delivery Dates & Qty</h4>
                        </div>
                        <div class="vendor-delivery-modal-items">
                            <select name="poitem1" id="poitem1" value="poitem1" class="form-control"
                                onchange="getpolineitem(this.value); opendata1(this.value); getpoupdatedata1(this.value);">
                                <option data-icon-class="icon-star-alt" value="">--Select Line Item--</option>
                                @foreach ($itemxlist as $list)
                                    <option data-icon-class="icon-star-alt" value="{{ $list->po_item }}">
                                        {{ $list->po_item }} {{ $list->material_code }},{{ $list->shor_text }}</option>
                                @endforeach
                            </select>
                            {{-- <div id="pagination-links"> {{ $pagelist2->links() }}
          </div> --}}
                            <div class="show-history-btn">
                                <input type="hidden" id="itemids" />
                                <button type="button" class="btn btn-success btn-sm" onclick="poshowhistory();">Show
                                    History</button>
                            </div>
                        </div>

                        <div class="vendor-delivery-modal-items">
                            <a href="viewpo?pono={{ $pono }}&page=0&version={{ $poversion }}"><button
                                    type="button" class="btn btn-info"
                                    style="height: 33px; padding: 0 10px;">Close</button></a>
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
                                            <th scope="col">Sch&nbsp;Line&nbsp;No</th>
                                            <th scope="col">Delivery&nbsp;Date</th>
                                            <th width="15%">Sch&nbsp;Line&nbsp;Qty</th>
                                            <th width="30%">Open&nbsp;Qty</th>
                                            <th scope="col">Delivery&nbsp;Date&nbsp;at&nbsp;Plant&nbsp;(weekly)</th>
                                            <th scope="col">Confirmation&nbsp;Date</th>


                                            <th width="30%">Delivered&nbsp;Qty</th>
                                            <th width="30%">ASN&nbsp;Qty</th>
                                            <!-- <th width="30%">GR&nbsp;Qty</th> -->
                                            <th width="30%">Supplier&nbsp;Confirmation&nbsp;Qty(Latest)</th>
                                            <th width="30%">Supplier&nbsp;ProposedDate(latest)</th>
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
                        <div class="purchase-view-tab">
                            <div class="table-container">

                                <table class="table table-striped table-bordered">
                                    <thead class="purchase-tabel-header">
                                        <tr>

                                            <th>Slno</th>
                                            <th scope="col">Action</th>
                                            <th scope="col">Supplier&nbsp;Proposed&nbsp;Date</th>
                                            <th scope="col">Supplier&nbsp;Proposed&nbsp;Qty</th>
                                            <th scope="col">Supplier&nbsp;Comments</th>

                                            <th scope="col">Buyer&nbsp;Proposed&nbsp;Date</th>
                                            <th scope="col">Buyer&nbsp;Proposed&nbsp;Qty</th>
                                            <th scope="col">Buyer&nbsp;Comments</th>


                                        </tr>
                                    </thead>
                                    <tbody id="showresultdata">
                                    </tbody>

                                </table>
                            </div>

                        </div>
                    </div>


                    <div class="form-group-inner input-with-success">

                        <div class="row" id="editdiv" style="display: none;">

                            <div class="row">
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">

                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <button type="button" id="closediv" class="btn btn-success"
                                        onclick="closedivd();">Close</button>
                                </div>
                            </div>
                            <div class="row" style="height:10px;"></div>
                            <div class="row">
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <input type="hidden" id="editid" name="editid" />
                                    <h5 class="modal-title">Supplier Confirmed Date :</h5>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <input type="date" required name="vconfirmdt" id="vconfirmdt"
                                        class="form-control" />
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                </div>
                            </div>
                            <div class="row" style="height:10px;"></div>
                            <div class="row">
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <h5 class="modal-title">Supplier Proposal Qty :</h5>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <input type="text" required name="vqty" id="vqty" placeholder="Enter Qty"
                                        class="form-control" onkeypress="return isNumberKey(event)" oncopy="return false"
                                        onpaste="return false" oncut="return false" ondrag="return false"
                                        ondrop="return false" autocomplete="off" />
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
                                    <textarea rows="2" class="form-control" required name="vcomments" id="vcomments"></textarea>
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
                                    <button type="button" onclick="updatepoitem();" class="btn btn-info">Update</button>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                </div>
                            </div>


                        </div>

                        <div class="row">

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form id="contactForm" style="    padding: 20px;">
                                    <div class="row" id="recorddiv">

                                        <table class="table table-bordered" id="dynamicTable" style="margin: 0;">

                                            <tr>

                                                <th>Delivery Date</th>

                                                <th>Delivery Qty</th>

                                                <th>Description</th>

                                                <th>Action</th>

                                            </tr>

                                            <tr>

                                                <td><input type="hidden" name="porecid" id="porecordsid" />
                                                    <input type="date" required name="addmore[0][dates]"
                                                        class="form-control" max="2035-12-31" />
                                                </td>

                                                <td><input type="text" required name="addmore[0][qty]"
                                                        placeholder="Enter Qty" class="form-control"
                                                        onkeypress="return isNumberKey(event)" oncopy="return false"
                                                        onpaste="return false" oncut="return false" ondrag="return false"
                                                        ondrop="return false" autocomplete="off" /></td>

                                                <td>
                                                    <textarea rows="6" cols="120" class="form-control" required name="addmore[0][comments]"></textarea>
                                                </td>

                                                <td><button type="submit" id="savebtn"
                                                        class="btn btn-sm btn-info login-submit-cs">Save</button><button
                                                        type="button" name="add" id="add"
                                                        class="btn btn-sm btn-success login-submit-cs">Add
                                                        More</button>
                                                </td>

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

                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" id="deleteid" /><input type="hidden" id="porec" /><input type="hidden" id="poversion"
        value="{{ $poversion }}" />
    {{-- <input type="hidden" id="pageshowid" value="{{$page}}"/> --}}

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


        function showupldbtn() {
            document.getElementById('two').style.display = 'none';
            document.getElementById('one').style.display = 'block';
            document.getElementById('three').style.display = 'block';
        }
    </script>

    <script>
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
        var i = 0;

        $("#add").click(function() {
            ++i;
            var newRow = $(
                '<tr>' +
                '<td><input type="date" required name="addmore[' + i +
                '][dates]" class="form-control" max="2035-12-31" /></td>' +
                '<td><input type="text" required onkeypress="return isNumberKey(event)" name="addmore[' + i +
                '][qty]" class="form-control qty-input" autocomplete="off" Placeholder="Enter Qty"/></td>' +
                '<td><textarea rows="6" cols="120" class="form-control" required name="addmore[' + i +
                '][comments]"></textarea></td>' +
                '<td><button type="button" class="btn btn-sm btn-danger login-submit-cs remove-tr">Remove</button></td>' +
                '</tr>'
            );

            $("#dynamicTable").append(newRow);

            // Disable copy, paste, cut, drag and drop for qty inputs
            newRow.find('.qty-input').on('copy paste cut drag drop contextmenu', function(e) {
                e.preventDefault();
            });
        });

        // Remove row
        $(document).on('click', '.remove-tr', function() {
            $(this).closest('tr').remove();
        });
    </script>


    <script>
        function notifysent() {
            $("#notifysentModal").modal('show');
        }

        function clsoesentnotify() {
            $("#notifysentModal").modal('hide');
        }

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth' // optional for smooth animation
            });
        }

        function poshowhistorybyid(val) {
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/poshowhistorybyid') }}",
                data: {
                    val: val,
                    poversion: document.getElementById("poversion").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;overflow-x: auto;");
                    document.getElementById("recorddiv").style.display = "none";
                }
            });
        }

        function poshowhistory() {
            if (document.getElementById("poitem1").value == "") {
                alert("Please select Line Item");
                document.getElementById("poitem1").focus();
                document.getElementById("poitem1").style.border = "2px solid red";
                return false;
            }
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/poshowhistory') }}",
                data: {
                    poitem: document.getElementById("poitem1").value,
                    po: document.getElementById("pono").value,
                    poversion: document.getElementById("poversion").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    scrollToTop();
                    $("#historydiv").html(data).attr("style",
                        "border: 2px solid #5d59a6; border-radius: 10px; padding: 20px;overflow-x: auto;");
                }
            });
        }

        function allhistoryclose() {
            $("#historydiv").fadeOut();
        }


        function updatepoitem() {
            var editid = document.getElementById("editid").value;
            var vconfirmdt = document.getElementById("vconfirmdt").value;
            var vqty = document.getElementById("vqty").value;
            var vcomments = document.getElementById("vcomments").value;

            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/updatevpo') }}",
                data: {
                    editid: editid,
                    vconfirmdt: vconfirmdt,
                    vqty: vqty,
                    vcomments: vcomments,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    if (data.message === 'ok') {
                        alert('Update successful!');
                        window.location.reload();
                    } else {
                        alert(data.message);
                    }
                },
                error: function(xhr) {
                    // Laravel sends your JSON here
                    let res = xhr.responseJSON;
                    if (res && res.message) {
                        alert(res.message);
                    } else {
                        alert('Item Qty Must Be Lessthan or Equal Schd Qty');
                    }
                }

            });
        }

        function editthis(val) {
            $('#savebtn').hide();
            document.getElementById("editid").value = val;
            document.getElementById("recorddiv").style.display = "none";
            document.getElementById("editdiv").style.display = "block";
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/getitemdetails') }}",
                data: {
                    po_itemid: val,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    var aa = data.split('/');
                    document.getElementById("vconfirmdt").value = aa[0];
                    document.getElementById("vqty").value = aa[1];
                    document.getElementById("vcomments").value = aa[2];
                }
            });
        }

        function closedivd() {
            $('#savebtn').show();
            document.getElementById("editdiv").style.display = "none";
            document.getElementById("recorddiv").style.display = "block";
        }

        function delthis1(val) {
            document.getElementById("deleteid").value = val;
            $("#showdataModal").modal('hide');
            $("#confirmdeleteModal").modal('show');
        }

        function opendatamodal() {
            $("#showdataModal").modal('show');
        }

        function openconfirm() {
            $("#confirmModal").modal('show');
        }

        function closek1() {
            $("#confirmModal").modal('hide');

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
                url: "{{ url('/vendor/showmaterialdetailsupdate') }}",
                data: {
                    chk: 0,
                    po_itemid: val,
                    pono: document.getElementById("pono").value,
                    poversion: document.getElementById("poversion").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    var aa = data.split('kk');
                    $("#showresult").html(aa[0]);
                    $("#showpagedata").html(aa[1]);
                    $("#showotheritemdata").html(aa[2]);
                    document.getElementById("porecordsid").value = val;

                    // if (aa[3] == '1') {
                    //     document.getElementById("dynamicTable").style.display = "none";
                    // } else {
                    //     document.getElementById("dynamicTable").style.display = "block";
                    // }
                }
            });
        }

        function getpoupdatedata(val) {
            document.getElementById("porec").value = val;
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/getpoupdatedata') }}",
                data: {
                    po_itemid: val,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);
                    $("#showresultdata").html(data);
                }
            });
        }

        function opendata1(val) {


            // Show loading placeholders
            $("#showresult").empty().append('<div class="text-center">Loading...</div>');
            $("#showpagedata").empty();
            $("#showotheritemdata").empty();
            $("#dynamicTable").hide();
            document.getElementById("porecordsid").value = '';
            document.getElementById('pageid').value = val;

            // Keep modal open (don’t hide/show again)
            if (!$("#showdataModal").hasClass('show')) {
                $("#showdataModal").modal('show');
            }

            // Fetch fresh data
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/showmaterialdetailsupdate') }}",
                data: {
                    chk: 1,
                    po_itemid: val,
                    pono: document.getElementById("pono").value,
                    poversion: document.getElementById("poversion").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {

                    // Wait 1 second before replacing content
                    setTimeout(function() {
                        var aa = data.split('kk');
                        $("#showresult").html(aa[0]);
                        $("#showpagedata").html(aa[1]);
                        $("#showotheritemdata").html(aa[2]);
                        document.getElementById("porecordsid").value = val;

                        if (aa[3] == '1') {
                            $("#dynamicTable").hide();
                        } else {
                            $("#dynamicTable").show();
                        }
                    }, 2); // 1000 ms = 1 second
                }
            });
        }


        function getpoupdatedata1(val) {
            document.getElementById("porec").value = val;
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/getpoupdatedata1') }}",
                data: {
                    po_itemid: val,
                    pono: document.getElementById("pono").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);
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
        // function confirm(val) {
        //     var poversion = document.getElementById("poversion").value;
        //     $.ajax({
        //         type: 'post',
        //         url: "{{ url('/vendor/updatepok') }}",
        //         data: {
        //             pono: val,
        //             '_token': '{{ csrf_token() }}'
        //         },
        //         success: function(data) {
        //             window.location.href = "viewpo?pono=" + val + "&page=0&version=" + poversion;
        //         }
        //     });
        // }

        function confirm(val) {
            var poversion = document.getElementById("poversion").value;

            // Show loader
            document.getElementById("loader").style.display = "block";

            // Disable buttons to prevent multiple clicks
            $('.btn').attr('disabled', true);

            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/updatepo') }}",
                data: {
                    pono: val,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {
                    // Redirect after success
                    window.location.href = "viewpo?pono=" + val + "&page=0&version=" + poversion;
                },
                error: function() {
                    alert("Something went wrong!");
                },
                complete: function() {
                    // Hide loader and re-enable buttons (if not redirected)
                    document.getElementById("loader").style.display = "none";
                    $('.btn').attr('disabled', false);
                }
            });
        }

        function confirmdelete() {
            var val = document.getElementById("pono").value;
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/deletelineitem') }}",
                data: {
                    pono: document.getElementById("deleteid").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) {

                    window.location.reload();
                    // $("#row-9").fadeOut(500, function() {
                    //     $(this).remove();
                    // });
                    // $("#showdataModal").modal('hide');
                    // getpoupdatedata(document.getElementById("porec").value);
                    //window.location.href="viewpo?pono="+val;
                }
            });
        }

        function showmaterialnew(val) {
            alert(val);
        }

        function showmaterial(val) {
            // alert(val);
            $("#itemids").val(val);


            const $tbody = $("#myTable tbody");


            $tbody.find("tr").removeClass("highlight-row");


            const $row = $tbody.find("tr[id='" + val + "']");
            $row.addClass("highlight-row");


            document.getElementById('itemx1').innerHTML = $row.find("td:eq(0)").text().trim();
            document.getElementById('itemx2').innerHTML = $row.find("td:eq(2)").text().trim();
            document.getElementById('itemx3').innerHTML = $row.find("td:eq(3)").text().trim();


            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/showmaterialdetails') }}",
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
                url: "{{ url('/vendor/showmaterialdetails') }}",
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

        $('#contactForm').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ url('/vendor/postupdate') }}",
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

        function notifyclose() {
            window.location.reload();
        }

        function notifytobuyer(val) {
            $("#notifyModal").modal('show');
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/getnotifydata') }}",
                data: {
                    pono: document.getElementById("pono").value,
                    '_token': '{{ csrf_token() }}'
                },
                success: function(data) { //alert(data);


                    $("#notifyid").html(data);


                }
            });
        }

        function confirmnotify(val) {
            $("#loaderx").show();
            $.ajax({
                type: 'POST',
                url: "{{ url('/vendor/notifytobuyer') }}",
                data: {
                    pono: val,
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    $("#loaderx").hide();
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

        function getpolineitem(val) {
            document.getElementById("itemids").value = val;
            $.ajax({
                type: 'post',
                url: "{{ url('/vendor/getpolineitem') }}",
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

        function closek() {
            $("#notifyModal").modal('hide');
        }
    </script>

@stop
