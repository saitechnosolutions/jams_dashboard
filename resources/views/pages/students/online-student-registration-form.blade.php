{{-- resources/views/application/form.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

{{-- ① CSRF Meta Tag – required for every AJAX POST --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>JAMS – Student Application Form</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
{{-- ② Route URLs injected as JS variables via Blade --}}
<script>
  window.JAMS_ROUTES = {
    stepContact:     "{{ route('application.step.contact') }}",
    stepPersonal:    "{{ route('application.step.personal') }}",
    stepEducation:   "{{ route('application.step.education') }}",
    stepDeclaration: "{{ route('application.step.declaration') }}",
    stepDocuments:   "{{ route('application.step.documents') }}",
    submit:          "{{ route('application.submit') }}",
    successBase:     "{{ url('application/success') }}"
  };
</script>

<style>
:root {
  --ocean-deep:   #f0f6ff;
  --ocean-mid:    #ddeaf8;
  --ocean-blue:   #1a5fa8;
  --ocean-light:  #2e86c1;
  --wave:         #1976d2;
  --foam:         #e8f4fd;
  --coral:        #c0392b;
  --coral-light:  #e74c3c;
  --coral-soft:   #fdf0ef;
  --coral-mid:    #d44333;
  --gold:         #b8860b;
  --gold-light:   #d4a017;
  --white:        #ffffff;
  --off-white:    #f4f8fc;
  --border:       #c2d8ed;
  --text-main:    #0a1e3d;
  --text-muted:   #5a7a9a;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family: "Outfit", sans-serif;background:#edf4fc;color:var(--text-main);min-height:100vh;overflow-x:hidden}

/* ── Background: light sky gradient instead of dark ocean ── */
.ocean-bg{position:fixed;inset:0;z-index:0;background:linear-gradient(180deg,#ddeaf8 0%,#c8def5 50%,#b8d4f0 100%);overflow:hidden}
.wl{position:absolute;bottom:0;left:0;right:0;height:200px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 200'%3E%3Cpath fill='%231a5fa8' fill-opacity='0.10' d='M0,96L48,112C96,128,192,160,288,154.7C384,149,480,107,576,96C672,85,768,107,864,122.7C960,139,1056,149,1152,138.7C1248,128,1344,96,1392,80L1440,64L1440,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") no-repeat bottom;background-size:cover;animation:wm 8s ease-in-out infinite alternate}
.wl2{position:absolute;bottom:0;left:0;right:0;height:140px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 140'%3E%3Cpath fill='%232e86c1' fill-opacity='0.12' d='M0,64L60,74.7C120,85,240,107,360,101.3C480,96,600,64,720,58.7C840,53,960,75,1080,80C1200,85,1320,75,1380,69.3L1440,64L1440,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") no-repeat bottom;background-size:cover;animation:wm2 6s ease-in-out infinite alternate}
.bubbles{position:absolute;inset:0;overflow:hidden}
.bubble{position:absolute;border-radius:50%;background:rgba(26,95,168,0.06);animation:floatUp linear infinite}
@keyframes wm{from{transform:translateX(-18px)}to{transform:translateX(18px)}}
@keyframes wm2{from{transform:translateX(14px)}to{transform:translateX(-14px)}}
@keyframes floatUp{0%{transform:translateY(100vh) scale(0);opacity:0}10%{opacity:1}90%{opacity:.25}100%{transform:translateY(-80px) scale(1);opacity:0}}

/* ── Header: white with blue accent ── */
.header{position:relative;z-index:10;background:linear-gradient(135deg,#ffffff,#f0f6ff);border-bottom:2px solid rgba(26,95,168,.2);box-shadow:0 4px 24px rgba(26,95,168,.12)}
.rope-bar{height:5px;background:repeating-linear-gradient(90deg,var(--ocean-blue) 0px,var(--ocean-blue) 8px,var(--ocean-light) 8px,var(--ocean-light) 16px,var(--coral) 16px,var(--coral) 24px,var(--gold) 24px,var(--gold) 32px);opacity:.65}
.header-inner{max-width:980px;margin:0 auto;padding:26px 32px;display:flex;align-items:center;gap:22px}
.hlogo{width:250px;height:85px;flex-shrink:0;border-radius:10px;background-color:#fff;border:1px solid var(--border)}.hlogo svg{width:160px;height:76px}
.hlogo img{margin-top:14px}
.htext{flex:1}
.htext .htag{font-size:10px;letter-spacing:4px;text-transform:uppercase;color:var(--ocean-blue);font-family:'Cinzel',serif;margin-bottom:4px}
.htext h1{font-family: "Outfit", sans-serif;font-size:25px;font-weight:700;color:#b1050e;line-height:1.2;margin-bottom:4px}
.htext .hfull{font-size:11px;color:#b1050e;line-height:1.6;margin-bottom:3px}
.htext .haddr{font-size:10.5px;color:var(--text-muted)}
.iso-b{flex-shrink:0;background:#f0f6ff;border:1px solid rgba(26,95,168,.25);border-radius:10px;padding:10px 14px;text-align:center}
.iso-b .it{font-size:9px;color:var(--ocean-blue);letter-spacing:2px;text-transform:uppercase;font-weight:700}
.iso-b .in{font-family:'Cinzel',serif;font-size:15px;color:var(--text-main);display:block;margin-top:2px}
.iso-b .is{font-size:9px;color:var(--text-muted)}

/* ── Progress bar: light background ── */
.prog-wrap{position:relative;z-index:10;background:#ffffff;border-bottom:1px solid rgba(26,95,168,.15);box-shadow:0 2px 12px rgba(26,95,168,.08)}
.prog-inner{max-width:980px;margin:0 auto;padding:0 32px;display:flex;overflow-x:auto}
.step{flex:1;min-width:96px;padding:14px 8px;text-align:center;font-size:11.5px;font-weight:600;color:var(--text-muted);cursor:pointer;border-bottom:3px solid transparent;transition:all .3s;white-space:nowrap}
.step .sn{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;border:2px solid currentColor;font-size:11px;font-weight:700;margin-right:6px}
.step.active{color:var(--ocean-blue);border-bottom-color:var(--ocean-blue)}
.step.done{color:#27ae60;border-bottom-color:#27ae60}

/* ── Page wrapper ── */
.pw{position:relative;z-index:10;max-width:980px;margin:0 auto;padding:30px 22px 80px}

.stitle{display:flex;align-items:center;gap:14px;margin-bottom:18px}
.sicon{width:42px;height:42px;flex-shrink:0;background:linear-gradient(135deg,var(--ocean-blue),var(--ocean-light));border-radius:11px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 16px rgba(26,95,168,.25)}
.sicon svg{width:21px;height:21px;stroke:white;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.stitle h2{font-family:'Cinzel',serif;font-size:18px;color:var(--text-main)}
.stitle .tl{flex:1;height:1px;background:linear-gradient(90deg,rgba(26,95,168,.3),transparent)}

/* ── Card: white clean ── */
.card{background:#ffffff;border-radius:16px;box-shadow:0 4px 20px rgba(26,95,168,.10),0 0 0 1px rgba(26,95,168,.08);padding:28px 30px;margin-bottom:18px;position:relative;overflow:hidden}
.card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,var(--ocean-blue),var(--ocean-light),var(--coral),var(--gold))}

.g2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.g3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px}
.s2{grid-column:span 2}.s3{grid-column:span 3}

.field{display:flex;flex-direction:column;gap:5px}
.field label{font-size:11.5px;font-weight:700;color:var(--ocean-blue);text-transform:uppercase;letter-spacing:.7px}
.field label .req{color:var(--coral);margin-left:2px}
.field label small{font-weight:400;text-transform:none;letter-spacing:0;font-size:11px;color:var(--text-muted)}
.field input,.field select,.field textarea{width:100%;padding:11px 14px;background:var(--off-white);border:1.5px solid var(--border);border-radius:9px;font-family:'Nunito',sans-serif;font-size:14px;color:var(--text-main);transition:all .2s;outline:none}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--wave);background:#fff;box-shadow:0 0 0 3px rgba(25,118,210,.1)}
.field input.err,.field select.err{border-color:var(--coral);background:var(--coral-soft)}
.field .emsg{font-size:11px;color:var(--coral);display:none;font-weight:600}
.field.has-err .emsg{display:block}

.rrow{display:flex;flex-wrap:wrap;gap:8px}
.ritem{display:flex;align-items:center;gap:7px;padding:8px 14px;background:var(--off-white);border:1.5px solid var(--border);border-radius:8px;cursor:pointer;transition:all .2s;font-size:13.5px;user-select:none;font-weight:500}
.ritem:hover{border-color:var(--wave);background:var(--foam)}
.ritem input{accent-color:var(--coral);width:15px;height:15px;cursor:pointer}
.ritem.sel{border-color:var(--coral);background:var(--coral-soft);color:var(--coral);font-weight:700}

.photo-wrap{display:flex;flex-direction:column;align-items:center;gap:8px}
.photo-box{width:128px;height:158px;border:2.5px dashed var(--border);border-radius:13px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;cursor:pointer;transition:all .2s;background:var(--off-white);overflow:hidden;position:relative}
.photo-box:hover{border-color:var(--wave);background:var(--foam)}
.photo-box img{width:100%;height:100%;object-fit:cover;position:absolute}
.photo-box .ph-txt{font-size:11px;color:var(--text-muted);text-align:center;line-height:1.5;z-index:1;padding:0 8px}
.photo-box input{display:none}

.div{height:1px;background:linear-gradient(90deg,transparent,var(--border),transparent);margin:20px 0}

.mwrap{border-radius:11px;overflow:hidden;border:1.5px solid var(--border)}
.mtbl{width:100%;border-collapse:collapse;font-size:13px}
.mtbl thead tr{background:linear-gradient(135deg,var(--ocean-blue),var(--ocean-light))}
.mtbl th{padding:11px 12px;color:#fff;font-size:11.5px;font-weight:700;letter-spacing:.5px;text-align:left}
.mtbl td{padding:0;border-bottom:1px solid var(--border)}
.mtbl tr:last-child td{border-bottom:none}
.mtbl .rl{padding:10px 12px;font-weight:700;color:var(--ocean-blue);background:#f0f6fc;font-size:13px;border-right:1px solid var(--border)}
.mtbl td input{width:100%;padding:10px 11px;border:none;background:transparent;font-family:'Nunito',sans-serif;font-size:13px;color:var(--text-main);outline:none}
.mtbl td input:focus{background:#fef9f9}
.mtbl td.na{background:#f4f4f4}.mtbl td.na input{color:#bbb;cursor:not-allowed}

.decl{background:linear-gradient(135deg,#f0f6ff,#fff8f7);border:1.5px solid #c2d8ed;border-left:5px solid var(--ocean-blue);border-radius:11px;padding:20px 22px;font-size:13.5px;line-height:1.8;color:#2a3a4a}
.decl p{margin-bottom:11px}.decl p:last-child{margin-bottom:0}.decl strong{color:var(--ocean-blue)}

.sig-row{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:20px}
.sig-box{background:var(--off-white);border:1.5px dashed var(--border);border-radius:11px;padding:15px;text-align:center}
.sig-box .sl{font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:6px}
.sig-box .sline{height:54px;border-bottom:1.5px solid #ccc;margin:0 18px}
.sig-box .sn2{font-size:11px;color:var(--text-muted);margin-top:6px}

.docs-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(255px,1fr));gap:13px}
.dcard{border:1.5px solid var(--border);border-radius:13px;padding:15px;background:#ffffff;transition:all .2s;position:relative;overflow:hidden}
.dcard::before{content:'';position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg,var(--ocean-blue),var(--ocean-light))}
.dcard:hover{border-color:var(--wave);box-shadow:0 4px 18px rgba(26,95,168,.12)}
.dcard.upl{border-color:#27ae60;background:#f0fdf6}
.dcard.upl::before{background:linear-gradient(180deg,#27ae60,#2ecc71)}
.dcard .dn{font-size:13px;font-weight:700;color:var(--ocean-blue);margin-bottom:4px;padding-left:10px}
.dcard .dr{font-size:11px;color:var(--text-muted);padding-left:10px;margin-bottom:11px}
.rbadge{display:inline-block;font-size:10px;font-weight:700;padding:2px 7px;border-radius:20px;background:var(--coral-soft);color:var(--coral);border:1px solid rgba(192,57,43,.2)}
.obadge{display:inline-block;font-size:10px;font-weight:700;padding:2px 7px;border-radius:20px;background:#f0f6ff;color:var(--ocean-blue);border:1px solid rgba(26,95,168,.2)}
.uz{border:1.5px dashed #b0c8e0;border-radius:8px;padding:12px;text-align:center;cursor:pointer;transition:all .2s;background:#fff;position:relative;overflow:hidden}
.uz:hover{border-color:var(--wave);background:var(--foam)}
.uz input{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.uz .ui{color:var(--wave);margin-bottom:3px}
.uz .ut{font-size:12px;color:var(--text-muted);line-height:1.4}
.uz .us{font-size:10.5px;color:#aaa;margin-top:3px}
.fp{display:none;align-items:center;gap:9px;padding:7px 10px;background:#fff;border-radius:7px;border:1px solid #b8e0c8;margin-top:8px}
.fp.show{display:flex}
.fp .fi{color:#27ae60;flex-shrink:0}
.fp .fname{font-size:12px;color:#27ae60;font-weight:600;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.fp .frm{font-size:17px;color:var(--coral);cursor:pointer;background:none;border:none;padding:0;line-height:1;font-weight:700;flex-shrink:0}

/* ── Nav buttons ── */
.nav-btns{display:flex;justify-content:space-between;align-items:center;margin-top:26px;padding-top:20px;border-top:1px solid var(--border)}
.btn{padding:12px 26px;border-radius:10px;font-family:'Nunito',sans-serif;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;border:none;display:inline-flex;align-items:center;gap:8px}
.btn:disabled{opacity:.6;cursor:not-allowed;transform:none !important}
.btn-ocean{background:linear-gradient(135deg,var(--ocean-blue),var(--ocean-light));color:#fff;box-shadow:0 4px 20px rgba(26,95,168,.25)}
.btn-ocean:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 28px rgba(26,95,168,.35)}
.btn-ghost{background:#f0f6ff;color:var(--ocean-blue);border:1.5px solid rgba(26,95,168,.2)}
.btn-ghost:hover{background:#ddeaf8;color:var(--ocean-blue)}
.btn-coral{background:linear-gradient(135deg,var(--coral),var(--coral-light));color:#fff;box-shadow:0 4px 20px rgba(192,57,43,.3)}
.btn-coral:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 28px rgba(192,57,43,.4)}

.btn .spinner{width:16px;height:16px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;display:none}
.btn.loading .spinner{display:block}
.btn.loading .btn-label{display:none}
@keyframes spin{to{transform:rotate(360deg)}}

.page{display:none}
.page.active{display:block;animation:fs .38s ease}
@keyframes fs{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}

/* ── Toast ── */
.toast{position:fixed;bottom:26px;right:26px;padding:13px 20px;border-radius:11px;font-size:14px;font-weight:600;box-shadow:0 8px 32px rgba(26,95,168,.2);display:flex;align-items:center;gap:9px;transform:translateY(80px);opacity:0;transition:all .4s cubic-bezier(.34,1.56,.64,1);z-index:9999;max-width:380px}
.toast.show{transform:translateY(0);opacity:1}
.toast.terror{background:var(--coral);color:#fff}
.toast.tok{background:#27ae60;color:#fff}
.toast.tinfo{background:var(--ocean-blue);color:#fff}

/* ── Success card ── */
.succ-card{background:#ffffff;border-radius:18px;padding:56px 38px;text-align:center;box-shadow:0 8px 32px rgba(26,95,168,.12)}
.succ-icon{width:88px;height:88px;background:linear-gradient(135deg,var(--ocean-blue),var(--ocean-light));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 22px;box-shadow:0 8px 32px rgba(26,95,168,.3);animation:pulse 2s ease-in-out infinite}
@keyframes pulse{0%,100%{box-shadow:0 8px 32px rgba(26,95,168,.3)}50%{box-shadow:0 8px 48px rgba(26,95,168,.55),0 0 0 12px rgba(26,95,168,.07)}}
.succ-card h2{font-family:'Cinzel',serif;font-size:24px;color:var(--text-main);margin-bottom:11px}
.succ-card p{color:var(--text-muted);font-size:14.5px;line-height:1.7;max-width:420px;margin:0 auto 26px}
.ref-box{background:var(--off-white);border:1.5px solid var(--border);border-radius:13px;display:inline-block;padding:16px 34px;margin-bottom:28px}
.ref-box .rl{font-size:11px;color:var(--text-muted);letter-spacing:2px;text-transform:uppercase;margin-bottom:5px}
.ref-box .rn{font-family:'Cinzel',serif;font-size:22px;color:var(--coral);font-weight:700}

.agree-item{display:flex;align-items:center;gap:12px;padding:13px 16px;background:var(--foam);border:1.5px solid var(--border);border-radius:10px;cursor:pointer;font-size:13.5px;font-weight:600;color:var(--text-main);transition:all .2s;margin-top:18px}
.agree-item input{accent-color:var(--coral);width:17px;height:17px;cursor:pointer}
.agree-item.sel{border-color:var(--coral);background:var(--coral-soft)}

.server-err-box{background:var(--coral-soft);border:1.5px solid var(--coral);border-radius:10px;padding:12px 16px;font-size:13px;color:var(--coral);font-weight:700;margin-bottom:16px;display:none}
.server-err-box ul{padding-left:18px;margin-top:6px;font-weight:400}

@media(max-width:680px){
  .header-inner{padding:16px;flex-wrap:wrap;gap:14px}
  .htext h1{font-size:16px}
  .pw{padding:18px 12px 60px}
  .card{padding:16px 14px}
  .g2,.g3{grid-template-columns:1fr}
  .s2,.s3{grid-column:span 1}
  .sig-row{grid-template-columns:1fr}
  .docs-grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<div class="ocean-bg">
  <div class="wl"></div><div class="wl2"></div>
  <div class="bubbles" id="bubbles"></div>
</div>

{{-- ③ HEADER --}}
<div class="header">
  <div class="rope-bar"></div>
  <div class="header-inner">
    <div class="hlogo">
            <img src="/assets/images/logo.png" style="width:240px" class="img-fluid">
    </div>
    <div class="htext">
      <div class="htag">Form No: JAMS FM001A &nbsp;·&nbsp; Est. Since 2001</div>
      <h1>Jeyanthinather Academy of Marine Studies</h1>
      <div class="hfull">Approved by D.G. Shipping, Govt. of India &nbsp;·&nbsp; Approved to Alagappa University, Karaikudi</div>
      <div class="haddr">6/292, Marine Campus, Thoothukudi – 628 653, Tamil Nadu &nbsp;|&nbsp; Ph: +91-4639-253999 &nbsp;|&nbsp; info@jamsmarine.edu.in</div>
    </div>
    <div class="iso-b"><div class="it">ISO</div><span class="in">9001</span><div class="is">:2015 Certified</div></div>
  </div>
</div>

{{-- ④ PROGRESS --}}
<div class="prog-wrap">
  <div class="prog-inner">
    <div class="step active" id="tab1"><span class="sn">1</span>Application</div>
    <div class="step" id="tab2"><span class="sn">2</span>Personal</div>
    <div class="step" id="tab3"><span class="sn">3</span>Education</div>
    <div class="step" id="tab4"><span class="sn">4</span>Declaration</div>
    <div class="step" id="tab5"><span class="sn">5</span>Documents</div>
  </div>
</div>

<div class="pw">

{{-- ══════ PAGE 1 – APPLICATION ══════ --}}
<div class="page active" id="page1">
  <div class="stitle">
    <div class="sicon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
    <h2>Application Form</h2><div class="tl"></div>
  </div>

  {{-- Server error box for step 1 --}}
  <div class="server-err-box" id="sErr1"><strong>Please fix the following:</strong><ul id="sErrList1"></ul></div>

  <div class="card">
    <div style="display:flex;gap:22px;flex-wrap:wrap;align-items:flex-start;">
      <div style="flex:1;min-width:270px;">
        <div class="field" style="margin-bottom:15px;">
          <label>Candidate Full Name <span class="req">*</span><br><small>IN CAPITAL LETTERS – as per Board / University records</small></label>
          <input type="text" id="fn1" placeholder="E.G. ARJUN KUMAR SELVAM" oninput="this.value=this.value.toUpperCase()">
          <span class="emsg">Full name is required</span>
        </div>
        <div class="field" style="margin-bottom:15px;">
          <label>Address <span class="req">*</span></label>
          <textarea id="addr1" rows="3" placeholder="Door No., Street, Area, City..." style="resize:none;"></textarea>
          <span class="emsg">Address is required</span>
        </div>
        <div class="g2">
          <div class="field"><label>Pincode <span class="req">*</span></label><input type="text" id="pin1" placeholder="628653" maxlength="6"><span class="emsg">6-digit pincode</span></div>
          <div class="field"><label>Phone</label><input type="tel" id="ph1" placeholder="04639-253999"></div>
        </div>
        <div class="g2" style="margin-top:15px;">
          <div class="field"><label>Mobile <span class="req">*</span></label><input type="tel" id="mob1" placeholder="9876543210" maxlength="10"><span class="emsg">10-digit mobile required</span></div>
          <div class="field"><label>E-Mail <span class="req">*</span></label><input type="email" id="em1" placeholder="you@email.com"><span class="emsg">Valid email required</span></div>
        </div>
      </div>
      <div class="photo-wrap">
        <div style="font-size:11px;font-weight:700;color:var(--ocean-blue);text-transform:uppercase;letter-spacing:.7px;">Passport Photo <span style="color:var(--coral)">*</span></div>
        <div class="photo-box" id="pbox" onclick="document.getElementById('pInput').click()">
          <input type="file" id="pInput" accept="image/*" onchange="prevPhoto(this)">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2176c7" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5" fill="#2176c7"/><polyline points="21 15 16 10 5 21"/></svg>
          <span class="ph-txt">Click to upload<br><b>Passport photo</b></span>
        </div>
        <span id="pErr" style="font-size:11px;color:var(--coral);font-weight:600;display:none;">Photo required</span>
      </div>
    </div>
    <div class="div"></div>
    <div class="field" style="margin-bottom:15px;">
      <label>Course(s) Opted <span class="req">*</span></label>
      <div class="rrow" id="cg">
        <label class="ritem"><input type="checkbox" value="bsc"> B.Sc., Nautical Science</label>
        <label class="ritem"><input type="checkbox" value="gp"> GP Rating</label>
        <label class="ritem"><input type="checkbox" value="other"> Other Course</label>
      </div>
      <span id="cErr" class="emsg" style="display:none;">Select at least one course</span>
    </div>
    <div id="ocf" style="display:none;margin-bottom:15px;"><div class="field"><label>Other Course Name</label><input type="text" id="oc" placeholder="Specify course name"></div></div>
    <div class="field">
      <label>How Did You Know About the College?</label>
      <div class="rrow">
        <label class="ritem"><input type="radio" name="ref" value="friend"> Friend/Family</label>
        <label class="ritem"><input type="radio" name="ref" value="news"> Newspaper</label>
        <label class="ritem"><input type="radio" name="ref" value="net"> Internet</label>
        <label class="ritem"><input type="radio" name="ref" value="board"> Notice Board</label>
        <label class="ritem"><input type="radio" name="ref" value="other"> Other</label>
      </div>
    </div>
  </div>
  <div class="nav-btns">
    <div></div>
    {{-- ⑤ Next button calls API step 1 --}}
    <button class="btn btn-ocean" id="btn1" onclick="submitStep1()">
      <span class="btn-label">Next: Personal Details <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
      <span class="spinner"></span>
    </button>
  </div>
</div>

{{-- ══════ PAGE 2 – PERSONAL ══════ --}}
<div class="page" id="page2">
  <div class="stitle">
    <div class="sicon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
    <h2>Candidate Personal Details</h2><div class="tl"></div>
  </div>
  <div class="server-err-box" id="sErr2"><strong>Please fix the following:</strong><ul id="sErrList2"></ul></div>
  <div class="card">
    <div class="field" style="margin-bottom:15px;">
      <label>Candidate Full Name <span class="req">*</span><br><small>IN CAPITAL LETTERS</small></label>
      <input type="text" id="fn2" placeholder="E.G. ARJUN KUMAR SELVAM" oninput="this.value=this.value.toUpperCase()">
      <span class="emsg">Full name is required</span>
    </div>
    <div class="g3" style="margin-bottom:15px;">
      <div class="field"><label>Date of Birth <span class="req">*</span></label><input type="date" id="dob"><span class="emsg">Required</span></div>
      <div class="field"><label>Gender <span class="req">*</span></label><div class="rrow"><label class="ritem"><input type="radio" name="gen" value="male"> Male</label><label class="ritem"><input type="radio" name="gen" value="female"> Female</label></div><span id="genErr" class="emsg" style="display:none;">Select gender</span></div>
      <div class="field"><label>Blood Group</label><select id="bg"><option value="">Select</option><option>A+</option><option>A-</option><option>B+</option><option>B-</option><option>O+</option><option>O-</option><option>AB+</option><option>AB-</option></select></div>
    </div>
    <div class="g3" style="margin-bottom:15px;">
      <div class="field"><label>Mother Tongue <span class="req">*</span></label><input type="text" id="mt" placeholder="e.g. Tamil"><span class="emsg">Required</span></div>
      <div class="field"><label>Place of Birth <span class="req">*</span></label><input type="text" id="pob" placeholder="City / Town"><span class="emsg">Required</span></div>
      <div class="field"><label>Religion</label><input type="text" id="rel" placeholder="e.g. Hindu"></div>
    </div>
    <div class="g2" style="margin-bottom:15px;">
      <div class="field"><label>Community <span class="req">*</span></label><select id="comm"><option value="">Select</option><option>OC</option><option>BC</option><option>MBC</option><option>SC</option><option>ST</option><option>Others</option></select><span class="emsg">Select community</span></div>
      <div class="field"><label>Caste</label><input type="text" id="caste" placeholder="Enter caste"></div>
    </div>
    <div class="div"></div>
    <div class="g2" style="margin-bottom:15px;">
      <div class="field"><label>Father / Guardian Name <span class="req">*</span></label><input type="text" id="fn_f" placeholder="Full name"><span class="emsg">Required</span></div>
      <div class="field"><label>Father's Occupation</label><input type="text" id="fo" placeholder="Occupation"></div>
    </div>
    <div class="g2" style="margin-bottom:15px;">
      <div class="field"><label>Mother Name <span class="req">*</span></label><input type="text" id="mn" placeholder="Full name"><span class="emsg">Required</span></div>
      <div class="field"><label>Mother's Occupation</label><input type="text" id="mo" placeholder="Occupation"></div>
    </div>
    <div class="g3" style="margin-bottom:15px;">
      <div class="field"><label>Citizen of India? <span class="req">*</span></label><div class="rrow"><label class="ritem"><input type="radio" name="cit" value="1"> Yes</label><label class="ritem"><input type="radio" name="cit" value="0"> No</label></div><span id="citErr" class="emsg" style="display:none;">Required</span></div>
      <div class="field s2"><label>Family Income per Annum (₹)</label><input type="number" id="fi" placeholder="e.g. 250000" min="0"></div>
    </div>
    <div class="field" style="margin-bottom:15px;"><label>Permanent Address <span class="req">*</span></label><textarea id="addr2" rows="3" style="resize:none;" placeholder="Door No., Street, Area, District..."></textarea><span class="emsg">Address is required</span></div>
    <div class="g3" style="margin-bottom:15px;">
      <div class="field"><label>Pin Code <span class="req">*</span></label><input type="text" id="pin2" placeholder="628653" maxlength="6"><span class="emsg">6-digit pincode</span></div>
      <div class="field"><label>Home Phone</label><input type="tel" id="hph" placeholder="Landline"></div>
      <div class="field"><label>Father's Mobile</label><input type="tel" id="fmob" placeholder="10-digit" maxlength="10"></div>
    </div>
    <div class="g3">
      <div class="field"><label>Mother's Mobile</label><input type="tel" id="mmob" placeholder="10-digit" maxlength="10"></div>
      <div class="field"><label>Candidate Mobile <span class="req">*</span></label><input type="tel" id="cmob" placeholder="10-digit" maxlength="10"><span class="emsg">Valid mobile required</span></div>
      <div class="field"><label>Candidate Email <span class="req">*</span></label><input type="email" id="cem" placeholder="you@email.com"><span class="emsg">Valid email required</span></div>
    </div>
  </div>
  <div class="nav-btns">
    <button class="btn btn-ghost" onclick="prevPage(2)"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg> Back</button>
    <button class="btn btn-ocean" id="btn2" onclick="submitStep2()">
      <span class="btn-label">Next: Education <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
      <span class="spinner"></span>
    </button>
  </div>
</div>

{{-- ══════ PAGE 3 – EDUCATION ══════ --}}
<div class="page" id="page3">
  <div class="stitle">
    <div class="sicon"><svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></div>
    <h2>Educational Details</h2><div class="tl"></div>
  </div>
  <div class="server-err-box" id="sErr3"><strong>Please fix the following:</strong><ul id="sErrList3"></ul></div>
  <div class="card">
    <div class="g2" style="margin-bottom:15px;">
      <div class="field"><label>Education Qualification <span class="req">*</span></label><input type="text" id="eq" placeholder="e.g. Higher Secondary (12th)"><span class="emsg">Required</span></div>
      <div class="field"><label>School / College Name <span class="req">*</span></label><input type="text" id="scn" placeholder="Institution name"><span class="emsg">Required</span></div>
    </div>
    <div class="field" style="margin-bottom:20px;"><label>Board / University Name <span class="req">*</span></label><input type="text" id="bun" placeholder="e.g. Tamil Nadu State Board"><span class="emsg">Required</span></div>
    <div style="font-size:12px;font-weight:700;color:var(--ocean-blue);text-transform:uppercase;letter-spacing:.7px;margin-bottom:9px;">Academic Marks</div>
    <div class="mwrap">
      <table class="mtbl">
        <thead><tr><th style="width:130px;">Qualification</th><th>% in English</th><th>Total %</th><th>EMS % (10th)</th><th>PCM % (12th)</th></tr></thead>
        <tbody>
          <tr><td class="rl">10th Std</td><td><input type="number" id="e10e" placeholder="–" min="0" max="100"></td><td><input type="number" id="e10t" placeholder="–" min="0" max="100"></td><td><input type="number" id="e10ems" placeholder="–" min="0" max="100"></td><td class="na"><input type="number" disabled placeholder="N/A"></td></tr>
          <tr><td class="rl">12th Std</td><td><input type="number" id="e12e" placeholder="–" min="0" max="100"></td><td><input type="number" id="e12t" placeholder="–" min="0" max="100"></td><td class="na"><input type="number" disabled placeholder="N/A"></td><td><input type="number" id="e12p" placeholder="–" min="0" max="100"></td></tr>
          <tr><td class="rl">ITI/NCVT</td><td><input type="number" id="eitie" placeholder="–" min="0" max="100"></td><td><input type="number" id="eitit" placeholder="–" min="0" max="100"></td><td class="na"><input type="number" disabled placeholder="N/A"></td><td class="na"><input type="number" disabled placeholder="N/A"></td></tr>
          <tr><td class="rl">Degree</td><td><input type="number" id="edege" placeholder="–" min="0" max="100"></td><td><input type="number" id="edegt" placeholder="–" min="0" max="100"></td><td class="na"><input type="number" disabled placeholder="N/A"></td><td class="na"><input type="number" disabled placeholder="N/A"></td></tr>
        </tbody>
      </table>
    </div>
  </div>
  <div class="nav-btns">
    <button class="btn btn-ghost" onclick="prevPage(3)"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg> Back</button>
    <button class="btn btn-ocean" id="btn3" onclick="submitStep3()">
      <span class="btn-label">Next: Declaration <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
      <span class="spinner"></span>
    </button>
  </div>
</div>

{{-- ══════ PAGE 4 – DECLARATION ══════ --}}
<div class="page" id="page4">
  <div class="stitle">
    <div class="sicon"><svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
    <h2>Declaration</h2><div class="tl"></div>
  </div>
  <div class="server-err-box" id="sErr4"><strong>Please fix the following:</strong><ul id="sErrList4"></ul></div>
  <div class="card">
    <div class="decl">
      <p>I hereby declare that to the best of my knowledge the particulars given above are true. As a part of the academic course, when I undergo practical training, if any untoward incident occurs to the safety of my personal life, the institution or any other organization involved is not liable for any eventuality.</p>
      <p>I am aware of the consequence under prohibition of <strong>Ragging Act</strong>. I assign that I shall not indulge in any ragging activities.</p>
      <p>I also agree to sign the <strong>Memorandum of Understanding</strong> with the Institution and abide by the conditions laid in the Memorandum of Understanding of College Campus and Hostel Rules.</p>
      <p>Further, I declare that I am medically fit to do this course and also I am aware and agreeing that fees once paid will not be refunded at any circumstances by the Institution.</p>
      <p>I declare that if I discontinue the course due to my own fault or due to any other reason whatsoever I will pay the entire course fee.</p>
    </div>
    <div class="g2" style="margin-top:20px;">
      <div class="field"><label>Date <span class="req">*</span></label><input type="date" id="dd"><span class="emsg">Date required</span></div>
      <div class="field"><label>Place <span class="req">*</span></label><input type="text" id="dp" placeholder="City / Town"><span class="emsg">Place required</span></div>
    </div>
    <div class="sig-row">
      <div class="sig-box"><div class="sl">Signature of Candidate</div><div class="sline"></div><div class="sn2">(Candidate's Name)</div></div>
      <div class="sig-box"><div class="sl">Signature of Parent / Guardian</div><div class="sline"></div><div class="sn2">(Parent / Guardian's Name)</div></div>
    </div>
    <label class="agree-item" id="agLbl"><input type="checkbox" id="agCk" onchange="this.closest('.agree-item').classList.toggle('sel',this.checked)">I have read and agree to the above declaration. <span style="color:var(--coral)">*</span></label>
    <span id="agErr" style="font-size:11px;color:var(--coral);font-weight:600;display:none;margin-top:5px;">You must agree to proceed</span>
  </div>
  <div class="nav-btns">
    <button class="btn btn-ghost" onclick="prevPage(4)"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg> Back</button>
    <button class="btn btn-ocean" id="btn4" onclick="submitStep4()">
      <span class="btn-label">Next: Documents <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></span>
      <span class="spinner"></span>
    </button>
  </div>
</div>

{{-- ══════ PAGE 5 – DOCUMENTS ══════ --}}
<div class="page" id="page5">
  <div class="stitle">
    <div class="sicon"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg></div>
    <h2>Document Upload</h2><div class="tl"></div>
  </div>
  <div class="server-err-box" id="sErr5"><strong>Please fix the following:</strong><ul id="sErrList5"></ul></div>
  <div style="background:rgba(13,35,71,.82);backdrop-filter:blur(8px);border:1px solid rgba(33,118,199,.35);border-radius:12px;padding:14px 18px;margin-bottom:16px;display:flex;align-items:center;gap:12px;">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <div style="font-size:13px;color:rgba(200,220,240,.85);line-height:1.65;">Accepted: <strong style="color:var(--gold)">PDF, JPG, PNG</strong> · Max <strong style="color:var(--gold)">5MB</strong> per file. &nbsp;<span style="color:var(--coral);font-weight:700;">Red = Required</span> &nbsp;|&nbsp; <span style="color:#7ab8e8;font-weight:700;">Blue = Optional</span></div>
  </div>
  <div class="docs-grid" id="docsGrid">
    {{-- Required --}}
    @php
    $requiredDocs = [
      ['id'=>'0','type'=>'10th_marksheet','label'=>'10th Mark Sheet','req'=>true,'accept'=>'.pdf,.jpg,.jpeg,.png'],
      ['id'=>'1','type'=>'12th_marksheet','label'=>'12th Mark Sheet','req'=>true,'accept'=>'.pdf,.jpg,.jpeg,.png'],
      ['id'=>'2','type'=>'transfer_certificate','label'=>'Transfer Certificate','req'=>true,'accept'=>'.pdf,.jpg,.jpeg,.png'],
      ['id'=>'3','type'=>'passport','label'=>'Passport','req'=>true,'accept'=>'.pdf,.jpg,.jpeg,.png'],
      ['id'=>'4','type'=>'community_certificate','label'=>'Community Certificate','req'=>true,'accept'=>'.pdf,.jpg,.jpeg,.png'],
      ['id'=>'5','type'=>'birth_certificate','label'=>'Birth Certificate','req'=>true,'accept'=>'.pdf,.jpg,.jpeg,.png'],
      ['id'=>'6','type'=>'medical_fitness_certificate','label'=>'Medical Fitness Certificate','req'=>true,'accept'=>'.pdf,.jpg,.jpeg,.png','note'=>'DGS Approved Doctor'],
      ['id'=>'7','type'=>'passport_size_photo','label'=>'Passport Size Photos','req'=>true,'accept'=>'.jpg,.jpeg,.png','note'=>'15 copies at joining'],
      ['id'=>'8','type'=>'diploma_marksheet','label'=>'Diploma Marksheet','req'=>false,'accept'=>'.pdf,.jpg,.jpeg,.png','note'=>'Consolidated'],
      ['id'=>'9','type'=>'degree_marksheet','label'=>'Degree Marksheet','req'=>false,'accept'=>'.pdf,.jpg,.jpeg,.png','note'=>'Consolidated'],
      ['id'=>'10','type'=>'provisional_degree_certificate','label'=>'Provisional / Degree Certificate','req'=>false,'accept'=>'.pdf,.jpg,.jpeg,.png'],
      ['id'=>'11','type'=>'stamp_size_photo','label'=>'Stamp Size Photos','req'=>false,'accept'=>'.jpg,.jpeg,.png','note'=>'5 copies at joining'],
    ];
    @endphp

    @foreach($requiredDocs as $doc)
    <div class="dcard" id="dc{{ $doc['id'] }}">
      <div class="dn">{{ $doc['label'] }}</div>
      <div class="dr">
        @if($doc['req'])
          <span class="rbadge">Required</span>
        @else
          <span class="obadge">Optional</span>
        @endif
        @isset($doc['note'])
          <span style="font-size:10.5px;color:var(--text-muted);margin-left:4px;">{{ $doc['note'] }}</span>
        @endisset
      </div>
      <div class="uz">
        <input type="file" id="df{{ $doc['id'] }}" accept="{{ $doc['accept'] }}" onchange="fsel(this,'dc{{ $doc['id'] }}')">
        <div class="ui"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg></div>
        <div class="ut">Click or drag to upload</div>
        <div class="us">{{ strtoupper(str_replace('.','',$doc['accept'])) }} · Max 5MB</div>
      </div>
      <div class="fp" id="fp{{ $doc['id'] }}">
        <div class="fi"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg></div>
        <div class="fname" id="fn{{ $doc['id'] }}"></div>
        <button class="frm" onclick="rfile('dc{{ $doc['id'] }}','df{{ $doc['id'] }}')">×</button>
      </div>
    </div>
    @endforeach
  </div>

  <div id="dErr" style="display:none;background:var(--coral-soft);border:1.5px solid var(--coral);border-radius:10px;padding:12px 16px;font-size:13px;font-weight:700;color:var(--coral);margin-top:14px;">⚠ Please upload all required documents before submitting.</div>

  <div class="card" style="margin-top:16px;">
    <div class="field"><label>Remarks / Additional Notes</label><textarea id="rmk" rows="3" placeholder="Any additional remarks..." style="resize:none;"></textarea></div>
  </div>

  <div style="background:rgba(13,35,71,.84);backdrop-filter:blur(10px);border-radius:13px;padding:18px 22px;margin-top:6px;border:1px solid rgba(33,118,199,.28);">
    <div style="font-family:'Cinzel',serif;font-size:13.5px;color:var(--gold);margin-bottom:11px;">⚠ Important Notes</div>
    <div style="font-size:13px;color:rgba(200,220,240,.78);line-height:1.85;">
      <div>1. Original documents must be submitted at the time of joining.</div>
      <div>2. 3 attested photocopies of each Academic Document are required.</div>
      <div>3. Disputes, if any, are subject to <strong style="color:var(--gold)">Tirunelveli Jurisdiction only</strong>.</div>
    </div>
  </div>

  <div class="nav-btns">
    <button class="btn btn-ghost" onclick="prevPage(5)"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg> Back</button>
    <button class="btn btn-coral" id="btn5" onclick="submitFinal()">
      <span class="btn-label"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Submit Application</span>
      <span class="spinner"></span>
    </button>
  </div>
</div>

{{-- ══════ PAGE 6 – SUCCESS ══════ --}}
<div class="page" id="page6">
  <div class="succ-card">
    <div class="succ-icon"><svg width="46" height="46" viewBox="0 0 80 80" fill="none"><circle cx="40" cy="20" r="5" stroke="white" stroke-width="2.5" fill="none"/><line x1="40" y1="25" x2="40" y2="57" stroke="white" stroke-width="3"/><line x1="25" y1="34" x2="55" y2="34" stroke="white" stroke-width="3"/><path d="M25 52 Q21 60 31 62 Q37 64 40 58" stroke="white" stroke-width="2.5" fill="none" stroke-linecap="round"/><path d="M55 52 Q59 60 49 62 Q43 64 40 58" stroke="white" stroke-width="2.5" fill="none" stroke-linecap="round"/></svg></div>
    <h2>Application Submitted Successfully!</h2>
    <p>Your application has been received. A confirmation email has been sent to your registered email address. Our admissions team will contact you shortly.</p>
    <div class="ref-box"><div class="rl">Application Reference Number</div><div class="rn" id="refNo"></div></div><br>
    <button class="btn btn-ocean" onclick="window.print()"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>Print Application</button>
  </div>
</div>

</div>{{-- /pw --}}
<div class="toast" id="toast"></div>

<script>
// ─────────────────────────────────────────────────────────────────────────────
// ⑥  CSRF helper – reads the meta tag for every fetch() POST
// ─────────────────────────────────────────────────────────────────────────────
const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// ─────────────────────────────────────────────────────────────────────────────
// State
// ─────────────────────────────────────────────────────────────────────────────
let cur = 1;
let appId = null;   // filled after step 1 succeeds

// ─────────────────────────────────────────────────────────────────────────────
// Bubbles
// ─────────────────────────────────────────────────────────────────────────────
const bc = document.getElementById('bubbles');
for (let i = 0; i < 16; i++) {
  const b = document.createElement('div'); b.className = 'bubble';
  const s = Math.random()*55+10;
  b.style.cssText=`width:${s}px;height:${s}px;left:${Math.random()*100}%;animation-duration:${Math.random()*18+14}s;animation-delay:${Math.random()*10}s;`;
  bc.appendChild(b);
}

// ─────────────────────────────────────────────────────────────────────────────
// Radio / Checkbox highlight
// ─────────────────────────────────────────────────────────────────────────────
document.querySelectorAll('.ritem').forEach(item => {
  const inp = item.querySelector('input');
  item.addEventListener('click', () => {
    if (inp.type === 'radio') {
      document.querySelectorAll(`.ritem input[name="${inp.name}"]`).forEach(r => r.closest('.ritem').classList.remove('sel'));
      item.classList.add('sel');
    } else {
      setTimeout(() => item.classList.toggle('sel', inp.checked), 0);
    }
  });
});

// Other course toggle
document.querySelectorAll('#cg input').forEach(cb => {
  cb.addEventListener('change', () => {
    document.getElementById('ocf').style.display =
      document.querySelector('#cg input[value="other"]').checked ? 'block' : 'none';
  });
});

// Photo preview
function prevPhoto(input) {
  if (!input.files.length) return;
  const r = new FileReader();
  r.onload = e => {
    const box = document.getElementById('pbox');
    let img = box.querySelector('img');
    if (!img) { img = document.createElement('img'); box.appendChild(img); }
    img.src = e.target.result;
    box.querySelector('.ph-txt').style.display = 'none';
    box.querySelector('svg').style.display = 'none';
  };
  r.readAsDataURL(input.files[0]);
}

// Doc upload cards
function fsel(input, cardId) {
  if (!input.files.length) return;
  const file = input.files[0];
  if (file.size > 5 * 1024 * 1024) { showToast('File exceeds 5MB limit.', 'terror'); input.value = ''; return; }
  const idx = cardId.replace('dc', '');
  document.getElementById('fn' + idx).textContent = file.name;
  document.getElementById('fp' + idx).classList.add('show');
  document.getElementById(cardId).classList.add('upl');
}
function rfile(cardId, inputId) {
  const idx = cardId.replace('dc', '');
  document.getElementById(inputId).value = '';
  document.getElementById('fp' + idx).classList.remove('show');
  document.getElementById('fn' + idx).textContent = '';
  document.getElementById(cardId).classList.remove('upl');
}

// ─────────────────────────────────────────────────────────────────────────────
// Toast
// ─────────────────────────────────────────────────────────────────────────────
function showToast(msg, type) {
  const t = document.getElementById('toast');
  t.textContent = msg; t.className = `toast ${type} show`;
  setTimeout(() => t.classList.remove('show'), 4000);
}

// ─────────────────────────────────────────────────────────────────────────────
// UI helpers
// ─────────────────────────────────────────────────────────────────────────────
function vl(id)  { return (document.getElementById(id)?.value || '').trim(); }
function sE(id, msg) {
  const el = document.getElementById(id); if (!el) return;
  el.classList.add('err');
  const f = el.closest('.field');
  if (f) { f.classList.add('has-err'); if (msg) { const em = f.querySelector('.emsg'); if (em) em.textContent = msg; } }
}
function cE(id) {
  const el = document.getElementById(id); if (!el) return;
  el.classList.remove('err');
  const f = el.closest('.field'); if (f) f.classList.remove('has-err');
}

function setLoading(btnId, on) {
  const b = document.getElementById(btnId);
  b.disabled = on;
  b.classList.toggle('loading', on);
}

// Show server-side errors from Laravel 422 response
function showServerErrors(step, errors) {
  const box  = document.getElementById('sErr' + step);
  const list = document.getElementById('sErrList' + step);
  list.innerHTML = '';
  Object.values(errors).flat().forEach(msg => {
    const li = document.createElement('li'); li.textContent = msg; list.appendChild(li);
  });
  box.style.display = 'block';
  box.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
function hideServerErrors(step) {
  document.getElementById('sErr' + step).style.display = 'none';
}

// ─────────────────────────────────────────────────────────────────────────────
// Navigation
// ─────────────────────────────────────────────────────────────────────────────
function goTo(n) {
  document.getElementById(`page${cur}`).classList.remove('active');
  document.getElementById(`page${n}`).classList.add('active');
  document.querySelectorAll('.step').forEach((s, i) => {
    s.classList.remove('active', 'done');
    if (i + 1 < n)  s.classList.add('done');
    if (i + 1 === n) s.classList.add('active');
  });
  cur = n;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
function prevPage(n) { goTo(n - 1); }

// ─────────────────────────────────────────────────────────────────────────────
// Client-side validators (fast pre-check before hitting API)
// ─────────────────────────────────────────────────────────────────────────────
function v1() {
  let ok = true;
  if (!vl('fn1'))  { sE('fn1','Full name required'); ok=false; } else cE('fn1');
  if (!vl('addr1')){ sE('addr1','Address required'); ok=false; } else cE('addr1');
  if (!/^\d{6}$/.test(vl('pin1'))) { sE('pin1','6-digit pincode'); ok=false; } else cE('pin1');
  if (!/^\d{10}$/.test(vl('mob1'))){ sE('mob1','10-digit mobile'); ok=false; } else cE('mob1');
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(vl('em1'))){ sE('em1','Valid email'); ok=false; } else cE('em1');
  const ck = [...document.querySelectorAll('#cg input')].some(c => c.checked);
  document.getElementById('cErr').style.display = ck ? 'none' : 'block'; if (!ck) ok = false;
  const ph = document.getElementById('pInput').files.length > 0;
  document.getElementById('pErr').style.display = ph ? 'none' : 'block'; if (!ph) ok = false;
  return ok;
}
function v2() {
  let ok = true;
  if (!vl('fn2')) { sE('fn2'); ok=false; } else cE('fn2');
  if (!vl('dob')) { sE('dob'); ok=false; } else cE('dob');
  if (!document.querySelector('input[name="gen"]:checked')) { document.getElementById('genErr').style.display='block'; ok=false; } else document.getElementById('genErr').style.display='none';
  if (!vl('mt'))  { sE('mt');  ok=false; } else cE('mt');
  if (!vl('pob')) { sE('pob'); ok=false; } else cE('pob');
  if (!vl('comm')){ sE('comm'); ok=false;} else cE('comm');
  if (!vl('fn_f')){ sE('fn_f'); ok=false;} else cE('fn_f');
  if (!vl('mn'))  { sE('mn');   ok=false;} else cE('mn');
  if (!document.querySelector('input[name="cit"]:checked')) { document.getElementById('citErr').style.display='block'; ok=false; } else document.getElementById('citErr').style.display='none';
  if (!vl('addr2')){ sE('addr2'); ok=false;} else cE('addr2');
  if (!/^\d{6}$/.test(vl('pin2')))  { sE('pin2'); ok=false; } else cE('pin2');
  if (!/^\d{10}$/.test(vl('cmob'))) { sE('cmob'); ok=false; } else cE('cmob');
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(vl('cem'))){ sE('cem'); ok=false; } else cE('cem');
  return ok;
}
function v3() {
  let ok = true;
  if (!vl('eq'))  { sE('eq');  ok=false; } else cE('eq');
  if (!vl('scn')) { sE('scn'); ok=false; } else cE('scn');
  if (!vl('bun')) { sE('bun'); ok=false; } else cE('bun');
  return ok;
}
function v4() {
  let ok = true;
  if (!vl('dd')) { sE('dd'); ok=false; } else cE('dd');
  if (!vl('dp')) { sE('dp'); ok=false; } else cE('dp');
  const ag = document.getElementById('agCk').checked;
  document.getElementById('agErr').style.display = ag ? 'none' : 'block'; if (!ag) ok = false;
  return ok;
}
function v5() {
  const req = ['df0','df1','df2','df3','df4','df5','df6','df7'];
  const ok = req.every(id => document.getElementById(id).files.length > 0);
  document.getElementById('dErr').style.display = ok ? 'none' : 'block';
  return ok;
}

// ─────────────────────────────────────────────────────────────────────────────
// ⑦  STEP 1  →  POST /application/step/contact
// ─────────────────────────────────────────────────────────────────────────────
async function submitStep1() {
  if (!v1()) { showToast('Please fill all required fields.', 'terror'); return; }
  hideServerErrors(1);
  setLoading('btn1', true);

  const fd = new FormData();
  fd.append('full_name',            vl('fn1'));
  fd.append('address',              vl('addr1'));
  fd.append('pincode',              vl('pin1'));
  fd.append('phone',                vl('ph1'));
  fd.append('mobile',               vl('mob1'));
  fd.append('email',                vl('em1'));
  fd.append('course_bsc_nautical',  document.querySelector('#cg input[value="bsc"]').checked  ? '1' : '0');
  fd.append('course_gp_rating',     document.querySelector('#cg input[value="gp"]').checked   ? '1' : '0');
  fd.append('course_other',         document.querySelector('#cg input[value="other"]').checked ? '1' : '0');
  fd.append('course_other_name',    vl('oc'));
  const refEl = document.querySelector('input[name="ref"]:checked');
  fd.append('referral_source',      refEl ? refEl.value : '');
  fd.append('passport_photo',       document.getElementById('pInput').files[0]);

  try {
    const res  = await fetch(window.JAMS_ROUTES.stepContact, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: fd
    });
    const data = await res.json();

    if (res.ok && data.success) {
      appId = data.application_id;   // 🔑 store application_id for all future steps
      showToast('Contact details saved ✓', 'tok');
      goTo(2);
    } else if (res.status === 422) {
      showServerErrors(1, data.errors);
      showToast('Please fix the errors above.', 'terror');
    } else {
      showToast(data.message || 'Server error. Try again.', 'terror');
    }
  } catch (e) {
    showToast('Network error. Please try again.', 'terror');
  } finally {
    setLoading('btn1', false);
  }
}

// ─────────────────────────────────────────────────────────────────────────────
// ⑧  STEP 2  →  POST /application/step/personal
// ─────────────────────────────────────────────────────────────────────────────
async function submitStep2() {
  if (!v2()) { showToast('Please fill all required fields.', 'terror'); return; }
  hideServerErrors(2);
  setLoading('btn2', true);

  const fd = new FormData();
  fd.append('application_id',          appId);
  fd.append('full_name',               vl('fn2'));
  fd.append('date_of_birth',           vl('dob'));
  fd.append('gender',                  document.querySelector('input[name="gen"]:checked')?.value || '');
  fd.append('blood_group',             vl('bg'));
  fd.append('mother_tongue',           vl('mt'));
  fd.append('place_of_birth',          vl('pob'));
  fd.append('religion',                vl('rel'));
  fd.append('community',               vl('comm'));
  fd.append('caste',                   vl('caste'));
  fd.append('father_guardian_name',    vl('fn_f'));
  fd.append('father_occupation',       vl('fo'));
  fd.append('mother_name',             vl('mn'));
  fd.append('mother_occupation',       vl('mo'));
  fd.append('is_indian_citizen',       document.querySelector('input[name="cit"]:checked')?.value || '1');
  fd.append('family_income_per_annum', vl('fi'));
  fd.append('permanent_address',       vl('addr2'));
  fd.append('pin_code',                vl('pin2'));
  fd.append('phone',                   vl('hph'));
  fd.append('father_mobile',           vl('fmob'));
  fd.append('mother_mobile',           vl('mmob'));
  fd.append('candidate_mobile',        vl('cmob'));
  fd.append('candidate_email',         vl('cem'));

  try {
    const res  = await fetch(window.JAMS_ROUTES.stepPersonal, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: fd
    });
    const data = await res.json();

    if (res.ok && data.success) {
      showToast('Personal details saved ✓', 'tok');
      goTo(3);
    } else if (res.status === 422) {
      showServerErrors(2, data.errors);
      showToast('Please fix the errors above.', 'terror');
    } else {
      showToast(data.message || 'Server error.', 'terror');
    }
  } catch (e) {
    showToast('Network error. Please try again.', 'terror');
  } finally {
    setLoading('btn2', false);
  }
}

// ─────────────────────────────────────────────────────────────────────────────
// ⑨  STEP 3  →  POST /application/step/education
// ─────────────────────────────────────────────────────────────────────────────
async function submitStep3() {
  if (!v3()) { showToast('Please fill all required fields.', 'terror'); return; }
  hideServerErrors(3);
  setLoading('btn3', true);

  const fd = new FormData();
  fd.append('application_id',           appId);
  fd.append('education_qualification',  vl('eq'));
  fd.append('school_college_name',      vl('scn'));
  fd.append('board_university_name',    vl('bun'));
  // Marks as nested keys: marks[10th][english_percentage]
  const marks = [
    { level:'10th',     eng:'e10e', tot:'e10t',  ems:'e10ems', pcm:null   },
    { level:'12th',     eng:'e12e', tot:'e12t',  ems:null,     pcm:'e12p' },
    { level:'iti_ncvt', eng:'eitie',tot:'eitit', ems:null,     pcm:null   },
    { level:'degree',   eng:'edege',tot:'edegt', ems:null,     pcm:null   },
  ];
  marks.forEach(m => {
    if (vl(m.eng)) fd.append(`marks[${m.level}][english_percentage]`, vl(m.eng));
    if (vl(m.tot)) fd.append(`marks[${m.level}][total_percentage]`,   vl(m.tot));
    if (m.ems && vl(m.ems)) fd.append(`marks[${m.level}][ems_percentage]`, vl(m.ems));
    if (m.pcm && vl(m.pcm)) fd.append(`marks[${m.level}][pcm_percentage]`, vl(m.pcm));
  });

  try {
    const res  = await fetch(window.JAMS_ROUTES.stepEducation, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: fd
    });
    const data = await res.json();

    if (res.ok && data.success) {
      showToast('Education details saved ✓', 'tok');
      goTo(4);
    } else if (res.status === 422) {
      showServerErrors(3, data.errors);
      showToast('Please fix the errors above.', 'terror');
    } else {
      showToast(data.message || 'Server error.', 'terror');
    }
  } catch (e) {
    showToast('Network error. Please try again.', 'terror');
  } finally {
    setLoading('btn3', false);
  }
}

// ─────────────────────────────────────────────────────────────────────────────
// ⑩  STEP 4  →  POST /application/step/declaration
// ─────────────────────────────────────────────────────────────────────────────
async function submitStep4() {
  if (!v4()) { showToast('Please complete the declaration.', 'terror'); return; }
  hideServerErrors(4);
  setLoading('btn4', true);

  const fd = new FormData();
  fd.append('application_id',   appId);
  fd.append('declaration_date', vl('dd'));
  fd.append('declaration_place',vl('dp'));
  fd.append('agreed_to_terms',  document.getElementById('agCk').checked ? '1' : '0');

  try {
    const res  = await fetch(window.JAMS_ROUTES.stepDeclaration, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: fd
    });
    const data = await res.json();

    if (res.ok && data.success) {
      showToast('Declaration saved ✓', 'tok');
      goTo(5);
    } else if (res.status === 422) {
      showServerErrors(4, data.errors);
      showToast('Please fix the errors above.', 'terror');
    } else {
      showToast(data.message || 'Server error.', 'terror');
    }
  } catch (e) {
    showToast('Network error. Please try again.', 'terror');
  } finally {
    setLoading('btn4', false);
  }
}

// ─────────────────────────────────────────────────────────────────────────────
// ⑪  STEP 5 + FINAL SUBMIT
//     First uploads documents → POST /application/step/documents
//     Then finalises          → POST /application/submit
// ─────────────────────────────────────────────────────────────────────────────
async function submitFinal() {
  if (!v5()) { showToast('Please upload all required documents.', 'terror'); return; }
  hideServerErrors(5);
  setLoading('btn5', true);
  showToast('Uploading documents…', 'tinfo');

  // ── Step 5a: upload documents ─────────────────────────────────────────────
  const docTypes = [
    {id:'df0',  key:'doc_10th_marksheet'},
    {id:'df1',  key:'doc_12th_marksheet'},
    {id:'df2',  key:'doc_transfer_certificate'},
    {id:'df3',  key:'doc_passport'},
    {id:'df4',  key:'doc_community_certificate'},
    {id:'df5',  key:'doc_birth_certificate'},
    {id:'df6',  key:'doc_medical_fitness_certificate'},
    {id:'df7',  key:'doc_passport_size_photo'},
    {id:'df8',  key:'doc_diploma_marksheet'},
    {id:'df9',  key:'doc_degree_marksheet'},
    {id:'df10', key:'doc_provisional_degree_certificate'},
    {id:'df11', key:'doc_stamp_size_photo'},
  ];

  const docFd = new FormData();
  docFd.append('application_id', appId);
  docTypes.forEach(({ id, key }) => {
    const input = document.getElementById(id);
    if (input && input.files.length) docFd.append(key, input.files[0]);
  });

  try {
    const docRes  = await fetch(window.JAMS_ROUTES.stepDocuments, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: docFd
    });
    const docData = await docRes.json();

    if (!docRes.ok) {
      if (docRes.status === 422) showServerErrors(5, docData.errors);
      showToast(docData.message || 'Document upload failed.', 'terror');
      setLoading('btn5', false);
      return;
    }

    // ── Step 5b: final submit ─────────────────────────────────────────────
    showToast('Submitting application…', 'tinfo');

    const subFd = new FormData();
    subFd.append('application_id', appId);

    const subRes  = await fetch(window.JAMS_ROUTES.submit, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: subFd
    });
    const subData = await subRes.json();

    if (subRes.ok && subData.success) {
      document.getElementById('refNo').textContent = subData.reference_no;
      goTo(6);
      showToast('Application submitted! Check your email ✓', 'tok');
    } else {
      showToast(subData.message || 'Submission failed. Please try again.', 'terror');
    }

  } catch (e) {
    showToast('Network error. Please try again.', 'terror');
  } finally {
    setLoading('btn5', false);
  }
}

// Set today's date for declaration
document.getElementById('dd').value = new Date().toISOString().split('T')[0];
</script>
</body>
</html>
