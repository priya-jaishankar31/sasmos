<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Sasmos | Buyer Login</title>
    <link rel="shortcut icon" href="">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ URL::to('/') }}/backend/bootstrap/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ URL::to('/') }}/backend/dist/css/BuyerLTE.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ URL::to('/') }}/backend/plugins/iCheck/square/blue.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="{{ URL::to('/') }}/backend/dist/css/AdminLTE.min.css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

    <style>
        .vendor-login-form input {
            border-radius: 10px !important;
            padding: 20px 10px !important;
        }

        .vendor-login-form .has-feedback label~.form-control-feedback {
            top: 30px !important;
        }

        .vendor-login .login-box-msg {
            margin-bottom: 25px !important;
            padding: 0 !important;

            span {
                color: #3369a3 !important;
                font-size: 24px;
                border-bottom: 1px solid #3369a3;
            }
        }

        .vendor-login button {
            border-radius: 20px !important;
            border: 0;
            padding: 8px;
            font-size: 16px;
            margin-top: 15px;
        }

        body.login-page {
            background: url('../backend/dist/img/buyer-bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .vendor-login-main {
            overflow: hidden;
        }
    </style>
</head>

<body class="hold-transition login-page vendor-login-main">

    <img src="..\images\logo.png" class="login-logo-img">
    <h2 class="login-top-title">Buyer Portal</h2>

    <div class="flash-container" style="left:15px;">
        @if (Session::has('message') && !Auth::check())
            <div class="alert {{ Session::get('alert-class') }} text-center" role="alert">
                <a href="#" style="float:right;" class="alert-close" data-dismiss="alert">&times;</a>
                {{ Session::get('message') }}
            </div>
        @endif
    </div>

    <div class="login-box vendor-login">
        {{--  <div class="login-logo"> --}}
        {{--    <img src="..\images\sasmos_logo_new.jpg" style="width: 350px; height: 100px;" > --}}
        {{--  </div> --}}
        <!-- /.login-logo -->
        <div style="height: 70px;"></div>
        <div class="login-box-body">
            <p class="login-box-msg"><span style="color:#03ae74"><strong>BUYER LOGIN</strong></span></p>

            <form action="{{ url('buyer/authenticate') }}" method="post" class="vendor-login-form">
                <div class="form-group has-feedback">
                    <label for="username">Buyer Code</label>
                    <input type="text" name="username" autocomplete="off" required class="form-control"
                        placeholder="Buyer Code">
                    <span class="glyphicon glyphicon-user form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <label for="username">Email Id</label>
                    <input type="email" name="email" required class="form-control" placeholder="Email">
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <label for="password">Password</label>
                    <input type="password" name="password" required class="form-control" placeholder="Password">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <div id="wait" style="display: none;">
                    <font color="blue">Wait, OTP sending to your Mailid</font>
                </div>
                <div class="row">

                    <div class="col-xs-12">
                        <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>

            <!--<div class="social-auth-links text-center">
      <p>- OR -</p>
      <a href="#" class="btn btn-block btn-social btn-facebook btn-flat"><i class="fa fa-facebook"></i> Sign in using
        Facebook</a>
      <a href="#" class="btn btn-block btn-social btn-google btn-flat"><i class="fa fa-google-plus"></i> Sign in using
        Google+</a>
    </div>-->
            <!-- /.social-auth-links -->

            <!--<a href="#">I forgot my password</a><br>-->
            <!--<a href="register.html" class="text-center">Register a new membership</a>-->

        </div>
        <!-- /.login-box-body -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery 2.2.3 -->
    <script src="{{ URL::to('/') }}/backend/plugins/jQuery/jquery-2.2.3.min.js"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="{{ URL::to('/') }}/backend/bootstrap/js/bootstrap.min.js"></script>
    <!-- iCheck -->
    <script src="{{ URL::to('/') }}/backend/plugins/iCheck/icheck.min.js"></script>
    <script>
        $(function() {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.vendor-login-form').on('submit', function() {
                // Show the "Wait" message
                $('#wait').show();

                // Disable the submit button to prevent double submission
                $(this).find('button[type="submit"]').prop('disabled', true);
            });
        });
    </script>
</body>

</html>
