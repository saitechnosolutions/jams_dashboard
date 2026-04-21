<style>
     /* ── Cards ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title {
            font-family: var(--font-head);
            font-size: 15px; font-weight: 700;
        }
        .card-body { padding: 20px; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 8px 16px; border-radius: 8px;
            font-family: var(--font-body); font-size: 13px; font-weight: 500;
            cursor: pointer; text-decoration: none; border: none;
            transition: all .2s; white-space: nowrap;
        }
        .btn-primary {
            background: var(--accent); color: #fff;
            box-shadow: 0 0 18px var(--accent-glow);
        }
        .btn-primary:hover { background: #2563eb; }
        .btn-secondary {
            background: var(--surface2); color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-secondary:hover { border-color: var(--accent); color: var(--accent); }
        .btn-danger  { background: rgba(239,68,68,.15);  color: #f87171; border: 1px solid rgba(239,68,68,.3); }
        .btn-danger:hover  { background: rgba(239,68,68,.25); }
        .btn-success { background: rgba(34,197,94,.15); color: #86efac; border: 1px solid rgba(34,197,94,.3); }
        .btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 6px; }
        .btn-icon { padding: 6px 8px; }

        /* ── Form ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-full { grid-column: 1 / -1; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-label {
            font-size: 12px; font-weight: 600;
            color: var(--muted); letter-spacing: .4px; text-transform: uppercase;
        }
        .form-control {
            background: var(--surface2); border: 1px solid var(--border);
            color: var(--text); border-radius: 8px;
            padding: 10px 14px; font-family: var(--font-body); font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
            width: 100%;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        .form-control.is-invalid { border-color: var(--danger); }
        textarea.form-control { resize: vertical; min-height: 90px; }
        .invalid-feedback { font-size: 12px; color: #f87171; margin-top: 2px; }

        .agent-id-preview {
            background: var(--surface2); border: 1px dashed var(--accent);
            color: var(--accent); border-radius: 8px;
            padding: 10px 14px; font-weight: 600; letter-spacing: 1px;
            font-size: 14px;
        }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { border-bottom: 1px solid var(--border); }
        th {
            padding: 11px 14px;
            font-size: 11px; font-weight: 600;
            color: var(--muted); text-transform: uppercase; letter-spacing: .8px;
            white-space: nowrap; text-align: left;
        }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--surface2); }
        td { padding: 13px 14px; font-size: 13px; vertical-align: middle; }

        /* ── Badges ── */
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 20px; font-size: 11px; font-weight: 600;
            letter-spacing: .3px;
        }
        .badge-active   { background: rgba(34,197,94,.15); color: #86efac; border: 1px solid rgba(34,197,94,.3); }
        .badge-inactive { background: rgba(100,116,139,.15); color: var(--muted); border: 1px solid var(--border); }

        /* ── Stats ── */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 12px; padding: 18px 20px;
            display: flex; align-items: center; gap: 14px;
        }
        .stat-icon {
            width: 42px; height: 42px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .stat-icon.blue  { background: rgba(59,130,246,.15); color: var(--accent); }
        .stat-icon.green { background: rgba(34,197,94,.15);  color: var(--success); }
        .stat-icon.grey  { background: rgba(100,116,139,.15); color: var(--muted); }
        .stat-value { font-family: var(--font-head); font-size: 26px; font-weight: 700; line-height: 1; }
        .stat-label { font-size: 12px; color: var(--muted); margin-top: 3px; }

        /* ── Filter bar ── */
        .filter-bar {
            display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end;
            padding: 16px 20px; border-bottom: 1px solid var(--border);
        }
        .filter-group { display: flex; flex-direction: column; gap: 5px; }
        .filter-label { font-size: 10px; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
        .filter-control {
            background: var(--surface2); border: 1px solid var(--border);
            color: var(--text); border-radius: 7px;
            padding: 7px 12px; font-family: var(--font-body); font-size: 13px;
            min-width: 140px;
        }
        .filter-control:focus { outline: none; border-color: var(--accent); }
        .filter-actions { display: flex; gap: 8px; align-items: flex-end; }

        /* ── Detail grid ── */
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .detail-item {}
        .detail-label {
            font-size: 11px; font-weight: 600; color: var(--muted);
            text-transform: uppercase; letter-spacing: .6px; margin-bottom: 6px;
        }
        .detail-value {
            font-size: 15px; color: var(--text); font-weight: 500;
        }

        /* ── Agent ID chip ── */
        .agent-id-chip {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--surface2);
            border: 1px solid var(--accent);
            color: var(--accent);
            border-radius: 6px; padding: 4px 10px;
            font-weight: 700; font-size: 13px; letter-spacing: .5px;
        }

        /* Pagination */
        .pagination-wrap {
            padding: 14px 20px; border-top: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .pagination-info { font-size: 12px; color: var(--muted); }
        .pagination { display: flex; gap: 4px; }
        .pagination a, .pagination span {
            display: inline-flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 7px;
            font-size: 13px; font-weight: 500; text-decoration: none;
            border: 1px solid var(--border); color: var(--muted);
            transition: all .15s;
        }
        .pagination a:hover { border-color: var(--accent); color: var(--accent); }
        .pagination .active span {
            background: var(--accent); color: #fff; border-color: var(--accent);
        }

        .empty-state {
            text-align: center; padding: 60px 20px; color: var(--muted);
        }
        .empty-state i { font-size: 40px; margin-bottom: 12px; display: block; }
        .empty-state p { font-size: 14px; }

        /* Confirm modal */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.6); z-index: 200;
            align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 14px; padding: 28px; max-width: 380px; width: 90%;
        }
        .modal h3 { font-family: var(--font-head); margin-bottom: 10px; }
        .modal p { color: var(--muted); font-size: 13px; margin-bottom: 22px; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
</style>
