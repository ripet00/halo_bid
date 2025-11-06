@extends('layouts.app')

@section('content')
    <h2 style="color:var(--pink-2)">Struk Pembayaran</h2>

    <div class="card" style="margin-top:12px">
        <div class="table-responsive">
            <table class="responsive-table">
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
                        <tr>
                            <td data-label="Produk" style="padding:8px 0">{{ $item->product->nama_produk }}</td>
                            <td data-label="Harga" align="center">Rp {{ number_format($item->price,0,',','.') }}</td>
                            <td data-label="Jumlah" align="center">{{ $item->quantity }}</td>
                            <td data-label="Subtotal" align="center">Rp {{ number_format($item->price * $item->quantity,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px; display:flex; justify-content:space-between; align-items:center">
            <div class="muted">Total</div>
            <div style="font-weight:700">Rp {{ number_format($totalPrice,0,',','.') }}</div>
        </div>
    </div>
@endsection
