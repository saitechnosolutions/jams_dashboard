<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Welcome — {{ $appName }}</title>
    <style>
        /* ── Reset ── */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        img { border: 0; display: block; }

        /* ── Wrapper ── */
        .wrapper {
            width: 100%;
            background-color: #f4f6f9;
            padding: 40px 16px;
        }

        /* ── Container ── */
        .container {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }

        /* ── Header ── */
        .header {
            background: linear-gradient(135deg, #b1050e 0%, #b1050e 100%);
            padding: 40px 40px 32px;
            text-align: center;
        }
        .header .logo {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.3px;
            margin-bottom: 20px;
        }
        .header .check-circle {
            width: 64px;
            height: 64px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 16px;
        }
        .header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 8px;
        }
        .header p {
            font-size: 14px;
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }

        /* ── Body ── */
        .body {
            padding: 36px 40px;
        }
        .greeting {
            font-size: 16px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 12px;
        }
        .body p {
            font-size: 14px;
            color: #555;
            line-height: 1.75;
            margin-bottom: 20px;
        }

        /* ── Info Box ── */
        .info-box {
            background: #f0f5ff;
            border: 1px solid #c7d9ff;
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 28px;
        }
        .info-box .info-title {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #0d6efd;
            margin-bottom: 14px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 0;
            border-bottom: 1px solid #dce8ff;
            font-size: 13px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-row .label { color: #6c757d; font-weight: 500; }
        .info-row .value { color: #212529; font-weight: 600; }

        /* ── CTA Button ── */
        .btn-wrap { text-align: center; margin-bottom: 28px; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 600;
            padding: 14px 40px;
            border-radius: 50px;
            text-decoration: none;
            letter-spacing: 0.2px;
        }

        /* ── Steps ── */
        .steps-title {
            font-size: 14px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 14px;
        }
        .step {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 14px;
        }
        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e7f1ff;
            color: #0d6efd;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .step-text { font-size: 13px; color: #555; line-height: 1.6; }
        .step-text strong { color: #212529; }

        /* ── Divider ── */
        .divider {
            border: none;
            border-top: 1px solid #eee;
            margin: 28px 0;
        }

        /* ── Footer ── */
        .footer {
            background: #f8f9fa;
            border-top: 1px solid #eee;
            padding: 24px 40px;
            text-align: center;
        }
        .footer p {
            font-size: 12px;
            color: #999;
            line-height: 1.7;
            margin-bottom: 6px;
        }
        .footer .app-name {
            font-size: 13px;
            font-weight: 600;
            color: #0d6efd;
        }
        .footer a { color: #0d6efd; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container">

        {{-- ── Header ── --}}
        <div class="header">
            <div class="logo">{{ $appName }}</div>
            <div class="check-circle">✓</div>
            <h1>Registration Successful!</h1>
            <p>Your account has been created.<br>Welcome aboard!</p>
        </div>

        {{-- ── Body ── --}}
        <div class="body">

            <div class="greeting">Hello, {{ $user->name }}! 👋</div>

            <p>
                Thank you for registering with <strong>{{ $appName }}</strong>.
                Your account has been successfully created and you're all set to get started.
            </p>

            {{-- Account Details Box --}}
            <div class="info-box">
                <div class="info-title">Your Account Details</div>
                <div class="info-row">
                    <span class="label">Full Name</span>
                    <span class="value"> : {{ $user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="label">User Name</span>
                    <span class="value"> : {{ $user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Registered On</span>
                    <span class="value"> : {{ $user->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Password</span>
                    <span class="value"> : {{ $user->date_of_birth->format('d-m-Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Account Status</span>
                    <span class="value" style="color: #198754;"> ✓ Active</span>
                </div>
            </div>

            {{-- CTA --}}
            <div class="btn-wrap">
                <a href="{{ $loginUrl }}" class="btn">Login to Your Account →</a>
            </div>

            <hr class="divider">


            <p style="font-size: 13px; color: #888;">
                If you did not create this account, please ignore this email or
                <a href="mailto:{{ config('mail.from.address') }}" style="color: #0d6efd;">contact support</a>
                immediately.
            </p>

        </div>

        {{-- ── Footer ── --}}
        <div class="footer">
            <p class="app-name">{{ $appName }}</p>
            <p>
                This is an automated email. Please do not reply to this message.<br>
                © {{ date('Y') }} {{ $appName }}. All rights reserved.
            </p>
            <p>
                <a href="{{ $appUrl }}">Visit Website</a>
            </p>
        </div>

    </div>
</div>
</body>
</html>
