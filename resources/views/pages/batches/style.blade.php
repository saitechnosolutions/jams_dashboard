 <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #f4f6fb;
            --surface:    #ffffff;
            --border:     #e4e8f0;
            --text:       #1a1f36;
            --muted:      #6b7794;
            --accent:     #4361ee;
            --accent-lt:  #eef1fd;
            --success:    #22c55e;
            --success-lt: #f0fdf4;
            --danger:     #ef4444;
            --danger-lt:  #fef2f2;
            --warn:       #f59e0b;
            --warn-lt:    #fffbeb;
            --radius:     10px;
            --shadow:     0 1px 4px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            height: 60px;
            display: flex;
            align-items: center;
            gap: 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: -.3px;
        }
        .navbar-brand span { color: var(--text); }

        /* ── Page wrapper ── */
        .page { max-width: 1180px; margin: 2rem auto; padding: 0 1.5rem; }

        /* ── Page header ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -.4px;
        }
        .page-header p { color: var(--muted); font-size: .9rem; margin-top: 2px; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .55rem 1.1rem;
            border-radius: var(--radius);
            font-family: inherit;
            font-size: .875rem;
            font-weight: 500;
            cursor: pointer;
            border: 1.5px solid transparent;
            text-decoration: none;
            transition: all .15s;
        }
        .btn-primary   { background: var(--accent); color: #fff; border-color: var(--accent); }
        .btn-primary:hover { filter: brightness(1.1); }
        .btn-outline   { background: transparent; color: var(--text); border-color: var(--border); }
        .btn-outline:hover { background: var(--bg); }
        .btn-danger    { background: var(--danger-lt); color: var(--danger); border-color: #fecaca; }
        .btn-danger:hover { background: var(--danger); color: #fff; }
        .btn-sm        { padding: .35rem .75rem; font-size: .8rem; }

        /* ── Card ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
        }
        .card-body { padding: 1.5rem; }

        /* ── Alerts ── */
        .alert {
            padding: .85rem 1.1rem;
            border-radius: var(--radius);
            font-size: .9rem;
            margin-bottom: 1.25rem;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--success-lt); color: #15803d; border-color: #bbf7d0; }
        .alert-danger  { background: var(--danger-lt);  color: #b91c1c; border-color: #fecaca; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .9rem; }
        thead th {
            background: var(--bg);
            padding: .75rem 1rem;
            text-align: left;
            font-weight: 600;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        tbody td {
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fafbff; }

        /* ── Badge ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .3rem .7rem;
            border-radius: 99px;
            font-size: .75rem;
            font-weight: 600;
        }
        .badge::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: currentColor;
        }
        .badge-active   { background: var(--success-lt); color: #16a34a; }
        .badge-inactive { background: #f1f5f9; color: var(--muted); }

        /* ── Form elements ── */
        .form-group   { margin-bottom: 1.25rem; }
        .form-label   { display: block; font-size: .85rem; font-weight: 500; margin-bottom: .45rem; }
        .form-control, .form-select {
            width: 100%;
            padding: .6rem .85rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            font-family: inherit;
            font-size: .9rem;
            color: var(--text);
            background: var(--surface);
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(67,97,238,.12);
        }
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: var(--danger);
        }
        .invalid-feedback { color: var(--danger); font-size: .8rem; margin-top: .35rem; }
        .form-hint { color: var(--muted); font-size: .8rem; margin-top: .35rem; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        @media(max-width:600px) { .form-row { grid-template-columns: 1fr; } }

        /* ── Filter bar ── */
        .filter-bar {
            display: flex;
            gap: .75rem;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }
        .filter-bar .form-control,
        .filter-bar .form-select { width: auto; flex: 1; min-width: 160px; }

        /* ── Detail grid ── */
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        @media(max-width:600px) { .detail-grid { grid-template-columns: 1fr; } }
        .detail-item label { font-size: .78rem; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); font-weight: 600; }
        .detail-item p { margin-top: .3rem; font-size: .95rem; }

        /* ── Pagination ── */
        .pagination { display: flex; gap: .35rem; margin-top: 1.25rem; justify-content: center; }
        .pagination a, .pagination span {
            padding: .45rem .8rem;
            border-radius: 8px;
            font-size: .85rem;
            border: 1px solid var(--border);
            color: var(--text);
            text-decoration: none;
            transition: all .15s;
        }
        .pagination .active span { background: var(--accent); color: #fff; border-color: var(--accent); }
        .pagination a:hover { background: var(--accent-lt); }

        /* ── Breadcrumb ── */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .82rem;
            color: var(--muted);
            margin-bottom: 1.25rem;
        }
        .breadcrumb a { color: var(--accent); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        .breadcrumb .sep { opacity: .4; }

        /* ── Empty state ── */
        .empty-state {
            text-align: center;
            padding: 3.5rem 1rem;
            color: var(--muted);
        }
        .empty-state .icon { font-size: 2.5rem; margin-bottom: 1rem; }
        .empty-state h3 { font-size: 1rem; color: var(--text); margin-bottom: .4rem; }
        .empty-state p  { font-size: .88rem; }

        /* ── Action group ── */
        .action-group { display: flex; gap: .4rem; }



    .pagination {
    margin: 0;
}

.page-link {
    padding: 6px 12px;
}

.card-footer {
    gap: 10px;
}

@media (max-width: 768px) {
    .card-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}


    </style>
