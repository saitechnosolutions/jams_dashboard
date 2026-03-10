<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>New Application – Admin Notification</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'Segoe UI', Arial, sans-serif; background: #eef2f7; color: #1a2744; }
  .wrapper { max-width: 680px; margin: 28px auto; background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 24px rgba(10,22,40,0.12); }

  /* Header */
  .header { background: linear-gradient(135deg, #0a1628, #0e3a6e); padding: 28px 36px; display: flex; align-items: center; gap: 18px; }
  .header-icon { font-size: 40px; }
  .header-text h1 { font-size: 17px; color: #d4a843; margin-bottom: 4px; }
  .header-text p { font-size: 12px; color: rgba(200,220,240,0.6); }
  .rope { height: 4px; background: repeating-linear-gradient(90deg, #d4a843 0px, #d4a843 8px, #f0c050 8px, #f0c050 16px, #c0392b 16px, #c0392b 24px, #fff 24px, #fff 32px); opacity: 0.55; }

  /* Alert banner */
  .new-app-banner { background: linear-gradient(135deg, #c0392b, #e74c3c); padding: 18px 36px; display: flex; align-items: center; gap: 14px; }
  .new-app-banner .icon { font-size: 28px; }
  .new-app-banner h2 { color: #fff; font-size: 17px; }
  .new-app-banner p { color: rgba(255,255,255,0.8); font-size: 12.5px; margin-top: 3px; }

  /* Body */
  .body { padding: 32px 36px; }

  /* Ref box */
  .ref-box { background: #f0f6ff; border: 2px solid #c2d8ed; border-left: 5px solid #0e3a6e; border-radius: 10px; padding: 16px 22px; margin-bottom: 26px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
  .ref-box .rl { font-size: 11px; color: #5a7a9a; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px; }
  .ref-box .rn { font-size: 22px; font-weight: 800; color: #c0392b; letter-spacing: 1.5px; }
  .ref-box .rt { font-size: 12.5px; color: #5a7a9a; }

  /* Section */
  .section { margin-bottom: 24px; }
  .section-header { background: #0e3a6e; color: white; padding: 10px 16px; border-radius: 8px 8px 0 0; font-size: 13px; font-weight: 700; letter-spacing: 0.5px; }
  .section-body { border: 1.5px solid #c2d8ed; border-top: none; border-radius: 0 0 8px 8px; overflow: hidden; }
  table.info-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
  table.info-table tr:nth-child(even) { background: #f7fafd; }
  table.info-table td { padding: 9px 16px; border-bottom: 1px solid #e8f0f8; vertical-align: top; }
  table.info-table tr:last-child td { border-bottom: none; }
  table.info-table td.tlabel { font-weight: 700; color: #0e3a6e; width: 40%; }
  table.info-table td.tvalue { color: #1a2744; }

  /* Marks table */
  table.marks-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  table.marks-table th { background: #1a5fa8; color: #fff; padding: 9px 12px; font-size: 12px; text-align: left; }
  table.marks-table td { padding: 8px 12px; border-bottom: 1px solid #e8f0f8; }
  table.marks-table tr:last-child td { border-bottom: none; }
  table.marks-table tr:nth-child(even) td { background: #f7fafd; }
  table.marks-table .rl { font-weight: 700; color: #0e3a6e; }

  /* Documents */
  .doc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
  .doc-item { padding: 9px 14px; border-bottom: 1px solid #e8f0f8; border-right: 1px solid #e8f0f8; font-size: 13px; display: flex; align-items: center; gap: 8px; }
  .doc-item:nth-child(even) { border-right: none; }
  .doc-item .tick { color: #27ae60; font-weight: 700; font-size: 15px; }
  .doc-item .cross { color: #c0392b; font-weight: 700; font-size: 15px; }
  .doc-name { color: #1a2744; }
  .doc-size { font-size: 11px; color: #7a9ab8; margin-left: auto; }

  /* CTA Button */
  .cta { text-align: center; margin: 28px 0; }
  .cta a { background: linear-gradient(135deg, #0e3a6e, #2176c7); color: #fff; text-decoration: none; padding: 14px 36px; border-radius: 10px; font-size: 15px; font-weight: 700; display: inline-block; letter-spacing: 0.5px; }

  /* Footer */
  .footer { background: #0a1628; padding: 20px 36px; text-align: center; }
  .footer p { font-size: 11.5px; color: rgba(200,220,240,0.5); line-height: 1.8; }
  .footer a { color: #d4a843; text-decoration: none; }
</style>
</head>
<body>
<div class="wrapper">

  <div class="header">
    <div class="header-icon">⚓</div>
    <div class="header-text">
      <h1>JAMS – Admissions Portal</h1>
      <p>Jeyanthinather Academy of Marine Studies &nbsp;·&nbsp; Internal Notification</p>
    </div>
  </div>
  <div class="rope"></div>

  <div class="new-app-banner">
    <div class="icon">📋</div>
    <div>
      <h2>New Application Received</h2>
      <p>Submitted on {{ $submittedAt }}</p>
    </div>
  </div>

  <div class="body">

    <!-- Reference -->
    <div class="ref-box">
      <div>
        <div class="rl">Reference Number</div>
        <div class="rn">{{ $referenceNo }}</div>
      </div>
      <div class="rt">
        Course(s): <strong>{{ $courses }}</strong><br>
        Status: <strong style="color:#2176c7;">● Submitted</strong>
      </div>
    </div>

    <!-- Contact Details -->
    @if($contact)
    <div class="section">
      <div class="section-header">👤 Contact Details</div>
      <div class="section-body">
        <table class="info-table">
          <tr><td class="tlabel">Full Name</td><td class="tvalue">{{ $contact->full_name }}</td></tr>
          <tr><td class="tlabel">Email</td><td class="tvalue">{{ $contact->email }}</td></tr>
          <tr><td class="tlabel">Mobile</td><td class="tvalue">{{ $contact->mobile }}</td></tr>
          <tr><td class="tlabel">Phone</td><td class="tvalue">{{ $contact->phone ?? '—' }}</td></tr>
          <tr><td class="tlabel">Address</td><td class="tvalue">{{ $contact->address }}, {{ $contact->pincode }}</td></tr>
        </table>
      </div>
    </div>
    @endif

    <!-- Personal Details -->
    @if($personal)
    <div class="section">
      <div class="section-header">🪪 Personal Details</div>
      <div class="section-body">
        <table class="info-table">
          <tr><td class="tlabel">Date of Birth</td><td class="tvalue">{{ $personal->formatted_dob }} &nbsp;({{ $personal->age_string }})</td></tr>
          <tr><td class="tlabel">Gender</td><td class="tvalue">{{ ucfirst($personal->gender) }}</td></tr>
          <tr><td class="tlabel">Blood Group</td><td class="tvalue">{{ $personal->blood_group ?? '—' }}</td></tr>
          <tr><td class="tlabel">Community / Caste</td><td class="tvalue">{{ $personal->community }} / {{ $personal->caste ?? '—' }}</td></tr>
          <tr><td class="tlabel">Religion</td><td class="tvalue">{{ $personal->religion ?? '—' }}</td></tr>
          <tr><td class="tlabel">Father / Guardian</td><td class="tvalue">{{ $personal->father_guardian_name }} ({{ $personal->father_occupation ?? '—' }})</td></tr>
          <tr><td class="tlabel">Mother</td><td class="tvalue">{{ $personal->mother_name }} ({{ $personal->mother_occupation ?? '—' }})</td></tr>
          <tr><td class="tlabel">Family Income p.a.</td><td class="tvalue">{{ $personal->family_income_per_annum ? '₹' . number_format($personal->family_income_per_annum) : '—' }}</td></tr>
          <tr><td class="tlabel">Candidate Mobile</td><td class="tvalue">{{ $personal->candidate_mobile }}</td></tr>
          <tr><td class="tlabel">Candidate Email</td><td class="tvalue">{{ $personal->candidate_email }}</td></tr>
        </table>
      </div>
    </div>
    @endif

    <!-- Education -->
    @if($education)
    <div class="section">
      <div class="section-header">🎓 Education Details</div>
      <div class="section-body">
        <table class="info-table">
          <tr><td class="tlabel">Qualification</td><td class="tvalue">{{ $education->education_qualification }}</td></tr>
          <tr><td class="tlabel">School / College</td><td class="tvalue">{{ $education->school_college_name }}</td></tr>
          <tr><td class="tlabel">Board / University</td><td class="tvalue">{{ $education->board_university_name }}</td></tr>
        </table>
      </div>
    </div>
    @endif

    <!-- Marks -->
    @if($marks->isNotEmpty())
    <div class="section">
      <div class="section-header">📊 Academic Marks</div>
      <div class="section-body">
        <table class="marks-table">
          <thead>
            <tr>
              <th>Qualification</th>
              <th>English %</th>
              <th>Total %</th>
              <th>EMS %</th>
              <th>PCM %</th>
            </tr>
          </thead>
          <tbody>
            @foreach($marks as $mark)
            <tr>
              <td class="rl">{{ $mark->level_label }}</td>
              <td>{{ $mark->english_percentage ?? '—' }}</td>
              <td>{{ $mark->total_percentage ?? '—' }}</td>
              <td>{{ $mark->ems_percentage ?? '—' }}</td>
              <td>{{ $mark->pcm_percentage ?? '—' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @endif

    <!-- Documents -->
    @if($documents->isNotEmpty())
    <div class="section">
      <div class="section-header">📁 Uploaded Documents</div>
      <div class="section-body">
        <div class="doc-grid">
          @foreach($documents as $doc)
          <div class="doc-item">
            <span class="tick">✔</span>
            <span class="doc-name">{{ $doc->document_label }}</span>
            <span class="doc-size">{{ $doc->file_size_human }}</span>
          </div>
          @endforeach
        </div>
      </div>
    </div>
    @endif

    <!-- CTA -->
    <div class="cta">
      <a href="{{ $adminUrl }}">View Full Application in Admin Panel →</a>
    </div>

    <p style="font-size:13px;color:#5a7a9a;text-align:center;line-height:1.7;">
      This is an automated notification from the JAMS Application Portal.<br>
      Please do not reply directly to this email.
    </p>

  </div>

  <div class="footer">
    <p>
      <strong style="color:#d4a843;">JAMS Admissions Portal</strong> &nbsp;·&nbsp;
      6/292, Marine Campus, Thoothukudi – 628 653<br>
      <a href="mailto:admissions@jamsmarine.edu.in">admissions@jamsmarine.edu.in</a> &nbsp;|&nbsp;
      <a href="tel:+914639253999">+91-4639-253999</a>
    </p>
  </div>

</div>
</body>
</html>
