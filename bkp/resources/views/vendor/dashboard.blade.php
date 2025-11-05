@extends('admin.template')
@section('main')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
<style>
    .vendashboard {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: flex-start;
        margin-bottom: 20px;
    }

    .vencard {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgb(0 0 0 / 33%);
        padding: 12px;
        width: 100%;
        position: relative;
        overflow: hidden;
        border-left: 5px solid transparent;
        /* default */
    }

    .vencard .icon {
        position: absolute;
        top: 8px;
        right: 10px;
        background: #ffffff;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;

        i {
            font-size: 20px !important;
        }
    }

    .vencard .title {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #333;
    }

    .vencard .count,
    .vencard .count1 {
        font-size: 17px;
        font-weight: 500;
        color: #000;
        margin-bottom: 10px;
    }

    .count1 {
        margin: 0 !important;
    }

    .vencard .value {
        font-size: 14px;
        color: #777;
    }

    .venblue {
        background: #E5F2FF;
        border-left-color: #4a90e2;
    }

    .venyellow {
        background: #FFF7D9;
        border-left-color: #f5a623;
    }
    
    .vengreen2{
           background: rgb(255 255 255 / 15%);
    border-left-color: #663ce7;
    }

    .vengreen {
        background: #E9FFF2;
        border-left-color: #7ed321;
    }
    
    .vengreen1{
           background: #e8ebff;
    border-left-color: #3ca8e7;
    }

    .venpink {
        background: #FAECFF;
        border-left-color: #bd10e0;
    }

    .venlavender {
        background: #F2F8FF;
        border-left-color: #50e3c2;
    }

    .venteal {
        background: #E5FFF9;
        border-left-color: #2ecc71;
    }

    .venmint {
        background: #E5FFF6;
        border-left-color: #27ae60;
    }

    .venred {
        background: #FFE8E8;
        border-left-color: #e74c3c;
    }

    .bottom-menu-list {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .bottom-menu-list .list {
        width: 100%;
        border-bottom: 2px solid #186ab3;
        text-align: center;
    }
</style>
<style>
    .announcement-container {
        width: 100%;
        height: 335px;
        border: 1px solid #ccc;
        border-radius: 6px;
        overflow: hidden;
        position: relative;
        background: #fff;
        font-family: Arial, sans-serif;
    }

    .announcement-header {
        padding: 16px;
        font-weight: bold;
        font-size: 18px;
        color: #2c3e50;
        background-color: #f0f0f0;
        border-bottom: 1px solid #ddd;
    }

    .announcement-wrapper {
        height: calc(100% - 100px);
        /* Adjust for header height */
        overflow: hidden;
        position: relative;
        border: 1px solid;
        margin: 20px;
        margin-bottom: 17px;
        border-radius: 8px;
        border-color: #dadada;
        /* overflow: auto; */
        overflow: auto;
    }

    .announcement-content {
        display: flex;
        flex-direction: column;
        animation: scrollUp 20s linear infinite !important;
    }

    .announcement-wrapper:hover .announcement-content {
        animation-play-state: paused !important;
        /* 👈 Pauses on hover/touch */
    }

    @keyframes scrollUp {
        0% {
            transform: translateY(0%);
        }

        100% {
            transform: translateY(-100%);
        }
    }

    .announcement-item {
        padding: 12px 16px;
        margin: 10px;
        background: #f2f8ffa3;
        border-radius: 6px;
        /* box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); */
        border: 1px solid #e0e0e0;
    }

    .announcement-title {
        font-weight: bold;
        color: #333;
    }

    .announcement-text {
        font-size: 14px;
        color: #666;
    }
</style>

<style>
    .vendro-dash-bottom-menu {
        padding: 15px;
    }

    .vendro-dash-bottom-menu .bottom-menu-list {
        display: flex;
        justify-content: space-between;
        gap: 30px;
    }

    .vendro-dash-bottom-menu .bottom-menu-list .list {
        width: 100%;
    }

    .vendro-dash-bottom-menu .bottom-menu-list .list a {
        /* background-color: #e5f2ff;
    border-radius: 10px; */
        padding: 10px 20px;
        color: #3e3e3e;
        font-weight: 800;
        width: 100%;
        font-size: 16px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border-bottom: 2px solid #376cae75 !important;
        border-radius: 0 !important;
        transition: all 0.3s ease;
    }

    .vendro-dash-bottom-menu .bottom-menu-list .list a:hover {
        background-color: #e1ebf7dd;
        /* color: #fff; */
        border-radius: 10px 10px 0px 0px !important;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">


        <div class="row">

            <div class="col-lg-3 col-xs-6">
                <a href="postatus?type=totalpo">
                    <div class="vendashboard">
                        <div class="vencard venblue">
                            <div class="icon">
                                <i class="fa fa-line-chart"></i>
                            </div>
                            <div class="title">Total Purchase Orders</div>
                            <div class="count">Number of Pos: <b>{{$totpo}}</b></div>
                            <div class="count1">PO Value: <b>{{$totpovalue}}</b></div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-xs-6">
                <a href="postatus?type=pendingpoack">
                    <div class="vendashboard">
                        <div class="vencard venyellow">
                            <div class="icon">
                                <i class="fa fa-file"></i>
                            </div>
                            <div class="title">Pending to Acknowledge</div>
                            <div class="count">Number of Pos: <b>{{$poackpending}}</b></div>
                            <div class="count1">PO Value: <b>{{$poackpendingvalue}}</b></div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-xs-6">
                <a href="postatus?type=pendingpodel">
                    <div class="vendashboard">
                        <div class="vencard vengreen">
                            <div class="icon">
                                <i class="fa fa-list"></i>
                            </div>
                            <div class="title">Pending Confirmation Dt.</div>
                            <div class="count">Number of Pos: <b>{{$podeliverypendingCount}}</b></div>
                            <div class="count1">PO Value: <b>{{$podeliverypendingvalue}}</b></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-xs-6">
                <a href="postatus?type=pendingwithbuyer">
                    <div class="vendashboard">
                        <div class="vencard venpink">
                            <div class="icon">
                                <i class="fa fa-indent"></i>
                            </div>
                            <div class="title">PO Pending With Buyer</div>
                            <div class="count">Number of Pos: <b>{{$pendingwithbuyer}}</b></div>
                            <div class="count1">PO Value: <b>{{$pendingwithbuyervalue}}</b></div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row">



            <div class="col-lg-3 col-xs-6">
                <a href="asnstatus?type=pendingasnrequest">
                    <div class="vendashboard">
                        <div class="vencard venlavender">
                            <div class="icon">
                                <i class="fa fa-building"></i>
                            </div>
                            <div class="title">Pending Despatch Request</div>
                            <div class="count">Number of Pos: <b>{{$pendingasnrequest}}</b></div>
                            <div class="count1">PO Value: <b>{{$pendingasnrequestvalue}}</b></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-xs-6">
                <a href="asnstatus?type=pendingasnwithvendor">
                    <div class="vendashboard">
                        <div class="vencard venred">
                            <div class="icon">
                                <i class="fa fa-compass"></i>
                            </div>
                            <div class="title">Pending ASN With Vendor</div>
                            <div class="count">Number of Pos: <b>{{$pendingasnwithvendor}}</b></div>
                            <div class="count1">PO Value: <b>{{$pendingasnwithvendorvalue}}</b></div>
                        </div>
                    </div>
                </a>
            </div>

            
            <div class="col-lg-3 col-xs-6">
                <a href="asnstatus?type=completedasn">
                    <div class="vendashboard">
                        <div class="vencard vengreen1">
                            <div class="icon">
                                <i class="fa fa-folder"></i>
                            </div>
                            <div class="title">Completed ASNs</div>
                            <div class="count">Number of Pos: <b>{{$completedasn}}</b></div>
                            <div class="count1">PO Value: <b>{{$completedasnvalue}}</b></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-xs-6">
                <a href="postatus?type=completedpo">
                    <div class="vendashboard">
                        <div class="vencard vengreen2">
                            <div class="icon">
                                <i class="fa fa-clipboard"></i>
                            </div>
                            <div class="title">Completed POs</div>
                            <div class="count">Number of Pos: <b>{{$pocompleted}}</b></div>
                            <div class="count1">PO Value: <b>{{$pocompletedvalue}}</b></div>
                        </div>
                    </div>
                </a>
            </div>

        </div>

        <div class="announcement-container">
            <div class="announcement-header">
                <i class="fa fa-info-circle" style="color: #3c8dbc;"></i> Announcements
            </div>

            <div class="announcement-wrapper">
                <div class="announcement-content">
                    @foreach ($announcelist as $list)
                    <div class="announcement-item">
                        <div class="announcement-title">{{$list->title}} - {{$list->view_date}}</div>
                        <div class="announcement-text">{{$list->descrp}}</div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>


    </section>
    <!-- /.content -->

    <div class="vendro-dash-bottom-menu">
        <div class="bottom-menu-list">
            <div class="list">
                <a href="https://youtu.be/Lg_-7optMWg" target="_blank" class="btn text-white">
                    <i class="fa fa-info-circle"></i> <span>About Sasmos</span>
                </a>
            </div>
            <div class="list">
                <a href="https://sasmos.com/wp-content/uploads/2025/04/005-008-Rev.A-Supplier-Code-of-Conduct.pdf" target="_blank" class="btn text-white">
                    <i class="fa fa-industry"></i> <span>Supplier Code of Conduct</span>
                </a>
            </div>

            <div class="list">
                <a href="https://sasmos.com/wp-content/uploads/2024/12/005-005-FM-Rev.W-Purchase-Order-POTerms-and-Conditions-.pdf"
                    target="_blank" class="btn text-white">
                    <i class="fa fa-file-text"></i> <span> Supplier Terms & Conditions</span>
                </a>
            </div>
            <div class="list">
                <a href="https://sasmos.com/wp-content/uploads/2022/08/006-002-Rev.-E-Quality-System-Suppliers.pdf" target="_blank" class="btn text-white">
                    <i class="fa fa-file-text"></i> <span> Supplier QMS Document</span>
                </a>

            </div>
        </div>
    </div>
</div>

<!-- /.content-wrapper -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
    window.addEventListener('load', function() {
        const box = document.getElementById('announcementBox');
        box.scrollTop = box.scrollHeight;
    });
</script>
@stop
