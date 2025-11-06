@extends('layouts.app')

@section('content')
    <h2 style="color:var(--pink-2)">Struk Pembayaran</h2>

    <div class="card" style="margin-top:12px">
        <table style="width:100%; border-collapse:collapse">
            <thead class="muted">
                <tr>
                    <th align="left">Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr style="border-top:1px solid #eee">
                        <td style="padding:8px 0">{{ $item->product->nama_produk }}</td>
                        <td align="center">Rp {{ number_format($item->price,0,',','.') }}</td>
                        <td align="center">{{ $item->quantity }}</td>
                        <td align="center">Rp {{ number_format($item->price * $item->quantity,0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:16px; display:flex; justify-content:space-between; align-items:center">
            <div class="muted">Total</div>
            <div style="font-weight:700">Rp {{ number_format($totalPrice,0,',','.') }}</div>
        </div>
    </div>
@endsection
