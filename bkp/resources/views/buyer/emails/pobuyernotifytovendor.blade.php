<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>PO Buyer Notify To Vendor</title>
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
        .content-box {
            background: #f2f7ff;
            border-left: 4px solid #6f42c1; /* purple accent for notifications */
            padding: 15px;
            margin: 20px 0;
            border-radius: 6px;
            color: #333;
            font-size: 15px;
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
    <h2>Hello {{ (string) $username }},</h2>
    <p>The buyer has sent a Purchase Order notification to the vendor:</p>

    <div class="content-box">
        <strong>{{ (string) $content }}</strong>
    </div>

    <p>Please log in to the Sasmos WFD system for more details.</p>

    <div class="footer">
        <p>Thanks,<br><strong>Sasmos WFD Team</strong></p>
    </div>
</div>
</body>
</html>
