@extends('layouts.app')

@section('content')
    <div style="display:flex; gap:18px; align-items:flex-start">
        <div style="flex:1">
            <img src="{{ asset('storage/' . $product->file_path) }}" alt="{{ $product->nama_produk }}" style="width:100%; border-radius:10px;">
        </div>
        <div style="width:360px">
            <h2>{{ $product->nama_produk }}</h2>
            <div class="muted">Rp {{ number_format($product->harga,0,',','.') }}</div>
            <p>{{ $product->deskripsi }}</p>
            <p><strong>Cara penggunaan:</strong><br>{{ $product->cara_penggunaan }}</p>
            @auth
                <form method="POST" action="/cart/add/{{ $product->id }}">
                    @csrf
                    <button class="btn btn-primary">Tambah ke keranjang</button>
                </form>
            @else
                <a href="/login" class="btn btn-primary">Login untuk beli</a>
            @endauth
        </div>
    </div>
@endsection
