@extends('layouts.app')

@section('content')
    @php($editing = $event->exists)
    <div style="max-width:600px; margin: 40px auto; padding: 20px; background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 8px;">
        <h1 style="color: #ffffff; margin-bottom: 20px;">{{ $editing ? 'Edit Event' : 'Tambah Event' }}</h1>
        
        <form method="POST" novalidate action="{{ $editing ? route('admin.events.update', $event) : route('admin.events.store') }}">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div style="margin-bottom: 15px;">
                <label for="title" style="display:block; color:#fff; margin-bottom:5px;">Judul</label>
                <input id="title" name="title" value="{{ old('title', $event->title) }}" style="width:100%; padding:8px; background:#121212; border:1px solid #2a2a2a; color:#fff; border-radius:4px;">
                @error('title') <p role="alert" style="color: #ff4d4d; font-size: 14px; margin-top: 5px;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label for="category" style="display:block; color:#fff; margin-bottom:5px;">Kategori</label>
                <input id="category" name="category" value="{{ old('category', $event->category) }}" style="width:100%; padding:8px; background:#121212; border:1px solid #2a2a2a; color:#fff; border-radius:4px;">
                @error('category') <p role="alert" style="color: #ff4d4d; font-size: 14px; margin-top: 5px;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="event_date" style="display:block; color:#fff; margin-bottom:5px;">Tanggal (Format: YYYY-MM-DD)</label>
                <input id="event_date" name="event_date" type="text" placeholder="Contoh: 2026-11-09" 
                       value="{{ old('event_date', is_string($event->event_date) ? date('Y-m-d', strtotime($event->event_date)) : $event->event_date?->format('Y-m-d')) }}" 
                       style="width:100%; padding:8px; background:#121212; border:1px solid #2a2a2a; color:#fff; border-radius:4px;">
                @error('event_date') <p role="alert" style="color: #ff4d4d; font-size: 14px; margin-top: 5px;">{{ $message }}</p> @enderror
            </div>

            <button type="submit" style="background:#4A943E; color:white; padding:10px 20px; border:none; border-radius:4px; cursor:pointer; font-weight:600;">Simpan</button>
            <a href="{{ route('events.manage') }}" style="color:#b3b3b3; text-decoration:none; margin-left:15px; font-size:14px;">Kembali</a>
        </form>
    </div>
@endsection
