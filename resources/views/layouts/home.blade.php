<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Aliyah.Desu - Digital Art Commission</title>

    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* RESET DASAR */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* LATAR BELAKANG UTAMA HITAM */
        body {
            font-family: "DM Sans", sans-serif;
            background: #121212;
            color: #ffffff;
        }

        /* NAVBAR (TEMA GELAP DENGAN AKSEN HIJAU) */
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

        .logo {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 1px;
        }

        .logo span {
            color: #4A943E; /* Hijau Kustom */
        }

        .nav-menu {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-menu a {
            text-decoration: none;
            color: #b3b3b3;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-menu a:hover {
            color: #4A943E;
        }

        .nav-button {
            background: #4A943E;
            color: white !important;
            padding: 11px 18px;
            border-radius: 20px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .nav-button:hover {
            background: #387330;
        }

        /* HERO SECTION */
        .hero {
            min-height: 88vh;
            padding: 70px 7%;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;

            /* Gradient lembut di latar belakang hitam */
            background:
                radial-gradient(
                    circle at 85% 10%,
                    rgba(74, 148, 62, 0.15),
                    transparent 35%
                ),
                #121212;
        }

        .hero-text {
            width: 50%;
        }

        /* BADGE STATUS COMMISSION (BOX PUTIH TEKS HIJAU-HITAM) */
        .badge {
            display: inline-block;
            padding: 9px 15px;
            background: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 30px;
            color: #121212;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .badge::before {
            content: "●";
            color: #4A943E;
            margin-right: 8px;
        }

        .hero h1 {
            font-family: "Cormorant Garamond", serif;
            font-size: 90px;
            line-height: 0.85;
            color: #ffffff;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #4A943E;
        }

        .hero-description {
            max-width: 520px;
            color: #b3b3b3;
            line-height: 1.8;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
        }

        /* TOMBOL-TOMBOL UTAMA */
        .btn {
            padding: 14px 22px;
            border-radius: 14px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s;
        }

        /* Tombol Utama Hijau */
        .btn-primary {
            background: #4A943E;
            color: white;
            box-shadow: 0 10px 25px rgba(74, 148, 62, 0.2);
        }

        .btn-primary:hover {
            background: #387330;
            transform: translateY(-3px);
        }

        /* Tombol Sekunder Putih */
        .btn-secondary {
            background: white;
            color: #121212;
            border: 1px solid #e5e5e5;
        }

        .btn-secondary:hover {
            background: #e5e5e5;
            transform: translateY(-3px);
        }

        /* HERO IMAGE BOX (PUTIH KONTRASTING DI ATAS HITAM) */
        .hero-image {
            width: 45%;
            position: relative;
            background: white;
            padding: 14px;
            border-radius: 30px;
            border: 1px solid #e5e5e5;
            box-shadow: 0 20px 50px rgba(74, 148, 62, 0.1);
            transform: rotate(1deg);
        }

        .hero-image img {
            width: 100%;
            display: block;
            border-radius: 20px;
        }

        .star {
            position: absolute;
            color: #4A943E;
            font-size: 30px;
        }

        .star.one {
            left: -20px;
            top: 30px;
        }

        .star.two {
            right: -15px;
            bottom: 35px;
        }

        /* COMMISSION SECTION (BOX DETAIL BERWARNA HIJAU #4A943E) */
        #commission {
            padding: 100px 7%;
            text-align: center;
            background: #1a1a1a;
            border-top: 1px solid #2a2a2a;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 55px;
            color: #ffffff;
            margin-bottom: 40px;
        }

        .section-title span {
            color: #4A943E;
        }

        /* Komponen Box Utama Harga */
        .price-box {
            max-width: 600px;
            margin: 0 auto;
            background-color: #4A943E;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        /* Teks campuran di dalam Box Hijau */
        .price-box h3 {
            font-size: 24px;
            color: #ffffff; /* Judul Putih */
            margin-bottom: 20px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 10px;
        }

        .price-box p {
            color: #121212; /* Deskripsi Teks Hitam Pekat agar tajam & kontras */
            font-size: 18px;
            font-weight: 600;
            line-height: 2.2;
        }

        /* RESPONSIVE LAYOUT */
        @media (max-width: 900px) {
            .nav-menu {
                display: none;
            }

            .hero {
                flex-direction: column;
                padding-top: 50px;
                text-align: center;
            }

            .hero-text,
            .hero-image {
                width: 100%;
            }

            .hero h1 {
                font-size: 70px;
            }

            .hero-description {
                margin: 0 auto 30px auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image {
                transform: none;
            }
        }

        @media (max-width: 500px) {
            .hero {
                padding: 45px 6%;
            }

            .hero h1 {
                font-size: 55px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">
            ALIYAH<span>.DESU</span>
        </div>

        <div class="nav-menu">
            <a href="#">Home</a>
            <a href="#commission">Commission</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
            <a href="#commission" class="nav-button">Commission Open</a>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-text">
            <div class="badge">
                COMMISSION IS OPEN
            </div>

            <h1>
                Art made<br>
                with <span>care.</span>
            </h1>

            <p class="hero-description">
                Custom digital illustration untuk OC, character, fanart, dan kebutuhan personal. 
                Buat karakter favoritmu menjadi sebuah artwork yang spesial.
            </p>

            <div class="hero-buttons">
                <!-- LINK BERPINDAH HALAMAN LANGSUNG KE ID BOX COMMISSION DI BAWAH -->
                <a href="#commission" class="btn btn-primary">
                    View Commission
                </a>
                <a href="https://instagram.com" target="_blank" class="btn btn-secondary">
                    Instagram
                </a>
            </div>
        </div>

        <!-- IMAGE WITH WHITE CONTAINER -->
        <div class="hero-image">
            <div class="star one">✦</div>
            <div class="star two">✧</div>
            <img src="{{ asset('images/commission-banner.png') }}" alt="Aliyah.Desu Commission">
        </div>
    </section>

    <!-- COMMISSION SECTION -->
    <section id="commission">
        <h2 class="section-title">Our <span>Commission</span> Price</h2>
        
        <!-- IMPLEMENTASI BOX IJO, TEKS CAMPURAN PUTIH & HITAM -->
        <div class="price-box">
            <h3>Pricelist Detail</h3>
            <p>
                Headshot — Rp80K <br>
                Bust Up — Rp110K <br>
                Half Body — Rp150K <br>
                Full Body — Rp200K
            </p>
        </div>
    </section>

</body>
</html>
