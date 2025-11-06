@extends('layouts.app')

@section('content')
    <div style="max-width:420px; margin:0 auto">
        <div class="card">
            <h2>Login</h2>
            <form method="POST" action="/login">
                @csrf
                <div style="margin-bottom:8px">
                    <label>Nomor Telepon</label>
                    <input type="text" name="nomor_telp" value="{{ old('nomor_telp') }}" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div style="margin-bottom:8px">
                    <label>Password</label>
                    <input type="password" name="password" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #eee">
                </div>
                <div style="display:flex; gap:8px; align-items:center">
                    <label style="font-size:13px"><input type="checkbox" name="remember"> Remember me</label>
                </div>
                <div style="margin-top:12px">
                    <button class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
@endsection
