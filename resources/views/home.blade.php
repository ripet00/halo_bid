@extends('layouts.app')

@section('content')
    <div class="card" style="display:flex; gap:18px; align-items:center; flex-wrap:wrap">
        <div style="flex:1; min-width:220px">
            <h1 style="margin:0; font-size:28px; color:var(--pink-2)">Selamat datang di halo bid</h1>
            <p class="muted">Toko online sederhana — belanja produk kesehatan dan perawatan.</p>
            <p>
                <a href="/products" class="btn btn-primary">Lihat Products</a>
            </p>
        </div>
        <div style="width:220px; min-width:160px">
            {{-- use asset('storage/...') and store homepage image at storage/app/public/products/homepage.jpeg --}}
            <img src="{{ asset('storage/products/homepage.jpeg') }}" alt="halo bid" style="width:100%; border-radius:10px;">
        </div>
    </div>
@endsection
