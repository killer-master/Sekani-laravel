@extends('layouts.app')

@section('content')
    <style>
        .dashboard-preview {
            --dashboard-accent: var(--sekani-color, #ff5a0a);
            --dashboard-bg: #f5f6f8;
            --dashboard-ink: #232323;
            --dashboard-muted: #74777d;
            min-height: 100vh;
            padding: clamp(1.5rem, 4vw, 3.5rem) 0;
            background:
                radial-gradient(ellipse at 92% 3%, rgba(255, 90, 10, .09), transparent 28rem),
                var(--dashboard-bg);
        }

        .dashboard-preview-shell {
            max-width: 1240px;
        }

        .dashboard-preview-eyebrow {
            color: var(--dashboard-accent);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .17em;
            text-transform: uppercase;
        }

        .dashboard-preview-title {
            margin: .45rem 0;
            color: var(--dashboard-ink);
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(2.1rem, 5vw, 3.4rem);
            font-weight: 500;
            letter-spacing: -.04em;
        }

        .dashboard-preview-subtitle {
            max-width: 42rem;
            color: var(--dashboard-muted);
            line-height: 1.7;
        }

        .dashboard-preview-profile {
            display: flex;
            align-items: center;
            gap: .8rem;
            border: 1px solid #e8e9eb;
            border-radius: 999px;
            padding: .55rem 1rem .55rem .6rem;
            background: rgba(255, 255, 255, .85);
            color: var(--dashboard-ink);
        }

        .dashboard-preview-avatar {
            display: grid;
            width: 2.5rem;
            height: 2.5rem;
            place-items: center;
            border-radius: 50%;
            background: rgba(255, 90, 10, .12);
            color: var(--dashboard-accent);
            font-weight: 800;
        }

        .dashboard-preview-panel {
            border: 1px solid #e9eaec;
            border-radius: 1.15rem;
            background: #fff;
            box-shadow: 0 10px 32px rgba(28, 31, 35, .055);
        }

        .dashboard-preview-welcome {
            position: relative;
            overflow: hidden;
            padding: clamp(1.5rem, 4vw, 2.5rem);
            background:
                radial-gradient(circle at 90% 10%, rgba(255, 255, 255, .16), transparent 18rem),
                linear-gradient(120deg, #1d1d1d, #30302f);
            color: #fff;
        }

        .dashboard-preview-welcome::after {
            position: absolute;
            right: -2rem;
            bottom: -5rem;
            width: 15rem;
            height: 15rem;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 50%;
            box-shadow: 0 0 0 2rem rgba(255, 255, 255, .025), 0 0 0 4rem rgba(255, 255, 255, .02);
            content: "";
            pointer-events: none;
        }

        .dashboard-preview-welcome h2 {
            position: relative;
            z-index: 1;
            max-width: 42rem;
            margin: .5rem 0;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(1.65rem, 4vw, 2.5rem);
            font-weight: 500;
        }

        .dashboard-preview-welcome p {
            position: relative;
            z-index: 1;
            max-width: 42rem;
            margin: 0;
            color: #d3d3d3;
            line-height: 1.7;
        }

        .dashboard-preview-welcome .welcome-accent {
            color: var(--dashboard-accent);
        }

        .dashboard-preview-section-title {
            color: var(--dashboard-ink);
            font-size: 1.1rem;
            font-weight: 750;
        }

        .dashboard-preview-section-copy {
            color: var(--dashboard-muted);
            font-size: .9rem;
        }

        .dashboard-preview-card {
            display: flex;
            height: 100%;
            flex-direction: column;
            border: 1px solid #e8e9eb;
            border-radius: 1rem;
            padding: clamp(1.15rem, 2.5vw, 1.6rem);
            background: #fff;
            box-shadow: 0 8px 26px rgba(28, 31, 35, .04);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .dashboard-preview-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 90, 10, .38);
            box-shadow: 0 16px 36px rgba(28, 31, 35, .09);
        }

        .dashboard-preview-icon {
            display: grid;
            width: 3rem;
            height: 3rem;
            place-items: center;
            border-radius: .9rem;
            background: rgba(255, 90, 10, .1);
            color: var(--dashboard-accent);
            font-size: 1.15rem;
        }

        .dashboard-preview-card h3 {
            margin: 1.2rem 0 .45rem;
            color: var(--dashboard-ink);
            font-size: 1.1rem;
            font-weight: 750;
        }

        .dashboard-preview-card p {
            flex: 1;
            margin: 0 0 1.25rem;
            color: var(--dashboard-muted);
            font-size: .9rem;
            line-height: 1.7;
        }

        .dashboard-preview-action {
            display: inline-flex;
            min-height: 2.85rem;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            border: 1px solid #252525;
            border-radius: 999px;
            padding: .65rem 1rem;
            color: #252525;
            font-size: .86rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease;
        }

        .dashboard-preview-action:hover {
            border-color: var(--dashboard-accent);
            background: var(--dashboard-accent);
            color: #fff;
        }

        .dashboard-preview-help {
            border: 1px solid rgba(255, 90, 10, .18);
            border-radius: 1rem;
            padding: 1.2rem 1.35rem;
            background: rgba(255, 90, 10, .055);
        }

        .dashboard-preview-help i {
            color: var(--dashboard-accent);
        }

        .dashboard-preview-help p {
            margin: .25rem 0 0;
            color: var(--dashboard-muted);
            font-size: .88rem;
        }

        @media (max-width: 575.98px) {
            .dashboard-preview-profile {
                width: 100%;
                justify-content: flex-start;
                border-radius: .85rem;
            }

            .dashboard-preview-welcome {
                border-radius: 1rem !important;
            }

            .dashboard-preview-action {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .dashboard-preview-card,
            .dashboard-preview-action {
                transition: none;
            }
        }
    </style>

    <main class="dashboard-preview">
        <div class="container dashboard-preview-shell">
            <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <div class="dashboard-preview-eyebrow">Sekani administration</div>
                    <h1 class="dashboard-preview-title">Dashboard</h1>
                    <p class="dashboard-preview-subtitle mb-0">
                        Manage your menu, customers, and orders from one place.
                    </p>
                </div>
                <div class="dashboard-preview-profile">
                    <span class="dashboard-preview-avatar" aria-hidden="true">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <span>
                        <span class="d-block fw-semibold">{{ Auth::user()->name }}</span>
                        <span class="d-block small text-muted">Administrator</span>
                    </span>
                </div>
            </header>

            <section class="dashboard-preview-panel dashboard-preview-welcome rounded-4 mb-4">
                <div class="dashboard-preview-eyebrow">Control center</div>
                <h2>Everything you need to run <span class="welcome-accent">Sekani</span>.</h2>
                <p>Choose an area below to manage the latest updates across your business.</p>
            </section>

            <section class="mb-4" aria-labelledby="dashboard-preview-management">
                <div class="mb-3">
                    <h2 id="dashboard-preview-management" class="dashboard-preview-section-title mb-1">Management tools</h2>
                    <p class="dashboard-preview-section-copy mb-0">Quick access to your core admin tasks.</p>
                </div>

                <div class="row g-3 g-lg-4">
                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="dashboard-preview-card">
                            <span class="dashboard-preview-icon"><i class="fa-solid fa-tags" aria-hidden="true"></i></span>
                            <h3>Eatery categories</h3>
                            <p>Create and organize the categories customers use to browse the menu.</p>
                            <a href="{{ route('eaterycategory.index') }}" class="dashboard-preview-action">
                                Manage categories <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </article>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="dashboard-preview-card">
                            <span class="dashboard-preview-icon"><i class="fa-solid fa-utensils" aria-hidden="true"></i></span>
                            <h3>Eatery menu</h3>
                            <p>Add dishes and keep your menu items and prices up to date.</p>
                            <a href="{{ route('eatery.create') }}" class="dashboard-preview-action">
                                Add a menu item <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </article>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="dashboard-preview-card">
                            <span class="dashboard-preview-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                            <h3>Users</h3>
                            <p>Review user accounts and manage their account status.</p>
                            <a href="{{ route('user.index') }}" class="dashboard-preview-action">
                                Manage users <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </article>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="dashboard-preview-card">
                            <span class="dashboard-preview-icon"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
                            <h3>Order history</h3>
                            <p>Review customer orders and update their order status.</p>
                            <a href="{{ route('AdminHistory.index') }}" class="dashboard-preview-action">
                                Manage orders <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </article>
                    </div>
                </div>
            </section>

            <aside class="dashboard-preview-help d-flex align-items-start gap-3">
                <i class="fa-regular fa-lightbulb mt-1" aria-hidden="true"></i>
                <div>
                    <div class="fw-semibold">Quick tip</div>
                    <p>Use order history to keep customers informed as their orders move through each status.</p>
                </div>
            </aside>
        </div>
    </main>
@endsection
