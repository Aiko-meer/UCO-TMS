<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify your email | UCO-TMS</title>
    <link rel="icon" type="image/png" href="/assets/images/uz-logo.png">
    <style>
        :root { color-scheme: light; --forest: #152C1F; --lime: #8DF01A; --cream: #FBF9F2; --muted: #5b6b60; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
               background: var(--forest); font-family: system-ui, -apple-system, "Segoe UI", sans-serif; color: var(--forest); }
        .card { width: 100%; max-width: 440px; background: var(--cream); border-radius: 16px; padding: 32px;
                box-shadow: 0 20px 50px rgba(0,0,0,.35); }
        h1 { margin: 0 0 8px; font-size: 22px; }
        p { color: var(--muted); line-height: 1.55; margin: 0 0 16px; }
        .ok { background: #e6f6cf; color: #25401a; padding: 10px 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .err { background: #fde2e1; color: #5b1a17; padding: 10px 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        button { font: inherit; font-weight: 600; border: 0; border-radius: 10px; padding: 10px 16px; cursor: pointer; }
        .primary { background: var(--lime); color: var(--forest); }
        .link { background: none; color: var(--muted); text-decoration: underline; padding: 10px 4px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Verify your email</h1>
        <p>We sent a verification link to <strong>{{ auth()->user()->email }}</strong>.
           Open it to finish signing in. You can't use UCO-TMS until your email is verified.</p>

        @if (session('status') === 'verification-link-sent')
            <div class="ok">A new verification link has been sent.</div>
        @endif

        @if (session('error'))
            <div class="err">{{ session('error') }}</div>
        @endif

        <div class="row">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="primary">Resend verification email</button>
            </form>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="link">Log out</button>
            </form>
        </div>
    </div>
</body>
</html>
