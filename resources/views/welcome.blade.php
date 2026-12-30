<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f5f6fb" data-theme-color>
        <meta name="description" content="Portofolio Moch Anugrah Ikhsan K. — web developer dan system analyst dengan pengalaman membangun sistem informasi dan produk digital.">
        <title>Anugrah — Web Developer &amp; System Analyst</title>
        <script>
            const savedTheme = localStorage.getItem('anugrah-portfolio-theme');
            document.documentElement.dataset.theme = savedTheme === 'dark' || savedTheme === 'light'
                ? savedTheme
                : window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="ambient ambient-one" aria-hidden="true"></div>
        <div class="ambient ambient-two" aria-hidden="true"></div>
        <div class="ambient ambient-three" aria-hidden="true"></div>

        <header class="site-header page-shell">
            <a class="brand" href="#home" aria-label="Anugrah, kembali ke beranda">
                <span class="brand-mark">A<span>.</span></span>
                <span class="brand-copy"><strong>Anugrah</strong><small>Web Developer &amp; System Analyst</small></span>
            </a>

            <button class="menu-toggle" type="button" aria-controls="primary-navigation" aria-expanded="false">
                <span></span><span></span><span class="sr-only">Buka navigasi</span>
            </button>

            <nav class="navigation glass-panel" id="primary-navigation" aria-label="Navigasi utama">
                <a class="nav-link is-active" href="#home">Beranda</a>
                <a class="nav-link" href="#about">Tentang</a>
                <a class="nav-link" href="#services">Keahlian</a>
                <a class="nav-link" href="#work">Karya</a>
                <a class="nav-link" href="#experience">Pengalaman</a>
                <a class="nav-link" href="#contact">Kontak</a>
            </nav>

            <div class="header-actions">
                <button class="theme-toggle" type="button" aria-label="Gunakan tema gelap" title="Gunakan tema gelap" data-theme-toggle>
                    <svg class="theme-icon icon-sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.7"></circle>
                        <path d="M12 2.5v2M12 19.5v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2.5 12h2m15 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"></path>
                    </svg>
                    <svg class="theme-icon icon-moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20.2 15.1A8.4 8.4 0 0 1 8.9 3.8 8.5 8.5 0 1 0 20.2 15.1Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>
                <a class="header-cta" href="#contact">Ayo ngobrol <span aria-hidden="true">↗</span></a>
            </div>
        </header>

        <main>
            <section class="hero page-shell" id="home">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="availability-dot"></span> Terbuka untuk kolaborasi</p>
                    <p class="hero-intro">MOCH ANUGRAH IKHSAN K.</p>
                    <h1>Membangun solusi<br>digital yang <span class="gradient-text">bermanfaat.</span></h1>
                    <p class="hero-description">
                        Web developer dan system analyst lulusan Teknik Informatika, berpengalaman mengembangkan sistem informasi, website, serta pengalaman digital yang mudah digunakan.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-dark" href="#work">Lihat proyek <span aria-hidden="true">↗</span></a>
                        <a class="button button-light" href="#about">Tentang saya <span aria-hidden="true">↓</span></a>
                    </div>
                    <div class="hero-footnote">
                        <span class="footnote-line"></span>
                        <span>Teknik Informatika <b>·</b> Web &amp; sistem informasi</span>
                    </div>
                </div>

                <div class="hero-art" aria-label="Potret Moch Anugrah Ikhsan dengan ilustrasi gelembung kaca">
                    <div class="art-orbit orbit-one"></div>
                    <div class="art-orbit orbit-two"></div>
                    <div class="orb orb-main"><span class="orb-glint"></span></div>
                    <div class="portrait-orb glass-panel">
                        <img src="{{ asset('images/ikhsan.jpeg') }}" alt="Potret Moch Anugrah Ikhsan" width="300" height="300" fetchpriority="high">
                    </div>
                    <div class="orb orb-small orb-small-one"></div>
                    <div class="orb orb-small orb-small-two"></div>
                    <div class="orb orb-small orb-small-three"></div>
                    <div class="sparkle sparkle-one">✦</div>
                    <div class="sparkle sparkle-two">✧</div>
                    <div class="float-card experience-card glass-panel">
                        <span class="card-kicker">PERAN SAAT INI</span>
                        <strong>DM</strong>
                        <small>Digital marketing</small>
                    </div>
                    <div class="float-card focus-card glass-panel">
                        <span class="focus-icon">✳</span>
                        <span><strong>Full-stack</strong><small>Web development</small></span>
                    </div>
                    <div class="art-caption">Ide, sistem, solusi.</div>
                </div>
                <a class="scroll-cue" href="#about"><span></span> Gulir untuk mengenal lebih jauh</a>
            </section>

            <section class="about section-shell glass-panel" id="about">
                <div class="section-heading">
                    <p class="eyebrow">01 / TENTANG SAYA</p>
                    <h2>Teknologi yang baik<br><span class="gradient-text">menjawab kebutuhan.</span></h2>
                </div>
                <div class="about-content">
                    <p>
                        Saya lulusan S1 Teknik Informatika Universitas Komputer Indonesia dengan pengalaman di web development, analisis sistem, UI/UX, quality assurance, dan layanan pelanggan. Saya senang menerjemahkan kebutuhan menjadi solusi digital yang terstruktur dan mudah digunakan.
                    </p>
                    <div class="about-tags">
                        <span>Web development</span>
                        <span>Analisis sistem</span>
                        <span>Kolaborasi tim</span>
                    </div>
                </div>
                <div class="stats-row" aria-label="Fokus kerja">
                    <div class="stat-item"><strong>01</strong><span>Pengembangan web</span></div>
                    <div class="stat-item"><strong>02</strong><span>Analisis &amp; evaluasi</span></div>
                    <div class="stat-item"><strong>03</strong><span>UI/UX &amp; quality assurance</span></div>
                </div>
            </section>

            <section class="section-shell content-section" id="services">
                <div class="section-topline">
                    <div class="section-heading">
                        <p class="eyebrow">02 / KEAHLIAN</p>
                        <h2>Dari kebutuhan<br><span class="gradient-text">menjadi solusi.</span></h2>
                    </div>
                    <p class="section-note">Perpaduan pengembangan, analisis, dan perhatian pada pengalaman pengguna.</p>
                </div>
                <div class="service-grid">
                    <article class="service-card glass-panel">
                        <div class="service-icon icon-violet">✳</div>
                        <span class="card-number">01</span>
                        <h3>Web Development</h3>
                        <p>Mengembangkan website dan sistem informasi menggunakan PHP Native, Laravel, dan MySQL.</p>
                        <a href="#work" aria-label="Lihat proyek web development">Lihat proyek <span aria-hidden="true">↗</span></a>
                    </article>
                    <article class="service-card glass-panel">
                        <div class="service-icon icon-blue">◌</div>
                        <span class="card-number">02</span>
                        <h3>Analisis Sistem</h3>
                        <p>Mengurai kebutuhan dan menyusun solusi sistem yang sesuai dengan proses serta tujuan pengguna.</p>
                        <a href="#work" aria-label="Lihat proyek analisis sistem">Lihat proyek <span aria-hidden="true">↗</span></a>
                    </article>
                    <article class="service-card glass-panel">
                        <div class="service-icon icon-mint">⌘</div>
                        <span class="card-number">03</span>
                        <h3>UI/UX &amp; Quality Assurance</h3>
                        <p>Merancang pengalaman yang jelas, menguji kualitas, dan membantu memastikan sistem bekerja sesuai kebutuhan.</p>
                        <a href="#work" aria-label="Lihat proyek UI/UX dan quality assurance">Lihat proyek <span aria-hidden="true">↗</span></a>
                    </article>
                </div>
            </section>

            <section class="toolkit section-shell glass-panel" aria-labelledby="toolkit-title">
                <div>
                    <p class="eyebrow">KOMPETENSI</p>
                    <h2 id="toolkit-title">Teknologi &amp; keahlian</h2>
                </div>
                <div class="tool-list" aria-label="Tools">
                    <span><b class="tool-dot code"></b>PHP Native</span>
                    <span><b class="tool-dot figjam"></b>Laravel</span>
                    <span><b class="tool-dot prototype"></b>MySQL</span>
                    <span><b class="tool-dot figma"></b>UI/UX</span>
                    <span><b class="tool-dot notion"></b>Analisis Sistem</span>
                    <span><b class="tool-dot code"></b>Quality Assurance</span>
                    <span><b class="tool-dot prototype"></b>Microsoft Office</span>
                </div>
            </section>

            <section class="section-shell content-section" id="work">
                <div class="section-topline">
                    <div class="section-heading">
                        <p class="eyebrow">03 / PROYEK TERPILIH</p>
                        <h2>Sistem nyata,<br><span class="gradient-text">solusi terukur.</span></h2>
                    </div>
                    <a class="text-link" href="#experience">Lihat perjalanan saya <span aria-hidden="true">↗</span></a>
                </div>
                <div class="project-grid">
                    <article class="project-card">
                        <div class="project-art project-finance" aria-hidden="true">
                            <div class="mock-window">
                                <div class="mock-toolbar"><i></i><i></i><i></i><span>penjadwalan-sekolah</span></div>
                                <div class="finance-layout">
                                    <div class="mock-sidebar"><b></b><i></i><i></i><i></i></div>
                                    <div class="finance-content">
                                        <div class="mock-title"></div>
                                        <div class="balance-card"><small>Jadwal sekolah</small><b></b><span></span></div>
                                        <div class="finance-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                                        <div class="mock-line"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="project-orb"></div>
                        </div>
                        <div class="project-meta"><div><p>PHP NATIVE · MYSQL · ALGORITMA GENETIKA</p><h3>Sistem Penjadwalan MTs Algoyatul Jihad</h3><span class="project-description">Sistem penjadwalan untuk membantu menyusun jadwal kegiatan sekolah menggunakan algoritma genetika.</span><button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'projects', 'slug' => 'sistem-penjadwalan-mts-algoyatul-jihad']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button></div><span class="project-arrow" aria-hidden="true">↗</span></div>
                    </article>
                    <article class="project-card">
                        <div class="project-art project-learn" aria-hidden="true">
                            <div class="learn-window">
                                <div class="mock-toolbar"><i></i><i></i><i></i><span>company-profile</span></div>
                                <div class="learn-layout">
                                    <div class="mock-sidebar"><b></b><i></i><i></i><i></i><i></i></div>
                                    <div class="learn-content"><div class="learn-welcome"></div><div class="lesson-row"><i></i><b></b><span></span></div><div class="lesson-row"><i></i><b></b><span></span></div><div class="lesson-row"><i></i><b></b><span></span></div></div>
                                </div>
                            </div>
                            <div class="project-orb"></div>
                        </div>
                        <div class="project-meta"><div><p>LARAVEL · COMPANY PROFILE · ERP</p><h3>Encore — Company Profile &amp; ERP</h3><span class="project-description">Website profil perusahaan dengan pengembangan sistem ERP dasar.</span><button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'projects', 'slug' => 'encore-company-profile-erp']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button></div><span class="project-arrow" aria-hidden="true">↗</span></div>
                    </article>
                    <article class="project-card">
                        <div class="project-art project-green">
                            <div class="shop-phone" aria-hidden="true">
                                <div class="phone-camera"></div>
                                <div class="shop-header"><span>Saga Vigor</span><i>⌕</i></div>
                                <div class="shop-banner"><small>COMPANY PROFILE</small><b>Saga<br>Vigor.</b><span>Informasi perusahaan ↗</span></div>
                                <div class="shop-items"><i></i><i></i><i></i></div>
                            </div>
                            <div class="project-orb"></div>
                        </div>
                        <div class="project-meta"><div><p>PHP NATIVE · MYSQL · COMPANY PROFILE</p><h3>Saga Vigor — Company Profile</h3><span class="project-description">Website company profile untuk memperkenalkan informasi dan layanan perusahaan.</span><button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'projects', 'slug' => 'saga-vigor-company-profile']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button></div><span class="project-arrow" aria-hidden="true">↗</span></div>
                    </article>
                    <article class="project-card">
                        <div class="project-art project-learn" aria-hidden="true">
                            <div class="mock-window">
                                <div class="mock-toolbar"><i></i><i></i><i></i><span>evaluasi-layanan</span></div>
                                <div class="finance-layout">
                                    <div class="mock-sidebar"><b></b><i></i><i></i><i></i></div>
                                    <div class="finance-content">
                                        <div class="mock-title"></div>
                                        <div class="balance-card"><small>Evaluasi layanan</small><b></b><span></span></div>
                                        <div class="finance-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                                        <div class="mock-line"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="project-orb"></div>
                        </div>
                        <div class="project-meta"><div><p>PHP NATIVE · MYSQL · IMPORTANCE-PERFORMANCE ANALYSIS</p><h3>Evaluasi Layanan SMKN 1 Cipanas</h3><span class="project-description">Sistem evaluasi kinerja layanan menggunakan metode Importance-Performance Analysis (IPA).</span><button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'projects', 'slug' => 'evaluasi-kinerja-layanan-smkn-1-cipanas']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button></div><span class="project-arrow" aria-hidden="true">↗</span></div>
                    </article>
                </div>
            </section>

            <section class="experience section-shell glass-panel" id="experience">
                <div class="section-topline">
                    <div class="section-heading">
                        <p class="eyebrow">04 / PENGALAMAN</p>
                        <h2>Belajar dan bertumbuh<br><span class="gradient-text">di berbagai peran.</span></h2>
                    </div>
                    <p class="section-note">Pengalaman lintas teknologi, layanan, dan operasional.</p>
                </div>
                <div class="experience-grid">
                    <article class="career-entry">
                        <span class="experience-period">Mei 2025 – Sekarang</span>
                        <h3>Freelance Full-stack Developer</h3>
                        <p>Pengembangan website dan sistem informasi untuk berbagai klien.</p>
                        <button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'experience', 'slug' => 'freelance-full-stack-developer']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button>
                    </article>
                    <article class="career-entry">
                        <span class="experience-period">Juli 2026 – Sekarang</span>
                        <h3>Digital Marketing — Ecnore Executive Karaoke</h3>
                        <p>Ecnore Executive Karaoke</p>
                        <button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'experience', 'slug' => 'ecnore-executive-karaoke']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button>
                    </article>
                    <article class="career-entry">
                        <span class="experience-period">Mei 2025 – Juni 2026</span>
                        <h3>Cashier / Receptionist — Venetian Gryphon Karaoke</h3>
                        <p>Venetian Gryphon Karaoke</p>
                        <button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'experience', 'slug' => 'venetian-gryphon-karaoke']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button>
                    </article>
                    <article class="career-entry">
                        <span class="experience-period">Agustus – September 2023</span>
                        <h3>Staff Divisi Sistem Informasi Pendapatan</h3>
                        <p>BAPENDA Provinsi Jawa Barat</p>
                        <button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'experience', 'slug' => 'bapenda-jawa-barat']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button>
                    </article>
                    <article class="career-entry">
                        <span class="experience-period">April – Juli 2019</span>
                        <h3>Staff Teknisi &amp; Produksi</h3>
                        <p>PT Terra Data Indonusa (Axioo)</p>
                        <button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'experience', 'slug' => 'terra-data-indonusa-axioo']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button>
                    </article>
                    <article class="career-entry">
                        <span class="experience-period">Juni – Desember 2018</span>
                        <h3>Waiter</h3>
                        <p>Amen Group Restaurant</p>
                        <button class="detail-trigger" type="button" data-detail-url="{{ route('portfolio.details', ['type' => 'experience', 'slug' => 'amen-group-restaurant']) }}" aria-haspopup="dialog">Lihat detail <span aria-hidden="true">↗</span></button>
                    </article>
                </div>
            </section>

            <section class="credentials section-shell" aria-label="Pendidikan dan organisasi">
                <article class="credential-card glass-panel">
                    <p class="eyebrow">05 / PENDIDIKAN</p>
                    <h2>Universitas Komputer Indonesia</h2>
                    <p class="credential-title">S1 Teknik Informatika · 2020 – Februari 2025</p>
                    <p class="credential-copy">Menyelesaikan pendidikan sarjana di bidang Teknik Informatika.</p>
                </article>
                <article class="credential-card glass-panel">
                    <p class="eyebrow">ORGANISASI</p>
                    <h2>Kepemimpinan &amp; kolaborasi</h2>
                    <ul class="organization-list">
                        <li><strong>HMIF UNIKOM</strong><span>2021–2023 · Koordinator/ketua acara dan penanggung jawab penerimaan mahasiswa baru.</span></li>
                        <li><strong>BEM Kementerian Pendidikan dan Kebudayaan</strong><span>2022–2023 · Wakil Menteri.</span></li>
                    </ul>
                </article>
            </section>

            <section class="contact-section section-shell" id="contact">
                <div class="contact-orb orb" aria-hidden="true"></div>
                <div class="contact-copy">
                    <p class="eyebrow">06 / KOLABORASI</p>
                    <h2>Ada kebutuhan digital<br><span class="gradient-text">yang ingin diselesaikan?</span></h2>
                    <p>Saya terbuka untuk kesempatan kerja dan kolaborasi di bidang web development, analisis sistem, dan produk digital.</p>
                </div>
                <div class="contact-card glass-panel">
                    <span class="contact-label">PILIH CARA MENGHUBUNGI SAYA</span>
                    <div class="contact-links">
                        <a class="contact-link" href="https://wa.me/628981341068" target="_blank" rel="noopener noreferrer">
                            <span class="contact-link-icon" aria-hidden="true">WA</span>
                            <span class="contact-link-copy"><strong>WhatsApp</strong><small>+62 898-1341-068</small></span>
                            <span class="contact-link-arrow" aria-hidden="true">↗</span>
                        </a>
                        <a class="contact-link" href="mailto:_ikhsank129@gmail.com">
                            <span class="contact-link-icon" aria-hidden="true">@</span>
                            <span class="contact-link-copy"><strong>Email</strong><small>ikhsank129@gmail.com</small></span>
                            <span class="contact-link-arrow" aria-hidden="true">↗</span>
                        </a>
                        <a class="contact-link" href="https://www.instagram.com/Anugrah_ikhsan223/" target="_blank" rel="noopener noreferrer">
                            <span class="contact-link-icon" aria-hidden="true">IG</span>
                            <span class="contact-link-copy"><strong>Instagram</strong><small>Anugrah_ikhsan223</small></span>
                            <span class="contact-link-arrow" aria-hidden="true">↗</span>
                        </a>
                        <a class="contact-link" href="https://www.tiktok.com/@Anugrah__223" target="_blank" rel="noopener noreferrer">
                            <span class="contact-link-icon" aria-hidden="true">TT</span>
                            <span class="contact-link-copy"><strong>TikTok</strong><small>Anugrah__223 (SEANTUARY;)</small></span>
                            <span class="contact-link-arrow" aria-hidden="true">↗</span>
                        </a>
                        <a class="contact-link" href="https://www.linkedin.com/in/anugrah-ikhsan" target="_blank" rel="noopener noreferrer">
                            <span class="contact-link-icon" aria-hidden="true">in</span>
                            <span class="contact-link-copy"><strong>LinkedIn</strong><small>anugrah-ikhsan</small></span>
                            <span class="contact-link-arrow" aria-hidden="true">↗</span>
                        </a>
                        <a class="contact-link" href="https://github.com/Anugrah223" target="_blank" rel="noopener noreferrer">
                            <span class="contact-link-icon" aria-hidden="true">GH</span>
                            <span class="contact-link-copy"><strong>GitHub</strong><small>Anugrah223</small></span>
                            <span class="contact-link-arrow" aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <dialog class="detail-dialog glass-panel" data-detail-dialog aria-labelledby="detail-title" aria-describedby="detail-summary">
            <div class="detail-dialog-header">
                <div>
                    <p class="eyebrow" data-detail-type></p>
                    <h2 id="detail-title" data-detail-title></h2>
                </div>
                <button class="detail-close" type="button" data-detail-close aria-label="Tutup detail">×</button>
            </div>
            <div class="detail-facts" data-detail-facts></div>
            <p class="detail-summary" id="detail-summary" data-detail-summary></p>
            <div class="detail-technologies" data-detail-technologies></div>
            <h3 class="detail-section-title">Tanggung jawab &amp; kontribusi</h3>
            <ul class="detail-responsibilities" data-detail-responsibilities></ul>
            <div class="detail-documentation">
                <h3 class="detail-section-title">Dokumentasi</h3>
                <ul class="detail-document-list" data-detail-documents></ul>
                <p class="detail-document-note" data-detail-document-note></p>
            </div>
            <p class="detail-error" data-detail-error role="alert" hidden></p>
        </dialog>

        <footer class="site-footer page-shell">
            <a class="brand footer-brand" href="#home" aria-label="Kembali ke atas">
                <span class="brand-mark">A<span>.</span></span>
                <span class="brand-copy"><strong>Anugrah</strong><small>Membangun solusi digital.</small></span>
            </a>
            <p>© <span data-current-year>2026</span> Anugrah. Web developer &amp; system analyst.</p>
            <a class="back-to-top" href="#home">Kembali ke atas ↑</a>
        </footer>
    </body>
</html>
