{{-- resources/views/emails/leads/user-confirmation.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enquiry Received</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
         background: #f4f6f9; color: #333; font-size: 15px; line-height: 1.6; }
  .wrapper { max-width: 600px; margin: 32px auto; background: #fff;
             border-radius: 10px; overflow: hidden;
             box-shadow: 0 2px 12px rgba(0,0,0,.08); }
  /* Header */
  .header { background: linear-gradient(135deg, #1a3c6e 0%, #2d6cdf 100%);
            padding: 36px; text-align: center; }
  .header .checkmark { font-size: 48px; margin-bottom: 12px; }
  .header h1 { color: #fff; font-size: 22px; font-weight: 700; margin-bottom: 6px; }
  .header p  { color: rgba(255,255,255,.85); font-size: 14px; }
  /* Body */
  .body { padding: 36px; }
  .greeting { font-size: 17px; font-weight: 600; margin-bottom: 14px; }
  .summary-box { background: #f0f5ff; border-left: 4px solid #2d6cdf;
                 border-radius: 0 8px 8px 0; padding: 18px 20px; margin: 24px 0; }
  .summary-box .row { display: flex; gap: 10px; margin-bottom: 8px; font-size: 14px; }
  .summary-box .row:last-child { margin-bottom: 0; }
  .summary-box .key   { font-weight: 600; color: #1a3c6e; min-width: 110px; }
  .summary-box .val   { color: #333; }
  .course-pill { display: inline-block; background: #e7f1ff; color: #1a3c6e;
                 border-radius: 20px; padding: 2px 12px; font-size: 13px; font-weight: 600; }
  /* Next steps */
  .steps { margin: 24px 0; }
  .steps h3 { font-size: 15px; font-weight: 700; color: #1a3c6e; margin-bottom: 14px; }
  .step-item { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 12px; }
  .step-num { background: #2d6cdf; color: #fff; border-radius: 50%;
              width: 26px; height: 26px; min-width: 26px;
              display: flex; align-items: center; justify-content: center;
              font-size: 12px; font-weight: 700; margin-top: 2px; }
  .step-text { font-size: 14px; color: #444; }
  /* CTA */
  .cta { text-align: center; margin: 28px 0; }
  .cta a { display: inline-block; background: #2d6cdf; color: #fff;
           padding: 13px 36px; border-radius: 6px; text-decoration: none;
           font-weight: 600; font-size: 14px; }
  /* Footer */
  .footer { background: #f8f9fb; padding: 20px 36px; text-align: center;
            font-size: 12px; color: #999; border-top: 1px solid #eee; }
  .footer a { color: #2d6cdf; text-decoration: none; }
  .divider { border: none; border-top: 1px solid #eee; margin: 24px 0; }
</style>
</head>
<body>
<div class="wrapper">

  {{-- Header --}}
  <div class="header">
    <div class="checkmark">✅</div>
    <h1>Enquiry Received!</h1>
    <p>We've got your details and will be in touch very soon.</p>
  </div>

  {{-- Body --}}
  <div class="body">

    <p class="greeting">Dear {{ $lead->name }},</p>

    <p style="color:#555;">
      Thank you for your interest in <strong>{{ config('app.name') }}</strong>.
      Your enquiry has been successfully submitted. Our admissions team will review
      your details and get back to you within <strong>1–2 business days</strong>.
    </p>

    {{-- Summary box --}}
    <div class="summary-box">
      <div class="row">
        <span class="key">📛 Name</span>
        <span class="val">{{ $lead->name }}</span>
      </div>
      <div class="row">
        <span class="key">📱 Mobile</span>
        <span class="val">{{ $lead->mobile_number }}</span>
      </div>
      <div class="row">
        <span class="key">📧 Email</span>
        <span class="val">{{ $lead->email }}</span>
      </div>
      <div class="row">
        <span class="key">📍 Location</span>
        <span class="val">{{ $lead->location }}</span>
      </div>
      <div class="row">
        <span class="key">🎓 Course</span>
        <span class="val"><span class="course-pill">{{ $lead->course }}</span></span>
      </div>
    </div>

    {{-- What happens next --}}
    <div class="steps">
      <h3>What happens next?</h3>

      <div class="step-item">
        <div class="step-num">1</div>
        <div class="step-text">
          Our admissions counsellor will review your enquiry and reach out to you
          on your mobile number or email within 1–2 business days.
        </div>
      </div>

      <div class="step-item">
        <div class="step-num">2</div>
        <div class="step-text">
          You'll receive detailed information about the
          <strong>{{ $lead->course }}</strong> program — eligibility,
          fees, schedule, and career prospects.
        </div>
      </div>

      <div class="step-item">
        <div class="step-num">3</div>
        <div class="step-text">
          If you wish, you can visit our campus for a personal consultation and
          facility tour at a time that suits you.
        </div>
      </div>
    </div>

    <hr class="divider">

    <p style="font-size:14px; color:#555;">
      Have an urgent query? Feel free to contact us directly:
    </p>
    <p style="margin-top:8px; font-size:14px;">
      📞 <a href="tel:{{ config('app.contact_phone', '+91-XXXXXXXXXX') }}"
             style="color:#2d6cdf; text-decoration:none;">
        {{ config('app.contact_phone', '+91-XXXXXXXXXX') }}
      </a>
      &nbsp;&nbsp;
      📧 <a href="mailto:{{ config('mail.admin_address') }}"
             style="color:#2d6cdf; text-decoration:none;">
        {{ config('mail.admin_address') }}
      </a>
    </p>

  </div>

  {{-- Footer --}}
  <div class="footer">
    You received this email because you submitted an enquiry on
    <a href="{{ config('app.url') }}">{{ config('app.name') }}</a>.<br>
    If this wasn't you, please ignore this email or
    <a href="mailto:{{ config('mail.admin_address') }}">contact us</a>.
  </div>

</div>
</body>
</html>
