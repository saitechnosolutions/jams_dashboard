 <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0d0f14;
            --surface:   #161920;
            --surface2:  #1e2229;
            --border:    #2a2f3a;
            --accent:    #e8ff5a;
            --accent2:   #5affb0;
            --text:      #eef0f5;
            --muted:     #7a8099;
            --danger:    #ff5a6e;
            --radius:    10px;
            --font-head: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            font-size: 15px;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 240px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 32px 0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-brand {
            font-family: var(--font-head);
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.5px;
            padding: 0 24px 32px;
            border-bottom: 1px solid var(--border);
            color: var(--accent);
        }

        .sidebar-brand span { color: var(--text); }

        .sidebar-nav { padding: 24px 0; flex: 1; }

        .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
            padding: 0 24px 10px;
            font-weight: 600;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 24px;
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all .2s;
            border-left: 3px solid transparent;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--text);
            background: var(--surface2);
            border-left-color: var(--accent);
        }

        .nav-link svg { flex-shrink: 0; }

        /* ── Main ── */
        .main {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-family: var(--font-head);
            font-weight: 700;
            font-size: 18px;
            letter-spacing: -0.3px;
        }

        .content { padding: 32px; }

        /* ── Alerts ── */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius);
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success { background: rgba(90,255,176,.12); border: 1px solid rgba(90,255,176,.3); color: var(--accent2); }
        .alert-error   { background: rgba(255,90,110,.12); border: 1px solid rgba(255,90,110,.3); color: var(--danger); }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: var(--radius);
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .2s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--accent);
            color: #0d0f14;
            font-weight: 700;
        }
        .btn-primary:hover { background: #d4e840; }

        .btn-secondary {
            background: var(--surface2);
            color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-secondary:hover { border-color: var(--muted); }

        .btn-danger {
            background: rgba(255,90,110,.15);
            color: var(--danger);
            border: 1px solid rgba(255,90,110,.3);
        }
        .btn-danger:hover { background: rgba(255,90,110,.25); }

        .btn-sm { padding: 6px 12px; font-size: 13px; }

        /* ── Card ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-family: var(--font-head);
            font-weight: 700;
            font-size: 16px;
        }

        .card-body { padding: 24px; }

        /* ── Form ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-grid.cols-3 { grid-template-columns: 1fr 1fr 1fr; }
        .form-full { grid-column: 1 / -1; }

        .form-group { display: flex; flex-direction: column; gap: 7px; }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .form-control {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 10px 14px;
            color: var(--text);
            font-family: var(--font-body);
            font-size: 14px;
            width: 100%;
            transition: border-color .2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
        }

        textarea.form-control { resize: vertical; min-height: 90px; }

        .form-error {
            color: var(--danger);
            font-size: 12px;
            margin-top: 4px;
        }

        .form-hint {
            color: var(--muted);
            font-size: 12px;
        }

        /* ── File upload zone ── */
        .upload-zone {
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 32px;
            text-align: center;
            cursor: pointer;
            transition: all .2s;
            background: var(--surface2);
            position: relative;
        }

        .upload-zone:hover,
        .upload-zone.dragover {
            border-color: var(--accent);
            background: rgba(232,255,90,.04);
        }

        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-icon { font-size: 32px; margin-bottom: 8px; }

        .upload-text { font-size: 14px; color: var(--muted); }
        .upload-text strong { color: var(--accent); }

        /* ── Image preview grid ── */
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }

        .preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 1;
            background: var(--surface2);
            border: 1px solid var(--border);
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-remove {
            position: absolute;
            top: 5px; right: 5px;
            width: 22px; height: 22px;
            background: var(--danger);
            border-radius: 50%;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            line-height: 1;
            transition: transform .15s;
        }

        .preview-remove:hover { transform: scale(1.15); }

        /* ── Quill override ── */
        .ql-toolbar.ql-snow {
            background: var(--surface2);
            border: 1px solid var(--border) !important;
            border-bottom: none !important;
            border-radius: var(--radius) var(--radius) 0 0;
        }

        .ql-container.ql-snow {
            background: var(--surface2);
            border: 1px solid var(--border) !important;
            border-radius: 0 0 var(--radius) var(--radius);
            font-family: var(--font-body);
            font-size: 14px;
            color: var(--text);
            min-height: 200px;
        }

        .ql-snow .ql-stroke { stroke: var(--muted) !important; }
        .ql-snow .ql-fill  { fill:   var(--muted) !important; }
        .ql-snow .ql-picker { color: var(--muted) !important; }
        .ql-snow .ql-picker-options { background: var(--surface) !important; border-color: var(--border) !important; }
        .ql-toolbar.ql-snow .ql-formats button:hover .ql-stroke,
        .ql-toolbar.ql-snow .ql-formats button.ql-active .ql-stroke { stroke: var(--accent) !important; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s;
        }

        tbody tr:hover { background: var(--surface2); }
        tbody tr:last-child { border-bottom: none; }

        tbody td { padding: 14px 16px; vertical-align: middle; }

        /* ── Badge ── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            background: rgba(232,255,90,.12);
            color: var(--accent);
            border: 1px solid rgba(232,255,90,.2);
        }

        /* ── Pagination ── */
        .pagination { display: flex; gap: 6px; align-items: center; }

        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px; height: 34px;
            border-radius: 8px;
            background: var(--surface2);
            border: 1px solid var(--border);
            color: var(--text);
            text-decoration: none;
            font-size: 13px;
            transition: all .2s;
        }

        .page-link:hover,
        .page-link.active { background: var(--accent); color: #0d0f14; border-color: var(--accent); font-weight: 700; }
        .page-link.disabled { opacity: .4; pointer-events: none; }

        /* ── Thumbnail ── */
        .thumb {
            width: 48px; height: 48px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border);
        }

        .thumb-placeholder {
            width: 48px; height: 48px;
            border-radius: 8px;
            background: var(--surface2);
            border: 1px dashed var(--border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--muted);
        }

        /* ── Detail view ── */
        .detail-hero {
            border-radius: 12px;
            overflow: hidden;
            max-height: 400px;
            margin-bottom: 32px;
        }

        .detail-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .detail-meta {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .meta-item { display: flex; flex-direction: column; gap: 4px; }
        .meta-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); font-weight: 700; }
        .meta-value { font-size: 15px; font-weight: 500; }

        .detail-section { margin-bottom: 32px; }
        .detail-section-title {
            font-family: var(--font-head);
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .long-desc-content {
            line-height: 1.8;
            color: var(--text);
        }

        .long-desc-content h1,
        .long-desc-content h2,
        .long-desc-content h3 {
            font-family: var(--font-head);
            margin: 1em 0 .5em;
        }

        .long-desc-content p { margin-bottom: 1em; }
        .long-desc-content ul,
        .long-desc-content ol { padding-left: 1.5em; margin-bottom: 1em; }

        /* ── Modal ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.7);
            z-index: 200;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active { display: flex; }

        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 32px;
            max-width: 440px;
            width: 90%;
        }

        .modal-title {
            font-family: var(--font-head);
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .modal-body { color: var(--muted); font-size: 14px; margin-bottom: 24px; }

        .modal-actions { display: flex; gap: 12px; justify-content: flex-end; }

        /* Search bar */
        .search-bar { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .search-input { position: relative; }
        .search-input input { padding-left: 38px; min-width: 260px; }
        .search-icon {
            position: absolute;
            left: 12px; top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            pointer-events: none;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 64px 32px;
            color: var(--muted);
        }
        .empty-state-icon { font-size: 48px; margin-bottom: 16px; }
        .empty-state h3 { font-family: var(--font-head); color: var(--text); margin-bottom: 8px; }
    </style>
