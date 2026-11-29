@extends('layouts.app')

@section('content')
    <style>
        .profile-page { max-width: 1080px; margin: 0 auto; }
        .profile-page-heading { display: flex; justify-content: space-between; align-items: end; gap: 1rem; margin-bottom: 1.5rem; }
        .profile-page-heading h1 { margin: 0; color: var(--brand-dark); font-size: 1.8rem; font-weight: 900; }
        .profile-page-heading p { margin: 0.35rem 0 0; color: var(--text-muted); }
        .profile-catalog-link { color: var(--brand-dark); font-size: 0.85rem; font-weight: 800; text-decoration: none; white-space: nowrap; }
        .profile-catalog-link:hover { color: #b45309; }

        .profile-hero { position: relative; display: grid; grid-template-columns: minmax(0, 1fr) 300px; align-items: center; gap: 2rem; overflow: hidden; padding: 2rem 2.25rem; border: 1px solid rgba(250,204,21,0.22); border-radius: 26px; background: linear-gradient(120deg, #0f172a 0%, #172554 100%); color: #fff; box-shadow: 0 18px 38px rgba(15,23,42,0.15); }
        .profile-hero::after { position: absolute; top: -110px; right: 220px; width: 250px; height: 250px; border-radius: 50%; background: rgba(250,204,21,0.08); content: ""; pointer-events: none; }
        .profile-identity { position: relative; z-index: 1; display: flex; align-items: center; gap: 1.35rem; min-width: 0; }
        .profile-avatar { display: grid; flex: 0 0 82px; place-items: center; width: 82px; height: 82px; border: 4px solid rgba(255,255,255,0.22); border-radius: 50%; background: var(--brand-yellow); color: var(--brand-dark); font-size: 2rem; font-weight: 900; box-shadow: 0 8px 20px rgba(0,0,0,0.18); }
        .profile-member-label { color: var(--brand-yellow); font-size: 0.68rem; font-weight: 900; letter-spacing: 0.16em; text-transform: uppercase; }
        .profile-identity h2 { margin: 0.3rem 0 0.2rem; color: #fff; font-size: 1.5rem; font-weight: 900; overflow-wrap: anywhere; }
        .profile-identity p { margin: 0; color: rgba(255,255,255,0.72); font-size: 0.9rem; overflow-wrap: anywhere; }
        .profile-member-since { display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 0.9rem; color: rgba(255,255,255,0.68); font-size: 0.75rem; }
        .profile-member-since svg { width: 15px; height: 15px; color: var(--brand-yellow); }
        .profile-hero-stats { position: relative; z-index: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; }
        .profile-stat { padding: 1rem; border: 1px solid rgba(255,255,255,0.13); border-radius: 16px; background: rgba(255,255,255,0.07); backdrop-filter: blur(6px); }
        .profile-stat strong { display: block; color: var(--brand-yellow); font-size: 1.5rem; font-weight: 900; line-height: 1.1; }
        .profile-stat span { display: block; margin-top: 0.45rem; color: rgba(255,255,255,0.72); font-size: 0.67rem; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; }

        .profile-content-grid { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(270px, 0.8fr); align-items: start; gap: 1.5rem; margin-top: 1.5rem; }
        .profile-card { border: 1px solid #e2e8f0; border-radius: 22px; background: #fff; box-shadow: 0 12px 30px rgba(15,23,42,0.045); }
        .profile-form-card { padding: 1.75rem 2rem 2rem; }
        .profile-card-heading { display: flex; align-items: center; gap: 0.9rem; margin-bottom: 1.5rem; padding-bottom: 1.25rem; border-bottom: 1px solid #eef2f7; }
        .profile-heading-icon { display: grid; flex: 0 0 44px; place-items: center; width: 44px; height: 44px; border-radius: 14px; background: #fef3c7; color: var(--brand-dark); }
        .profile-heading-icon svg { width: 22px; height: 22px; }
        .profile-card-heading h2 { margin: 0; color: var(--brand-dark); font-size: 1.1rem; font-weight: 900; }
        .profile-card-heading p { margin: 0.25rem 0 0; color: var(--text-muted); font-size: 0.8rem; }
        .profile-form-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .profile-form-group { min-width: 0; margin-bottom: 0.5rem; }
        .profile-form-group label { display: block; margin-bottom: 0.5rem; color: #334155; font-size: 0.78rem; font-weight: 850; }
        .profile-form-group input { width: 100%; box-sizing: border-box; padding: 0.88rem 0.95rem; border: 1px solid #cbd5e1; border-radius: 12px; background: #fbfdff; color: var(--text-main); font: inherit; font-size: 0.9rem; transition: border-color 0.2s, box-shadow 0.2s, background 0.2s; }
        .profile-form-group input:focus { outline: none; border-color: #eab308; background: #fff; box-shadow: 0 0 0 4px rgba(250,204,21,0.16); }
        .profile-error { display: block; margin-top: 0.4rem; color: #dc2626; font-size: 0.76rem; font-weight: 700; }
        .profile-form-footer { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid #eef2f7; }
        .profile-form-note { margin: 0; color: var(--text-muted); font-size: 0.76rem; }
        .profile-form-footer .btn { flex: 0 0 auto; }

        .profile-sidebar { display: grid; gap: 1rem; }
        .profile-links-card { padding: 1.5rem; }
        .profile-links-card h2 { margin: 0; color: var(--brand-dark); font-size: 1rem; font-weight: 900; }
        .profile-links-intro { margin: 0.35rem 0 1rem; color: var(--text-muted); font-size: 0.8rem; }
        .profile-quick-links { display: grid; gap: 0.5rem; }
        .profile-quick-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; border: 1px solid transparent; border-radius: 14px; color: var(--brand-dark); text-decoration: none; transition: background 0.2s, border-color 0.2s, transform 0.2s; }
        .profile-quick-link:hover { transform: translateX(2px); border-color: #fde68a; background: #fffbeb; }
        .profile-quick-icon { display: grid; flex: 0 0 38px; place-items: center; width: 38px; height: 38px; border-radius: 12px; background: #f1f5f9; color: var(--brand-dark); }
        .profile-quick-icon svg { width: 19px; height: 19px; }
        .profile-quick-copy { min-width: 0; flex: 1; }
        .profile-quick-copy strong { display: block; font-size: 0.82rem; font-weight: 850; }
        .profile-quick-copy small { display: block; margin-top: 0.15rem; color: var(--text-muted); font-size: 0.7rem; }
        .profile-quick-arrow { width: 17px; height: 17px; color: #94a3b8; }
        .profile-help-card { padding: 1.25rem 1.4rem; border-radius: 20px; background: #fef9c3; }
        .profile-help-card strong { display: block; color: var(--brand-dark); font-size: 0.83rem; font-weight: 900; }
        .profile-help-card p { margin: 0.35rem 0 0; color: #475569; font-size: 0.76rem; line-height: 1.55; }

        @media (max-width: 850px) {
            .profile-hero { grid-template-columns: 1fr; gap: 1.5rem; }
            .profile-hero-stats { max-width: 380px; }
            .profile-content-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .profile-page-heading { align-items: start; flex-direction: column; }
            .profile-hero { padding: 1.5rem; }
            .profile-identity { align-items: flex-start; gap: 1rem; }
            .profile-avatar { flex-basis: 62px; width: 62px; height: 62px; font-size: 1.5rem; }
            .profile-identity h2 { font-size: 1.15rem; }
            .profile-form-card { padding: 1.35rem; }
            .profile-form-fields { grid-template-columns: 1fr; gap: 0.25rem; }
            .profile-form-footer { align-items: stretch; flex-direction: column; }
            .profile-form-footer .btn { width: 100%; }
        }
    </style>

    <div class="profile-page">
        <header class="profile-page-heading">
            <div>
                <h1>Profile settings</h1>
                <p>Manage your GO Market account and preferences.</p>
            </div>
            <a href="{{ route('home') }}" class="profile-catalog-link">← Continue shopping</a>
        </header>

        <section class="profile-hero" aria-label="Account overview">
            <div class="profile-identity">
                <div class="profile-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}</div>
                <div>
                    <span class="profile-member-label">GO Market member</span>
                    <h2>{{ $user->name }}</h2>
                    <p>{{ $user->email }}</p>
                    <span class="profile-member-since">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>
                        Customer since {{ $user->created_at->format('F Y') }}
                    </span>
                </div>
            </div>

            <div class="profile-hero-stats">
                <div class="profile-stat">
                    <strong>{{ $ordersCount }}</strong>
                    <span>Orders placed</span>
                </div>
                <div class="profile-stat">
                    <strong>{{ $wishlistCount }}</strong>
                    <span>Saved items</span>
                </div>
            </div>
        </section>

        <div class="profile-content-grid">
            <section class="profile-card profile-form-card">
                <header class="profile-card-heading">
                    <span class="profile-heading-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.1a7.5 7.5 0 0115 0A17.9 17.9 0 0112 22.5a17.9 17.9 0 01-7.5-2.4z" />
                        </svg>
                    </span>
                    <span>
                        <h2>Personal information</h2>
                        <p>Edit the details used for your account.</p>
                    </span>
                </header>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="profile-form-fields">
                        <div class="profile-form-group">
                            <label for="name">Full name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" autocomplete="name" required>
                            @error('name') <span class="profile-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="profile-form-group">
                            <label for="email">Email address</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
                            @error('email') <span class="profile-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="profile-form-footer">
                        <p class="profile-form-note">Your account details are only visible to you.</p>
                        <button type="submit" class="btn btn-yellow">Save changes</button>
                    </div>
                </form>
            </section>

            <aside class="profile-sidebar">
                <section class="profile-card profile-links-card">
                    <h2>Your account</h2>
                    <p class="profile-links-intro">Jump to the things you use most.</p>

                    <nav class="profile-quick-links" aria-label="Account links">
                        <a href="{{ route('orders.index') }}" class="profile-quick-link">
                            <span class="profile-quick-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                </svg>
                            </span>
                            <span class="profile-quick-copy"><strong>Order history</strong><small>Track your recent purchases</small></span>
                            <svg class="profile-quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>

                        <a href="{{ route('wishlist') }}" class="profile-quick-link">
                            <span class="profile-quick-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.8 8.7c0 5.2-8.8 10-8.8 10s-8.8-4.8-8.8-10a4.7 4.7 0 018.8-2.3 4.7 4.7 0 018.8 2.3z" />
                                </svg>
                            </span>
                            <span class="profile-quick-copy"><strong>My wishlist</strong><small>See your saved products</small></span>
                            <svg class="profile-quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>

                        <a href="{{ route('cart') }}" class="profile-quick-link">
                            <span class="profile-quick-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 8H6M10 21h.01M18 21h.01" />
                                </svg>
                            </span>
                            <span class="profile-quick-copy"><strong>Shopping cart</strong><small>Review items before checkout</small></span>
                            <svg class="profile-quick-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </nav>
                </section>

                <div class="profile-help-card">
                    <strong>Need a hand?</strong>
                    <p>Your profile keeps your orders, wishlist, and shopping activity together in one place.</p>
                </div>
            </aside>
        </div>
    </div>
@endsection
