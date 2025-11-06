<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>halo bid</title>
    <style>
        :root{
            --pink-1: #FF7889;
            --pink-2: #EE4392;
            --pink-3: #FF9190;
            --white: #ffffff;
            --max-width: 1100px;
        }
        body{font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; margin:0; background:linear-gradient(180deg,var(--white), #fffefc); color:#222}
        .container{max-width:var(--max-width); margin:0 auto; padding:24px}
        a{color:inherit; text-decoration:none}
        .btn{display:inline-block; padding:8px 14px; border-radius:8px; cursor:pointer}
        .btn-primary{background:linear-gradient(90deg,var(--pink-2),var(--pink-3)); color:var(--white); border:0}
        .card{border-radius:10px; padding:16px; box-shadow:0 6px 18px rgba(0,0,0,0.06); background:var(--white)}
        header{background:linear-gradient(90deg,var(--pink-1),var(--pink-2)); color:var(--white)}
        .nav{display:flex; align-items:center; justify-content:space-between}
        .nav a{color:var(--white); margin-right:12px}
        .brand{font-weight:700; font-size:20px}
        footer{padding:24px 0; text-align:center; color:#666}
        .grid{display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px}
        .muted{color:#777}
    </style>
</head>
<body>
    <header>
        <div class="container nav">
            @include('partials.navbar')
        </div>
    </header>

    <main class="container" style="margin-top:22px; margin-bottom:40px;">
        @if(session('success'))
            <div class="card" style="background:#eafff5; border-left:4px solid var(--pink-1); margin-bottom:12px">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer>
        <div class="container">
            @include('partials.footer')
        </div>
    </footer>
</body>
</html>
