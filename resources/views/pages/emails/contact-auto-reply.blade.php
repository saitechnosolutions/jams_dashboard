<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>We received your message!</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f4ff;
      color: #1a1f36;
      padding: 40px 16px;
    }
    .wrapper { max-width: 600px; margin: 0 auto; }

    .header {
      background: linear-gradient(135deg, #06b6d4 0%, #4361ee 100%);
      border-radius: 14px 14px 0 0;
      padding: 40px;
      text-align: center;
    }
    .header .icon {
      font-size: 48px;
      display: block;
      margin-bottom: 16px;
    }
    .header h1 { color: #fff; font-size: 24px; font-weight: 700; }
    .header p  { color: rgba(255,255,255,.8); font-size: 14px; margin-top: 8px; }

    .body {
      background: #fff;
      padding: 36px 40px;
      border: 1px solid #e4e8f0;
      border-top: none;
    }
    .greeting {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 12px;
    }
    .body p {
      font-size: 15px;
      line-height: 1.75;
      color: #3d4566;
      margin-bottom: 16px;
    }

    /* Summary box */
    .summary {
      background: #f8faff;
      border: 1px solid #e4e8f0;
      border-radius: 10px;
      padding: 20px 24px;
      margin: 24px 0;
    }
    .summary h3 {
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #8896b3;
      font-weight: 600;
      margin-bottom: 14px;
    }
    .summary-row {
      display: flex;
      gap: 12px;
      padding: 8px 0;
      border-bottom: 1px solid #eef1f7;
      font-size: 14px;
    }
    .summary-row:last-child { border-bottom: none; }
    .summary-label { flex: 0 0 130px; color: #8896b3; font-weight: 500; }
    .summary-value { flex: 1; color: #1a1f36; word-break: break-word; }

    .message-preview {
      background: #f0f4ff;
      border-left: 3px solid #4361ee;
      border-radius: 4px;
      padding: 12px 16px;
      font-size: 14px;
      line-height: 1.7;
      color: #3d4566;
      font-style: italic;
      margin-top: 6px;
    }

    .footer {
      background: #f8faff;
      border: 1px solid #e4e8f0;
      border-top: none;
      border-radius: 0 0 14px 14px;
      padding: 24px 40px;
      text-align: center;
    }
    .footer p { font-size: 12px; color: #8896b3; line-height: 1.6; }
  </style>
</head>
<body>
  <div class="wrapper">

    <!-- Header -->
    <div class="header">
      <span class="icon">✅</span>
      <h1>Message Received!</h1>
      <p>We'll get back to you as soon as possible.</p>
    </div>

    <!-- Body -->
    <div class="body">
      <p class="greeting">Hi {{ $submission->first_name }},</p>
      <p>
        Thank you for reaching out to us! We have successfully received your enquiry
        and our team will review it shortly.
      </p>
      <p>
        You can expect a response from us within <strong>1–2 business days</strong>
        to the e-mail address you provided.
      </p>

      <!-- Submission summary -->
      <div class="summary">
        <h3>Your Submission Summary</h3>

        <div class="summary-row">
          <div class="summary-label">Name</div>
          <div class="summary-value">{{ $submission->full_name }}</div>
        </div>
        <div class="summary-row">
          <div class="summary-label">E-mail</div>
          <div class="summary-value">{{ $submission->email }}</div>
        </div>
        <div class="summary-row">
          <div class="summary-label">Mobile</div>
          <div class="summary-value">{{ $submission->mobile_number }}</div>
        </div>
        @if($submission->course)
        <div class="summary-row">
          <div class="summary-label">Course</div>
          <div class="summary-value">{{ $submission->course->name }}</div>
        </div>
        @endif
        <div class="summary-row">
          <div class="summary-label">Message</div>
          <div class="summary-value">
            <div class="message-preview">{{ $submission->message }}</div>
          </div>
        </div>
        <div class="summary-row">
          <div class="summary-label">Submitted At</div>
          <div class="summary-value">{{ $submission->created_at->format('d M Y, h:i A') }}</div>
        </div>
      </div>

      <p>
        If you have any urgent questions, feel free to reply to this email or
        contact us directly.
      </p>
      <p style="margin-bottom:0;">
        Warm regards,<br/>
        <strong>The Support Team</strong>
      </p>
    </div>

    <!-- Footer -->
    <div class="footer">
      <p>
        This is an automated confirmation. Please do not reply to this message.<br/>
        If you did not submit this form, please ignore this email.
      </p>
    </div>

  </div>
</body>
</html>