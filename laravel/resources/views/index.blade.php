{{-- resources/views/index.blade.php --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="{{ session('theme', 'light') === 'dark' ? 'dark-mode' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ __('messages.welcome_desc') }} - {{ __('messages.brand_name') }}">
    <meta name="keywords" content="Indonesian food, traditional cuisine, authentic flavors, Dapur Nusantara, Indonesian restaurant">
    <meta name="author" content="Dapur Nusantara">

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ __('messages.brand_name') }} - {{ __('messages.tagline') }}">
    <meta property="og:description" content="{{ __('messages.welcome_desc') }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="{{ __('messages.brand_name') }} - {{ __('messages.tagline') }}">
    <meta property="twitter:description" content="{{ __('messages.welcome_desc') }}">
    <meta property="twitter:image" content="{{ asset('images/og-image.jpg') }}">

    <title>{{ __('messages.brand_name') }} - {{ __('messages.tagline') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-caniel.png') }}">
</head>
<body>
    <div class="site-shell">
        <div class="bg-orb orb-one"></div>
        <div class="bg-orb orb-two"></div>
        <div class="bg-grid"></div>

        <nav class="navbar" aria-label="Primary navigation">
            <div class="container nav-inner">
                <a href="#home" class="brand-link">
                    <span class="brand-mark">DN</span>
                    <span class="brand-copy">
                        <strong>{{ __('messages.brand_name') }}</strong>
                        <small>{{ __('messages.tagline') }}</small>
                    </span>
                </a>

                <div class="navbar-menu">
                    <ul class="nav-links">
                        <li><a href="#home">{{ __('messages.nav_home') }}</a></li>
                        <li><a href="#about">{{ __('messages.nav_about') }}</a></li>
                        <li><a href="#menu">{{ __('messages.nav_menu') }}</a></li>
                        <li><a href="#gallery">{{ __('messages.nav_gallery') }}</a></li>
                        <li><a href="#contact">{{ __('messages.nav_contact') }}</a></li>
                    </ul>

                    <div class="nav-controls">
                        <div class="language-switcher">
                            <select id="languageSelect" onchange="changeLanguage(this.value)" aria-label="{{ __('messages.nav_language') }}">
                                <option value="id" {{ app()->getLocale() === 'id' ? 'selected' : '' }}>ID</option>
                                <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>EN</option>
                            </select>
                        </div>

                        <button id="themeToggle" class="theme-toggle" type="button">
                            <i class="fas fa-moon"></i>
                            <span>{{ __('messages.nav_theme') ?? 'Dark Mode' }}</span>
                        </button>
                    </div>
                </div>

                <button class="hamburger" type="button" aria-label="{{ __('messages.menu_toggle') }}">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>

        <main>
            <section id="home" class="hero">
                <div class="container hero-grid">
                    <div class="hero-copy" data-reveal="up">
                        <div class="eyebrow">
                            <span class="eyebrow-dot"></span>
                            {{ app()->getLocale() === 'id' ? 'Kuliner Indonesia Reimagined' : 'Indonesia Cuisine Reimagined' }}
                        </div>

                        <h1 class="hero-title">{{ __('messages.welcome') }}</h1>
                        <p class="hero-subtitle">{{ __('messages.welcome_desc') }}</p>

                        <div class="hero-buttons">
                            <a href="#menu" class="btn btn-primary">{{ __('messages.nav_menu') }}</a>
                            <a href="#contact" class="btn btn-secondary">{{ __('messages.nav_contact') }}</a>
                        </div>

                        <div class="hero-metrics">
                            <div class="metric-card" data-reveal="up">
                                <strong>34+</strong>
                                <span>{{ app()->getLocale() === 'id' ? 'Rasa Daerah' : 'Regional Flavors' }}</span>
                            </div>
                            <div class="metric-card" data-reveal="up">
                                <strong>4.9</strong>
                                <span>{{ app()->getLocale() === 'id' ? 'Customer Rating' : 'Customer Rating' }}</span>
                            </div>
                            <div class="metric-card" data-reveal="up">
                                <strong>24/7</strong>
                                <span>{{ app()->getLocale() === 'id' ? 'Digital Experience' : 'Digital Experience' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-visual" data-reveal="left">
                        <div class="hero-stage">
                            <div class="hero-glow"></div>
                            <div class="showcase-card showcase-main" data-float>
                                <div class="showcase-header">
                                    <span class="status-pill">
                                        <i class="fas fa-star"></i>
                                        {{ app()->getLocale() === 'id' ? 'Signature Plating' : 'Signature Plating' }}
                                    </span>
                                    <span class="signal-bars">
                                        <i></i><i></i><i></i>
                                    </span>
                                </div>
                                <div class="dish-visual">
                                    <span class="dish-ring ring-a"></span>
                                    <span class="dish-ring ring-b"></span>
                                    <span class="dish-core">
                                        <i class="fas fa-utensils"></i>
                                    </span>
                                </div>
                                <div class="showcase-footer">
                                    <div>
                                        <strong>{{ app()->getLocale() === 'id' ? 'Rendang Future Plate' : 'Rendang Future Plate' }}</strong>
                                        <p>{{ app()->getLocale() === 'id' ? 'Tradisi hangat, presentasi digital, pengalaman immersive.' : 'Warm tradition, digital plating, immersive experience.' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="floating-chip chip-one" data-float>
                                <i class="fas fa-fire"></i>
                                <span>{{ app()->getLocale() === 'id' ? 'Live Kitchen' : 'Live Kitchen' }}</span>
                            </div>
                            <div class="floating-chip chip-two" data-float>
                                <i class="fas fa-wifi"></i>
                                <span>{{ app()->getLocale() === 'id' ? 'Smart Booking' : 'Smart Booking' }}</span>
                            </div>
                            <div class="floating-panel panel-one" data-float>
                                <span>{{ app()->getLocale() === 'id' ? 'Top Pick' : 'Top Pick' }}</span>
                                <strong>Nasi Goreng Solar Heat</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-scroll">
                    <a href="#about" class="scroll-link" aria-label="Scroll to about section">
                        <span></span>
                    </a>
                </div>
            </section>

            <section id="about" class="about section-block">
                <div class="container">
                    <div class="section-header" data-reveal="up">
                        <span class="section-kicker">{{ __('messages.nav_about') }}</span>
                        <h2 class="section-title">{{ __('messages.about_title') }}</h2>
                        <p class="section-text">{{ __('messages.about_desc') }}</p>
                    </div>

                    <div class="about-grid">
                        <div class="about-panel glass-card" data-reveal="up">
                            <div class="panel-head">
                                <span class="mini-label">{{ app()->getLocale() === 'id' ? 'Culinary DNA' : 'Culinary DNA' }}</span>
                                <h3>{{ app()->getLocale() === 'id' ? 'Tradisi yang tampil lebih digital dan atraktif' : 'Tradition presented in a more digital and immersive way' }}</h3>
                            </div>
                            <p>{{ __('messages.about_desc') }}</p>
                            <div class="about-stats">
                                <div class="stat-item">
                                    <strong>50+</strong>
                                    <span>{{ app()->getLocale() === 'id' ? 'Resep Tradisional' : 'Traditional Recipes' }}</span>
                                </div>
                                <div class="stat-item">
                                    <strong>34</strong>
                                    <span>{{ app()->getLocale() === 'id' ? 'Provinsi' : 'Provinces' }}</span>
                                </div>
                                <div class="stat-item">
                                    <strong>10+</strong>
                                    <span>{{ app()->getLocale() === 'id' ? 'Tahun Experience' : 'Years Experience' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="about-visual" data-reveal="left">
                            <div class="visual-stack">
                                <div class="visual-card visual-card-main">
                                    <span class="mini-label">{{ app()->getLocale() === 'id' ? 'Kitchen Map' : 'Kitchen Map' }}</span>
                                    <div class="visual-map">
                                        <span>Sumatra</span>
                                        <span>Jawa</span>
                                        <span>Bali</span>
                                        <span>Sulawesi</span>
                                        <span>Papua</span>
                                    </div>
                                </div>
                                <div class="visual-card visual-card-accent">
                                    <i class="fas fa-seedling"></i>
                                    <div>
                                        <strong>{{ app()->getLocale() === 'id' ? 'Fresh Ingredients' : 'Fresh Ingredients' }}</strong>
                                        <p>{{ app()->getLocale() === 'id' ? 'Rempah premium dan plating modern.' : 'Premium spices and modern plating.' }}</p>
                                    </div>
                                </div>
                                <div class="visual-card visual-card-outline">
                                    <i class="fas fa-chart-line"></i>
                                    <div>
                                        <strong>{{ app()->getLocale() === 'id' ? 'Experience Driven' : 'Experience Driven' }}</strong>
                                        <p>{{ app()->getLocale() === 'id' ? 'Atmosfer smooth, cepat, dan trend-forward.' : 'Smooth, fast, and trend-forward atmosphere.' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="vision-mission">
                        <article class="feature-panel glass-card" data-reveal="up">
                            <div class="panel-icon"><i class="fas fa-eye"></i></div>
                            <h3>{{ __('messages.about_vision') }}</h3>
                            <p>{{ __('messages.about_vision_desc') }}</p>
                        </article>
                        <article class="feature-panel glass-card" data-reveal="up">
                            <div class="panel-icon"><i class="fas fa-bullseye"></i></div>
                            <h3>{{ __('messages.about_mission') }}</h3>
                            <p>{{ __('messages.about_mission_desc') }}</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="menu" class="menu section-block">
                <div class="container">
                    <div class="section-header" data-reveal="up">
                        <span class="section-kicker">{{ __('messages.nav_menu') }}</span>
                        <h2 class="section-title">{{ __('messages.menu_title') }}</h2>
                        <p class="section-text">{{ app()->getLocale() === 'id' ? 'Pilihan menu dirancang dengan tampilan digital cards yang bersih, cepat dibaca, dan tetap menggugah selera.' : 'The menu is presented as clean digital cards that are quick to scan and still appetite-inducing.' }}</p>
                    </div>

                    <div class="menu-tabs" data-reveal="up">
                        <button class="tab-btn active" type="button" data-tab="appetizer">{{ __('messages.menu_appetizer') }}</button>
                        <button class="tab-btn" type="button" data-tab="main">{{ __('messages.menu_main') }}</button>
                        <button class="tab-btn" type="button" data-tab="dessert">{{ __('messages.menu_dessert') }}</button>
                        <button class="tab-btn" type="button" data-tab="beverage">{{ __('messages.menu_beverage') }}</button>
                    </div>

                    <div class="menu-content">
                        <div id="appetizer" class="menu-tab active">
                            <div class="menu-grid">
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-drumstick-bite"></i></div>
                                    <span class="menu-tag">Starter</span>
                                    <h3>Sate Ayam</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Tusuk ayam dengan bumbu kacang khas Indonesia.' : 'Grilled chicken skewers with Indonesian peanut sauce.' }}</p>
                                    <div class="menu-meta"><span>Hot Pick</span><strong>Rp 35.000</strong></div>
                                </article>
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-leaf"></i></div>
                                    <span class="menu-tag">Crunchy</span>
                                    <h3>Bakwan</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Gorengan sayur renyah dengan racikan bumbu ringan.' : 'Crispy vegetable fritters with light seasoning blend.' }}</p>
                                    <div class="menu-meta"><span>Street Favorite</span><strong>Rp 15.000</strong></div>
                                </article>
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-pepper-hot"></i></div>
                                    <span class="menu-tag">Classic</span>
                                    <h3>Lumpia</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Kulit tipis dengan isi sayur dan daging cincang.' : 'Thin pastry filled with vegetables and minced meat.' }}</p>
                                    <div class="menu-meta"><span>Chef Curated</span><strong>Rp 20.000</strong></div>
                                </article>
                            </div>
                        </div>

                        <div id="main" class="menu-tab">
                            <div class="menu-grid">
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-utensils"></i></div>
                                    <span class="menu-tag">Best Seller</span>
                                    <h3>Nasi Goreng</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Nasi goreng dengan telur, ayam, dan sayuran.' : 'Fried rice with egg, chicken, and vegetables.' }}</p>
                                    <div class="menu-meta"><span>Dynamic Flavor</span><strong>Rp 45.000</strong></div>
                                </article>
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-fire"></i></div>
                                    <span class="menu-tag">Premium</span>
                                    <h3>Rendang</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Daging sapi dimasak perlahan dengan santan dan rempah.' : 'Slow-cooked beef with coconut milk and spices.' }}</p>
                                    <div class="menu-meta"><span>Signature Dish</span><strong>Rp 75.000</strong></div>
                                </article>
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-carrot"></i></div>
                                    <span class="menu-tag">Fresh</span>
                                    <h3>Gado-Gado</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Sayuran rebus dengan bumbu kacang creamy.' : 'Steamed vegetables with creamy peanut sauce.' }}</p>
                                    <div class="menu-meta"><span>Balanced Plate</span><strong>Rp 35.000</strong></div>
                                </article>
                            </div>
                        </div>

                        <div id="dessert" class="menu-tab">
                            <div class="menu-grid">
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-snowflake"></i></div>
                                    <span class="menu-tag">Cold Sweet</span>
                                    <h3>Es Cendol</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Cendol dingin dengan santan yang lembut.' : 'Cold cendol drink with silky coconut milk.' }}</p>
                                    <div class="menu-meta"><span>Summer Vibe</span><strong>Rp 25.000</strong></div>
                                </article>
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-cookie-bite"></i></div>
                                    <span class="menu-tag">Bite Size</span>
                                    <h3>Klepon</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Kue ketan hijau dengan gula merah cair.' : 'Green glutinous rice cake with liquid palm sugar.' }}</p>
                                    <div class="menu-meta"><span>Sweet Burst</span><strong>Rp 15.000</strong></div>
                                </article>
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-stroopwafel"></i></div>
                                    <span class="menu-tag">Soft Roll</span>
                                    <h3>Dadar Gulung</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Crepe pandan dengan isian kelapa manis.' : 'Pandan crepe with sweet coconut filling.' }}</p>
                                    <div class="menu-meta"><span>Textured Finish</span><strong>Rp 20.000</strong></div>
                                </article>
                            </div>
                        </div>

                        <div id="beverage" class="menu-tab">
                            <div class="menu-grid">
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-mug-hot"></i></div>
                                    <span class="menu-tag">Refresh</span>
                                    <h3>Es Teh</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Teh manis dingin yang clean dan klasik.' : 'Clean and classic Indonesian sweet iced tea.' }}</p>
                                    <div class="menu-meta"><span>Simple Choice</span><strong>Rp 10.000</strong></div>
                                </article>
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-glass-water"></i></div>
                                    <span class="menu-tag">Creamy</span>
                                    <h3>Jus Alpukat</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Jus alpukat segar dengan karakter lembut.' : 'Fresh avocado juice with smooth character.' }}</p>
                                    <div class="menu-meta"><span>Rich Blend</span><strong>Rp 25.000</strong></div>
                                </article>
                                <article class="menu-item glass-card" data-reveal="up">
                                    <div class="menu-badge"><i class="fas fa-mug-saucer"></i></div>
                                    <span class="menu-tag">Warm</span>
                                    <h3>Wedang Ronde</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Minuman jahe hangat dengan bola ketan.' : 'Warm ginger drink with glutinous rice balls.' }}</p>
                                    <div class="menu-meta"><span>Comfort Sip</span><strong>Rp 20.000</strong></div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="gallery" class="gallery section-block">
                <div class="container">
                    <div class="section-header" data-reveal="up">
                        <span class="section-kicker">{{ __('messages.nav_gallery') }}</span>
                        <h2 class="section-title">{{ __('messages.gallery_title') }}</h2>
                        <p class="section-text">{{ app()->getLocale() === 'id' ? 'Galeri divisualkan sebagai moodboard digital dengan layout fleksibel, hover glow, dan spotlight modern.' : 'The gallery is visualized as a digital moodboard with flexible layout, glow hovers, and modern spotlights.' }}</p>
                    </div>

                    <div class="gallery-grid">
                        <article class="gallery-item gallery-wide" data-reveal="up">
                            <div class="gallery-skin skin-embers"></div>
                            <div class="gallery-copy">
                                <span>01</span>
                                <h3>{{ app()->getLocale() === 'id' ? 'Interior Restoran' : 'Restaurant Interior' }}</h3>
                                <p>{{ app()->getLocale() === 'id' ? 'Ruang makan dengan ambience hangat dan pencahayaan modern.' : 'Dining space with warm ambiance and modern lighting.' }}</p>
                            </div>
                        </article>
                        <article class="gallery-item" data-reveal="up">
                            <div class="gallery-skin skin-jade"></div>
                            <div class="gallery-copy">
                                <span>02</span>
                                <h3>{{ app()->getLocale() === 'id' ? 'Makanan Tradisional' : 'Traditional Food' }}</h3>
                            </div>
                        </article>
                        <article class="gallery-item" data-reveal="up">
                            <div class="gallery-skin skin-ocean"></div>
                            <div class="gallery-copy">
                                <span>03</span>
                                <h3>{{ app()->getLocale() === 'id' ? 'Koki Memasak' : 'Chef Cooking' }}</h3>
                            </div>
                        </article>
                        <article class="gallery-item" data-reveal="up">
                            <div class="gallery-skin skin-sunrise"></div>
                            <div class="gallery-copy">
                                <span>04</span>
                                <h3>{{ app()->getLocale() === 'id' ? 'Area Makan' : 'Dining Area' }}</h3>
                            </div>
                        </article>
                        <article class="gallery-item" data-reveal="up">
                            <div class="gallery-skin skin-spice"></div>
                            <div class="gallery-copy">
                                <span>05</span>
                                <h3>{{ app()->getLocale() === 'id' ? 'Rempah Indonesia' : 'Indonesian Spices' }}</h3>
                            </div>
                        </article>
                        <article class="gallery-item gallery-tall" data-reveal="up">
                            <div class="gallery-skin skin-aurora"></div>
                            <div class="gallery-copy">
                                <span>06</span>
                                <h3>{{ app()->getLocale() === 'id' ? 'Bahan Segar' : 'Fresh Ingredients' }}</h3>
                                <p>{{ app()->getLocale() === 'id' ? 'Komposisi fresh produce, herbs, dan detail plating.' : 'Fresh produce, herbs, and plating detail composition.' }}</p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section id="contact" class="contact section-block">
                <div class="container">
                    <div class="section-header" data-reveal="up">
                        <span class="section-kicker">{{ __('messages.nav_contact') }}</span>
                        <h2 class="section-title">{{ __('messages.contact_title') }}</h2>
                        <p class="section-text">{{ app()->getLocale() === 'id' ? 'Hubungi kami lewat experience card yang bersih, terstruktur, dan modern.' : 'Reach out through a clean, structured, and modern contact experience.' }}</p>
                    </div>

                    <div class="contact-content">
                        <div class="contact-info">
                            <article class="info-item glass-card" data-reveal="up">
                                <div class="info-icon"><i class="fas fa-phone"></i></div>
                                <div class="info-content">
                                    <h3>{{ __('messages.contact_phone') }}</h3>
                                    <p>+62 812-3456-7890</p>
                                </div>
                            </article>
                            <article class="info-item glass-card" data-reveal="up">
                                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                                <div class="info-content">
                                    <h3>{{ __('messages.contact_email') }}</h3>
                                    <p>info@dapurnusantara.com</p>
                                </div>
                            </article>
                            <article class="info-item glass-card" data-reveal="up">
                                <div class="info-icon"><i class="fas fa-location-dot"></i></div>
                                <div class="info-content">
                                    <h3>{{ __('messages.contact_address') }}</h3>
                                    <p>Jl. Malioboro No. 123, Yogyakarta<br>Indonesia 55281</p>
                                </div>
                            </article>
                            <article class="info-item glass-card" data-reveal="up">
                                <div class="info-icon"><i class="fas fa-clock"></i></div>
                                <div class="info-content">
                                    <h3>{{ __('messages.contact_hours') }}</h3>
                                    <p>{{ app()->getLocale() === 'id' ? 'Senin - Minggu: 10:00 - 22:00' : 'Mon - Sun: 10:00 AM - 10:00 PM' }}</p>
                                </div>
                            </article>
                        </div>

                        <div class="contact-form glass-card" data-reveal="left">
                            <form id="contactForm">
                                <div class="form-group">
                                    <input type="text" id="name" name="name" placeholder=" " required>
                                    <label for="name">{{ __('messages.contact_form_name') }}</label>
                                </div>
                                <div class="form-group">
                                    <input type="email" id="email" name="email" placeholder=" " required>
                                    <label for="email">{{ __('messages.contact_form_email') }}</label>
                                </div>
                                <div class="form-group">
                                    <textarea id="message" name="message" placeholder=" " required></textarea>
                                    <label for="message">{{ __('messages.contact_form_message') }}</label>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <span class="btn-text">{{ __('messages.contact_form_send') }}</span>
                                    <span class="btn-loading" style="display: none;">
                                        <i class="fas fa-spinner fa-spin"></i> {{ __('messages.contact_form_sending') }}
                                    </span>
                                </button>
                            </form>
                            <div id="formMessage" class="form-message" style="display: none;"></div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="container footer-content">
                <div class="footer-brand">
                    <span class="brand-mark">DN</span>
                    <p>{{ __('messages.welcome_desc') }}</p>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-links">
                    <h3>{{ __('messages.footer_links') }}</h3>
                    <ul>
                        <li><a href="#about">{{ __('messages.nav_about') }}</a></li>
                        <li><a href="#menu">{{ __('messages.nav_menu') }}</a></li>
                        <li><a href="#gallery">{{ __('messages.nav_gallery') }}</a></li>
                        <li><a href="#contact">{{ __('messages.nav_contact') }}</a></li>
                    </ul>
                </div>

                <div class="footer-contact">
                    <h3>{{ __('messages.nav_contact') }}</h3>
                    <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
                    <p><i class="fas fa-envelope"></i> info@dapurnusantara.com</p>
                    <p><i class="fas fa-location-dot"></i> Jl. Malioboro No. 123, Yogyakarta</p>
                </div>
            </div>

            <div class="container footer-bottom">
                <p>{{ __('messages.footer_copyright') }}</p>
            </div>
        </footer>

        <a href="https://wa.me/6281234567890?text=Halo%20Dapur%20Nusantara,%20saya%20ingin%20bertanya%20tentang%20menu%20anda" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>

        <button class="back-to-top" type="button" aria-label="Back to top">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>

    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
