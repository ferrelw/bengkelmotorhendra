<section class="services" id="layanan">
    <div class="services-header">
        <div>
            <p class="section-tag">✦ Apa yang kami kerjakan</p>
            <h2 class="section-title">LAYANAN <span>UNGGULAN</span></h2>
        </div>
        <p class="section-desc">
            Dari servis ringan hingga overhaul besar, semua dikerjakan oleh
            teknisi profesional dengan peralatan modern dan spare part berkualitas.
        </p>
    </div>

    <div class="services-grid">
        @foreach($layanan as $item)
        <div class="service-card">
            <div class="service-icon">{{ $item->icon }}</div>
            <h3 class="service-name">{{ $item->nama }}</h3>
            <p class="service-desc">{{ $item->desc }}</p>
            <span class="service-price">{{ $item->harga }}</span>
        </div>
        @endforeach
    </div>
</section>
