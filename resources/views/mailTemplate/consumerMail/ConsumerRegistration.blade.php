<!DOCTYPE html>
<html>
<head>
    <title>DGVCL - Successfully Registered</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 80%; margin: 0 auto; padding: 20px; border: 1px solid #ddd; }
        .header { background: #004085; color: white; padding: 10px; text-align: center; }
        .content { padding: 20px; }
        .footer { margin-top: 20px; text-align: center; font-size: 12px; color: gray; }
    </style>
</head>
<body>
    <div class="container">
        <div class="content">
            <p>Dear {{ $complaint['customer_name'] }},</p>
            <p>You have been successfully registered with DGVCL.</p>
            <p>You can login to this portal by using your registerd mobile number.</p>
            <p>--</p>
            <p>Team DGVCL</p>

        </div>
    </div>
</html>
</body>