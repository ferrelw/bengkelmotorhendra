<section class="why-us" id="keunggulan">
    <div class="why-image-block">
        <div class="about-image">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.127227944367!2d110.79769817476353!3d-7.561104492452814!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a15d7f40bbb7f%3A0x475a43af6360c070!2sHendra%20Motor!5e0!3m2!1sid!2sid!4v1773548989675!5m2!1sid!2sid"
                width="100%"
                height="400"
                style="border:0; border-radius:15px;"
                allowfullscreen=""
                loading="lazy"
                title="Lokasi Hendra Motor di Google Maps">
            </iframe>
        </div>
        <div class="why-badge-float">
            <span class="badge-num">4.9</span>
            <span class="badge-txt">Rating Google</span>
        </div>
    </div>

    <div class="why-content">
        <p class="section-tag">✦ Mengapa pilih kami</p>
        <h2 class="section-title">BEDA DARI <span>BENGKEL LAIN</span></h2>
        <p class="section-desc">
            Kami bukan sekadar bengkel. Kami adalah mitra perjalanan Anda —
            jujur, terampil, dan selalu mengutamakan keselamatan.
        </p>

        <ul class="feature-list">
            @foreach($keunggulan as $item)
            <li class="feature-item">
                <span class="feature-icon">{{ $item['icon'] }}</span>
                <div>
                    <h4 class="feature-title">{{ $item['judul'] }}</h4>
                    <p class="feature-text">{{ $item['teks'] }}</p>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</section>
