<style>
     *, *::before, *::after { box-sizing: border-box; margin:0; padding:0; }
    :root {
      --bg:       #f5f7ff;
      --surface:  #ffffff;
      --border:   #e2e8f7;
      --text:     #111827;
      --muted:    #6b7694;
      --accent:   #4361ee;
      --accent-lt:#eef1fd;
      --new:      #4361ee; --new-lt: #eef1fd;
      --read:     #0891b2; --read-lt: #ecfeff;
      --replied:  #16a34a; --replied-lt: #f0fdf4;
      --radius:   10px;
      --shadow:   0 1px 3px rgba(0,0,0,.05), 0 4px 16px rgba(0,0,0,.06);
    }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }
 
    /* ── Topbar ── */
    .topbar {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 0 2rem;
      height: 58px;
      display: flex;
      align-items: center;
      gap: 1rem;
      position: sticky;
      top: 0;
      z-index: 50;
    }
    .topbar-brand {
      font-weight: 700;
      font-size: 1rem;
      color: var(--accent);
      letter-spacing: -.3px;
    }
    .topbar-brand span { color: var(--text); }
 
    /* ── Page ── */
    .page { max-width: 1240px; margin: 2rem auto; padding: 0 1.5rem; }
 
    /* ── Header ── */
    .page-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .page-header h1 { font-size: 1.5rem; font-weight: 700; letter-spacing: -.4px; }
    .page-header p  { color: var(--muted); font-size: .87rem; margin-top: 3px; }
 
    /* ── Stat pills ── */
    .stats {
      display: flex;
      gap: .6rem;
      flex-wrap: wrap;
      margin-bottom: 1.5rem;
    }
    .stat {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: .65rem 1.1rem;
      display: flex;
      align-items: center;
      gap: .6rem;
      font-size: .85rem;
    }
    .stat-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
    }
    .stat strong { font-size: 1.1rem; }
 
    /* ── Filter bar ── */
    .filter-bar {
      display: flex;
      gap: .75rem;
      margin-bottom: 1.25rem;
      flex-wrap: wrap;
    }
    .filter-bar input, .filter-bar select {
      padding: .55rem .85rem;
      border: 1.5px solid var(--border);
      border-radius: var(--radius);
      font-family: inherit;
      font-size: .875rem;
      background: var(--surface);
      color: var(--text);
      outline: none;
      transition: border-color .15s, box-shadow .15s;
    }
    .filter-bar input { flex: 1; min-width: 200px; }
    .filter-bar input:focus, .filter-bar select:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(67,97,238,.1);
    }
    .btn {
      display: inline-flex; align-items: center; gap: .4rem;
      padding: .55rem 1.1rem;
      border-radius: var(--radius);
      font-family: inherit; font-size: .875rem; font-weight: 500;
      cursor: pointer; border: 1.5px solid transparent;
      text-decoration: none; transition: all .15s;
    }
    .btn-primary { background: var(--accent); color: #fff; border-color: var(--accent); }
    .btn-primary:hover { filter: brightness(1.08); }
    .btn-outline { background: transparent; color: var(--text); border-color: var(--border); }
    .btn-outline:hover { background: var(--bg); }
    .btn-danger  { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .btn-danger:hover { background: #ef4444; color: #fff; }
    .btn-sm { padding: .3rem .7rem; font-size: .78rem; }
 
    /* ── Card ── */
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      box-shadow: var(--shadow);
      overflow: hidden;
    }
 
    /* ── Table ── */
    .tbl-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: .87rem; }
    thead th {
      background: var(--bg);
      padding: .75rem 1rem;
      text-align: left;
      font-size: .74rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .07em;
      color: var(--muted);
      border-bottom: 1px solid var(--border);
      white-space: nowrap;
    }
    tbody td {
      padding: .95rem 1rem;
      border-bottom: 1px solid var(--border);
      vertical-align: middle;
    }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background: #fafbff; }
 
    /* ── Badge ── */
    .badge {
      display: inline-flex; align-items: center; gap: .3rem;
      padding: .28rem .7rem;
      border-radius: 99px;
      font-size: .72rem;
      font-weight: 600;
    }
    .badge::before {
      content: '';
      width: 5px; height: 5px;
      border-radius: 50%;
      background: currentColor;
    }
    .badge-new     { background: var(--new-lt);     color: var(--new); }
    .badge-read    { background: var(--read-lt);    color: var(--read); }
    .badge-replied { background: var(--replied-lt); color: var(--replied); }
 
    /* ── Truncate ── */
    .truncate { max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
 
    /* ── Mono ── */
    .mono { font-family: 'JetBrains Mono', monospace; font-size: .8rem; }
 
    /* ── Empty ── */
    .empty-state { text-align: center; padding: 4rem 1rem; color: var(--muted); }
    .empty-state .icon { font-size: 2.5rem; margin-bottom: 1rem; }
    .empty-state h3 { font-size: 1rem; color: var(--text); margin-bottom: .4rem; }
 
    /* ── Pagination ── */
    .pagination {
      display: flex; gap: .3rem; padding: 1rem 1.25rem;
      justify-content: flex-end;
      border-top: 1px solid var(--border);
    }
    .pagination a, .pagination span {
      padding: .4rem .75rem;
      border-radius: 8px;
      font-size: .82rem;
      border: 1px solid var(--border);
      color: var(--text); text-decoration: none;
      transition: all .15s;
    }
    .pagination .active span { background: var(--accent); color: #fff; border-color: var(--accent); }
    .pagination a:hover { background: var(--accent-lt); }
 
    /* ── Alert ── */
    .alert { padding: .85rem 1.1rem; border-radius: var(--radius); font-size: .88rem; margin-bottom: 1.25rem; border: 1px solid transparent; }
    .alert-success { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
 
    @media(max-width:700px) {
      .stats { gap: .4rem; }
      .stat  { padding: .5rem .85rem; }
    }
</style>