<section class="contact" id="kontak">
    <div class="contact-info">
        <p class="section-tag">✦ Hubungi kami</p>
        <h2 class="section-title">DATANG ATAU <span>BOOKING</span> DULU</h2>
        <p class="section-desc">
            Kami siap melayani Anda setiap hari. Booking terlebih dahulu untuk
            menghindari antrian dan mendapatkan layanan lebih cepat.
        </p>

        <ul class="contact-items">
            <li class="contact-item">
                <div class="contact-icon-wrap">📍</div>
                <div>
                    <div class="contact-label">Alamat</div>
                    <div class="contact-value">Jl. Hasanudin No.17, Kec. Laweyan, Kota Surakarta, Jawa Tengah</div>
                </div>
            </li>
            <li class="contact-item">
                <div class="contact-icon-wrap">📞</div>
                <div>
                    <div class="contact-label">Telepon / WhatsApp</div>
                    <div class="contact-value">0856 4200 0034</div>
                </div>
            </li>
            <li class="contact-item">
                <div class="contact-icon-wrap">🕐</div>
                <div>
                    <div class="contact-label">Jam Operasional</div>
                    <div class="contact-value">Senin – Sabtu, 09:00 – 18:00</div>
                    <div class="contact-value">Minggu, 10:00 – 15:00</div>
                </div>
            </li>
            <li class="contact-item">
                <div class="contact-icon-wrap">📱</div>
                <div>
                    <div class="contact-label">Instagram</div>
                    <div class="contact-value">@hendra_eka19</div>
                </div>
            </li>
        </ul>
    </div>

    <div class="contact-form">
        <h3 class="form-title">BOOKING SERVIS</h3>
        <p class="form-sub">Isi form di bawah, kami akan menghubungi Anda untuk konfirmasi.</p>

        {{-- Flash error validation --}}
        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST" id="form-booking">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Nama Lengkap"
                           value="{{ old('nama') }}" required>
                </div>
                <div class="form-group">
                    <label for="telp">Nomor WhatsApp</label>
                    <input type="tel" id="telp" name="telp" placeholder="0812xxxxxxxx"
                           value="{{ old('telp') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="motor">Tipe Motor</label>
                    <input type="text" id="motor" name="motor" placeholder="Contoh: Honda Beat 2022"
                           value="{{ old('motor') }}" required>
                </div>
                <div class="form-group">
                    <label for="layanan">Layanan</label>
                    <select id="layanan" name="layanan" required>
                        <option value="">Pilih layanan...</option>
                        @foreach($pilihanLayanan as $pl)
                            <option value="{{ $pl }}" {{ old('layanan') === $pl ? 'selected' : '' }}>
                                {{ $pl }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="keluhan">Keluhan / Keterangan</label>
                <textarea id="keluhan" name="keluhan" placeholder="Deskripsikan keluhan motor Anda...">{{ old('keluhan') }}</textarea>
            </div>

            <button type="submit" class="btn-booking">
                🚀 Kirim Booking via WhatsApp
            </button>
        </form>
    </div>
</section>

@push('styles')
<style>
.alert-error {
    background: rgba(220,38,38,0.15);
    border: 1px solid rgba(220,38,38,0.4);
    border-radius: 6px;
    padding: 12px 16px;
    margin-bottom: 20px;
    color: #fca5a5;
    font-size: 0.88rem;
}
.alert-error ul { padding-left: 16px; }
</style>
@endpush
