@extends('layouts.app')

@section('content')
    <div style="max-width:800px; margin: 40px auto; padding: 25px; background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 8px;">
        <h1 style="color: #ffffff; margin-bottom: 10px;">Manajemen Event Kampus</h1>
        <p style="color: #b3b3b3; margin-bottom: 20px;">Halo, {{ auth()->user()->name }}</p>

        @if (session('status'))
            <p role="status" style="background: rgba(74, 148, 62, 0.2); color: #4A943E; padding: 10px; border-radius: 4px; margin-bottom: 20px; border-left: 4px solid #4A943E;">
                {{ session('status') }}
            </p>
        @endif

        {{-- BARU: Kotak Rekap Jumlah Event per Kategori (Hasil Query Builder - Slide 23) --}}
        <div style="background:#121212; border:1px solid #2a2a2a; padding:15px; border-radius:6px; margin-bottom:20px;">
            <strong style="color:#ffffff; display:block; margin-bottom:8px;">Rekap Jumlah Event per Kategori:</strong>
            <div style="display:flex; flex-wrap:wrap; gap:10px;">
                @forelse ($rekapKategori as $rekap)
                    <span style="background:#1f2937; color:#e5e7eb; padding:5px 12px; border-radius:20px; font-size:13px;">
                        {{ $rekap->category }}: <strong style="color:#4A943E;">{{ $rekap->total }}</strong>
                    </span>
                @empty
                    <span style="color:#b3b3b3; font-size:13px;">Belum ada data kategori.</span>
                @endforelse
            </div>
        </div>

        <a href="{{ route('admin.events.create') }}" style="display:inline-block; background:#4A943E; color:white; padding:10px 15px; border-radius:6px; text-decoration:none; font-weight:600; margin-bottom:20px;">
            + Tambah Event Baru
        </a>

        <ul style="list-style:none; padding:0;">
            @forelse ($events as $event)
                <li style="background:#121212; border:1px solid #2a2a2a; padding:15px; border-radius:6px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:center;">
                    <div style="flex-grow:1;">
                        <strong style="color:#fff; font-size:16px;">{{ $event->title }}</strong>
                        <span style="display:block; color:#4A943E; font-size:13px; margin-top:4px;">
                            {{-- BARU: Tambah tampilan jumlah peserta dari withCount('registrations') - Slide 21 --}}
                            Kategori: {{ $event->category }} | Tanggal: {{ is_string($event->event_date) ? date('Y-m-d', strtotime($event->event_date)) : $event->event_date?->format('Y-m-d') }} | Peserta: {{ $event->registrations_count }} orang
                        </span>
                    </div>
                    <div style="display:flex; gap:10px; align-items:center;">
                        <a href="{{ route('admin.events.edit', $event) }}" style="color:#4A943E; text-decoration:none; font-weight:600; font-size:14px;">Edit</a>
                        
                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus event ini?')" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:transparent; border:none; color:#ff4d4d; font-weight:600; font-size:14px; cursor:pointer;">Hapus</button>
                        </form>
                    </div>
                </li>
            @empty
                <li style="color:#b3b3b3; text-align:center; padding:20px;">Belum ada event yang terdaftar.</li>
            @endforelse
        </ul>

        {{-- BARU: Navigasi halaman (pagination) dari paginate(20) - Slide 17 --}}
        <div style="margin-top: 15px;">
            {{ $events->links() }}
        </div>
    </div>
@endsection
