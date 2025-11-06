@extends('layouts.app')

@section('content')
    <h2 style="color:var(--pink-2)">Products</h2>
    <div class="grid" style="margin-top:12px">
        @foreach($products as $product)
            <div class="card">
                <div style="overflow:hidden; border-radius:8px">
                    <img src="{{ asset('storage/' . $product->file_path) }}" alt="{{ $product->nama_produk }}" style="width:100%; height:160px; object-fit:cover; display:block">
                </div>
                <h3 style="margin:10px 0 6px">{{ $product->nama_produk }}</h3>
                <div class="muted">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                <p style="font-size:13px; color:#555">{{ Str::limit($product->deskripsi, 80) }}</p>
                <div style="margin-top:8px; display:flex; gap:8px; align-items:center; flex-wrap:wrap">
                    <a href="/products/{{ $product->id }}" class="btn" style="border:1px solid #eee">Detail</a>
                    @auth
                        <form method="POST" action="/cart/add/{{ $product->id }}" style="display:inline">
                            @csrf
                            <button class="btn btn-primary">Tambah ke keranjang</button>
                        </form>
                    @else
                        <a href="/login" class="btn btn-primary">Login untuk beli</a>
                    @endauth
                </div>
            </div>
        @endforeach
    </div>
@endsection
