<!doctype html>
<html lang="id" data-type="software" data-radius="round" data-buttons="soft" data-motion="on">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EcoCycle — Kenali sampahmu, olah dengan tepat</title>
    <meta name="description" content="EcoCycle membantu rumah tangga dan pengelola sampah mengenali jenis sampah, melihat potensinya, dan mengikuti panduan pengolahan yang jelas.">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <meta name="theme-color" content="#2E7D32">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v=1">
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>

<header class="site-header" id="siteHeader">
    <div class="wrap nav-shell">
        <a class="brand" href="{{ route('landing') }}" aria-label="EcoCycle, kembali ke beranda">
            <span class="brand-mark" aria-hidden="true"><img src="{{ asset('images/logo-mark.png') }}" alt=""></span>
            <span class="brand-word">EcoCycle</span>
        </a>

        <nav class="nav-links" id="navLinks" aria-label="Navigasi utama">
            <a href="#fitur">Fitur</a>
            <a href="#cara-kerja">Cara kerja</a>
            <a href="#kategori">Kategori</a>
            <a href="#pengelola">Untuk pengelola</a>
            <a class="nav-mobile-only" href="{{ route('admin.login') }}">Masuk dashboard</a>
        </nav>

        <div class="nav-actions">
            <a class="btn btn-quiet" href="{{ route('admin.login') }}">Masuk</a>
            <a class="btn btn-primary" href="#cara-kerja">Mulai memilah</a>
        </div>

        <button class="nav-toggle" id="navToggle" type="button" aria-controls="navLinks" aria-expanded="false">
            <span></span><span></span><span></span>
            <span class="sr-only">Buka menu</span>
        </button>
    </div>
</header>

