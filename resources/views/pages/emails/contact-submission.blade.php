<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>New Contact Enquiry</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f4ff;
      color: #1a1f36;
      padding: 40px 16px;
    }
    .wrapper {
      max-width: 600px;
      margin: 0 auto;
    }
    /* Header */
    .header {
      background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
      border-radius: 14px 14px 0 0;
      padding: 36px 40px;
      text-align: center;
    }
    .header .icon {
      display: inline-block;
      background: rgba(255,255,255,0.15);
      border-radius: 50%;
      width: 60px; height: 60px;
      line-height: 60px;
      font-size: 28px;
      margin-bottom: 14px;
    }
    .header h1 {
      color: #fff;
      font-size: 22px;
      font-weight: 700;
      letter-spacing: -0.3px;
    }
    .header p {
      color: rgba(255,255,255,0.75);
      font-size: 14px;
      margin-top: 6px;
    }
    /* Body card */
    .body {
      background: #ffffff;
      padding: 36px 40px;
      border: 1px solid #e4e8f0;
      border-top: none;
    }
    /* Badge */
    .badge-new {
      display: inline-block;
      background: #eef1fd;
      color: #4361ee;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      padding: 4px 12px;
      border-radius: 99px;
      margin-bottom: 20px;
    }
    /* Field row */
    .field {
      display: flex;
      padding: 14px 0;
      border-bottom: 1px solid #f0f4ff;
      gap: 16px;
    }
    .field:last-of-type { border-bottom: none; }
    .field-label {
      flex: 0 0 140px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #8896b3;
      padding-top: 2px;
    }
    .field-value {
      flex: 1;
      font-size: 15px;
      color: #1a1f36;
      word-break: break-word;
    }
    .field-value.message-body {
      background: #f8faff;
      border: 1px solid #e4e8f0;
      border-radius: 8px;
      padding: 14px 16px;
      font-size: 14px;
      line-height: 1.7;
      color: #3d4566;
    }
    /* Footer */
    .footer {
      background: #f8faff;
      border: 1px solid #e4e8f0;
      border-top: none;
      border-radius: 0 0 14px 14px;
      padding: 20px 40px;
      text-align: center;
    }
    .footer p {
      font-size: 12px;
      color: #8896b3;
      line-height: 1.6;
    }
    .footer a {
      color: #4361ee;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="wrapper">

    <!-- Header -->
    <div class="header">
      <div class="icon">📩</div>
      <h1>New Contact Form Submission</h1>
      <p>Received {{ $submission->created_at->format('d M Y \a\t h:i A') }}</p>
    </div>

    <!-- Body -->
    <div class="body">
      <span class="badge-new">● New Enquiry</span>

      <div class="field">
        <div class="field-label">Full Name</div>
        <div class="field-value"><strong>{{ $submission->full_name }}</strong></div>
      </div>
      <div class="field">
        <div class="field-label">E-mail</div>
        <div class="field-value">
          <a href="mailto:{{ $submission->email }}" style="color:#4361ee; text-decoration:none;">
            {{ $submission->email }}
          </a>
        </div>
      </div>
      <div class="field">
        <div class="field-label">Mobile</div>
        <div class="field-value">{{ $submission->mobile_number }}</div>
      </div>
      <div class="field">
        <div class="field-label">Course</div>
        <div class="field-value">{{ $submission->course?->name ?? '—' }}</div>
      </div>
      <div class="field">
        <div class="field-label">Message</div>
        <div class="field-value">
          <div class="message-body">{{ $submission->message }}</div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="footer">
      <p>
        This notification was auto-generated.<br/>
        Log in to your admin panel to view &amp; manage all submissions.
      </p>
    </div>

  </div>
</body>
</html>