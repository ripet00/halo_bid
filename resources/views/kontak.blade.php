@extends('layouts.app')

@section('content')
<div style="max-width:800px; margin:40px auto; padding:24px; background:var(--white); border-radius:8px; text-align:center">
    <h2 style="color:var(--pink-2); margin-bottom:8px">Kontak</h2>

    <div style="display:flex; flex-direction:column; align-items:center; gap:12px">
        <img src="{{ asset('storage/profile/bidan.jpg') }}" alt="Bidan" style="width:140px; height:140px; object-fit:cover; border-radius:50%; border:4px solid rgba(0,0,0,0.05)">
        <div style="font-weight:700; color:#222">JILAN PUTRI ZAHRA</div>
        <p style="color:#555; max-width:600px">Untuk informasi dan konsultasi, silakan menghubungi lewat WhatsApp.</p>

        <a href="https://wa.me/6287842133828" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:10px; background:var(--pink-2); color:var(--white); padding:10px 16px; border-radius:8px; text-decoration:none">
            <span style="font-size:18px">💬</span>
            <span>Hubungi via WhatsApp</span>
        </a>
    </div>
</div>
@endsection
