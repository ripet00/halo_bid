@extends('layouts.app')

@section('content')
    <div class="form-container">
        <div class="card">
            <h2>Login</h2>
            <form method="POST" action="/login">
                @csrf
                <div class="form-row">
                    <label>Nomor Telepon</label>
                    <input type="text" name="nomor_telp" value="{{ old('nomor_telp') }}" required>
                </div>
                <div class="form-row">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-row" style="display:flex; gap:8px; align-items:center">
                    <label style="font-size:13px"><input type="checkbox" name="remember"> Remember me</label>
                </div>
                <div style="margin-top:12px">
                    <button class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
@endsection
