@extends('layouts.app')

@section('content')
    <div style="max-width:520px; margin:0 auto">
        <div class="card">
            <h2>Register</h2>
            <form method="POST" action="/register">
                @csrf
                <div style="margin-bottom:8px">
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div style="margin-bottom:8px">
                    <label>Nomor Telepon</label>
                    <input type="text" name="nomor_telp" value="{{ old('nomor_telp') }}" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div style="margin-bottom:8px">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div style="margin-bottom:8px">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div style="margin-bottom:8px">
                    <label>Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div style="margin-bottom:8px">
                    <label>Password</label>
                    <input type="password" name="password" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div style="margin-bottom:8px">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div>
                    <button class="btn btn-primary">Register</button>
                </div>
            </form>
        </div>
    </div>
@endsection
