<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Yoga Class Management System')</title>
    <style>
        :root {
            --bg: #f8f5ef;
            --surface: #ffffff;
            --surface-soft: #faf7f2;
            --border: #e6dfd2;
            --border-strong: #d3c9b8;
            --ink: #172520;
            --muted: #586860;
            --primary: #0f766e;
            --primary-hover: #0d5e58;
            --primary-soft: #e0f5f2;
            --emerald: #059669;
            --emerald-soft: #e3f9ef;
            --amber: #d97706;
            --amber-soft: #fef2df;
            --coral: #d95d39;
            --coral-soft: #fdebe4;
            --plum: #7c3aed;
            --plum-soft: #f2ebfe;
            --rose: #db2777;
            --rose-soft: #fce8f2;
            --info: #2563eb;
            --info-soft: #e8f0fe;
            --danger: #dc2626;
            --danger-soft: #feecec;
            --shadow-sm: 0 6px 18px rgba(23, 37, 32, 0.06);
            --shadow: 0 16px 36px rgba(23, 37, 32, 0.10);
            --radius: 18px;
            --radius-sm: 11px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif;
            background:
                radial-gradient(circle at 8% 12%, rgba(16, 185, 129, 0.11), transparent 360px),
                radial-gradient(circle at 92% 18%, rgba(245, 158, 11, 0.12), transparent 400px),
                radial-gradient(circle at 80% 85%, rgba(124, 58, 237, 0.08), transparent 420px),
                var(--bg);
            color: var(--ink);
            line-height: 1.55;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(211, 201, 184, 0.7);
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 74px;
            flex-wrap: wrap;
            padding: 10px 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 1.08rem;
            letter-spacing: -0.015em;
            color: var(--ink);
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: linear-gradient(135deg, #0f766e, #10b981 60%, #f59e0b);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.28);
        }

        .brand-sub {
            display: block;
            font-size: 0.74rem;
            font-weight: 600;
            color: var(--muted);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav-link {
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            font-size: 0.89rem;
            font-weight: 600;
            color: var(--muted);
            transition: all 0.16s ease;
        }

        .nav-link:hover, .nav-link.active {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .nav-link.admin-pill {
            background: linear-gradient(135deg, #fef2df, #fde6cc);
            color: #b45309;
            border: 1px solid #f6cd97;
        }

        .nav-link.admin-pill:hover, .nav-link.admin-pill.active {
            background: linear-gradient(135deg, #d97706, #ea580c);
            color: #ffffff;
            border-color: transparent;
        }

        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px 5px 6px;
            border-radius: 999px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            font-size: 0.84rem;
            font-weight: 600;
        }

        .user-avatar {
            width: 26px;
            height: 26px;
            border-radius: 999px;
            background: linear-gradient(135deg, #0f766e, #059669);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .admin-subbar {
            background: linear-gradient(90deg, #133b37, #1d4e47 55%, #5b3765);
            color: #f0fdfa;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .admin-subbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 10px 0;
        }

        .admin-subnav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .admin-tab {
            padding: 6px 14px;
            border-radius: 9px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #ccfbf1;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .admin-tab:hover, .admin-tab.active {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }

        .main {
            flex: 1;
            padding: 28px 0 56px;
        }

        .hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 34px;
            margin-bottom: 24px;
            background: linear-gradient(125deg, #0f524c 0%, #0f766e 45%, #059669 75%, #d97706 115%);
            color: #ffffff;
            box-shadow: 0 20px 44px rgba(15, 82, 76, 0.24);
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 24px;
            align-items: center;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 13px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            font-size: 0.77rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .hero-title {
            margin: 0;
            font-size: 2.1rem;
            line-height: 1.16;
            letter-spacing: -0.025em;
        }

        .hero-copy {
            margin: 10px 0 20px;
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.98rem;
            max-width: 58ch;
        }

        .hero-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hero-metrics {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .hero-metric {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.26);
            border-radius: 16px;
            padding: 15px 17px;
            backdrop-filter: blur(8px);
        }

        .hero-metric-label {
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: rgba(255, 255, 255, 0.88);
            font-weight: 700;
        }

        .hero-metric-value {
            font-size: 1.65rem;
            font-weight: 800;
            margin-top: 2px;
        }

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .page-title {
            margin: 0;
            font-size: 1.8rem;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.89rem;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.16s ease;
            font-family: inherit;
            line-height: 1.25;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.82rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0f766e, #059669);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.22);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #0d5e58, #047857);
            transform: translateY(-1px);
        }

        .btn-light {
            background: #ffffff;
            color: var(--primary);
        }

        .btn-light:hover {
            background: #f0fdfa;
        }

        .btn-ghost-light {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.34);
        }

        .btn-ghost-light:hover {
            background: rgba(255, 255, 255, 0.26);
        }

        .btn-secondary {
            background: var(--surface);
            color: var(--ink);
            border-color: var(--border-strong);
        }

        .btn-secondary:hover {
            background: var(--surface-soft);
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-danger {
            background: var(--danger-soft);
            color: var(--danger);
            border-color: #f6c2c2;
        }

        .btn-danger:hover {
            background: var(--danger);
            color: #ffffff;
        }

        .btn-disabled {
            background: #eae6dd;
            color: #7c7a74;
            cursor: not-allowed;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .card-body {
            padding: 22px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            border: 1px solid transparent;
            font-size: 0.93rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .alert-success {
            background: var(--emerald-soft);
            border-color: #a7f3d0;
            color: #065f46;
        }

        .alert-danger {
            background: var(--danger-soft);
            border-color: #fecaca;
            color: #991b1b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-top: 4px solid var(--primary);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow-sm);
        }

        .stat-card.stat-emerald { border-top-color: #059669; }
        .stat-card.stat-amber { border-top-color: #d97706; }
        .stat-card.stat-plum { border-top-color: #7c3aed; }
        .stat-card.stat-coral { border-top-color: #d95d39; }

        .stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            font-weight: 700;
        }

        .stat-value {
            font-size: 1.7rem;
            font-weight: 800;
            margin-top: 4px;
            color: var(--ink);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1.1fr 1.1fr 1.1fr auto;
            gap: 12px;
            align-items: end;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .label {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--ink);
        }

        .required-mark {
            color: var(--danger);
        }

        .input, .select, .textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            background: #ffffff;
            color: var(--ink);
            font-family: inherit;
            font-size: 0.93rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .input:focus, .select:focus, .textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.16);
        }

        .input.is-invalid, .select.is-invalid, .textarea.is-invalid {
            border-color: var(--danger);
        }

        .field-hint {
            font-size: 0.79rem;
            color: var(--muted);
        }

        .field-error {
            font-size: 0.82rem;
            color: var(--danger);
            font-weight: 500;
        }

        .tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin: 18px 0 0;
        }

        .tab {
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 600;
            border: 1px solid var(--border-strong);
            background: var(--surface);
            color: var(--muted);
            transition: all 0.15s ease;
        }

        .tab:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-soft);
        }

        .tab.active {
            background: linear-gradient(135deg, #0f766e, #059669);
            border-color: transparent;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.24);
        }

        .class-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .class-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .class-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        .class-cover {
            position: relative;
            height: 190px;
            overflow: hidden;
            background: linear-gradient(135deg, #0f766e, #d97706);
        }

        .class-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .class-card:hover .class-cover img {
            transform: scale(1.06);
        }

        .class-cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 20, 0.18) 0%, rgba(15, 23, 20, 0.06) 45%, rgba(15, 23, 20, 0.58) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 13px 14px;
        }

        .class-cover-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .class-cover-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .cover-venue {
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.45);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .cover-fee {
            background: rgba(255, 255, 255, 0.94);
            color: var(--ink);
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 800;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .class-thumb {
            width: 54px;
            height: 38px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border);
            flex-shrink: 0;
        }

        .show-hero {
            position: relative;
            height: 270px;
            overflow: hidden;
            background: #133b37;
        }

        .show-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .show-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 20, 0.15) 0%, rgba(15, 23, 20, 0.72) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 26px;
            color: #ffffff;
        }

        .class-card-body {
            padding: 18px 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .class-title {
            margin: 0;
            font-size: 1.15rem;
            line-height: 1.3;
            font-weight: 700;
        }

        .class-title a:hover {
            color: var(--primary);
        }

        .meta-list {
            display: grid;
            gap: 7px;
            font-size: 0.87rem;
            color: var(--muted);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .meta-item strong {
            color: var(--ink);
            font-weight: 600;
        }

        .seat-meter {
            margin-top: auto;
            padding-top: 6px;
        }

        .seat-meter-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.79rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .progress-track {
            height: 8px;
            border-radius: 999px;
            background: #ece7dd;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #0f766e, #10b981);
        }

        .progress-fill.near-full {
            background: linear-gradient(90deg, #d97706, #f59e0b);
        }

        .progress-fill.full {
            background: linear-gradient(90deg, #dc2626, #ef4444);
        }

        .class-card-footer {
            padding: 13px 20px;
            border-top: 1px solid var(--border);
            background: var(--surface-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .price-tag {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        th {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            background: var(--surface-soft);
            font-weight: 700;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #faf6ee;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-emerald, .badge-style { background: #d1fae5; color: #065f46; }
        .badge-sage { background: #dcfce7; color: #166534; }
        .badge-terracotta { background: #ffedd5; color: #9a3412; }
        .badge-plum { background: #ede9fe; color: #5b21b6; }
        .badge-teal { background: #ccfbf1; color: #115e59; }
        .badge-rose { background: #fce7f3; color: #9d174d; }

        .badge-upcoming { background: var(--info-soft); color: #1d4ed8; }
        .badge-today { background: #fef3c7; color: #b45309; }
        .badge-completed { background: #e7e5e4; color: #44403c; }

        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-full {
            grid-column: 1 / -1;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .detail-box {
            padding: 14px 16px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: linear-gradient(180deg, #ffffff, #faf7f2);
        }

        .detail-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            font-weight: 700;
        }

        .detail-value {
            margin-top: 4px;
            font-size: 1rem;
            font-weight: 700;
        }

        .auth-shell {
            max-width: 920px;
            margin: 18px auto;
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .auth-aside {
            background: linear-gradient(145deg, #0f524c, #0f766e 55%, #d97706);
            color: #ffffff;
            padding: 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
        }

        .demo-box {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 14px;
            padding: 16px;
            font-size: 0.85rem;
        }

        .auth-form-pane {
            padding: 36px;
        }

        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 16px 20px;
            border-top: 1px solid var(--border);
            background: var(--surface-soft);
            border-radius: 0 0 var(--radius) var(--radius);
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid var(--border-strong);
            background: var(--surface);
            font-size: 0.86rem;
            font-weight: 600;
        }

        .page-btn.active {
            background: linear-gradient(135deg, #0f766e, #059669);
            border-color: transparent;
            color: #ffffff;
        }

        .page-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        .empty-state {
            text-align: center;
            padding: 56px 20px;
            color: var(--muted);
        }

        .footer {
            border-top: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.85);
            padding: 16px 0;
            font-size: 0.85rem;
            color: var(--muted);
        }

        @media (max-width: 1024px) {
            .class-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            .hero {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }
            .filter-grid, .detail-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .class-grid, .stats-grid, .filter-grid, .form-grid, .detail-grid {
                grid-template-columns: 1fr;
            }
            .hero {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="{{ route('classes.index') }}" class="brand">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3c2 2.8 3 5.2 3 7.5a3 3 0 0 1-6 0C9 8.2 10 5.8 12 3Z"/>
                        <path d="M5.5 11.5c2.8.5 5 2 6.5 4.5-2.7.8-5.3.2-7-1.5-1-.9-1.3-2-.5-3Z"/>
                        <path d="M18.5 11.5c-2.8.5-5 2-6.5 4.5 2.7.8 5.3.2 7-1.5 1-.9 1.3-2 .5-3Z"/>
                        <path d="M4 19h16"/>
                    </svg>
                </span>
                <span>
                    Yoga Class Management System
                    <span class="brand-sub">Studio Schedule &amp; Member Portal</span>
                </span>
            </a>

            <nav class="nav-links" aria-label="Primary navigation">
                <a href="{{ route('classes.index') }}" class="nav-link {{ request()->routeIs('home', 'classes.index') && request('schedule', 'all') === 'all' ? 'active' : '' }}">
                    Explore Classes
                </a>
                <a href="{{ route('classes.index', ['schedule' => 'today']) }}" class="nav-link {{ request()->routeIs('classes.index') && request('schedule') === 'today' ? 'active' : '' }}">
                    Today
                </a>

                @auth
                    <a href="{{ route('bookings.index') }}" class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}">
                        My Bookings
                    </a>
                    <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                        My Payments
                    </a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.classes.index') }}" class="nav-link admin-pill {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                            Admin Panel
                        </a>
                    @endif

                    <span class="user-chip" title="{{ auth()->user()->email }}">
                        <span class="user-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                        <span>{{ auth()->user()->name }}</span>
                    </span>

                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        Join Studio
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    @if (auth()->check() && auth()->user()->isAdmin() && request()->routeIs('admin.*'))
        <div class="admin-subbar">
            <div class="container admin-subbar-inner">
                <div class="admin-subnav">
                    <span style="font-size:0.78rem; text-transform:uppercase; letter-spacing:0.06em; opacity:0.82; font-weight:700; margin-right:6px;">
                        Admin Workspace
                    </span>
                    <a href="{{ route('admin.classes.index') }}" class="admin-tab {{ request()->routeIs('admin.classes.index', 'admin.classes.show', 'admin.classes.edit') ? 'active' : '' }}">
                        Manage Classes
                    </a>
                    <a href="{{ route('admin.classes.create') }}" class="admin-tab {{ request()->routeIs('admin.classes.create') ? 'active' : '' }}">
                        + Schedule Class
                    </a>
                    <a href="{{ route('admin.bookings.index') }}" class="admin-tab {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                        Member Bookings
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="admin-tab {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        Payments &amp; Revenue
                    </a>
                </div>
                <a href="{{ route('classes.index') }}" class="admin-tab">
                    Switch to User Portal &rarr;
                </a>
            </div>
        </div>
    @endif

    <main class="main">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <div>
                        <strong>Please review the highlighted fields below:</strong>
                        <ul style="margin: 6px 0 0 18px; padding: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container" style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">
            <span>Yoga Class Management System &middot; User &amp; Admin Portal</span>
            <span>Running on Laravel {{ app()->version() }}</span>
        </div>
    </footer>
</body>
</html>
