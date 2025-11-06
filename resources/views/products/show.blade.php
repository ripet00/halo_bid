@extends('layouts.app')

@section('content')
    <div class="product-detail">
        <div class="product-side product-hero">
            <img src="{{ asset('storage/' . $product->file_path) }}" alt="{{ $product->nama_produk }}" style="border-radius:10px;">
        </div>
        <div class="product-info">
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
