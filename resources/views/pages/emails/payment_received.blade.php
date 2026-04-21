<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 0;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .header {
            background: #b1050e;
            color: #fff;
            padding: 15px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .content {
            padding: 20px;
            color: #333;
            font-size: 14px;
        }
        .amount-box {
            background: #e9f7ef;
            padding: 15px;
            text-align: center;
            border-radius: 6px;
            margin: 15px 0;
            font-size: 18px;
            font-weight: bold;
            color: #155724;
        }
        .details {
            margin-top: 15px;
        }
        .details td {
            padding: 6px 0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #888;
            padding: 15px;
            border-top: 1px solid #eee;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        💳 Payment Confirmation
    </div>

    <div class="content">
        <p>Dear <strong>{{ $application->first_name }}</strong>,</p>

        <p>We have successfully received your payment. Below are the details:</p>

        <div class="amount-box">
            ₹ {{ number_format($payment->paid_amount, 2) }}
        </div>

        <table class="details">
            <tr>
                <td><strong>Application No:</strong></td>
                <td>{{ $application->application_number }}</td>
            </tr>
            <tr>
                <td><strong>Payment Date:</strong></td>
                <td>{{ \Carbon\Carbon::parse($payment->paid_date)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td><strong>Reference ID:</strong></td>
                <td>#PAY{{ $payment->id }}</td>
            </tr>
        </table>

        <p style="margin-top:15px;">
            ✅ Your payment has been recorded successfully.
            We will process your application further.
        </p>

        <p>Thank you for choosing us.</p>

        <p>Best regards,<br>
        <strong>{{ env('APP_NAME') }}</strong></p>
    </div>

    <div class="footer">
        © {{ date('Y') }} Your Company Name. All rights reserved.
    </div>

</div>

</body>
</html>
