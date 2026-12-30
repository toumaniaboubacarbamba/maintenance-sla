<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SYTEG Maintenance — Gestion des incidents & SLA</title>
        <link rel="icon" href="{{ asset('images/logo-syteg.png') }}">
        <style>
            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

            :root {
                --syteg-green: #083908;
                --syteg-green-light: #0f540f;
                --syteg-orange: #f58f25;
                --syteg-orange-dark: #d97706;
                --bg: #f4f6f4;
                --surface: #ffffff;
                --text: #162016;
                --muted: #526152;
                --border: #dce3dc;
            }

            body {
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                background: var(--bg);
                color: var(--text);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .topbar {
                background: var(--syteg-green);
                border-bottom: 3px solid var(--syteg-orange);
                color: #fff;
            }

            .topbar-inner {
                max-width: 1024px;
                margin: 0 auto;
                padding: 1rem 1.5rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                text-decoration: none;
                color: #fff;
            }

            .brand img {
                height: 2.75rem;
                width: 2.75rem;
                padding: 0.25rem;
                background: #fff;
                border-radius: 0.5rem;
                object-fit: contain;
            }

            .brand-title {
                font-size: 1.125rem;
                font-weight: 700;
                letter-spacing: -0.01em;
            }

            .brand-sub {
                font-size: 0.8rem;
                color: rgba(255, 255, 255, 0.78);
            }

            .badge-hours {
                font-size: 0.8rem;
                background: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.18);
                color: #fff;
                padding: 0.4rem 0.75rem;
                border-radius: 9999px;
            }

            main {
                flex: 1;
                max-width: 1024px;
                width: 100%;
                margin: 0 auto;
                padding: 3rem 1.5rem;
                display: flex;
                flex-direction: column;
                justify-content: center;
                gap: 2rem;
            }

            .hero {
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: 1rem;
                padding: 2.25rem;
                box-shadow: 0 1px 3px rgba(8, 57, 8, 0.06);
                display: flex;
                flex-direction: column;
                gap: 1.15rem;
            }

            .hero-kicker {
                display: inline-block;
                font-size: 0.78rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                color: var(--syteg-orange-dark);
            }

            .hero h1 {
                font-size: clamp(1.75rem, 3vw, 2.35rem);
                line-height: 1.2;
                font-weight: 800;
                color: var(--syteg-green);
                max-width: 720px;
            }

            .hero p {
                font-size: 1rem;
                line-height: 1.6;
                color: var(--muted);
                max-width: 680px;
            }

            .actions {
                display: flex;
                align-items: center;
                gap: 1rem;
                flex-wrap: wrap;
                padding-top: 0.25rem;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                text-decoration: none;
                font-weight: 600;
                font-size: 0.95rem;
                padding: 0.8rem 1.35rem;
                border-radius: 0.65rem;
                transition: background 0.15s ease, color 0.15s ease;
            }

            .btn-primary {
                background: var(--syteg-orange);
                color: #fff;
            }

            .btn-primary:hover {
                background: var(--syteg-orange-dark);
            }

            .auth-note {
                font-size: 0.9rem;
                color: var(--muted);
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 1.25rem;
            }

            .card {
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: 0.9rem;
                padding: 1.5rem;
                display: flex;
                flex-direction: column;
                gap: 0.65rem;
            }

            .card-badge {
                display: inline-block;
                align-self: flex-start;
                font-size: 0.75rem;
                font-weight: 600;
                padding: 0.25rem 0.6rem;
                border-radius: 9999px;
                background: #fff3e5;
                color: var(--syteg-orange-dark);
            }

            .card h2 {
                font-size: 1.08rem;
                font-weight: 700;
                color: var(--syteg-green);
            }

            .card p {
                font-size: 0.9rem;
                line-height: 1.55;
                color: var(--muted);
            }

            footer {
                border-top: 1px solid var(--border);
                background: var(--surface);
            }

            .footer-inner {
                max-width: 1024px;
                margin: 0 auto;
                padding: 1rem 1.5rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                flex-wrap: wrap;
                font-size: 0.82rem;
                color: var(--muted);
            }
        </style>
    </head>
    <body>
        <header class="topbar">
            <div class="topbar-inner">
                <a href="{{ url('/') }}" class="brand">
                    <img src="{{ asset('images/logo-syteg.png') }}" alt="Logo SYTEG">
                    <div>
                        <div class="brand-title">SYTEG Maintenance</div>
                        <div class="brand-sub">Portail unifié des incidents &amp; engagements SLA</div>
                    </div>
                </a>
                <span class="badge-hours">Lun–Ven · 08h30–12h30 &amp; 13h30–17h30</span>
            </div>
        </header>

        <main>
            <section class="hero">
                <span class="hero-kicker">Portail interne inter-services</span>
                <h1>Un seul espace pour déclarer, suivre et traiter vos incidents</h1>
                <p>
                    Connectez-vous avec votre compte unique pour déclarer un incident vers le service concerné
                    (Technique, Commercial, SAP, PMO), consulter les délais de résolution et traiter les demandes
                    attribuées à votre service.
                </p>
                <div class="actions">
                    <a href="{{ url('/admin') }}" class="btn btn-primary">
                        @auth
                            Ouvrir mon espace SYTEG &rarr;
                        @else
                            Se connecter à l’espace SYTEG &rarr;
                        @endauth
                    </a>
                    @auth
                        <span class="auth-note">Connecté en tant que <strong>{{ auth()->user()->name }}</strong></span>
                    @endauth
                </div>
            </section>

            <section class="grid" aria-label="Fonctionnalités">
                <article class="card">
                    <span class="card-badge">Tous les collaborateurs</span>
                    <h2>Mes demandes</h2>
                    <p>Déclarez un incident vers n’importe quel service avec capture d’écran, suivez le délai de résolution et échangez via le fil de suivi.</p>
                </article>

                <article class="card">
                    <span class="card-badge">Responsables &amp; membres</span>
                    <h2>Incidents à traiter</h2>
                    <p>Chaque responsable qualifie le SLA et assigne les tickets de son service à son équipe ou à lui-même ; le Service Technique supervise l’ensemble.</p>
                </article>

                <article class="card">
                    <span class="card-badge">Partage</span>
                    <h2>Base de connaissances</h2>
                    <p>Consultez les procédures validées pour résoudre rapidement les incidents courants avant même d’ouvrir un ticket.</p>
                </article>
            </section>
        </main>

        <footer>
            <div class="footer-inner">
                <span>&copy; {{ date('Y') }} SYTEG Maintenance</span>
                <span>Calcul des délais SLA en heures ouvrées, hors jours fériés</span>
            </div>
        </footer>
    </body>
</html>
