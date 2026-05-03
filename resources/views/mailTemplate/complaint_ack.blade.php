<!DOCTYPE html>
<html>
<head>
    <title>Cyfuture CRM - Complaint Acknowledgement</title>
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
            <p>Dear Customer,</p>
            <p>Your issue has been successfully registered. <strong>Ticket ID:</strong> {{ $conversationId }}</p>

            <p>Please click the button below to complete your complaint details:</p>

            <p style="text-align: center;">
                <a href="{{ $signedUrl }}" 
                style="background-color: #007BFF; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;">
                Fill Complaint Details
                </a>
            </p>

            <p style="color: #d9534f; font-size: 12px;">
                <strong>Note:</strong> For Security purposes, this link is valid for only 15 minutes.
            </p>
        </div>
    </div>
</html>
</body>