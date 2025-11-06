@extends('layouts.app')

@section('content')
    <h2 style="color:var(--pink-2)">Keranjang</h2>
    @if($cart->isEmpty())
        <div class="card" style="margin-top:12px">Keranjang kosong.</div>
    @else
        <div style="margin-top:12px">
            <table style="width:100%; border-collapse:collapse">
                <thead class="muted">
                    <tr>
                        <th align="left">Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $item)
                        <tr style="border-top:1px solid #eee">
                            <td style="padding:8px 0">
                                <div style="display:flex; gap:10px; align-items:center">
                                    <img src="{{ asset('storage/' . $item->product->file_path) }}" alt="{{ $item->product->nama_produk }}" style="width:72px; height:56px; object-fit:cover; border-radius:6px">
                                    <div>
                                        <div>{{ $item->product->nama_produk }}</div>
                                    </div>
                                </div>
                            </td>
                            <td align="center">Rp {{ number_format($item->price,0,',','.') }}</td>
                            <td align="center">{{ $item->quantity }}</td>
                            <td align="center">Rp {{ number_format($item->price * $item->quantity,0,',','.') }}</td>
                            <td align="center">
                                <form action="/cart/remove/{{ $item->product_id }}" method="POST">
                                    @csrf
                                    <button class="btn" style="background:#fff; border:1px solid #eee">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:16px; display:flex; justify-content:space-between; align-items:center">
                <div class="muted">Total</div>
                <div style="font-weight:700">Rp {{ number_format($totalPrice,0,',','.') }}</div>
            </div>

            <div style="margin-top:12px; text-align:right">
                <a href="/cart/checkout" class="btn btn-primary">Lanjutkan Pembayaran</a>
            </div>
        </div>
    @endif
@endsection
