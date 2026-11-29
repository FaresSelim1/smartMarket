<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMF | User Login</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 2.5rem; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); width: 100%; max-width: 400px; border-top: 6px solid #facc15; }
        h2 { text-align: center; color: #1e293b; margin-bottom: 0.5rem; }
        p { text-align: center; color: #64748b; margin-bottom: 2rem; font-size: 0.9rem; }
        label { display: block; margin-bottom: 0.5rem; color: #475569; font-weight: 600; font-size: 0.9rem; }
        input { width: 100%; padding: 12px; margin-bottom: 1.2rem; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; transition: 0.3s; }
        input:focus { border-color: #facc15; outline: none; box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.2); }
        .btn-yellow { background: #facc15; border: none; padding: 12px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.2s; font-size: 1rem; }
        .btn-yellow:hover { background: #eab308; }
        .error { color: #dc2626; font-size: 0.8rem; margin-top: -1rem; margin-bottom: 1rem; display: block; }
        .footer-links { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; }
        .link { color: #2563eb; text-decoration: none; font-weight: 500; }
        .link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Welcome Back</h2>
        <p>Login to access your SMF equipment orders</p>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div>
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password') <span class="error">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn-yellow">Sign In</button>
        </form>

        <div class="footer-links">
            <span style="color: #64748b;">Don't have an account?</span> 
            <a href="{{ route('register') }}" class="link">Create one now</a>
        </div>
    </div>
</body>
</html>