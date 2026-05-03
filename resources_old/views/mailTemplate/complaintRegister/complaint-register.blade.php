<!DOCTYPE html>
<html>
<head>
    <title>DGVCL - Complaint Registered Successfully - | {{ $complaint['id'] }}</title>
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
            <p>Thanks for contacting DGVCL(Dakshin Gujarat Vij Company Limited). Your concern has been registerd with us and will be resolved soon.</p>
            <p>Your complaint number is {{ $complaint['id'] }}. Kindly keep a note of it for future correspondence.</p>
            <p>--</p>
            <p>Team DGVCL</p>

        </div>
    </div>
</html>
</body>