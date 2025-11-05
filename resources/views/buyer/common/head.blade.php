<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>: Sasmos - Buyer Portal:</title>
    <link rel="icon" type="image/png" href="../images/mini-logo.png">
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/bootstrap/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/dist/css/AdminLTE.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/dist/css/skins/_all-skins.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/plugins/iCheck/flat/blue.css">
  <!-- Morris chart -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/plugins/morris/morris.css">
  <!-- jvectormap -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/plugins/jvectormap/jquery-jvectormap-1.2.2.css">
  <!-- Date Picker -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/plugins/datepicker/datepicker3.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/plugins/daterangepicker/daterangepicker.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <!--datatable style-->
  <link rel="stylesheet" href="{{URL::to('/')}}/backend/dist/css/jquery.dataTables.min.css">
  <!--  <link rel="stylesheet" href="{{URL::to('/')}}/backend/dist/css/dataTables.bootstrap.css">-->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/r/dt/jq-2.1.4,jszip-2.5.0,pdfmake-0.1.18,dt-1.10.9,af-2.0.0,b-1.0.3,b-colvis-1.0.3,b-html5-1.0.3,b-print-1.0.3,se-1.0.1/datatables.min.css">
  <link href="{{ url('public/backend/plugins/select2/select2.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ url('public/backend/css/style.css') }}" rel="stylesheet" type="text/css" />

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  <style type="text/css">
    .select2Custom{
      color: #000 !important;
    }

    .btndisable
    {
      pointer-events: none;
      cursor: default;
      text-decoration: none;
    }
    .disabletxt
    {
      color:red;
    }

  </style>
</head>
<body class="hold-transition skin-blue sidebar-mini sidebar-collapse">
<div class="wrapper">
