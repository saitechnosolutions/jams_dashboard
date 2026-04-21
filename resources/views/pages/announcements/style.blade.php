<style>
    /* ============================================================
   announcements.css
   Shared stylesheet for the Announcements CRUD module.
   Place in: public/css/announcements.css
   Link via:  <link rel="stylesheet" href="{{ asset('css/announcements.css') }}">
   ============================================================ */

/* ── Design tokens ─────────────────────────────────────────── */
:root {
    --an-bg:           #f4f6fb;
    --an-surface:      #ffffff;
    --an-border:       #e8eaf0;
    --an-accent:       #4f46e5;
    --an-accent-soft:  #eef2ff;
    --an-accent-dark:  #3730a3;
    --an-text:         #1e1f26;
    --an-muted:        #6b7280;
    --an-danger:       #ef4444;
    --an-danger-soft:  #fef2f2;
    --an-danger-border:#fecaca;
    --an-success:      #22c55e;
    --an-success-soft: #f0fdf4;
    --an-success-border:#bbf7d0;
    --an-warning:      #f59e0b;
    --an-warning-soft: #fffbeb;
    --an-radius:       12px;
    --an-radius-sm:    8px;
    --an-shadow:       0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.06);
    --an-font:         'Segoe UI', system-ui, -apple-system, sans-serif;
}

/* ── Page shell ─────────────────────────────────────────────── */
.an-page {
    padding: 2rem;
    font-family: var(--an-font);
    color: var(--an-text);
}
.an-page-max {
    max-width: 780px;
}

/* ── Page header ────────────────────────────────────────────── */
.an-page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 1.75rem;
    flex-wrap: wrap;
    gap: .75rem;
}
.an-page-title {
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: -.02em;
    margin: 0 0 .25rem;
}
.an-breadcrumb {
    font-size: .8rem;
    color: var(--an-muted);
    margin: 0;
}
.an-breadcrumb a {
    color: var(--an-accent);
    text-decoration: none;
}
.an-breadcrumb a:hover {
    text-decoration: underline;
}

/* ── Flash / alert messages ─────────────────────────────────── */
.an-alert {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding: .85rem 1.1rem;
    border-radius: var(--an-radius-sm);
    font-size: .875rem;
    margin-bottom: 1.25rem;
    border: 1px solid transparent;
}
.an-alert-success {
    background: var(--an-success-soft);
    color: #166534;
    border-color: var(--an-success-border);
}
.an-alert-danger {
    background: var(--an-danger-soft);
    color: #991b1b;
    border-color: var(--an-danger-border);
}

/* ── Buttons ────────────────────────────────────────────────── */
.an-btn {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    font-size: .875rem;
    font-weight: 600;
    padding: .6rem 1.25rem;
    border-radius: var(--an-radius-sm);
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: background .18s, transform .15s, box-shadow .18s;
    white-space: nowrap;
    line-height: 1;
}
.an-btn:focus-visible {
    outline: 3px solid rgba(79,70,229,.35);
    outline-offset: 2px;
}

.an-btn-primary {
    background: var(--an-accent);
    color: #fff;
}
.an-btn-primary:hover {
    background: var(--an-accent-dark);
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(79,70,229,.25);
}

.an-btn-secondary {
    background: var(--an-surface);
    color: var(--an-text);
    border: 1px solid var(--an-border);
}
.an-btn-secondary:hover {
    background: var(--an-bg);
    color: var(--an-text);
}

.an-btn-danger {
    background: var(--an-danger-soft);
    color: var(--an-danger);
    border: 1px solid var(--an-danger-border);
}
.an-btn-danger:hover {
    background: #fee2e2;
}

/* Icon-only square button */
.an-btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: var(--an-radius-sm);
    border: 1px solid var(--an-border);
    background: var(--an-surface);
    color: var(--an-muted);
    text-decoration: none;
    cursor: pointer;
    transition: all .15s;
    flex-shrink: 0;
}
.an-btn-icon:hover {
    border-color: var(--an-accent);
    color: var(--an-accent);
    background: var(--an-accent-soft);
}
.an-btn-icon.danger:hover {
    border-color: var(--an-danger);
    color: var(--an-danger);
    background: var(--an-danger-soft);
}

/* ── Card ───────────────────────────────────────────────────── */
.an-card {
    background: var(--an-surface);
    border-radius: var(--an-radius);
    box-shadow: var(--an-shadow);
    border: 1px solid var(--an-border);
    overflow: hidden;
}

/* ── Form card (create / edit) ──────────────────────────────── */
.an-form-card {
    background: var(--an-surface);
    border-radius: var(--an-radius);
    box-shadow: var(--an-shadow);
    border: 1px solid var(--an-border);
    padding: 2rem;
    display: flex;
    flex-direction: column;
    gap: 1.4rem;
}

/* ── Form groups ────────────────────────────────────────────── */
.an-form-group {
    display: flex;
    flex-direction: column;
    gap: .45rem;
}
.an-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
}
@media (max-width: 560px) {
    .an-form-row { grid-template-columns: 1fr; }
}

.an-label {
    font-size: .875rem;
    font-weight: 600;
    color: var(--an-text);
}
.an-required {
    color: var(--an-danger);
}

