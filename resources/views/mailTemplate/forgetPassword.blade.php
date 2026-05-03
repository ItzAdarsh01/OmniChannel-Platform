<!DOCTYPE html>
<html>
<head>
    <title>Reset Your Password</title>
</head>
<body>
    <h1>Hello, {{ $data['customer_name'] }}</h1>
    <p>You requested a password reset. Click the link below to reset your password:</p>
    <a href="{{ route('reset.password.get', $data['token']) }}" style="display: inline-block; padding: 10px 15px; color: #fff; background-color: #007bff; text-decoration: none; border-radius: 5px;">
        Reset Password
    </a>
    <p>If you did not request this, please ignore this email.</p>
    <p>Thanks,<br>DGVCL</p>
</body>
</html>
