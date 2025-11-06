<div class="nav" style="position:relative; width:100%">
    <div class="nav-left">
        <a href="/" class="brand">halo bid</a>
        <div class="nav-links desktop-only" aria-label="Main navigation">
            @auth
                <a href="/dashboard">Dashboard</a>
            @endauth
            <a href="/products">Products</a>
            <a href="/kontak">Kontak</a>
        </div>
    </div>

    <div class="nav-right">
        @auth
            @php
                // Use DB-backed cart when authenticated (Cart model)
                $count = 0;
                try {
                    $cart = \App\Models\Cart::where('user_id', auth()->id())->where('status', 'open')->with('items')->first();
                    if ($cart) {
                        $count = $cart->items->sum('quantity');
                    }
                } catch (\Throwable $e) {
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

        <button class="nav-toggle mobile-only" aria-controls="mobile-nav" aria-expanded="false" id="navToggle">☰</button>
    </div>

    <div id="mobile-nav" class="nav-links " aria-hidden="true">
        @auth
            <a href="/dashboard">Dashboard</a>
        @endauth
        <a href="/products">Products</a>
        <a href="/kontak">Kontak</a>
    </div>

    <script>
        (function () {
            // elemen
            const btn = document.getElementById('navToggle');
            const nav = document.getElementById('mobile-nav');

            if (!btn || !nav) return;

            // helper untuk buka/tutup
            function openNav() {
                nav.classList.add('open');
                btn.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
                nav.setAttribute('aria-hidden', 'false');
            }

            function closeNav() {
                nav.classList.remove('open');
                btn.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
                nav.setAttribute('aria-hidden', 'true');
            }

            function toggleNav() {
                const isOpen = nav.classList.contains('open');
                if (isOpen) closeNav();
                else openNav();
            }

            // inisialisasi atribut aria (aman)
            btn.setAttribute('aria-expanded', btn.getAttribute('aria-expanded') || 'false');
            nav.setAttribute('aria-hidden', nav.getAttribute('aria-hidden') || 'true');

            // klik tombol
            btn.addEventListener('click', function (e) {
                e.stopPropagation(); // supaya click tidak diteruskan ke document
                toggleNav();
            });

            // tutup saat klik di luar nav (pointer agar support mouse & touch)
            document.addEventListener('pointerdown', function (e) {
                // jika sedang tertutup, tidak perlu cek
                if (!nav.classList.contains('open')) return;

                // jika klik pada nav atau tombol, jangan tutup
                if (nav.contains(e.target) || btn.contains(e.target)) return;

                // selain itu, tutup
                closeNav();
            });

            // tutup saat klik link di dalam mobile nav (umumnya pengguna mau ke halaman)
            nav.addEventListener('click', function (e) {
                const target = e.target;
                // jika target adalah anchor (atau di dalam anchor), tutup
                if (target.closest && target.closest('a')) {
                    closeNav();
                }
            });

            // tutup saat tekan Escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && nav.classList.contains('open')) {
                    closeNav();
                }
            });

            // jika terjadi resize dan mobile-nav tidak lagi tampil (mis: desktop), reset state
            function resetIfHidden() {
                const style = window.getComputedStyle(nav);
                // jika display none atau visibility hidden, anggap mobile nav tidak aktif di layout
                if (style.display === 'none' || style.visibility === 'hidden' || style.height === '0px') {
                    closeNav();
                }
            }

            window.addEventListener('resize', resetIfHidden);
            // panggil sekali saat muat
            resetIfHidden();
        })();
    </script>
</div>
