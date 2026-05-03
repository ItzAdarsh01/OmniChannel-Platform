<!DOCTYPE html>
<html>
<head>
    <title>DGVCL - Complaint Resolved - | {{ $complaint['id'] }}</title>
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
            <p>Thanks for contacting DGVCL(Dakshin Gujarat Vij Company Limited).</p>
            <p>This is to update you that your complaint {{ $complaint['id'] }} is now resolved.</p>
            <p>
                <a href="{{ $feedback_link }}" style="display: inline-block; padding: 10px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px;">
                    Submit Feedback
                </a>
            </p>

            <p>If you have any concerns kindly connect with us on below numbers.</p>
            <p>1800-233-3003</p>
            <p>--</p>
            <p>Team DGVCL</p>

        </div>
    </div>
</html>
</body>