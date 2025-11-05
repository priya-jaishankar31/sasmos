@extends('admin.template')
@section('main')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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
      padding: 20px;
      width: 100%;
      position: relative;
      overflow: hidden;
      border-left: 5px solid transparent; /* default */
    }
    .vencard .icon {
      position: absolute;
      top: 20px;
      right: 20px;
      background: #eef6ff;
      padding: 10px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .vencard .title {
      font-size: 16px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #333;
    }
    .vencard .count {
      font-size: 17px;
      font-weight: 500;
      color: #000;
      margin-bottom: 10px;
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
    .vengreen {
      background: #E9FFF2;
      border-left-color: #7ed321;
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
  </style>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">


      <div class="row">

        <div class="col-lg-4 col-xs-6">
          <div class="vendashboard">
            <div class="vencard venblue">
              <div class="icon">
                <i class="fa fa-line-chart" style="font-size: 28px;"></i>
              </div>
              <div class="title">Total Purchase Orders</div>
              <div class="count">Number of Pos: <b>8</b></div>
              <div class="count">PO Value: <b>12000</b></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-xs-6">
          <div class="vendashboard">
            <div class="vencard venyellow">
              <div class="icon">
                <i class="fa fa-file" style="font-size: 28px;"></i>
              </div>
              <div class="title">Pending for Acknowledgement</div>
              <div class="count">Number of Pos: <b>8</b></div>
              <div class="count">PO Value: <b>12000</b></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-xs-6">
          <div class="vendashboard">
            <div class="vencard vengreen">
              <div class="icon">
                <i class="fa fa-list" style="font-size: 28px;"></i>
              </div>
              <div class="title">Pending for Delivery Confirmation</div>
              <div class="count">Number of Pos: <b>8</b></div>
              <div class="count">PO Value: <b>12000</b></div>
            </div>
          </div>
        </div>

      </div>

      <div class="row">

        <div class="col-lg-4 col-xs-6">
          <div class="vendashboard">
            <div class="vencard venpink">
              <div class="icon">
                <i class="fa fa-indent" style="font-size: 28px;"></i>
              </div>
              <div class="title">Pending With Buyer for Decision</div>
              <div class="count">Number of Pos: <b>8</b></div>
              <div class="count">PO Value: <b>12000</b></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-xs-6">
          <div class="vendashboard">
            <div class="vencard venlavender">
              <div class="icon">
                <i class="fa fa-building" style="font-size: 28px;"></i>
              </div>
              <div class="title">Pending ASN Requests from Buyer</div>
              <div class="count">Number of Pos: <b>8</b></div>
              <div class="count">PO Value: <b>12000</b></div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-xs-6">
          <div class="vendashboard">
            <div class="vencard venred">
              <div class="icon">
                <i class="fa fa-floppy-o" style="font-size: 28px;"></i>
              </div>
              <div class="title">Completed Purchase Orders</div>
              <div class="count">Number of Pos: <b>8</b></div>
              <div class="count">PO Value: <b>12000</b></div>
            </div>
          </div>
        </div>

      </div>

      <div class="row">

        <div class="col-lg-4 col-xs-6">
          <div class="vendashboard">
            <div class="vencard venmint">
              <div class="icon">
                <i class="fa fa-check" style="font-size: 28px;"></i>
              </div>
              <div class="title">Completed ASNs</div>
              <div class="count">Number of Pos: <b>8</b></div>
              <div class="count">PO Value: <b>12000</b></div>
            </div>
          </div>
        </div>

      </div>

      <div class="container text-center my-4 mt-5">
        <div class="row g-4 justify-content-center">
          <div class="col-md-3 col-sm-6">
            <a href="https://sasmos.com/supplier/" target="_blank" class="btn text-white" style="background-color: #e5f2ff; border-radius: 10px; padding: 10px 20px; color: #000; font-weight: 800;">
              Sasmos Supplier
            </a>
          </div>
          <div class="col-md-3 col-sm-6">
            <a href="https://youtu.be/Lg_-7optMWg" target="_blank" class="btn text-white" style="background-color: #faecff; border-radius: 10px; padding: 10px 20px; color: #000;font-weight: 800;">
              About Sasmos
            </a>
          </div>
          <div class="col-md-3 col-sm-6">
            <a href="https://sasmos.com/wp-content/uploads/2024/12/005-005-FM-Rev.W-Purchase-Order-POTerms-and-Conditions-.pdf"
               target="_blank" class="btn text-white" style="background-color: #e5fff6; border-radius: 10px; padding: 10px 20px; color: #000;font-weight: 800;">
              Supplier Terms & Conditions
            </a>
          </div>
          <div class="col-md-3 col-sm-6">
            <a href="https://sasmos.com/wp-content/uploads/2022/08/006-002-Rev.-E-Quality-System-Suppliers.pdf" target="_blank" class="btn text-white" style="background-color: #ffe8e8; border-radius: 10px; padding: 10px 20px; color: #000;font-weight: 800;">
              Supplier QMS Document
            </a>

          </div>
        </div>
      </div>


    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
@stop