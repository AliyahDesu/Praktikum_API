<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Event Kampus</title>
</head>
<body style="background-color: #121212; margin: 0; padding: 0; min-height: 100vh;">

    <!-- NAVBAR (Hitam, Aksen Hijau & Putih) -->
    <nav style="padding: 18px 30px; background-color: #1a1a1a; border-bottom: 2px solid #2e7d32; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
        <div>
            <a href="{{ url('/events') }}" style="margin-right: 20px; text-decoration: none; color: #ffffff; font-weight: 500; transition: color 0.3s;" onmouseover="this.style.color='#4caf50'" onmouseout="this.style.color='#ffffff'">Katalog</a>
        </div>

        <div>
            @guest
                <a href="{{ route('login') }}" style="text-decoration: none; color: #ffffff; background-color: #2e7d32; padding: 8px 18px; border-radius: 4px; font-weight: bold; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#388e3c'" onmouseout="this.style.backgroundColor='#2e7d32'">Login</a>
            @else
                <span style="margin-right: 20px; color: #ffffff; font-size: 14px;">
                    User: <strong style="color: #4caf50;">{{ auth()->user()->name }}</strong> 
                    <span style="background-color: #333; padding: 3px 8px; border-radius: 12px; font-size: 12px; border: 1px solid #4caf50; margin-left: 5px;">{{ auth()->user()->role }}</span>
                </span>
                
                @can('manage-events')
                    <a href="{{ route('events.manage') }}" style="margin-right: 20px; color: #4caf50; font-weight: bold; text-decoration: none; border-bottom: 2px solid #4caf50; padding-bottom: 4px;">Manajemen Event</a>
                @endcan

                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #ff5252; cursor: pointer; font-weight: bold; font-size: 14px; transition: color 0.3s;" onmouseover="this.style.color='#ff1744'" onmouseout="this.style.color='#ff5252'">Logout</button>
                </form>
            @endguest
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main>
        @yield('content')
    </main>

</body>
</html>
