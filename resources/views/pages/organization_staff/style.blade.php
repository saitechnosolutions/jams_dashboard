<style>
    /* ── Design tokens ─────────────────────────────────── */
    :root {
        --os-bg:          #f4f6fb;
        --os-surface:     #ffffff;
        --os-border:      #e8eaf0;
        --os-accent:      #4f46e5;
        --os-accent-soft: #eef2ff;
        --os-accent-dark: #3730a3;
        --os-text:        #1e1f26;
        --os-muted:       #6b7280;
        --os-danger:      #ef4444;
        --os-danger-soft: #fef2f2;
        --os-success:     #22c55e;
        --os-success-soft:#f0fdf4;
        --os-radius:      12px;
        --os-radius-sm:   8px;
        --os-shadow:      0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
        --os-font:        'Segoe UI', system-ui, sans-serif;
    }

    /* ── Page shell ───────────────────────────────────── */
    .os-page { padding: 2rem; font-family: var(--os-font); color: var(--os-text); }

    /* ── Page header ──────────────────────────────────── */
    .os-page-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1.5rem; flex-wrap: wrap; gap: .75rem;
    }
    .os-page-title { font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; margin: 0; }
    .os-breadcrumb { font-size: .8rem; color: var(--os-muted); margin-top: .2rem; }
    .os-breadcrumb a { color: var(--os-accent); text-decoration: none; }

    /* ── Flash messages ───────────────────────────────── */
    .os-alert {
        padding: .85rem 1.1rem; border-radius: var(--os-radius-sm);
        font-size: .875rem; margin-bottom: 1.25rem; display: flex;
        align-items: center; gap: .6rem;
    }
    .os-alert-success { background: var(--os-success-soft); color: #166534; border: 1px solid #bbf7d0; }
    .os-alert-danger  { background: var(--os-danger-soft);  color: #991b1b; border: 1px solid #fecaca; }

    /* ── Primary button ───────────────────────────────── */
    .os-btn-primary {
        display: inline-flex; align-items: center; gap: .45rem;
        background: var(--os-accent); color: #fff; font-size: .875rem; font-weight: 600;
        padding: .6rem 1.25rem; border-radius: var(--os-radius-sm); border: none;
        cursor: pointer; text-decoration: none; transition: background .2s, transform .15s;
        white-space: nowrap;
    }
    .os-btn-primary:hover { background: var(--os-accent-dark); transform: translateY(-1px); color: #fff; }

    /* ── Filter bar ───────────────────────────────────── */
    .os-filter-bar {
        display: flex; gap: .75rem; margin-bottom: 1.25rem; flex-wrap: wrap;
    }
    .os-search-wrap { position: relative; flex: 1; min-width: 200px; }
    .os-search-wrap svg { position: absolute; left: .75rem; top: 50%; transform: translateY(-50%); color: var(--os-muted); pointer-events: none; }
    .os-search { width: 100%; padding: .55rem .75rem .55rem 2.4rem; border: 1px solid var(--os-border); border-radius: var(--os-radius-sm); font-size: .875rem; background: var(--os-surface); color: var(--os-text); outline: none; transition: border-color .2s; }
    .os-search:focus { border-color: var(--os-accent); box-shadow: 0 0 0 3px rgba(79,70,229,.12); }

    /* ── Table card ───────────────────────────────────── */
    .os-table-card {
        background: var(--os-surface); border-radius: var(--os-radius);
        box-shadow: var(--os-shadow); overflow: hidden; border: 1px solid var(--os-border);
    }
    .os-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
    .os-table thead tr { background: var(--os-bg); }
    .os-table th {
        padding: .85rem 1.1rem; text-align: left; font-size: .75rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .06em; color: var(--os-muted);
        border-bottom: 1px solid var(--os-border); white-space: nowrap;
    }
    .os-table td { padding: .9rem 1.1rem; border-bottom: 1px solid var(--os-border); vertical-align: middle; }
    .os-table tbody tr:last-child td { border-bottom: none; }
    .os-table tbody tr:hover { background: #fafafa; }

    /* ── Staff avatar ─────────────────────────────────── */
    .os-avatar-wrap { display: flex; align-items: center; gap: .85rem; }
    .os-avatar {
        width: 42px; height: 42px; border-radius: 50%;
        object-fit: cover; border: 2px solid var(--os-border);
        flex-shrink: 0;
    }
    .os-avatar-placeholder {
        width: 42px; height: 42px; border-radius: 50%;
        background: var(--os-accent-soft); color: var(--os-accent);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .9rem; flex-shrink: 0;
    }
    .os-staff-name { font-weight: 600; color: var(--os-text); }
    .os-staff-email { font-size: .8rem; color: var(--os-muted); margin-top: .1rem; }

    /* ── Category badge ───────────────────────────────── */
    .os-badge {
        display: inline-block; padding: .25rem .7rem; border-radius: 999px;
        font-size: .75rem; font-weight: 600; white-space: nowrap;
    }
    .os-badge-governing  { background: #ede9fe; color: #5b21b6; }
    .os-badge-admission  { background: #dbeafe; color: #1d4ed8; }
    .os-badge-faculty    { background: #d1fae5; color: #065f46; }
    .os-badge-instructions { background: #fef9c3; color: #854d0e; }
    .os-badge-visiting   { background: #ffe4e6; color: #9f1239; }

    /* ── Action buttons ───────────────────────────────── */
    .os-actions { display: flex; gap: .4rem; align-items: center; }
    .os-btn-icon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 32px; height: 32px; border-radius: var(--os-radius-sm);
        border: 1px solid var(--os-border); background: var(--os-surface);
        color: var(--os-muted); text-decoration: none; cursor: pointer;
        transition: all .15s;
    }
    .os-btn-icon:hover { border-color: var(--os-accent); color: var(--os-accent); background: var(--os-accent-soft); }
    .os-btn-icon.danger:hover { border-color: var(--os-danger); color: var(--os-danger); background: var(--os-danger-soft); }
    .os-btn-icon form { margin: 0; }

    /* ── Empty state ──────────────────────────────────── */
    .os-empty {
        padding: 4rem 2rem; text-align: center; color: var(--os-muted);
    }
    .os-empty svg { opacity: .3; margin-bottom: 1rem; }
    .os-empty h3 { font-size: 1rem; font-weight: 600; color: var(--os-text); margin-bottom: .35rem; }

    /* ── Pagination wrapper ───────────────────────────── */
    .os-pagination { padding: 1rem 1.25rem; border-top: 1px solid var(--os-border); display: flex; justify-content: flex-end; }

    :root {
        --os-bg:          #f4f6fb;
        --os-surface:     #ffffff;
        --os-border:      #e8eaf0;
        --os-accent:      #4f46e5;
        --os-accent-soft: #eef2ff;
        --os-accent-dark: #3730a3;
        --os-text:        #1e1f26;
        --os-muted:       #6b7280;
        --os-danger:      #ef4444;
        --os-danger-soft: #fef2f2;
        --os-radius:      12px;
        --os-radius-sm:   8px;
        --os-shadow:      0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
        --os-font:        'Segoe UI', system-ui, sans-serif;
    }

    .os-page { padding: 2rem; font-family: var(--os-font); color: var(--os-text); max-width: 100%; }
    .os-page-header { margin-bottom: 1.75rem; }
    .os-page-title  { font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; margin: 0 0 .3rem; }
    .os-breadcrumb  { font-size: .8rem; color: var(--os-muted); }
    .os-breadcrumb a { color: var(--os-accent); text-decoration: none; }

    .os-card {
        background: var(--os-surface); border-radius: var(--os-radius);
        box-shadow: var(--os-shadow); border: 1px solid var(--os-border);
        padding: 2rem; display: flex; flex-direction: column; gap: 1.4rem;
    }

    .os-form-group { display: flex; flex-direction: column; gap: .45rem; }

    .os-label { font-size: .875rem; font-weight: 600; color: var(--os-text); }
    .os-required { color: var(--os-danger); }

    .os-input, .os-textarea {
        padding: .6rem .9rem; border: 1px solid var(--os-border);
        border-radius: var(--os-radius-sm); font-size: .875rem;
        color: var(--os-text); background: var(--os-bg); outline: none;
        transition: border-color .2s, box-shadow .2s; font-family: var(--os-font);
        width: 100%; box-sizing: border-box;
    }
    .os-input:focus, .os-textarea:focus {
        border-color: var(--os-accent); background: #fff;
        box-shadow: 0 0 0 3px rgba(79,70,229,.12);
    }
    .os-textarea { resize: vertical; }

    .os-select-wrap { position: relative; }
    .os-select {
        appearance: none; width: 100%; padding: .6rem 2.2rem .6rem .9rem;
        border: 1px solid var(--os-border); border-radius: var(--os-radius-sm);
        font-size: .875rem; color: var(--os-text); background: var(--os-bg);
        outline: none; cursor: pointer; transition: border-color .2s, box-shadow .2s;
    }
    .os-select:focus { border-color: var(--os-accent); background: #fff; box-shadow: 0 0 0 3px rgba(79,70,229,.12); }
    .os-select-arrow { position: absolute; right: .9rem; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--os-muted); font-size: .75rem; }

    .os-error { font-size: .8rem; color: var(--os-danger); margin: 0; }
    .os-hint  { font-size: .78rem; color: var(--os-muted); margin: 0; }
    .is-invalid { border-color: var(--os-danger) !important; }

    /* Image upload */
    .os-file-input { display: none; }
    .os-file-label {
        display: inline-flex; align-items: center; gap: .5rem;
        padding: .55rem 1.1rem; border: 1.5px dashed var(--os-border);
        border-radius: var(--os-radius-sm); font-size: .85rem; font-weight: 500;
        color: var(--os-accent); cursor: pointer; transition: all .2s;
        background: var(--os-accent-soft); width: fit-content;
    }
    .os-file-label:hover { border-color: var(--os-accent); background: #e0e7ff; }

    .os-preview-placeholder {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: .5rem; border: 1.5px dashed var(--os-border); border-radius: var(--os-radius-sm);
        padding: 1.5rem; color: var(--os-muted); font-size: .8rem; background: var(--os-bg);
        margin-bottom: .6rem;
    }
    .os-preview-img {
        width: 100px; height: 100px; object-fit: cover;
        border-radius: 50%; border: 3px solid var(--os-border);
        margin-bottom: .6rem;
    }

    /* Form actions */
    .os-form-actions {
        display: flex; gap: .75rem; padding-top: .5rem; flex-wrap: wrap;
    }
    .os-btn-primary {
        display: inline-flex; align-items: center; gap: .45rem;
        background: var(--os-accent); color: #fff; font-size: .875rem; font-weight: 600;
        padding: .65rem 1.5rem; border-radius: var(--os-radius-sm); border: none;
        cursor: pointer; text-decoration: none; transition: background .2s, transform .15s;
    }
    .os-btn-primary:hover { background: var(--os-accent-dark); transform: translateY(-1px); }
    .os-btn-secondary {
        display: inline-flex; align-items: center; gap: .45rem;
        background: var(--os-surface); color: var(--os-text); font-size: .875rem; font-weight: 600;
        padding: .65rem 1.5rem; border-radius: var(--os-radius-sm);
        border: 1px solid var(--os-border); cursor: pointer; text-decoration: none;
        transition: background .2s;
    }
    .os-btn-secondary:hover { background: var(--os-bg); color: var(--os-text); }

     :root {
        --os-bg:          #f4f6fb;
        --os-surface:     #ffffff;
        --os-border:      #e8eaf0;
        --os-accent:      #4f46e5;
        --os-accent-soft: #eef2ff;
        --os-accent-dark: #3730a3;
        --os-text:        #1e1f26;
        --os-muted:       #6b7280;
        --os-danger:      #ef4444;
        --os-danger-soft: #fef2f2;
        --os-radius:      12px;
        --os-radius-sm:   8px;
        --os-shadow:      0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
        --os-font:        'Segoe UI', system-ui, sans-serif;
    }

    .os-page { padding: 2rem; font-family: var(--os-font); color: var(--os-text); max-width: 100%; }
    .os-page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.75rem; flex-wrap: wrap; gap: .75rem; }
    .os-page-title  { font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; margin: 0 0 .3rem; }
    .os-breadcrumb  { font-size: .8rem; color: var(--os-muted); }
    .os-breadcrumb a { color: var(--os-accent); text-decoration: none; }

    /* Profile card */
    .os-profile-card {
        background: var(--os-surface); border-radius: var(--os-radius);
        box-shadow: var(--os-shadow); border: 1px solid var(--os-border); overflow: hidden;
    }
    .os-profile-banner {
        height: 100px;
        background: linear-gradient(135deg, var(--os-accent) 0%, #7c3aed 100%);
    }
    .os-profile-body { padding: 0 2rem 2rem; }
    .os-avatar-row {
        display: flex; align-items: flex-end; gap: 1rem;
        margin-top: -44px; margin-bottom: 1rem;
    }
    .os-avatar-large {
        width: 88px; height: 88px; border-radius: 50%;
        object-fit: cover; border: 4px solid var(--os-surface);
        box-shadow: 0 2px 8px rgba(0,0,0,.15); flex-shrink: 0;
    }
    .os-avatar-large-placeholder {
        width: 88px; height: 88px; border-radius: 50%;
        background: var(--os-accent-soft); color: var(--os-accent);
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1.6rem;
        border: 4px solid var(--os-surface); box-shadow: 0 2px 8px rgba(0,0,0,.15);
        flex-shrink: 0;
    }
    .os-profile-name { font-size: 1.25rem; font-weight: 700; margin: 0 0 .2rem; }
    .os-profile-email { font-size: .85rem; color: var(--os-muted); margin: 0; }

    /* Badge */
    .os-badge {
        display: inline-block; padding: .25rem .75rem; border-radius: 999px;
        font-size: .78rem; font-weight: 600; white-space: nowrap; margin-bottom: 1.25rem;
    }
    .os-badge-governing  { background: #ede9fe; color: #5b21b6; }
    .os-badge-admission  { background: #dbeafe; color: #1d4ed8; }
    .os-badge-faculty    { background: #d1fae5; color: #065f46; }
    .os-badge-instructions { background: #fef9c3; color: #854d0e; }
    .os-badge-visiting   { background: #ffe4e6; color: #9f1239; }

    /* Detail rows */
    .os-detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem; }
    @media (max-width: 540px) { .os-detail-grid { grid-template-columns: 1fr; } }
    .os-detail-item {}
    .os-detail-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .07em; color: var(--os-muted); font-weight: 600; margin-bottom: .3rem; }
    .os-detail-value { font-size: .9rem; color: var(--os-text); font-weight: 500; }

    .os-divider { border: none; border-top: 1px solid var(--os-border); margin: 1.25rem 0; }

    .os-description-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .07em; color: var(--os-muted); font-weight: 600; margin-bottom: .55rem; }
    .os-description-text  { font-size: .9rem; line-height: 1.7; color: var(--os-text); }

    /* Action buttons */
    .os-actions-row { display: flex; gap: .75rem; margin-top: 1.5rem; flex-wrap: wrap; }
    .os-btn-primary {
        display: inline-flex; align-items: center; gap: .45rem;
        background: var(--os-accent); color: #fff; font-size: .875rem; font-weight: 600;
        padding: .6rem 1.25rem; border-radius: var(--os-radius-sm); border: none;
        cursor: pointer; text-decoration: none; transition: background .2s;
    }
    .os-btn-primary:hover { background: var(--os-accent-dark); color: #fff; }
    .os-btn-secondary {
        display: inline-flex; align-items: center; gap: .45rem;
        background: var(--os-surface); color: var(--os-text); font-size: .875rem; font-weight: 600;
        padding: .6rem 1.25rem; border-radius: var(--os-radius-sm);
        border: 1px solid var(--os-border); cursor: pointer; text-decoration: none;
        transition: background .2s;
    }
    .os-btn-secondary:hover { background: var(--os-bg); color: var(--os-text); }
    .os-btn-danger {
        display: inline-flex; align-items: center; gap: .45rem;
        background: var(--os-danger-soft); color: var(--os-danger); font-size: .875rem; font-weight: 600;
        padding: .6rem 1.25rem; border-radius: var(--os-radius-sm);
        border: 1px solid #fecaca; cursor: pointer; text-decoration: none;
        transition: background .2s;
    }
    .os-btn-danger:hover { background: #fee2e2; }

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
