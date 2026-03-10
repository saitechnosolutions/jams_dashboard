<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application Confirmation – JAMS</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; color: #1a2744; }
  .wrapper { max-width: 620px; margin: 30px auto; background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 24px rgba(10,22,40,0.13); }

  /* Header */
  .header { background: linear-gradient(135deg, #0a1628 0%, #0d2347 50%, #0e3a6e 100%); padding: 36px 40px; text-align: center; }
  .anchor-icon { font-size: 48px; display: block; margin-bottom: 14px; }
  .header h1 { font-size: 20px; color: #d4a843; letter-spacing: 1px; margin-bottom: 6px; }
  .header p { font-size: 12px; color: rgba(200,220,240,0.65); }
  .rope { height: 4px; background: repeating-linear-gradient(90deg, #d4a843 0px, #d4a843 8px, #f0c050 8px, #f0c050 16px, #c0392b 16px, #c0392b 24px, #fff 24px, #fff 32px); opacity: 0.5; }

  /* Body */
  .body { padding: 36px 40px; }
  .greeting { font-size: 22px; font-weight: 700; color: #0a1628; margin-bottom: 12px; }
  .intro { font-size: 15px; line-height: 1.7; color: #3a4a5a; margin-bottom: 28px; }

  /* Reference box */
  .ref-box { background: linear-gradient(135deg, #f0f6ff, #fff8f7); border: 2px solid #c2d8ed; border-left: 5px solid #c0392b; border-radius: 10px; padding: 20px 24px; margin-bottom: 28px; text-align: center; }
  .ref-label { font-size: 11px; color: #5a7a9a; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 8px; }
  .ref-number { font-size: 26px; font-weight: 800; color: #c0392b; letter-spacing: 2px; }
  .ref-note { font-size: 12px; color: #7a8a9a; margin-top: 8px; }

  /* Details card */
  .details-card { background: #f4f8fc; border-radius: 10px; padding: 20px 24px; margin-bottom: 24px; }
  .details-card h3 { font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: #0e3a6e; margin-bottom: 14px; font-weight: 700; }
  .detail-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e0e8f0; font-size: 14px; }
  .detail-row:last-child { border-bottom: none; }
  .detail-row .label { color: #5a7a9a; font-weight: 600; }
  .detail-row .value { color: #1a2744; font-weight: 700; text-align: right; max-width: 60%; }

  /* Next steps */
  .steps { margin-bottom: 28px; }
  .steps h3 { font-size: 15px; font-weight: 700; color: #0a1628; margin-bottom: 14px; }
  .step-item { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 12px; }
  .step-num { width: 28px; height: 28px; background: #0e3a6e; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0; }
  .step-text { font-size: 14px; line-height: 1.6; color: #3a4a5a; }

  /* Docs reminder */
  .docs-reminder { background: #fff8f0; border: 1.5px solid #f0c050; border-radius: 10px; padding: 18px 22px; margin-bottom: 28px; }
  .docs-reminder h4 { font-size: 13px; color: #b8860b; font-weight: 700; margin-bottom: 10px; }
  .docs-reminder ul { padding-left: 18px; font-size: 13.5px; color: #5a4a2a; line-height: 1.9; }

  /* Alert */
  .alert { background: #fdf0ef; border: 1.5px solid #f5c6c2; border-radius: 8px; padding: 14px 18px; font-size: 13px; color: #7a2418; margin-bottom: 24px; line-height: 1.6; }

  /* Footer */
  .footer { background: #0a1628; padding: 24px 40px; text-align: center; }
  .footer p { font-size: 12px; color: rgba(200,220,240,0.55); line-height: 1.8; }
  .footer a { color: #d4a843; text-decoration: none; }
  .footer .social { margin-top: 12px; font-size: 13px; color: rgba(200,220,240,0.4); }
</style>
</head>
<body>
<div class="wrapper">

  <!-- Header -->
  <div class="header">
    <span class="anchor-icon">⚓</span>
    <h1>Jeyanthinather Academy of Marine Studies</h1>
    <p>Approved by D.G. Shipping, Govt. of India &nbsp;·&nbsp; Alagappa University, Karaikudi</p>
  </div>
  <div class="rope"></div>

  <!-- Body -->
  <div class="body">
    <div class="greeting">Dear {{ $name }},</div>
    <p class="intro">
      Congratulations! 🎉 Your application to <strong>Jeyanthinather Academy of Marine Studies (JAMS)</strong>
      has been <strong>successfully received</strong>. Our admissions team will review your application
      and get in touch with you shortly.
    </p>

    <!-- Reference Number -->
    <div class="ref-box">
      <div class="ref-label">Your Application Reference Number</div>
      <div class="ref-number">{{ $referenceNo }}</div>
      <div class="ref-note">Please keep this number for all future correspondence.</div>
    </div>

    <!-- Application Summary -->
    <div class="details-card">
      <h3>📋 Application Summary</h3>
      <div class="detail-row">
        <span class="label">Applicant Name</span>
        <span class="value">{{ $name }}</span>
      </div>
      <div class="detail-row">
        <span class="label">Course(s) Applied</span>
        <span class="value">{{ $courses }}</span>
      </div>
      <div class="detail-row">
        <span class="label">Application Status</span>
        <span class="value" style="color:#2176c7;">● Submitted</span>
      </div>
      <div class="detail-row">
        <span class="label">Submitted On</span>
        <span class="value">{{ $submittedAt }}</span>
      </div>
      <div class="detail-row">
        <span class="label">Form Number</span>
        <span class="value">JAMS FM001A</span>
      </div>
    </div>

    <!-- Next Steps -->
    <div class="steps">
      <h3>🚢 What Happens Next?</h3>
      <div class="step-item">
        <div class="step-num">1</div>
        <div class="step-text"><strong>Application Review</strong> – Our admissions team will verify your details and documents within 3–5 working days.</div>
      </div>
      <div class="step-item">
        <div class="step-num">2</div>
        <div class="step-text"><strong>Entrance Exam</strong> – If shortlisted, you will be called for the entrance examination. Details will be sent separately.</div>
      </div>
      <div class="step-item">
        <div class="step-num">3</div>
        <div class="step-text"><strong>Medical Fitness</strong> – A Medical Fitness Certificate from a DGS Approved Doctor will be required before final admission.</div>
      </div>
      <div class="step-item">
        <div class="step-num">4</div>
        <div class="step-text"><strong>Admission Confirmation</strong> – Approved candidates will receive an official admission letter with joining instructions.</div>
      </div>
    </div>

    <!-- Documents Reminder -->
    <div class="docs-reminder">
      <h4>📁 Documents to Bring at the Time of Joining</h4>
      <ul>
        <li>10th &amp; 12th Mark Sheets (Original)</li>
        <li>Transfer Certificate (Original)</li>
        <li>Passport (Original)</li>
        <li>Community &amp; Birth Certificate</li>
        <li>Medical Fitness Certificate by DGS Approved Doctor</li>
        <li>15 copies of Passport Size Photo</li>
        <li>5 copies of Stamp Size Photo</li>
        <li>3 Attested Photocopies of all Academic Documents</li>
      </ul>
    </div>

    <!-- Important Notice -->
    <div class="alert">
      <strong>⚠ Important:</strong> Fees once paid will not be refunded under any circumstances.
      Disputes, if any, are subject to <strong>Tirunelveli Jurisdiction only</strong>.
    </div>

    <p style="font-size:14px;color:#3a4a5a;line-height:1.7;">
      For any queries, please contact us at
      <a href="mailto:info@jamsmarine.edu.in" style="color:#c0392b;font-weight:600;">info@jamsmarine.edu.in</a>
      or call <strong>+91-4639-253999</strong>. Please quote your reference number
      <strong>{{ $referenceNo }}</strong> in all communications.
    </p>
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>
      <strong style="color:#d4a843;">Jeyanthinather Academy of Marine Studies</strong><br>
      6/292, Marine Campus, Near Thisaiyanvilai, Arasoor Poochikadu<br>
      Thoothukudi (Dt) – 628 653, Tamil Nadu, India<br>
      Ph: <a href="tel:+914639253999">+91-4639-253999</a> &nbsp;|&nbsp;
      Fax: +91-4639-253005 &nbsp;|&nbsp;
      <a href="mailto:info@jamsmarine.edu.in">info@jamsmarine.edu.in</a>
    </p>
    <p class="social">⚓ Setting Sail for a Distinguished Maritime Career ⚓</p>
  </div>

</div>
</body>
</html>