<main id="main">
    <section class="hero" id="beranda">
        <div class="wrap hero-grid">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> Aplikasi pengelolaan sampah</p>
                <h1>Kenali sampahmu.<br><span>Olah dengan tepat.</span></h1>
                <p class="hero-lead">
                    Foto sampah, lihat jenis dan potensinya, lalu ikuti panduan pengolahan yang jelas —
                    dari kompos dan pakan hingga bahan daur ulang.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-primary btn-lg" href="{{ route('admin.login') }}">
                        Masuk dashboard
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11M11 6l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="btn btn-outline btn-lg" href="#cara-kerja">Lihat cara kerja</a>
                </div>

                <dl class="hero-facts" aria-label="Cakupan data EcoCycle">
                    <div>
                        <dt>14</dt>
                        <dd>jenis sampah terkurasi</dd>
                    </div>
                    <div>
                        <dt>2</dt>
                        <dd>kategori utama</dd>
                    </div>
                    <div>
                        <dt>5</dt>
                        <dd>arah pengolahan</dd>
                    </div>
                </dl>
            </div>

            <div class="hero-visual" aria-label="Pratinjau aplikasi EcoCycle">
                <div class="visual-glow"></div>

                <div class="phone phone-hero">
                    <div class="phone-shell">
                        <div class="phone-notch"></div>
                        <div class="phone-screen">
                            <div class="app-status">
                                <span>9:41</span>
                                <span class="app-status-icons" aria-hidden="true">
                                    <svg viewBox="0 0 18 12" fill="currentColor"><rect x="0" y="7" width="3" height="5" rx="1"/><rect x="5" y="5" width="3" height="7" rx="1"/><rect x="10" y="2.5" width="3" height="9.5" rx="1"/><rect x="15" y="0" width="3" height="12" rx="1"/></svg>
                                    <svg viewBox="0 0 16 12" fill="currentColor"><path d="M8 10.2a1.4 1.4 0 1 0 0 2.8 1.4 1.4 0 0 0 0-2.8ZM4.7 8.4a4.8 4.8 0 0 1 6.6 0l1.2-1.2a6.5 6.5 0 0 0-9 0l1.2 1.2ZM2.3 6a8.2 8.2 0 0 1 11.4 0L15 4.8a10 10 0 0 0-14 0L2.3 6Z"/></svg>
                                </span>
                            </div>

                            <div class="app-head">
                                <div>
                                    <p>Halo,</p>
                                    <strong>Rina</strong>
                                </div>
                                <span class="app-avatar" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none"><path d="M18.5 6.5c-5.1-.5-9.4 2.1-10.1 6.3-.4 2.5.7 4.9 2.8 6.1 3.2 1.9 7.4.4 8.9-3 1.2-2.8.2-6-1.5-7.8-.3-.3-.7-.2-.8.2l-.4 2.7c-.4 2.8-2.5 4.9-5.1 5.4M6.6 18.7c1.1-3.2 3.9-5.8 7.2-6.7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                                </span>
                            </div>

                            <div class="app-body">
                                <div class="app-scan-card">
                                    <span class="mini-eyebrow">PINDAI SAMPAH</span>
                                    <p>Arahkan kamera ke sampah basah atau kering.</p>
                                    <span class="app-scan-button">
                                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h1.2l1.1-1.6c.3-.5.9-.8 1.5-.8h3.4c.6 0 1.2.3 1.5.8L16.3 6h1.2A2.5 2.5 0 0 1 20 8.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 15.5v-7Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="3.3" stroke="currentColor" stroke-width="1.7"/></svg>
                                        Buka kamera
                                    </span>
                                </div>

                                <div class="app-stats">
                                    <div><span>Total scan</span><strong>8</strong><small>+2 minggu ini</small></div>
                                    <div><span>Potensi pupuk</span><strong>4</strong><small>dari sampah basah</small></div>
                                </div>

                                <div class="app-recent-head">
                                    <span>Aktivitas terbaru</span>
                                    <em>Lihat</em>
                                </div>

                                <div class="app-list">
                                    <div class="app-row">
                                        <span class="app-row-icon app-icon-green">
                                            <svg viewBox="0 0 20 20" fill="none"><path d="M14.5 5.2c-3.6-.4-6.7 1.5-7.2 4.5-.3 1.8.5 3.4 2 4.3 2.3 1.3 5.3.3 6.3-2.2.8-2 .1-4.2-1.1-5.5-.2-.2-.5-.1-.6.2l-.3 1.9c-.3 2-1.7 3.5-3.6 3.8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                                        </span>
                                        <div><strong>Kulit Pisang</strong><small>Pupuk kompos · hari ini</small></div>
                                        <span class="status-pill status-done">Selesai</span>
                                    </div>
                                    <div class="app-row">
                                        <span class="app-row-icon app-icon-teal">
                                            <svg viewBox="0 0 20 20" fill="none"><path d="M4 6.2h12M4 10h12M4 13.8h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                        </span>
                                        <div><strong>Kertas HVS</strong><small>Daur ulang · kemarin</small></div>
                                        <span class="status-pill status-wait">Diproses</span>
                                    </div>
                                </div>
                            </div>

                            <div class="app-tabbar" aria-hidden="true">
                                <span class="active"><svg viewBox="0 0 24 24" fill="none"><path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-9Z" stroke="currentColor" stroke-width="1.7"/></svg></span>
                                <span><svg viewBox="0 0 24 24" fill="none"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6-5.4-2.9-5.4 2.9 1-6L3.2 9.4l6.1-.9L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                                <span class="tab-scan"><svg viewBox="0 0 24 24" fill="none"><path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h1.2l1.1-1.6c.3-.5.9-.8 1.5-.8h3.4c.6 0 1.2.3 1.5.8L16.3 6h1.2A2.5 2.5 0 0 1 20 8.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 15.5v-7Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="3.3" stroke="currentColor" stroke-width="1.7"/></svg></span>
                                <span><svg viewBox="0 0 24 24" fill="none"><path d="M4 5h16v14H4zM8 3v4M16 3v4M4 9h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                                <span><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/><path d="M5.5 20c.6-3.3 3.2-5.2 6.5-5.2s5.9 1.9 6.5 5.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="float-card float-result">
                    <span class="float-icon">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M17.8 6.2c-4.8-.5-8.9 2-9.6 6-.4 2.4.6 4.6 2.7 5.8 3 1.8 7 .4 8.5-2.9 1.1-2.7.2-5.7-1.5-7.5-.3-.3-.7-.2-.8.2l-.4 2.6c-.4 2.7-2.4 4.7-4.9 5.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M6.2 17.8c1.1-3.1 3.7-5.6 6.9-6.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <small>Contoh hasil</small>
                        <strong>Kulit Pisang</strong>
                        <em>Potensi pupuk kompos</em>
                    </div>
                </div>

                <div class="float-card float-guide">
                    <span class="float-icon float-icon-amber">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M7 4h10v16H7z" stroke="currentColor" stroke-width="1.6"/><path d="M10 8h4M10 12h4M10 16h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <small>Panduan siap</small>
                        <strong>4 langkah</strong>
                        <em>Langkah pengomposan</em>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section features" id="fitur">
        <div class="wrap">
            <div class="section-head">
                <p class="eyebrow"><span class="eyebrow-dot"></span> Fitur utama</p>
                <h2>Satu alur untuk mengenali dan mengolah sampah.</h2>
                <p>Mulai dari foto, dapatkan konteks, lalu ambil tindakan. Semua dirancang agar keputusan memilah terasa lebih mudah.</p>
            </div>

            <div class="feature-grid">
                <article class="feature-card feature-card-dark">
                    <div class="feature-copy">
                        <span class="feature-index">01</span>
                        <h3>Pindai dari kamera ponsel</h3>
                        <p>Ambil foto sampah langsung dari aplikasi. Format JPEG, PNG, dan WEBP divalidasi sebelum diproses.</p>
                    </div>
                    <div class="scan-demo" aria-hidden="true">
                        <div class="scan-demo-top">
                            <span></span><span></span><span></span>
                        </div>
                        <div class="scan-demo-view">
                            <span class="scan-corner top-left"></span>
                            <span class="scan-corner top-right"></span>
                            <span class="scan-corner bottom-left"></span>
                            <span class="scan-corner bottom-right"></span>
                            <span class="scan-leaf"></span>
                            <span class="scan-line"></span>
                        </div>
                        <div class="scan-demo-bottom">
                            <span class="scan-chip">Sampah basah</span>
                            <span class="scan-button">Analisis gambar</span>
                        </div>
                    </div>
                </article>

                <article class="feature-card">
                    <span class="feature-index">02</span>
                    <h3>Kenali jenis dan potensinya</h3>
                    <p>Lihat kategori, tipe, dan rekomendasi pengolahan yang menyesuaikan jenis sampah — bukan sekadar basah atau kering.</p>
                    <div class="result-demo" aria-hidden="true">
                        <div class="result-demo-head">
                            <span class="result-leaf">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M17.8 6.2c-4.8-.5-8.9 2-9.6 6-.4 2.4.6 4.6 2.7 5.8 3 1.8 7 .4 8.5-2.9 1.1-2.7.2-5.7-1.5-7.5-.3-.3-.7-.2-.8.2l-.4 2.6c-.4 2.7-2.4 4.7-4.9 5.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M6.2 17.8c1.1-3.1 3.7-5.6 6.9-6.4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            </span>
                            <div><strong>Nasi Basi</strong><small>Sampah organik basah</small></div>
                        </div>
                        <div class="result-tag-row">
                            <span>Potensi pakan ternak</span>
                            <span class="result-alt">Alternatif: kompos</span>
                        </div>
                        <ul class="result-steps">
                            <li>Pisahkan dari kemasan</li>
                            <li>Olahan sebelum diberikan</li>
                            <li>Ikuti peringatan keamanan</li>
                        </ul>
                    </div>
                </article>

                <article class="feature-card">
                    <span class="feature-index">03</span>
                    <h3>Riwayat dan panduan tetap rapi</h3>
                    <p>Semua scan tersimpan. Buka kembali hasil, cek langkah pengolahan, atau hapus riwayat kapan saja.</p>
                    <div class="history-demo" aria-hidden="true">
                        <div class="history-row">
                            <span class="history-dot green"></span>
                            <div><strong>Kulit Pisang</strong><small>Pupuk kompos</small></div>
                            <span class="status-pill status-done">Selesai</span>
                        </div>
                        <div class="history-row">
                            <span class="history-dot teal"></span>
                            <div><strong>Botol Plastik PET</strong><small>Daur ulang</small></div>
                            <span class="status-pill status-done">Selesai</span>
                        </div>
                        <div class="history-row">
                            <span class="history-dot amber"></span>
                            <div><strong>Daun Kering</strong><small>Menunggu analisis</small></div>
                            <span class="status-pill status-wait">Diproses</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section process" id="cara-kerja">
        <div class="wrap">
            <div class="section-head section-head-split">
                <div>
                    <p class="eyebrow"><span class="eyebrow-dot"></span> Cara kerja</p>
                    <h2>Tiga langkah dari foto menjadi tindakan.</h2>
                </div>
                <p>Alur pendek yang bisa dilakukan siapa saja, tanpa alat tambahan selain ponsel.</p>
            </div>

            <ol class="process-grid">
                <li class="process-step">
                    <span class="process-number">1</span>
                    <span class="process-icon process-icon-scan">
                        <svg viewBox="0 0 28 28" fill="none"><path d="M5 10a3 3 0 0 1 3-3h1.4l1.3-1.9c.3-.6 1-1 1.7-1h3.2c.7 0 1.4.4 1.7 1L18.6 7H20a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3v-8Z" stroke="currentColor" stroke-width="1.8"/><circle cx="14" cy="14" r="3.8" stroke="currentColor" stroke-width="1.8"/></svg>
                    </span>
                    <h3>Foto sampah</h3>
                    <p>Pilih gambar dari galeri atau ambil langsung dengan kamera. Pastikan objek terlihat jelas.</p>
                    <span class="process-note">JPEG · PNG · WEBP</span>
                </li>
                <li class="process-step">
                    <span class="process-number">2</span>
                    <span class="process-icon process-icon-scan">
                        <svg viewBox="0 0 28 28" fill="none"><path d="M6 14h16M14 6v16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="14" cy="14" r="10" stroke="currentColor" stroke-width="1.8" stroke-dasharray="3 4"/></svg>
                    </span>
                    <h3>Lihat hasil</h3>
                    <p>EcoCycle menampilkan nama sampah, kategori, tipe, dan arah pengolahan yang sesuai.</p>
                    <span class="process-note">Status analisis jelas</span>
                </li>
                <li class="process-step">
                    <span class="process-number">3</span>
                    <span class="process-icon process-icon-scan">
                        <svg viewBox="0 0 28 28" fill="none"><path d="M7 5h14v18H7zM10 10h8M10 14h8M10 18h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <h3>Ikuti panduan</h3>
                    <p>Gunakan langkah pengolahan dan peringatan keamanan untuk kompos, pakan, atau daur ulang.</p>
                    <span class="process-note">Panduan per jenis sampah</span>
                </li>
            </ol>

            <div class="flow-strip" aria-hidden="true">
                <span class="flow-node">Foto</span>
                <span class="flow-line"><i></i></span>
                <span class="flow-node">Klasifikasi</span>
                <span class="flow-line"><i></i></span>
                <span class="flow-node">Rekomendasi</span>
                <span class="flow-line"><i></i></span>
                <span class="flow-node flow-node-green">Panduan</span>
            </div>
        </div>
    </section>

    <section class="section catalog" id="kategori">
        <div class="wrap catalog-grid">
            <div class="catalog-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> Katalog sampah</p>
                <h2>Dua kategori, banyak cara untuk memanfaatkannya.</h2>
                <p>
                    Sampah basah tidak selalu berakhir sebagai kompos, dan sampah kering tidak selalu
                    langsung didaur ulang. Setiap jenis punya jalur pengolahan dan peringatan keamanannya sendiri.
                </p>
                <div class="recommendation-list">
                    <span class="rec-chip rec-green">Pupuk</span>
                    <span class="rec-chip rec-amber">Pakan ternak</span>
                    <span class="rec-chip rec-teal">Daur ulang</span>
                    <span class="rec-chip rec-soft">Alternatif</span>
                    <span class="rec-chip rec-muted">Tidak disarankan</span>
                </div>
                <a class="text-link" href="{{ route('admin.login') }}">Kelola katalog di dashboard <span aria-hidden="true">→</span></a>
            </div>

            <div class="catalog-panels">
                <article class="catalog-card catalog-wet">
                    <div class="catalog-card-head">
                        <span class="catalog-icon">
                            <svg viewBox="0 0 28 28" fill="none"><path d="M21 6.8c-6-.6-11.1 2.5-11.9 7.4-.5 3 .8 5.8 3.3 7.2 3.8 2.2 8.7.5 10.5-3.6 1.4-3.3.3-7-1.8-9.2-.4-.4-.9-.3-1 .3l-.5 3.2c-.5 3.4-3 5.9-6.1 6.5M8 21.2c1.3-3.9 4.6-6.9 8.6-8" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
                        </span>
                        <div>
                            <h3>Sampah basah</h3>
                            <p>Organik, mudah terurai</p>
                        </div>
                    </div>
                    <ul class="type-list">
                        <li>Kulit pisang</li>
                        <li>Sisa sayuran</li>
                        <li>Nasi basi</li>
                        <li>Ampas kopi</li>
                        <li>Daun kering</li>
                        <li>Cangkang telur</li>
                        <li>Sisa buah</li>
                    </ul>
                </article>

                <article class="catalog-card catalog-dry">
                    <div class="catalog-card-head">
                        <span class="catalog-icon">
                            <svg viewBox="0 0 28 28" fill="none"><path d="M7 8h14l-1.4 14H8.4L7 8Z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/><path d="M10.5 8V6.2A3.2 3.2 0 0 1 13.7 3h.6a3.2 3.2 0 0 1 3.2 3.2V8M11.5 12.5v5.5M16.5 12.5v5.5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
                        </span>
                        <div>
                            <h3>Sampah kering</h3>
                            <p>Anorganik, bernilai daur ulang</p>
                        </div>
                    </div>
                    <ul class="type-list">
                        <li>Botol plastik PET</li>
                        <li>Gelas plastik</li>
                        <li>Kaleng aluminium</li>
                        <li>Kertas HVS</li>
                        <li>Kardus</li>
                        <li>Kantong plastik</li>
                        <li>Botol kaca</li>
                    </ul>
                </article>

                <p class="catalog-note">
                    <span aria-hidden="true">!</span>
                    Rekomendasi menyesuaikan jenis sampah dan kondisi keamanan, bukan hanya kategorinya.
                </p>
            </div>
        </div>
    </section>

    <section class="section admin-section" id="pengelola">
        <div class="wrap admin-shell">
            <div class="admin-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> Dashboard pengelola</p>
                <h2>Pantau alur sampah dari satu tempat.</h2>
                <p>
                    Bank sampah, pengelola komunitas, dan tim lapangan dapat memantau scan masuk,
                    mengelola katalog, serta menyiapkan panduan pengolahan yang selalu diperbarui.
                </p>
                <ul class="check-list">
                    <li><span aria-hidden="true">✓</span> Ringkasan scan dan potensi pengolahan</li>
                    <li><span aria-hidden="true">✓</span> Kelola kategori, jenis, metode, dan panduan</li>
                    <li><span aria-hidden="true">✓</span> Tinjau hasil analisis dan coba ulang yang gagal</li>
                </ul>
                <a class="btn btn-primary" href="{{ route('admin.login') }}">Masuk dashboard admin</a>
            </div>

            <div class="admin-preview" aria-label="Pratinjau dashboard admin EcoCycle">
                <div class="admin-preview-bar">
                    <span class="admin-brand-mini">
                        <span class="admin-dot"></span> EcoCycle Admin
                    </span>
                    <span class="admin-preview-avatar"></span>
                </div>
                <div class="admin-preview-body">
                    <div class="admin-preview-title">
                        <div><strong>Ringkasan hari ini</strong><small>Data contoh tampilan</small></div>
                        <span class="admin-live">Live</span>
                    </div>
                    <div class="admin-stat-grid">
                        <div><span>Total scan</span><strong>128</strong><small>+12 minggu ini</small></div>
                        <div><span>Selesai</span><strong>112</strong><small>87% berhasil</small></div>
                        <div><span>Pending</span><strong>16</strong><small>perlu ditinjau</small></div>
                    </div>
                    <div class="admin-table">
                        <div class="admin-table-head"><span>Sampah</span><span>Kategori</span><span>Status</span></div>
                        <div class="admin-table-row"><span>Kulit Pisang</span><span>Basah</span><span class="status-pill status-done">Selesai</span></div>
                        <div class="admin-table-row"><span>Botol PET</span><span>Kering</span><span class="status-pill status-done">Selesai</span></div>
                        <div class="admin-table-row"><span>Daun Kering</span><span>Basah</span><span class="status-pill status-wait">Diproses</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section cta-section" id="mulai">
        <div class="wrap">
            <div class="cta-panel">
                <div class="cta-leaf cta-leaf-one" aria-hidden="true"></div>
                <div class="cta-leaf cta-leaf-two" aria-hidden="true"></div>
                <p class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> Mulai dari satu langkah kecil</p>
                <h2>Sortir sampah hari ini.<br>Beri bahan kedua kehidupan.</h2>
                <p>Gunakan EcoCycle untuk memilah dengan lebih percaya diri dan mengolah sampah sesuai potensinya.</p>
                <div class="cta-actions">
                    <a class="btn btn-white btn-lg" href="{{ route('admin.login') }}">Masuk dashboard</a>
                    <a class="btn btn-ghost-light btn-lg" href="#fitur">Jelajahi fitur</a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="wrap footer-shell">
        <div class="footer-brand">
            <a class="brand brand-footer" href="{{ route('landing') }}">
                <span class="brand-mark" aria-hidden="true"><img src="{{ asset('images/logo-mark.png') }}" alt=""></span>
                <span class="brand-word">EcoCycle</span>
            </a>
            <p>Membantu rumah tangga dan pengelola sampah memilah dengan lebih sadar.</p>
        </div>

        <div class="footer-links">
            <div>
                <strong>Jelajahi</strong>
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara kerja</a>
                <a href="#kategori">Kategori sampah</a>
            </div>
            <div>
                <strong>Akses</strong>
                <a href="{{ route('admin.login') }}">Masuk dashboard</a>
                <a href="{{ route('admin.login') }}">Panduan pengelola</a>
            </div>
            <div>
                <strong>Kontak</strong>
                <a href="mailto:halo@ecocycle.example">halo@ecocycle.example</a>
                <span class="footer-status"><i></i> Analisis mode simulasi</span>
            </div>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <span>© <span id="year">2026</span> EcoCycle. Dibuat untuk pengelolaan sampah yang lebih baik.</span>
        <span>Data katalog dapat dikelola melalui dashboard.</span>
    </div>
</footer>

<script src="{{ asset('js/landing.js') }}?v=1" defer></script>
</body>
</html>
