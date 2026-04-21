<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .header {
            background: #0d6efd;
            color: #ffffff;
            padding: 15px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .content {
            padding: 20px;
            color: #333;
            font-size: 14px;
            line-height: 1.6;
        }
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 10px;
        }
        .approved { background: #d4edda; color: #155724; }
        .rejected { background: #f8d7da; color: #721c24; }
        .under_review { background: #fff3cd; color: #856404; }
        .submitted { background: #d1ecf1; color: #0c5460; }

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
        🎓 Application Status Update
    </div>

    <div class="content">
        <p>Dear <strong>{{ $application->first_name }}</strong>,</p>

        <p>
            Your application (<strong>{{ $application->application_number }}</strong>)
            status has been updated to:
        </p>

        <p>
            <span class="status {{ $application->status }}">
                {{ ucfirst($application->status) }}
            </span>
        </p>

        @if($application->status == 'approved')
            <p>🎉 Congratulations! Your application has been approved. We will contact you with further details.</p>
        @elseif($application->status == 'rejected')
            <p>❌ We regret to inform you that your application was not approved.</p>
        @elseif($application->status == 'under_review')
            <p>⏳ Your application is currently under review. We will update you soon.</p>
        @elseif($application->status == 'submitted')
            <p>✅ Your application has been successfully submitted.</p>
        @endif

        <p>If you have any questions, feel free to contact us.</p>

        <p>Best regards,<br>
        <strong>{{ env('APP_NAME') }}</strong></p>
    </div>

    <div class="footer">
        © {{ date('Y') }} Your Company Name. All rights reserved.
    </div>

</div>

</body>
</html>
