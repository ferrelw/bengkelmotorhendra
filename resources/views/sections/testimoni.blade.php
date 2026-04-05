<section class="testimonials" id="testimoni">
    <div class="testi-header">
        <p class="section-tag">✦ Kata mereka</p>
        <h2 class="section-title">PELANGGAN <span>SETIA</span> KAMI</h2>
        <p class="section-desc">Ribuan pelanggan sudah mempercayakan motor kesayangan mereka kepada kami.</p>
    </div>

    <div class="testi-grid">
        @foreach($testimoni as $item)
        <div class="testi-card">
            <div class="testi-quote">"</div>
            <div class="testi-stars">★★★★★</div>
            <p class="testi-text">{{ $item->teks }}</p>
            <div class="testi-author">
                <div class="testi-avatar">{{ $item->initial }}</div>
                <div>
                    <div class="testi-name">{{ $item->nama }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
