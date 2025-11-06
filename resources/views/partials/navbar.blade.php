<div style="display:flex; align-items:center; gap:16px; width:100%">
    <div style="display:flex; align-items:center; gap:12px">
        <a href="/" class="brand">halo bid</a>
        <nav>
            @auth
                <a href="/dashboard">Dashboard</a>
            @endauth
            <a href="/products">Products</a>
            <a href="/kontak">Kontak</a>
        </nav>
    </div>

    <div style="margin-left:auto; display:flex; align-items:center; gap:10px">
        @auth
            @php
                // Use DB-backed cart when authenticated (Cart model)
                $count = 0;
                try {
                    $cart = \App\Models\Cart::where('user_id', auth()->id())->where('status', 'open')->with('items')->first();
                    if ($cart) {
                        // sum quantities of items
                        $count = $cart->items->sum('quantity');
                    }
                } catch (\Throwable $e) {
                    // fallback to session-based cart if model/table not available yet
                    $cart = session()->get('cart', []);
                    $count = 0;
                    foreach($cart as $it) { $count += $it['quantity']; }
                }
            @endphp
            <a href="/cart" title="Keranjang" style="position:relative; display:inline-block; color:var(--white); font-size:18px;">
                🛒
                @if($count > 0)
                    <span style="position:absolute; top:-8px; right:-10px; background:var(--white); color:var(--pink-2); border-radius:12px; padding:2px 6px; font-size:12px">{{ $count }}</span>
                @endif
            </a>
            <form method="POST" action="/logout" style="display:inline">
                @csrf
                <button class="btn" style="background:transparent; color:var(--white);">Logout</button>
            </form>
        @else
            <a href="/register" class="btn" style="background:transparent; border:1px solid rgba(255,255,255,0.15); color:var(--white);">Register</a>
            <a href="/login" class="btn btn-primary">Login</a>
        @endauth
    </div>
</div>
