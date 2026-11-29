<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GO Market - Premium Equipment</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --brand-yellow: #facc15; 
            --brand-dark: #0f172a; 
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg-gray: #f8fafc; 
        }

        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0; 
            background: var(--bg-gray); 
            color: var(--text-main); 
            line-height: 1.5;
        }

        nav { 
            background: #ffffff; 
            border-bottom: 1px solid #e2e8f0; 
            padding: 0 5%; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            height: 80px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo { 
            font-size: 1.6rem; 
            font-weight: 800; 
            text-decoration: none; 
            color: var(--brand-dark); 
            letter-spacing: -0.025em;
            text-transform: uppercase;
        }

        .logo span { color: var(--brand-yellow); }

        .nav-links { display: flex; align-items: center; gap: 2rem; }

        .nav-links a, .nav-links button { 
            text-decoration: none; 
            color: var(--text-muted); 
            font-weight: 600; 
            font-size: 0.9rem;
            transition: all 0.2s ease; 
            background: none;
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .nav-links a:hover, .nav-links button:hover { color: var(--brand-dark); }

        .cart-link {
            background: var(--brand-dark) !important;
            color: #fff !important;
            padding: 10px 20px !important;
            border-radius: 12px !important;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.2);
        }

        .cart-link:hover {
            transform: translateY(-2px);
            background: var(--brand-yellow) !important;
            color: #000 !important;
        }

        .login-link {
            display: inline-flex;
            align-items: center;
            background: var(--brand-yellow) !important;
            color: #000 !important;
            padding: 10px 20px !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 14px 0 rgba(250, 204, 21, 0.39);
        }

        .login-link:hover {
            transform: scale(1.02);
            background: #eab308 !important;
            color: #000 !important;
            box-shadow: 0 6px 20px rgba(250, 204, 21, 0.23);
        }

        .profile-icon-link {
            display: inline-grid !important;
            place-items: center;
            width: 44px;
            height: 44px;
            padding: 0 !important;
            border: 2px solid rgba(250, 204, 21, 0.45) !important;
            border-radius: 50%;
            background: linear-gradient(145deg, #0f172a, #334155) !important;
            color: var(--brand-yellow) !important;
            box-shadow: 0 5px 14px rgba(15, 23, 42, 0.18);
        }

        .profile-icon-link:hover {
            transform: translateY(-2px);
            background: var(--brand-yellow) !important;
            color: var(--brand-dark) !important;
            border-color: var(--brand-yellow) !important;
        }

        .profile-icon-link svg { width: 22px; height: 22px; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }

        .container { 
            max-width: 1200px; 
            margin: 3rem auto; 
            padding: 0 2rem; 
        }

        /* Modernized Alert Boxes */
        .alert {
            padding: 1.25rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            border: 1px solid transparent;
        }
        .alert-success { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .alert-error { background: #fef2f2; color: #991b1b; border-color: #fecaca; }

        .btn { 
            padding: 0.8rem 1.5rem; 
            border-radius: 12px; 
            border: none; 
            cursor: pointer; 
            font-weight: 700; 
            transition: all 0.3s ease; 
            font-family: inherit;
        }

        .btn-yellow { 
            background: var(--brand-yellow); 
            color: #000; 
            box-shadow: 0 4px 14px 0 rgba(250, 204, 21, 0.39);
        }

        .btn-yellow:hover { 
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(250, 204, 21, 0.23);
        }

        .logout-btn { color: #f43f5e !important; }
    </style>
    @livewireStyles
</head>
<body>
    <nav>
        <a href="/" class="logo">GO<span>.</span>MARKET</a>
        <div class="nav-links">
            <a href="/">Catalog</a>
            <a href="/orders">Orders</a>
            <a href="{{ route('wishlist') }}">Wishlist</a>
            
            @auth
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @endauth

            <a href="/cart" class="cart-link">
                <span>🛒</span> Cart
            </a>
            @auth
                <a href="{{ route('profile.edit') }}" class="profile-icon-link" aria-label="Profile settings" title="Profile settings">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.1a7.5 7.5 0 0115 0A17.9 17.9 0 0112 22.5a17.9 17.9 0 01-7.5-2.4z" />
                    </svg>
                    <span class="sr-only">Profile</span>
                </a>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="login-link">Login</a>
            @endguest
        </div>
    </nav>

    <div class="container">
        @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        @if(session()->has('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif
        
        {{-- Hybrid logic to support both Livewire and Controllers --}}
        @if(isset($slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </div>

    @livewireScripts
</body>
</html>