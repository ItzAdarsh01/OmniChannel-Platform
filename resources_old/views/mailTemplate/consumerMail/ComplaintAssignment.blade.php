<!DOCTYPE html>
<html>
<head>
    <title>DGVCL - Updates on your complaint - | {{ $complaint['id'] }}</title>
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
            <p>This is to update you regarding your complaint {{ $complaint['id'] }} registered with us on {{ $complaint['complaint_date']??'' }}.</p>
            <p>Your complaint is now assigned to {{ $complaint['assigned_user']??'' }}. </p>
            <p>We will keep you posted on the further status of your complaint.</p>
            <p>--</p>
            <p>Team DGVCL</p>

        </div>
    </div>
</html>
</body>