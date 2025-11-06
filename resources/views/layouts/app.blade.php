<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>halo bid</title>
    <!-- Favicons & Web App Manifest -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo/logo_h.jpg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo/logo_h.jpg') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo/logo_h.jpg') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#ffffff">
    <style>
        :root{
            --pink-1: #FF7889;
            --pink-2: #EE4392;
            --pink-3: #FF9190;
            --white: #ffffff;
            --max-width: 1100px;
            --gap: 16px;
        }

        /* Base */
        html,body{height:100%;}
        body{font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; margin:0; background:linear-gradient(180deg,var(--white), #fffefc); color:#222; -webkit-font-smoothing:antialiased}
        .container{max-width:var(--max-width); margin:0 auto; padding:20px}
        a{color:inherit; text-decoration:none}
        .btn{display:inline-flex; align-items:center; justify-content:center; padding:8px 14px; border-radius:8px; cursor:pointer; font-weight:600}
        .btn-primary{background:linear-gradient(90deg,var(--pink-2),var(--pink-3)); color:var(--white); border:0}
        .card{border-radius:10px; padding:14px; box-shadow:0 6px 18px rgba(0,0,0,0.06); background:var(--white)}
        header{background:linear-gradient(90deg,var(--pink-1),var(--pink-2)); color:var(--white)}
        .brand{font-weight:700; font-size:20px}
        footer{padding:24px 0; text-align:center; color:#666}
        .muted{color:#777}

        /* Grid for product listings */
        .grid{display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:var(--gap)}
        .card img, .product-hero img{width:100%; height:auto; display:block; border-radius:8px}

        /* Navbar layout */
        .nav{display:flex; align-items:center; gap:12px}
        .nav-left{display:flex; align-items:center; gap:12px}
        .nav-links{display:flex; gap:12px; align-items:center}
        .nav-right{margin-left:auto; display:flex; gap:10px; align-items:center}
        .nav a, .nav button{color:var(--white)}

        /* Mobile adjustments */
        .nav-toggle{display:none; background:transparent; border:0; color:var(--white); font-size:20px}
        .mobile-only{display:none}

        /* Product detail layout */
        .product-detail{display:flex; gap:18px; align-items:flex-start}
        .product-side{flex:1}
        .product-info{width:360px}

        /* Responsive rules */
        @media (max-width: 800px){
            .container{padding:16px}
            .nav-links{display:none; position:absolute; top:64px; right:16px; background:linear-gradient(90deg,var(--pink-1),var(--pink-2)); padding:12px; border-radius:8px; box-shadow:0 8px 24px rgba(0,0,0,0.12); flex-direction:column}
            .nav-links.open{display:flex}
            .nav-toggle{display:inline-flex}
            .nav-right{position:relative}
            .product-detail{flex-direction:column}
            .product-info{width:100%}
            .card{padding:12px}
            .brand{font-size:18px}
            .grid{grid-template-columns:1fr; gap:12px}
            .mobile-only{display:inline-block}
            .desktop-only{display:none}
        }

        /* Responsive tables: stack on small screens */
        .table-responsive{overflow:auto}
        table.responsive-table{width:100%; border-collapse:collapse}
        table.responsive-table th, table.responsive-table td{padding:8px 6px; border-bottom:1px solid #f0f0f0}
        @media (max-width:600px){
            table.responsive-table thead{display:none}
            table.responsive-table tr{display:block; margin-bottom:12px}
            table.responsive-table td{display:block; text-align:left; padding:6px 0}
            table.responsive-table td::before{font-weight:600; content:attr(data-label); display:inline-block; width:110px}
            table.responsive-table td img{width:84px; height:auto; margin-bottom:6px}
        }

        /* Forms */
        .form-container{max-width:520px; margin:0 auto}
        .form-row{margin-bottom:10px}
        .form-row label{display:block; margin-bottom:6px}
        .form-row input, .form-row select, .form-row textarea{width:100%; padding:10px; border-radius:6px; border:1px solid #eee}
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
