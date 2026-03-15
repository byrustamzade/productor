<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Productor') }} | Product Integration Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #10203a;
            --ink-muted: #4f6078;
            --surface: #f7fbff;
            --surface-strong: #ffffff;
            --line: #dbe8f8;
            --accent: #0f766e;
            --accent-strong: #0b5b54;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Space Grotesk", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 0% 0%, #e1f0ff 0%, #f7fbff 45%),
                radial-gradient(circle at 100% 20%, #e7f7f4 0%, transparent 50%),
                var(--surface);
        }

        .shell {
            width: min(1120px, 92%);
            margin: 0 auto;
            padding: 64px 0 48px;
            animation: load-in .55s ease-out;
        }

        .hero {
            display: grid;
            gap: 18px;
            margin-bottom: 30px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .03em;
            text-transform: uppercase;
            color: #0f5f7f;
            background: #e5f3ff;
            border: 1px solid #cce7fb;
        }

        .eyebrow::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #0ea5e9;
            animation: pulse 2s ease-in-out infinite;
        }

        h1 {
            margin: 0;
            max-width: 760px;
            line-height: 1.06;
            font-size: clamp(34px, 5vw, 58px);
            letter-spacing: -0.03em;
        }

        .subtitle {
            margin: 0;
            max-width: 760px;
            font-size: clamp(16px, 2vw, 20px);
            line-height: 1.5;
            color: var(--ink-muted);
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 4px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .btn.primary {
            color: #fff;
            background: linear-gradient(135deg, var(--accent), var(--accent-strong));
            box-shadow: 0 10px 28px rgba(15, 118, 110, .22);
        }

        .btn.secondary {
            color: var(--ink);
            background: var(--surface-strong);
            border: 1px solid var(--line);
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 14px;
        }

        .card {
            padding: 22px;
            border-radius: 16px;
            border: 1px solid var(--line);
            background: var(--surface-strong);
            box-shadow: 0 6px 20px rgba(16, 32, 58, .06);
        }

        .card.main {
            grid-column: span 7;
        }

        .card.side {
            grid-column: span 5;
        }

        .card.full {
            grid-column: span 12;
        }

        .card h2 {
            margin: 0 0 12px;
            font-size: 19px;
        }

        .card p {
            margin: 0;
            color: var(--ink-muted);
            line-height: 1.6;
        }

        .endpoints {
            margin: 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 10px;
        }

        .endpoints li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 10px;
            background: #f4f9ff;
        }

        code {
            font-family: "IBM Plex Mono", monospace;
            font-size: 13px;
            color: #1f2937;
        }

        .footer {
            margin-top: 20px;
            color: #6b7b93;
            font-size: 13px;
        }

        @keyframes load-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: .55;
                transform: scale(.9);
            }
        }

        @media (max-width: 860px) {
            .card.main,
            .card.side,
            .card.full {
                grid-column: span 12;
            }

            .shell {
                padding-top: 44px;
            }
        }
    </style>
</head>
<body>
<main class="shell">
    <header class="hero">
        <span class="eyebrow">Product Integration Platform</span>
        <h1>{{ config('app.name', 'Productor') }} streamlines catalog ingest, processing, and partner distribution.</h1>
        <p class="subtitle">
            This service powers B2B product synchronization for companies and partners with queue-driven processing,
            admin operations, and API access under one backend.
        </p>
        <div class="actions">
            <a class="btn primary" href="{{ route('healthz') }}">Check Health Endpoint</a>
            <a class="btn secondary" href="/proudmin">Open Admin Panel</a>
        </div>
    </header>

    <section class="grid">
        <article class="card main">
            <h2>Core Endpoints</h2>
            <ul class="endpoints">
                <li><code>GET /healthz</code> - runtime availability signal for monitoring</li>
                <li><code>POST /api/v1/companies/login</code> - company API token exchange</li>
                <li><code>POST /api/v1/partners/login</code> - partner API token exchange</li>
                <li><code>/proudmin</code> - admin panel and operational workflows</li>
            </ul>
        </article>

        <article class="card side">
            <h2>Operational Baseline</h2>
            <ul class="endpoints">
                <li><code>php artisan migrate --seed</code></li>
                <li><code>php artisan queue:work</code></li>
                <li><code>php artisan schedule:work</code></li>
                <li><code>php artisan horizon</code></li>
            </ul>
        </article>

        <article class="card full">
            <h2>Stack</h2>
            <p>
                Laravel {{ app()->version() }}, PHP {{ PHP_VERSION }}, Redis-backed queues, Elasticsearch integration,
                and RabbitMQ messaging for product delivery workflows.
            </p>
        </article>
    </section>

    <div class="footer">
        Environment: <code>{{ app()->environment() }}</code>
    </div>
</main>
</body>
</html>
