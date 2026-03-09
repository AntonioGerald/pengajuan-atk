<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Pengajuan Usulan Permintaan ATK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        :root{ 
            --color-main: #ffffff; /* primary background */
            --color-secondary: #16b3ac; /* brand */
            --color-accent: #d2dc02; /* highlight */
            --text-dark: #0b2230;
        }
        body{ background: var(--color-main); color: var(--text-dark); font-family: Figtree, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"; }
        .navbar{ background-color: var(--color-secondary) !important; padding-top: 0.4rem; padding-bottom: 0.4rem; transition: padding 0.3s ease, box-shadow 0.3s ease; }
        .navbar .nav-link, .navbar .navbar-brand{ color: #fff !important; }
        .navbar.scrolled{ box-shadow: 0 4px 12px rgba(0,0,0,0.15); }

        .navbar-brand{ display: flex; align-items: center; gap: 16px; }
        .navbar-brand img{ height: 40px; object-fit: contain; }
        .btn-accent{
            --bs-btn-bg: var(--color-accent);
            --bs-btn-border-color: var(--color-accent);
            --bs-btn-color: #000;
            --bs-btn-hover-bg: color-mix(in srgb, var(--color-accent) 92%, #000 8%);
            --bs-btn-hover-border-color: color-mix(in srgb, var(--color-accent) 92%, #000 8%);
            --bs-btn-hover-color: #000;
            --bs-btn-active-bg: color-mix(in srgb, var(--color-accent) 88%, #000 12%);
            --bs-btn-active-border-color: color-mix(in srgb, var(--color-accent) 88%, #000 12%);
        }
        .btn-accent:hover{ filter: brightness(0.98); }
        .feature-icon{ color: var(--color-secondary); }
        .accent-underline{ width: 80px; height: 4px; background: var(--color-accent); margin: 8px auto 0; border-radius: 2px; }
        .logo-strip img{ max-height: 70px; object-fit: contain; }
        .logo-strip{ gap: 24px; }
        
        .jumbotron {
            min-height: 80vh; 
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background-size: cover;
            background-position: center;
            position: relative;
            padding: 5rem 1rem 4rem; /* extra top padding so content tidak tertutup navbar, tapi background menempel ke header */
        }

        .jumbotron::after {
            content: '';
            position: absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background: rgba(0,0,0,0.5); 
        }

        .jumbotron-content {
            position: relative;
            z-index: 1;
        }
        .hero-title{ animation: fadeDown 0.9s ease-out both; }
        .hero-subtitle{ animation: fadeDown 1.1s ease-out both; }
        .hero-cta{ animation: fadeUp 1.3s ease-out both; }

        @keyframes fadeDown {
            from{ opacity:0; transform: translateY(-16px); }
            to{ opacity:1; transform: translateY(0); }
        }

        @keyframes fadeUp {
            from{ opacity:0; transform: translateY(16px); }
            to{ opacity:1; transform: translateY(0); }
        }
        .feature-card{ opacity:0; transform: translateY(18px); }
        .feature-card.in-view{ animation: fadeUp 0.7s ease-out forwards; }
        .feature-card.delay-1.in-view{ animation-delay: 0.15s; }
        .feature-card.delay-2.in-view{ animation-delay: 0.3s; }

    .feature-icon {
            font-size: 3rem;
            color: var(--color-secondary);
        }

        /* Footer */
        footer {
            background: var(--color-secondary);
            color: #ecf4f3;
            padding: 4rem 1rem 2rem;
        } 

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }

        .footer-section h3 {
            color: #fff;
            margin-bottom: 1rem;
            font-weight: 700;
        }
        .footer-section .title-underline {
            width: 64px;
            height: 3px;
            border-radius: 2px;
            background: var(--color-accent);
            margin: 0.25rem 0 1rem;
        }

        .footer-section h3:after { content: none; }

        .footer-section p {
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            color: var(--color-accent);
        }

        .social-links { display: flex; gap: 12px; }
        .social-links a {
            width: 40px; height: 40px; border-radius: 999px;
            display: inline-flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.15); color: #fff; text-decoration: none;
            transition: background .2s ease, transform .2s ease;
        }
        .social-links a:hover { background: rgba(255,255,255,0.25); transform: translateY(-2px); }
        .contact-info p { margin: .5rem 0; color: #e8f0ef; }
        .contact-info i { width: 20px; display: inline-block; }
        .copyright { color: #d7e7e6; border-top: 1px solid rgba(255,255,255,0.2); margin-top: 2rem; padding-top: 1.25rem; text-align: center; }

        @media (max-width: 767.98px) {
            .navbar{ padding-top: 0.35rem; padding-bottom: 0.35rem; }
            .navbar-brand img{ height: 32px; }

            .jumbotron{
                min-height: 70vh;
                padding: 4.5rem 1.25rem 3.5rem;
            }

            .jumbotron-content h1{
                font-size: 1.75rem;
            }

            .jumbotron-content p{
                font-size: 0.95rem;
            }

            footer{
                padding: 2.5rem 1rem 1.5rem;
            }
        }

        @media (min-width: 1200px) {
            .jumbotron{
                padding-left: 0;
                padding-right: 0;
            }
        }

    </style>
</head>
<body>
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('assets_images/Logo Kemenkes BKK Bengkulu.png') }}" alt="Logo Kemenkes BKK Bengkulu">
                <img src="{{ asset('assets_images/Logo Karantina Kesehatan.png') }}" alt="Logo Karantina Kesehatan">
                <img src="{{ asset('assets_images/Logo BKK BKL.png') }}" alt="Logo BKK Bengkulu">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#footer">Kontak</a></li>
                    <li class="nav-item">
                        <a class="btn btn-accent ms-lg-2" href="{{ route('login') }}">Masuk</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Jumbotron / Hero Section -->
<section class="jumbotron" style="background-image: url('{{ asset('assets_images/bg.jpg') }}');">
    <div class="jumbotron-content text-center">
        <h1 class="display-4 fw-bold hero-title">Aplikasi Pengajuan Usulan Permintaan ATK</h1>
        <p class="lead hero-subtitle">Balai Kekarantinaan Kesehatan Kelas II Bengkulu</p>
        <a href="{{ route('login') }}" class="btn btn-accent btn-lg mt-2 hero-cta">Masuk</a>
    </div>
</section>
    <!-- Logo strip -->
    <section class="py-4" style="background: #f7f9fb;">
        <div class="container">
            <div class="d-flex justify-content-center align-items-center flex-wrap logo-strip">
                <img src="{{ asset('assets_images/Logo Kemenkes BKK Bengkulu.png') }}" alt="Logo Kemenkes BKK Bengkulu">  
                <img src="{{ asset('assets_images/Logo Karantina Kesehatan.png') }}" alt="Logo Karantina Kesehatan">
                <img src="{{ asset('assets_images/Logo BKK BKL.png') }}" alt="Logo BKK Bengkulu">
            </div>
        </div>
    </section>

    <!-- Fitur -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="row text-center mb-4">
                <h2>Fitur Utama</h2>
                <p class="text-muted">Fitur-fitur yang memudahkan pengajuan dan pengelolaan permintaan ATK</p>
                <div class="accent-underline"></div>
            </div>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm feature-card">
                        <div class="card-body">
                            <div class="feature-icon mb-3">📋</div>
                            <h5 class="card-title">Pengajuan ATK</h5>
                            <p class="card-text">Ajukan kebutuhan ATK per unit/bagian dengan data yang rapi dan terstruktur.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm feature-card delay-1">
                        <div class="card-body">
                            <div class="feature-icon mb-3">📊</div>
                            <h5 class="card-title">Monitoring Status</h5>
                            <p class="card-text">Pantau status pengajuan: draft, diajukan, disetujui, atau ditolak.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm feature-card delay-2">
                        <div class="card-body">
                            <div class="feature-icon mb-3">🔒</div>
                            <h5 class="card-title">Akses Terproteksi</h5>
                            <p class="card-text">Akses aman melalui login dengan pemisahan peran user dan admin.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

  
    <!-- Footer -->
    <footer>
        <div class="container" id="footer">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Tentang Kami</h3>
                    <div class="title-underline"></div>
                    <p>Aplikasi ini membantu mempermudah proses pengajuan usulan permintaan ATK agar lebih cepat, tertib, dan transparan.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/bkkbengkulu" aria-label="Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3.5L18 10h-3V7a1 1 0 0 1 1-1h2z" />
                            </svg>
                        </a>
                        <a href="https://www.instagram.com/bkkbengkulu?igsh=MTZiYXRmdnZic2o2ZA==" aria-label="Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                            </svg>
                        </a>
                        <a href="https://youtube.com/@bkkbengkulu?si=UxrSHyaA7thIl4o7" aria-label="YouTube">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58 2.78 2.78 0 0 0 1.94 2C5.12 20 12 20 12 20s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z" />
                                <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" />
                            </svg>
                        </a>
                        <a href="tel:(0736)51616" aria-label="Telepon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92V21a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3 7.18 2 2 0 0 1 5 5h4.09a1 1 0 0 1 1 .75l1.12 4.49a1 1 0 0 1-.27.95l-2.2 2.2a16 16 0 0 0 6.86 6.86l2.2-2.2a1 1 0 0 1 .95-.27l4.49 1.12a1 1 0 0 1 .75 1z" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Kontak Kami</h3>
                    <div class="title-underline"></div>
                    <div class="contact-info">
                        <p>
                            <span class="me-2" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </span>
                            Jl. Depati Payung Negara, Pekan Sabtu. Kota Bengkulu
                        </p>
                        <p>
                            <span class="me-2" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92V21a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3 7.18 2 2 0 0 1 5 5h4.09a1 1 0 0 1 1 .75l1.12 4.49a1 1 0 0 1-.27.95l-2.2 2.2a16 16 0 0 0 6.86 6.86l2.2-2.2a1 1 0 0 1 .95-.27l4.49 1.12a1 1 0 0 1 .75 1z" />
                                </svg>
                            </span>
                            (0736) 51616
                        </p>
                        <p>
                            <span class="me-2" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16v16H4z" />
                                    <polyline points="4,4 12,13 20,4" />
                                </svg>
                            </span>
                            bkkbengkulu@gmail.com
                        </p>
                        <p>
                            <span class="me-2" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </span>
                            Senin - Jumat: 08:00 - 16:00 WIB
                        </p>
                    </div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2025 BKK Kota Bengkulu. Semua Hak Dilindungi.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbar = document.querySelector('.navbar');

            const onScroll = () => {
                if (!navbar) return;
                if (window.scrollY > 80) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            };

            window.addEventListener('scroll', onScroll);
            onScroll();

            // Scroll-triggered animation for cards
            const featureCards = document.querySelectorAll('.feature-card');
            if (featureCards.length > 0 && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('in-view');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.25
                });

                featureCards.forEach(card => observer.observe(card));
            } else {
                featureCards.forEach(card => card.classList.add('in-view'));
            }
        });
    </script>
</body>
</html>
