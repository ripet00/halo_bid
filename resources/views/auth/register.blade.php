@extends('layouts.app')

@section('content')
    <div class="form-container">
        <div class="card">
            <h2>Register</h2>
            <form method="POST" action="/register">
                @csrf
                <div class="form-row">
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required>
                </div>
                <div class="form-row">
                    <label>Nomor Telepon</label>
                    <input type="text" name="nomor_telp" value="{{ old('nomor_telp') }}" required>
                </div>
                <div class="form-row">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required>
                </div>
                <div class="form-row">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                </div>
                <div class="form-row">
                    <label>Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" required>
                </div>
                <div class="form-row">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-row">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>
                <div>
                    <button class="btn btn-primary">Register</button>
                </div>
            </form>
        </div>
    </div>
@endsection
