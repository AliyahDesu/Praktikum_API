<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aliyah.Desu - Digital Art Commission</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }
        body {
            font-family: "DM Sans", sans-serif;
            background: #121212 !important;
            color: #ffffff !important;
        }
        nav {
            width: 100%;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(26, 26, 26, 0.95);
            border-bottom: 1px solid #2a2a2a;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .logo { font-size: 22px; font-weight: 700; color: #ffffff; letter-spacing: 1px; }
        .logo span { color: #4A943E; }
        .nav-menu { display: flex; gap: 30px; align-items: center; }
        .nav-menu a { text-decoration: none; color: #b3b3b3; font-size: 14px; transition: 0.2s; }
        .nav-menu a:hover { color: #4A943E; }
        .nav-button {
            background: #4A943E; color: white !important; padding: 11px 18px; border-radius: 20px; font-weight: 600;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .nav-button:hover { background: #387330; transform: translateY(-3px) scale(1.05); box-shadow: 0 5px 15px rgba(74, 148, 62, 0.4); }
        .hero {
            padding: 80px 7%; display: flex; align-items: center; justify-content: space-between; gap: 60px;
            background: radial-gradient(circle at 85% 10%, rgba(74, 148, 62, 0.15), transparent 35%), #121212;
        }
        .hero-text { width: 50%; }
        .badge {
            display: inline-block; padding: 9px 15px; background: white; border-radius: 30px; color: #121212;
            font-size: 12px; font-weight: 700; margin-bottom: 20px;
        }
        .badge::before { content: "●"; color: #4A943E; margin-right: 8px; }
        .hero h1 { font-family: "Cormorant Garamond", serif; font-size: 80px; line-height: 0.9; color: #ffffff; margin-bottom: 25px; }
        .hero h1 span { color: #4A943E; }
        .hero-description { color: #b3b3b3; line-height: 1.8; font-size: 16px; margin-bottom: 30px; }
        .hero-buttons { display: flex; gap: 12px; }
        .btn { padding: 14px 22px; border-radius: 14px; text-decoration: none; font-size: 14px; font-weight: 700; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .btn-primary { background: #4A943E; color: white; box-shadow: 0 4px 10px rgba(74, 148, 62, 0.2); }
        .btn-primary:hover { background: #387330; transform: translateY(-5px); box-shadow: 0 12px 25px rgba(74, 148, 62, 0.5); }
        .btn-secondary { background: white; color: #121212; }
        .btn-secondary:hover { background: #e5e5e5; transform: translateY(-5px); }
        .hero-image {
            width: 40%; position: relative; background: white; padding: 14px; border-radius: 30px;
            box-shadow: 0 20px 50px rgba(74, 148, 62, 0.1); transform: rotate(1deg);
        }
        .hero-image img { width: 100%; display: block; border-radius: 20px; }
        .star { position: absolute; color: #4A943E; font-size: 30px; }
        .star.one { left: -20px; top: 30px; }
        .star.two { right: -15px; bottom: 35px; }
        section.content-section { padding: 80px 7%; text-align: center; border-top: 1px solid #2a2a2a; }
        #commission { background: #1a1a1a; }
        #portfolio { background: #121212; }
        .section-title { font-family: 'Cormorant Garamond', serif; font-size: 50px; color: #ffffff; margin-bottom: 40px; }
        .section-title span { color: #4A943E; }
        .price-box { max-width: 600px; margin: 0 auto; background-color: #4A943E !important; border-radius: 15px; padding: 40px; box-shadow: 0 8px 20px rgba(0,0,0,0.4); transition: all 0.4s ease; }
        .price-box:hover { transform: translateY(-5px); }
        .price-box h3 { font-size: 24px; color: #ffffff !important; margin-bottom: 25px; border-bottom: 2px solid rgba(255, 255, 255, 0.2); padding-bottom: 10px; }
        .price-grid { display: flex; flex-direction: column; gap: 15px; text-align: left; }
        .price-item { background: rgba(18, 18, 18, 0.2); padding: 15px 20px; border-radius: 10px; border-left: 4px solid #ffffff; }
        .price-item h4 { color: #ffffff !important; font-size: 18px; margin-bottom: 4px; }
        .price-item p { color: #121212 !important; font-size: 15px; font-weight: 600; }
        .portfolio-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; max-width: 1200px; margin: 0 auto; }
        .portfolio-card { background: #1a1a1a; border: 1px solid #2a2a2a; padding: 12px; border-radius: 16px; transition: all 0.3s ease; }
        .portfolio-card:hover { transform: translateY(-5px); border-color: #4A943E; }
        .portfolio-img-wrapper { width: 100%; height: 260px; background: #252525; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #666666; font-size: 14px; }
        .portfolio-info { padding: 12px 6px 4px 6px; text-align: left; }
        .portfolio-info h4 { font-size: 16px; color: #ffffff; margin-bottom: 2px; }
        .portfolio-info span { font-size: 13px; color: #4A943E; font-weight: 500; }
        @media (max-width: 900px) {
            .nav-menu { display: none; }
            .hero { flex-direction: column; text-align: center; }
            .hero-text, .hero-image { width: 100%; }
            .hero-buttons { justify-content: center; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">ALIYAH<span>.DESU</span></div>
        <div class="nav-menu">
            <a href="#">Home</a>
            <a href="#commission">Pricelist</a>
            <a href="#portfolio">Portfolio</a>
            <a href="#portfolio" class="nav-button">View Showcase</a>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-text">
            <div class="badge">COMMISSION IS OPEN</div>
            <h1>Art made<br>with <span>care.</span></h1>
            <p class="hero-description">
                Custom digital illustration untuk OC, character, fanart, dan kebutuhan personal. 
                Buat karakter favoritmu menjadi sebuah artwork yang spesial.
            </p>
            <div class="hero-buttons">
                <a href="#commission" class="btn btn-primary">View Pricelist</a>
                <a href="#portfolio" class="btn btn-secondary">Artwork Portfolio</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="star one">✦</div>
            <div class="star two">✧</div>
            <img src="{{ asset('images/commission-banner.png') }}" alt="Aliyah.Desu Commission">
        </div>
    </section>

    <!-- PRICELIST SECTION -->
    <section id="commission" class="content-section">
        <h2 class="section-title">Our <span>Commission</span> Price</h2>
        <div class="price-box">
            <h3>Pricelist Detail</h3>
            <div class="price-grid">
                @foreach($commissions as $art)
                    <div class="price-item">
                        <h4>{{ $art['type'] }}</h4>
                        <p>
                            Single: Rp{{ number_format($art['price'], 0, ',', '.') }} | 
                            Couple: Rp{{ number_format($art['price'] * 2, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PORTFOLIO SECTION -->
    <section id="portfolio" class="content-section">
        <h2 class="section-title">Artwork <span>Showcase</span></h2>
        <div class="portfolio-grid">
            <div class="portfolio-card">
                <div class="portfolio-img-wrapper">
                    <span>[ Tempatkan Gambar Artwork 1 Di Sini ]</span>
                </div>
                <div class="portfolio-info">
                    <h4>Original Character Illustration</h4>
                    <span>Full Body Art</span>
                </div>
            </div>
            <div class="portfolio-card">
                <div class="portfolio-img-wrapper">
                    <span>[ Tempatkan Gambar Artwork 2 Di Sini ]</span>
                </div>
                <div class="portfolio-info">
                    <h4>Anime Fanart Illustration</h4>
                    <span>Bust Up Art</span>
                </div>
            </div>
            <div class="portfolio-card">
                <div class="portfolio-img-wrapper">
                    <span>[ Tempatkan Gambar Artwork 3 Di Sini ]</span>
                </div>
                <div class="portfolio-info">
                    <h4>Couple Concept Art</h4>
                    <span>Half Body Art</span>
                </div>
            </div>
        </div>
    </section>

</body>
</html>
