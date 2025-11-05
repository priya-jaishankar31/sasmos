@extends('buyer.template')
@section('main')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        $(function() {
            $('#daterange').daterangepicker({
                opens: 'right',
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                }
            });

            $('#daterange').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format('YYYY-MM-DD'));
                document.getElementById('output').textContent =
                    `Selected date range: From ${picker.startDate.format('YYYY-MM-DD')} to ${picker.endDate.format('YYYY-MM-DD')}`;
            });

            $('#daterange').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
                document.getElementById('output').textContent = '';
            });
        });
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

        .custom-tab-menu > li.active {
            border: 0 !important;
        }
        .custom-tab-menu > li.active .tab-arrow {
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
        .custom-tab-menu > li.active > a {
            background: #186ab3 !important;
            border: 0;
            color: #fff !important;
        }
        .custom-tab-menu > li.active > a:hover {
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
        <script>
            function showupldbtn(){
                document.getElementById('two').style.display='none';
                document.getElementById('one').style.display='block';
                document.getElementById('three').style.display='block';
            }
        </script>
        <style>
            .button-row-container {
                display: flex;
                flex-wrap: wrap; /* use nowrap if you don't want it to wrap at all */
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
                border: 2px solid gray;       /* Blue border */
                border-radius: 8px;          /* Rounded corners */
                overflow: hidden;             /* Ensures border radius applies to inner elements */
                width: 100%;
                border-collapse: separate;    /* Needed for rounded corners */
                border-spacing: 0;            /* Remove default spacing */
            }

            .custom-table th,
            .custom-table td {
                border: 1px solid #add8e6;    /* Light blue inner borders */
                padding: 8px 12px;
            }

            .custom-table th {
                background: #f0f8ff;          /* Very light blue header background */
                text-align: left;
            }




            .expand-table{
                max-height: 300px;
                width: 1075px ;
                overflow-y: auto;

                box-sizing: border-box;
            }



            @media (min-width: 1228px) and (max-width: 1300px) {
                .expand-table{
                    width: 910px;                        /* screen - 125% */
                }
            }


            @media (min-width: 1396px) and (max-width: 1450px) {
                .expand-table{
                    width: 1075px !important;                           /* screen - 110% */
                }
            }


            @media (min-width: 1396px) and (max-width: 1560px) {
                .expand-table{
                    width: 1220px;                           /* screen - 100% */
                }
            }

            @media (min-width: 1560px) and (max-width: 1710px) {
                .expand-table{
                    width: 1385px;                            /* screen - 90% */
                }
            }

            @media (min-width: 1710px) and (max-width: 1930px) {
                .expand-table{
                    width: 1595px;                            /* screen - 80% */
                }
            }

            @media (min-width: 1930px) and (max-width: 2050px) {
                .expand-table{
                    width: 1720px;                            /* screen - 75% */
                }
            }



            /* Small screens (phones < 768px) */
            @media (max-width: 767px) {
                .expand-table{
                    width: 100%;   /* full width on mobiles */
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
                            @if(session('success'))
                                <script>
                                    alert(@json(session('success')));
                                </script>
                            @endif
                            @if(session('error'))
                                <script>
                                    alert(@json(session('error')));
                                </script>
                            @endif
                            <div class="purchase-view">

                                <div class="container-fluid">
                                    <div class="container">
                                        <div class="col-sm-12 col-md-2">  <button  class="btn btn-info" style="width: 180px;" onclick="openpopup();"  ><i class="fa fa-globe"></i> Other RFQ</button></div>

                                        <div class="col-sm-12 col-md-2">
                                            <h4 class="text-primary mb-0">
                                                <strong>RFQ NO :</strong> <span style="color: #000;">{{$rfqNo}}</span>
                                            </h4>
                                        </div>
                                        <div class="col-sm-12 col-md-3"><h4 class="text-primary mb-0"><strong>Buyer Code / Name / Email ID:</strong> <span style="color: #000;">{{$buyercode}}&nbsp;/&nbsp;{{$buyername}} / {{$buyeremail}}</span></h4></div>
                                        <div class="col-sm-12 col-md-3"><h4 class="text-primary mb-0"><strong>Quick Sourcing Date :</strong><span class="dt" style="color: #000;">{{$today}}</span></h4></div>
                                        <div class="col-sm-12 col-md-2">  <button  class="btn btn-success" style="width: 180px;"  ><i class="fa fa-download"></i> QS Api Count :  {{$cnt}}</button></div>
                                    </div>
                                </div>
                                <div class="purchase-view-header">


{{--                                    <div class="container-fluid">--}}

{{--                                        <div class="container">--}}
{{--                                            <div >--}}
{{--                                                <div class="col-md-2">--}}
{{--                                                    <h4 class="text-primary mb-0">--}}
{{--                                                        <strong>RFQ NO :</strong> <span style="color: #000;">{{$rfqNo}}</span>--}}
{{--                                                    </h4>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-md-6">--}}
{{--                                                    <h4 class="text-primary mb-0">--}}
{{--                                                        <strong>Buyer Code / Name / Email ID:</strong> <span style="color: #000;">{{$buyercode}}&nbsp;/&nbsp;{{$buyername}} / {{$buyeremail}}</span>--}}
{{--                                                    </h4>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-md-4">--}}
{{--                                                    <h4 class="text-primary mb-0">--}}
{{--                                                        <strong>Quick Sourcing Date :</strong> <span style="color: #000;">{{$today}}</span>--}}
{{--                                                    </h4>--}}
{{--                                                </div>--}}

{{--                                                --}}
{{--                                            </div>--}}
{{--                                        </div>--}}

{{--                                    </div>--}}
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
                                        <button class="btn btn-secondary" style="background-color: #ffffffff;border: 1px solid #186ab3 !important;color: #186ab3;" onclick="history.back()"><i class="fa fa-arrow-left"></i> </button>
                                    </div>
                                    <form onsubmit="return showRfqError();" style="display: flex; align-items: center;">
                                        <button type="submit" class="btn btn-warning" 
                                            style="width: 210px; height:35px; background-color:#186ab3 !important;">
                                            <i class="fa fa-cloud"></i> New RFQ
                                        </button>
                                        </form>

                                        <script>
                                        function showRfqError() {
                                            alert("Error in API call.");
                                            return false; // prevent form from submitting
                                        }
                                        </script>
                                    
                                    <form method="GET" action="{{ route('buyer_download_quick_resource') }}">

                                        <button id="downloadExcel" style="width: 210px;" class="btn btn-info"><i class="fa fa-download"></i> Download Template</button>
                                    </form>

                                    <form method="POST" action="{{ route('buyer_upload_quick_resource') }}" enctype="multipart/form-data" style="display: flex; align-items: center;">

                                        <input type="file" id="one" class="btn btn-info" style="height: 35px; display: none;" name="excel_file" required>&nbsp;
                                        <button type="button" id="two" onclick="showupldbtn();" class="btn btn-info"><i class="fa fa-download"></i> Upload Template</button>
                                        <button type="submit" id="three" style="display: none;" class="btn btn-info"><i class="fa fa-download"></i> Upload Template</button>
                                    </form>

    {{--                            <button class="btn btn-warning" onclick="collectBuyerData()" style="width: 210px;background-color:#186ab3 !important;"> <i class="fa fa-floppy-o"></i> Save</button>--}}
                                    @if($check>0)
                                    <form method="POST" action="{{ route('buyer_remove_qs') }}" enctype="multipart/form-data" style="display: flex; align-items: center;">

                                    <button  type="submit" class="btn btn-warning" style="width: 210px;height:35px;background-color:#186ab3 !important;" value="" ><i class="fa fa-history"></i> Refresh</button>
                                    </form>
                                    @else <button  type="button" class="btn btn-warning" style="width: 210px;height:35px;background-color:#186ab3 !important;" value="" ><i class="fa fa-history"></i> Refresh</button> @endif
                                    @if($check>0)
                                    <button onclick="insertParts()" class="btn btn-warning" style="width: 210px;height:35px;"  ><i class="fa fa-globe"></i> Quick Source</button>
                                    @else
                                        <button  class="btn btn-warning" style="width: 210px;height:35px;"  ><i class="fa fa-globe"></i> Quick Source</button>

                                    @endif



                                </div>

                            </div>





                <div style="height: 10px;"></div>
                <div class="box-body">

                    <div style="overflow-x: auto;">
                        {{--              <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">--}}
                        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
                        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

                        <script>
                            $(document).ready(function () {
                                // Clone thead row to use for filters
                                $('#dtBasicExample').DataTable({
                                    responsive: false,       // turn OFF responsive (it hides/breaks cols)
                                    scrollX: true,           // enable horizontal scroll
                                    scrollY: "300px",        // (optional) vertical scroll
                                    scrollCollapse: true,
                                    autoWidth: false,
                                    fixedHeader: true,
                                    orderCellsTop: true,
                                    columnDefs: [{
                                        targets: "_all",
                                        className: "text-center align-middle"
                                    }],
                                    initComplete: function () {
                                        var api = this.api();

                                        // Add filter inputs in cloned header
                                        api.columns().eq(0).each(function (colIdx) {
                                            var cell = $('.filters th').eq(
                                                $(api.column(colIdx).header()).index()
                                            );
                                            var title = $(cell).text();
                                            $(cell).html('<input type="text" placeholder="Search ' + title + '" style="width:100%;"/>');

                                            $('input', cell).on('keyup change', function () {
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
                                min-width: 1200px;   /* prevent columns from squishing */
                                white-space: nowrap; /* keep long text in one line */
                            }

                            .dataTables_wrapper {
                                width: 100%;
                                overflow-x: auto;    /* add horizontal scroll if needed */
                            }

                            /* Sticky filter header background */
                            #dtBasicExample thead tr.filters th {
                                background: #f1f8ff;
                                position: sticky;
                                top: 40px; /* sits under first header */
                                z-index: 9;
                            }
                        </style>



                        <div class="table-responsive">
                            <table id="dtBasicExample" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                <thead >
                                <tr >
                                    <th style="background-color: #dff1ff;width: 2%;">Slno</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Customer&nbsp;Part&nbsp;NO</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Country&nbsp;Code</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Currency</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >SMHET&nbsp;Part</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Mfgr&nbsp;Part&nbsp;No</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Description</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Manufacturer</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Commodity</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >UOM</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Qty&nbsp;/&nbsp;Set</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Project&nbsp;Qty</th>
                                    <th style="background-color: #dff1ff;width: 10%;" >Project&nbsp;Code</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($recordlist as $list)
                                <tr>
                                    <td > <a href="showmaterials?id={{$list->id}}" >
                                            <button class="btn btn-secondary" style="background-color: #ffffffff;border: 1px solid #186ab3 !important;color: #186ab3;" ><i class="fa fa-arrow-right"></i> </button>
                                        </a>{{$i++}}</td>
                                    <td >{{$list->customer_partno}}</td>
                                    <td >{{$list->countrycode }}</td>
                                    <td >{{$list->currency }}</td>
                                    <td >{{$list->smhet_part }}</td>
                                    <td >{{$list->mfg_partno }}</td>
                                    <td >{{$list->descrp}}</td>
                                    <td >{{$list->manufacturer}}</td>
                                    <td >{{$list->commodity}}</td>
                                    <td >{{$list->uom}}</td>
                                    <td >{{$list->qty}}</td>
                                    <td >{{$list->project_qty }}</td>
                                    <td >{{$list->project_code }}</td>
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

    <div class="modal fade" tabindex="-1" id="rfqModal"
         data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="width:550px;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                            <h4 class="modal-title">Other RFQ</h4>

                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <input type="button" value="Close" style="background-color:blue;" onclick="closek();" class="btn btn-sm btn-primary login-submit-cs"  />
                        </div>
                    </div>
                <div class="modal-body">
                    <form id="selectdate" name="selectdate" action="rfqsearch" method="post" enctype="multipart/form-data"  >
                        {{ csrf_field() }}
                    <div class="form-group-inner input-with-success">

                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">RFQ Date </label>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">:</label>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <input type="text" name="podate" id="daterange" style="width: 250px; padding: 5px;"/>
                            </div>
                        </div>
                        <div style="height: 10px;"></div>
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">Part No       </label>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">:</label>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <select style="width: 250px;"  multiple="multiple" style="width: 250px;" id="partno" name="partno[]"  class="form-control" >
                                    <option data-icon-class="icon-star-alt" value="">--Select--</option>
                                    @foreach ($partnolist as $list)
                                        <option data-icon-class="icon-star-alt" value="{{$list->customer_partno}}">{{$list->customer_partno}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div style="height: 10px;"></div>
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">RFQ No </label>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                <label class="login2 pull-left pull-left-pro">:</label>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <select style="width: 250px;" required  style="width: 250px;"  id="rfqno" name="rfqno"  class="form-control" >
                                    <option data-icon-class="icon-star-alt" value="">--Select--</option>
                                    @foreach ($rfqlist as $list)
                                        <option data-icon-class="icon-star-alt" value="{{$list->rfqNo}}">{{$list->rfqNo}} </option>
                                    @endforeach
                                </select>
                                <span ><font color="red">{{ $errors->first('rfqno') }}</font></span>
                            </div>
                        </div>
                        <div style="height: 5px;"></div>




                    <div class="form-group-inner input-with-success">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label class="login2 pull-left pull-left-pro"></label>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-select-list">
                                    <button type="submit" class="btn btn-sm btn-warning login-submit-cs"  >Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>
                <div class="modal fade" tabindex="-1" id="qaModal"
                     data-keyboard="false" data-backdrop="static">
                    <div class="modal-dialog modal-lg" style="width:550px;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="row">
                                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                        <h4 class="modal-title">Receiving Data</h4>

                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                        <input type="button" value="Close" style="background-color:blue;" onclick="closek();" class="btn btn-sm btn-primary login-submit-cs"  />
                                    </div>
                                </div>
                                <div class="modal-body">
                                    <div class="modal-body text-center">
                                        <!-- Loader GIF -->
                                        <div id="modalLoader">
                                            <img src="../assets/loader.gif" alt="Loading..." style="width:50px; height:50px;">
                                            <p>Receiving Data, please wait...</p>
                                        </div>

                                        <!-- Actual content goes here (hidden initially) -->
                                        <div id="modalContent" style="display: none;">
                                            <!-- Your dynamic data/content will appear here -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


    <!-- /.content -->
    </div>
    <script src="https://code.jquery.com/jquery-1.9.1.min.js"></script>
    <script>
        function openpopup()
        {
            $("#rfqModal").modal('show');
        }
        function closek()
        {
            $("#rfqModal").modal('hide');
        }
        function insertParts() {
            // Show modal with loader
            $("#qaModal").modal('show');
            showLoader();

            fetch('../buyer/insert-parts')
                .then(response => response.json())
                .then(data => {
                    alert(data.message || 'Something went wrong');
                    console.log(data);

                    // Hide loader (optional if you want to show success first)
                    hideLoader();

                    // Auto-close modal once data received
                    $("#qaModal").modal('hide');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading data!');
                    $("#qaModal").modal('hide'); // also close on error
                });
        }
        function showLoader() {
            document.getElementById("modalLoader").style.display = "block";
            document.getElementById("modalContent").style.display = "none";
        }
        function hideLoader() {
            document.getElementById("modalLoader").style.display = "none";
            document.getElementById("modalContent").style.display = "block";
        }
    </script>
    @if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
    @endif

    @if(session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
    @endif

@stop




