@extends('layouts.app')

@section('content')
<div style="background-color: #1a1a1a; padding: 40px 30px; border-radius: 12px; max-width: 400px; margin: 50px auto; box-shadow: 0 10px 25px rgba(0,0,0,0.5); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; border: 1px solid #2e7d32;">
    <h2 style="color: #ffffff; text-align: center; margin-bottom: 30px; font-weight: 600; letter-spacing: 0.5px;">
        Login <span style="color: #4caf50;">Katalog Event</span>
    </h2>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <!-- Input Email -->
        <div style="margin-bottom: 20px;">
            <label style="color: #a5d6a7; display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
                   style="width: 100%; padding: 12px; background-color: #2d2d2d; border: 1px solid #444; border-radius: 6px; color: #ffffff; font-size: 15px; box-sizing: border-box; outline: none; transition: border-color 0.3s;"
                   onfocus="this.style.borderColor='#4caf50'" onblur="this.style.borderColor='#444'">
            @error('email')
                <p style="color:#ff5252; margin-top: 6px; font-size: 13px;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Input Password -->
        <div style="margin-bottom: 25px;">
            <label style="color: #a5d6a7; display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500;">Password</label>
            <input type="password" name="password" required 
                   style="width: 100%; padding: 12px; background-color: #2d2d2d; border: 1px solid #444; border-radius: 6px; color: #ffffff; font-size: 15px; box-sizing: border-box; outline: none; transition: border-color 0.3s;"
                   onfocus="this.style.borderColor='#4caf50'" onblur="this.style.borderColor='#444'">
        </div>

        <!-- Tombol Submit Hijau -->
        <button type="submit" 
                style="width: 100%; padding: 12px; background-color: #2e7d32; color: #ffffff; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background-color 0.3s; box-shadow: 0 4px 12px rgba(46,125,50,0.3);"
                onmouseover="this.style.backgroundColor='#388e3c'" onmouseout="this.style.backgroundColor='#2e7d32'">
            Masuk Sekarang
        </button>
    </form>
</div>
@endsection
