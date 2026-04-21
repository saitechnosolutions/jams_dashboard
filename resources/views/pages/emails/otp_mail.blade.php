<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:20px;">
        <tr>
            <td align="center">

                <!-- Main Card -->
                <table width="400" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:10px; padding:30px; box-shadow:0 4px 10px rgba(0,0,0,0.05);">

                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding-bottom:20px;">
                            <h2 style="margin:0; color:#333;">🔐 OTP Verification</h2>
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td align="center" style="color:#555; font-size:14px; padding-bottom:20px;">
                            Use the OTP below to verify your account.
                        </td>
                    </tr>

                    <!-- OTP Box -->
                    <tr>
                        <td align="center">
                            <div style="
                                display:inline-block;
                                padding:15px 25px;
                                font-size:28px;
                                letter-spacing:5px;
                                font-weight:bold;
                                color:#ffffff;
                                background:linear-gradient(45deg, #ff416c, #ff4b2b);
                                border-radius:8px;
                            ">
                                {{ $otp }}
                            </div>
                        </td>
                    </tr>

                    <!-- Expiry -->
                    <tr>
                        <td align="center" style="padding-top:20px; color:#888; font-size:13px;">
                            This OTP is valid for <strong>5 minutes</strong>.
                        </td>
                    </tr>

                    <!-- Divider -->
                    <tr>
                        <td style="padding:20px 0;">
                            <hr style="border:none; border-top:1px solid #eee;">
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="color:#999; font-size:12px;">
                            If you did not request this, please ignore this email.
                        </td>
                    </tr>

                </table>

                <!-- Footer Text -->
                <table width="400" cellpadding="0" cellspacing="0" style="margin-top:10px;">
                    <tr>
                        <td align="center" style="color:#aaa; font-size:12px;">
                            © {{ date('Y') }} Jams Marine College. All rights reserved.
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>
</html>
