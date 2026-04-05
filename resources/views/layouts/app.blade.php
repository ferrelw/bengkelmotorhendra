<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Bengkel Motor Hendra — Ahlinya Motor Anda')</title>
    <meta name="description" content="@yield('meta_desc', 'Bengkel Motor Hendra – servis, ganti oli, tune-up, dan perbaikan motor terpercaya sejak 2013. Teknisi berpengalaman, harga bersaing.')" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow+Condensed:wght@400;600;700&family=Barlow:wght@300;400;500&display=swap" rel="stylesheet">

    {{-- App CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>
<body>
    
    {{-- ====== NAVBAR ====== --}}
    <header>
    <nav class="navbar">
        <div class="nav-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-icon">
            <span>HENDRA <em>MOTOR</em></span>
        </div>

        {{-- Hamburger Button --}}
        <button class="hamburger" id="hamburger" aria-label="Toggle Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="nav-links" id="nav-links">
            <li><a href="#layanan" class="nav-item">Layanan</a></li>
            <li><a href="#keunggulan" class="nav-item">Keunggulan</a></li>
            <li><a href="#testimoni" class="nav-item">Testimoni</a></li>
            <li><a href="#kontak" class="nav-item">Kontak</a></li>
            <li><a href="#kontak" class="nav-cta">Booking Sekarang</a></li>
        </ul>

        {{-- Ikon Login Admin (subtle) --}}
        <a href="{{ route('admin.login') }}" class="admin-login-btn" title="Login Admin">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
        </a>
    </nav>
</header>
    {{-- ====== MAIN CONTENT ====== --}}
    @yield('content')

    {{-- ====== FOOTER ====== --}}
    <footer>
        <div class="footer-brand">
            HENDRA <span>MOTOR</span>
        </div>
        <nav>
            <ul class="footer-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#keunggulan">Keunggulan</a></li>
                <li><a href="#testimoni">Testimoni</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>
        <p class="footer-copy">© {{ date('Y') }} Bengkel Hendra Motor. Semua hak dilindungi.</p>
    </footer>

    {{-- ====== SCRIPTS ====== --}}
    <script>
        /* Smooth active nav highlight */
        const sections  = document.querySelectorAll('section[id]');
        const navLinks  = document.querySelectorAll('.nav-links a');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(sec => {
                if (window.scrollY >= sec.offsetTop - 120) current = sec.id;
            });
            navLinks.forEach(link => {
                link.style.color = link.getAttribute('href') === `#${current}` ? 'var(--orange)' : '';
            });
        });
    </script>

    @stack('scripts')

{{-- Overlay untuk menutup menu saat klik di luar --}}
<div class="nav-overlay" id="nav-overlay"></div>

<script>
    const hamburger   = document.getElementById('hamburger');
    const navLinks    = document.getElementById('nav-links');
    const navOverlay  = document.getElementById('nav-overlay');
    const navItems    = document.querySelectorAll('.nav-item, .nav-cta');

    function toggleMenu() {
        hamburger.classList.toggle('active');
        navLinks.classList.toggle('open');
        navOverlay.classList.toggle('open');
        document.body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : '';
    }

    function closeMenu() {
        hamburger.classList.remove('active');
        navLinks.classList.remove('open');
        navOverlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    hamburger.addEventListener('click', toggleMenu);
    navOverlay.addEventListener('click', closeMenu);

    // Tutup menu otomatis saat klik salah satu link
    navItems.forEach(item => item.addEventListener('click', closeMenu));
</script>
</body>
</html>
