<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You – DGVCL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
        }

        .container {
            max-width: 420px;
            margin: 80px auto;
            background: #ffffff;
            padding: 30px;
            text-align: center;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .success-icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 15px;
        }

        h2 {
            color: #333;
            margin-bottom: 10px;
        }

        p {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
        }

        .info {
            margin-top: 20px;
            padding: 12px;
            background: #f1f1f1;
            border-radius: 4px;
            font-size: 13px;
        }

        .footer {
            margin-top: 25px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="success-icon">✔</div>

    <h2>Thank You!</h2>

    <p>
        Your feedback has been successfully submitted.
        <br>
        We appreciate you taking the time to rate our service.
    </p>

    <div class="info">
        If you are not satisfied with the resolution,
        please contact our Customer Care at
        <strong>1912</strong>.
    </div>

    <div class="footer">
        © {{ date('Y') }} Dakshin Gujarat Vij Company Ltd.  
        <br>
        This window can now be closed.
    </div>
</div>

</body>
</html>

{{-- @section('scripts')
<script>
    setTimeout(function () {
        window.location.href = "{{ route('login') }}";
    }, 2000); // 2 seconds
</script>
@endsection --}}
