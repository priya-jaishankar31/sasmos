<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>OTP Verification</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f6f9fc;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            padding: 30px;
        }
        h2 {
            color: #2c3e50;
            font-size: 20px;
            margin-bottom: 10px;
        }
        p {
            color: #444;
            font-size: 14px;
            line-height: 1.6;
        }
        .otp-box {
            background: #f2f7ff;
            border-left: 4px solid #007bff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 6px;
            text-align: center;
        }
        .otp-code {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 4px;
            color: #007bff;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Hello {{ $username }},</h2>
    <p>Your OTP code is:</p>

    <div class="otp-box">
        <span class="otp-code">{{ $otp }}</span>
    </div>


    <div class="footer">
        <p>Thanks,<br><strong>Sasmos WFD Team</strong></p>
    </div>
</div>
</body>
</html>