.an-input,
.an-textarea,
.an-select {
    padding: .6rem .9rem;
    border: 1px solid var(--an-border);
    border-radius: var(--an-radius-sm);
    font-size: .875rem;
    color: var(--an-text);
    background: var(--an-bg);
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    font-family: var(--an-font);
    width: 100%;
    box-sizing: border-box;
}
.an-input:focus,
.an-textarea:focus,
.an-select:focus {
    border-color: var(--an-accent);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(79,70,229,.12);
}
.an-textarea {
    resize: vertical;
    min-height: 110px;
    line-height: 1.6;
}
.an-select {
    appearance: none;
    cursor: pointer;
}
.an-select-wrap {
    position: relative;
}
.an-select-arrow {
    position: absolute;
    right: .9rem;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: var(--an-muted);
    font-size: .75rem;
}

.an-input.is-invalid,
.an-textarea.is-invalid,
.an-select.is-invalid {
    border-color: var(--an-danger);
}

.an-error {
    font-size: .8rem;
    color: var(--an-danger);
    margin: 0;
}
.an-hint {
    font-size: .78rem;
    color: var(--an-muted);
    margin: 0;
}

/* ── Form actions row ───────────────────────────────────────── */
.an-form-actions {
    display: flex;
    gap: .75rem;
    padding-top: .25rem;
    flex-wrap: wrap;
}

/* ── Table ──────────────────────────────────────────────────── */
.an-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .875rem;
}
.an-table thead tr {
    background: var(--an-bg);
}
.an-table th {
    padding: .85rem 1.1rem;
    text-align: left;
    font-size: .73rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: var(--an-muted);
    border-bottom: 1px solid var(--an-border);
    white-space: nowrap;
}
.an-table td {
    padding: .95rem 1.1rem;
    border-bottom: 1px solid var(--an-border);
    vertical-align: middle;
}
.an-table tbody tr:last-child td {
    border-bottom: none;
}
.an-table tbody tr:hover {
    background: #fafbff;
}

/* ── Announcement text cell ─────────────────────────────────── */
.an-text-cell {
    max-width: 340px;
}
.an-text-main {
    font-weight: 600;
    color: var(--an-text);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 320px;
    display: block;
}
.an-text-meta {
    font-size: .78rem;
    color: var(--an-muted);
    margin-top: .2rem;
    display: flex;
    align-items: center;
    gap: .5rem;
}

/* ── Status badge ───────────────────────────────────────────── */
.an-badge {
    display: inline-flex;
    align-items: center;
    gap: .3rem;
    padding: .25rem .75rem;
    border-radius: 999px;
    font-size: .75rem;
    font-weight: 600;
    white-space: nowrap;
}
.an-badge-active {
    background: var(--an-success-soft);
    color: #166534;
    border: 1px solid var(--an-success-border);
}
.an-badge-inactive {
    background: #f3f4f6;
    color: var(--an-muted);
    border: 1px solid var(--an-border);
}
.an-badge-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
}
.an-badge-active .an-badge-dot   { background: var(--an-success); }
.an-badge-inactive .an-badge-dot { background: #9ca3af; }

/* ── Action buttons in table ────────────────────────────────── */
.an-actions {
    display: flex;
    gap: .4rem;
    align-items: center;
}
.an-actions form {
    margin: 0;
}

/* ── Empty state ────────────────────────────────────────────── */
.an-empty {
    padding: 4rem 2rem;
    text-align: center;
    color: var(--an-muted);
}
.an-empty svg {
    opacity: .28;
    margin-bottom: 1rem;
}
.an-empty h3 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--an-text);
    margin: 0 0 .35rem;
}
.an-empty p {
    font-size: .875rem;
    margin: 0;
}

/* ── Pagination ─────────────────────────────────────────────── */
.an-pagination {
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--an-border);
    display: flex;
    justify-content: flex-end;
}

/* ── Show / detail card ─────────────────────────────────────── */
.an-detail-banner {
    height: 90px;
    background: linear-gradient(135deg, var(--an-accent) 0%, #7c3aed 100%);
    border-radius: var(--an-radius) var(--an-radius) 0 0;
    position: relative;
}
.an-detail-icon {
    position: absolute;
    bottom: -22px;
    left: 2rem;
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: var(--an-surface);
    border: 2px solid var(--an-border);
    box-shadow: 0 2px 8px rgba(0,0,0,.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--an-accent);
}
.an-detail-body {
    padding: 3.5rem 2rem 2rem;
}
.an-detail-title {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--an-text);
    margin: 0 0 .5rem;
    line-height: 1.5;
}
.an-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    margin: 1.5rem 0;
}
@media (max-width: 480px) {
    .an-detail-grid { grid-template-columns: 1fr; }
}
.an-detail-item {}
.an-detail-label {
    font-size: .73rem;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: var(--an-muted);
    font-weight: 700;
    margin-bottom: .3rem;
}
.an-detail-value {
    font-size: .9rem;
    color: var(--an-text);
    font-weight: 500;
}
.an-divider {
    border: none;
    border-top: 1px solid var(--an-border);
    margin: 1.5rem 0;
}
</style>
