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
