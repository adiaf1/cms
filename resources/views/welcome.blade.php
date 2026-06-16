@php
    $profile = $profile ?? null;
    $brandName = $profile?->brand_name ?? 'Nama Anda';
    $initials = $profile?->initials ?? 'NA';
    $pageTitle = $profile?->page_title ?? $brandName . ' - Web Profile Pribadi';
    $metaDescription = $profile?->meta_description ?? 'Web profile pribadi untuk menampilkan identitas, keahlian, pengalaman, karya, dan kontak profesional.';
    $imageUrl = function (?string $path, string $fallback): string {
        $path = trim((string) $path);

        if ($path !== '' && preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        $normalizedPath = ltrim($path, '/');

        if ($normalizedPath !== '' && file_exists(public_path($normalizedPath))) {
            return '/'.$normalizedPath;
        }

        return '/'.ltrim($fallback, '/');
    };
    $heroImageUrl = $imageUrl($profile?->hero_image_path, 'assets/img/pages/profile-banner.png');
    $heroIllustrationUrl = $imageUrl($profile?->hero_illustration_path, 'assets/img/illustrations/man-with-laptop.png');
    $stats = $profile
        ? $profile->stats->where('is_active', true)->values()
        : collect([
            (object) ['value' => '24+', 'label' => 'Project digital selesai'],
            (object) ['value' => '8', 'label' => 'Tahun pengalaman'],
            (object) ['value' => '12', 'label' => 'Klien dan kolaborator'],
        ]);
    $skills = $profile
        ? $profile->services->where('is_active', true)->values()
        : collect([
            (object) ['icon_key' => 'website', 'title' => 'Web Development', 'description' => 'Membangun website, landing page, dan CMS yang responsif, rapi, dan mudah dikelola.'],
            (object) ['icon_key' => 'content', 'title' => 'Content Strategy', 'description' => 'Menyusun struktur pesan, halaman profil, dan konten agar nilai profesional mudah dipahami.'],
            (object) ['icon_key' => 'shield', 'title' => 'Personal Branding', 'description' => 'Merancang positioning, identitas, dan pengalaman digital yang terasa kredibel.'],
        ]);
    $projects = $profile
        ? $profile->projects->where('is_active', true)->values()
        : collect([
            (object) ['title' => 'Company Profile CMS', 'description' => 'Website profil perusahaan dengan dashboard admin untuk mengelola konten, karya, layanan, dan kontak.', 'result_label' => 'Laravel, Blade, CMS', 'tags' => ['Website', 'Laravel', 'CMS']],
            (object) ['title' => 'Portfolio Profesional', 'description' => 'Landing page personal brand untuk menampilkan profil, skill, pengalaman, dan jalur kontak utama.', 'result_label' => 'Profile launch', 'tags' => ['Portfolio', 'Branding', 'Responsive']],
        ]);
    $experiences = $profile
        ? $profile->processSteps->where('is_active', true)->values()
        : collect([
            (object) ['step_number' => '2026', 'title' => 'Web Profile & CMS', 'description' => 'Membangun website profil pribadi berbasis Laravel dengan konten yang dapat dikelola dari dashboard.'],
            (object) ['step_number' => '2025', 'title' => 'Digital Product', 'description' => 'Mengerjakan sistem internal, dashboard, dan landing page untuk kebutuhan bisnis.'],
            (object) ['step_number' => '2024', 'title' => 'Frontend & UI', 'description' => 'Membuat tampilan web responsif dengan fokus pada kejelasan informasi dan alur pengguna.'],
        ]);
    $testimonial = $profile?->testimonials->where('is_active', true)->first() ?? (object) [
        'quote' => 'Profil yang baik membuat orang cepat mengerti siapa kamu, apa yang kamu kerjakan, dan kenapa mereka perlu bicara denganmu.',
        'description' => 'Gunakan halaman ini sebagai fondasi untuk menampilkan identitas, pengalaman, project, dan kontak secara profesional.',
        'person_name' => 'Catatan Profil',
        'person_title' => 'Personal Brand',
        'image_path' => 'assets/img/backgrounds/6.jpg',
    ];
    $testimonialImageUrl = $imageUrl($testimonial->image_path ?? null, 'assets/img/backgrounds/6.jpg');
    $socialLinks = $profile
        ? $profile->socialLinks->where('is_active', true)->values()
        : collect([
            (object) ['platform' => 'LinkedIn', 'url' => '#'],
            (object) ['platform' => 'GitHub', 'url' => '#'],
            (object) ['platform' => 'Instagram', 'url' => '#'],
        ]);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ url($heroImageUrl) }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #18222d;
            --muted: #63717d;
            --paper: #fbfcfb;
            --surface: #ffffff;
            --soft: #eef6f2;
            --line: #dfe7e3;
            --green: #1e8f79;
            --rose: #d86d62;
            --amber: #c3913d;
            --night: #101820;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Figtree, Arial, sans-serif;
            color: var(--ink);
            background: var(--paper);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .container {
            width: min(1120px, calc(100% - 40px));
            margin: 0 auto;
        }

        .nav {
            position: fixed;
            inset: 0 0 auto;
            z-index: 20;
            background: rgba(251, 252, 251, .92);
            border-bottom: 1px solid rgba(223, 231, 227, .9);
            backdrop-filter: blur(14px);
        }

        .nav-inner {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            color: #fff;
            background: var(--night);
            border-radius: 8px;
            font-size: 14px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
        }

        .nav-links a:hover {
            color: var(--ink);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .button {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 18px;
            border: 1px solid var(--ink);
            border-radius: 8px;
            font-size: 14px;
            font-weight: 800;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .button:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 34px rgba(16, 24, 32, .13);
        }

        .button.primary {
            color: #fff;
            background: var(--ink);
        }

        .button.secondary {
            background: #fff;
        }

        .hero {
            position: relative;
            min-height: 92vh;
            padding: 128px 0 56px;
            display: grid;
            align-items: center;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background:
                linear-gradient(90deg, rgba(251, 252, 251, .98) 0%, rgba(251, 252, 251, .9) 48%, rgba(251, 252, 251, .35) 78%, rgba(251, 252, 251, .08) 100%),
                url("{{ $heroImageUrl }}") center / cover no-repeat;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.04fr .86fr;
            align-items: center;
            gap: 42px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--green);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 34px;
            height: 2px;
            background: var(--rose);
        }

        h1 {
            max-width: 780px;
            margin: 18px 0 20px;
            font-size: clamp(42px, 7vw, 82px);
            line-height: .98;
            letter-spacing: 0;
        }

        .lead {
            max-width: 650px;
            margin: 0;
            color: #4d5c66;
            font-size: clamp(17px, 2vw, 21px);
            line-height: 1.65;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            max-width: 610px;
            margin-top: 36px;
        }

        .stat {
            min-height: 112px;
            padding: 18px;
            background: rgba(255, 255, 255, .82);
            border: 1px solid rgba(223, 231, 227, .96);
            border-radius: 8px;
        }

        .stat strong {
            display: block;
            font-size: 28px;
            line-height: 1;
        }

        .stat span {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.38;
        }

        .portrait {
            min-height: 500px;
            position: relative;
            display: grid;
            place-items: end center;
        }

        .portrait::before {
            content: "";
            position: absolute;
            bottom: 28px;
            width: min(420px, 82vw);
            aspect-ratio: 1;
            background: linear-gradient(135deg, #d8efe5, #fff 52%, #f7c8be);
            border: 1px solid rgba(16, 24, 32, .08);
            border-radius: 8px;
            box-shadow: 0 34px 80px rgba(16, 24, 32, .15);
            transform: rotate(-3deg);
        }

        .portrait img {
            position: relative;
            width: min(358px, 78vw);
            margin-bottom: 44px;
            filter: drop-shadow(0 24px 34px rgba(16, 24, 32, .22));
        }

        .note {
            position: absolute;
            left: 0;
            bottom: 20%;
            width: 220px;
            padding: 16px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 18px 46px rgba(16, 24, 32, .13);
            color: #40505a;
            font-size: 14px;
            line-height: 1.45;
        }

        .section {
            padding: 84px 0;
        }

        .section.alt {
            background: var(--soft);
        }

        .section.dark {
            color: #fff;
            background: var(--night);
        }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 28px;
            margin-bottom: 34px;
        }

        .section-title {
            max-width: 720px;
        }

        h2 {
            margin: 0;
            font-size: clamp(30px, 4vw, 48px);
            line-height: 1.08;
            letter-spacing: 0;
        }

        .section-title p,
        .section-head > p {
            max-width: 420px;
            margin: 14px 0 0;
            color: var(--muted);
            line-height: 1.65;
        }

        .about-grid {
            display: grid;
            grid-template-columns: .78fr 1.22fr;
            gap: 28px;
            align-items: stretch;
        }

        .about-photo {
            min-height: 420px;
            border-radius: 8px;
            background:
                linear-gradient(180deg, rgba(16, 24, 32, .08), rgba(16, 24, 32, .38)),
                url("{{ $testimonialImageUrl }}") center / cover no-repeat;
        }

        .about-copy {
            padding: 36px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .about-copy p {
            margin: 16px 0 0;
            color: var(--muted);
            font-size: 17px;
            line-height: 1.75;
        }

        .about-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 28px;
        }

        .about-item {
            min-height: 88px;
            padding: 16px;
            background: #f7faf8;
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .about-item strong {
            display: block;
            margin-bottom: 6px;
        }

        .about-item span {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.4;
        }

        .skills {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .skill {
            min-height: 260px;
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .skill-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            color: #fff;
            background: var(--green);
            border-radius: 8px;
        }

        .skill:nth-child(2) .skill-icon {
            background: var(--rose);
        }

        .skill:nth-child(3) .skill-icon {
            background: var(--amber);
        }

        .skill h3,
        .project h3 {
            margin: 22px 0 12px;
            font-size: 22px;
        }

        .skill p,
        .project p,
        .experience p,
        .testimonial p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .project {
            min-height: 320px;
            padding: 28px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #fff;
            background: var(--night);
            border-radius: 8px;
        }

        .project:nth-child(even) {
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
        }

        .project::after {
            content: "";
            position: absolute;
            inset: auto -48px -70px auto;
            width: 230px;
            height: 230px;
            background: var(--green);
            border-radius: 50%;
            opacity: .18;
        }

        .project p {
            color: currentColor;
            opacity: .74;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            position: relative;
            z-index: 1;
        }

        .tags span {
            padding: 7px 10px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
        }

        .project:nth-child(even) .tags span {
            background: #f1f7f4;
            border-color: var(--line);
        }

        .experience-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1px;
            overflow: hidden;
            background: var(--line);
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .experience {
            min-height: 245px;
            padding: 24px;
            background: #fff;
        }

        .experience strong {
            color: var(--rose);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .experience h3 {
            margin: 16px 0 10px;
            font-size: 21px;
        }

        .testimonial-wrap {
            display: grid;
            grid-template-columns: .92fr 1.08fr;
            gap: 28px;
            align-items: center;
        }

        .testimonial-image {
            min-height: 390px;
            border-radius: 8px;
            background:
                linear-gradient(180deg, rgba(16, 24, 32, .06), rgba(16, 24, 32, .32)),
                url("{{ $testimonialImageUrl }}") center / cover no-repeat;
        }

        .testimonial {
            padding: 34px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .testimonial blockquote {
            margin: 0;
            font-size: clamp(23px, 3vw, 35px);
            line-height: 1.25;
            font-weight: 800;
        }

        .testimonial p {
            margin-top: 18px;
        }

        .testimonial footer {
            margin-top: 20px;
            color: var(--muted);
            font-weight: 700;
        }

        .section.dark .eyebrow {
            color: #9be3d2;
        }

        .contact-inner {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 30px;
            align-items: center;
        }

        .contact-inner h2 {
            max-width: 760px;
        }

        .contact-inner p {
            max-width: 630px;
            color: rgba(255, 255, 255, .72);
            line-height: 1.7;
        }

        .section.dark .button {
            color: var(--ink);
            background: #fff;
            border-color: #fff;
        }

        .footer {
            padding: 26px 0;
            color: #aab5b2;
            background: #0b1117;
            font-size: 14px;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .social {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            color: #e9efed;
            font-weight: 800;
        }

        @media (max-width: 940px) {
            .nav-links {
                display: none;
            }

            .hero-grid,
            .about-grid,
            .testimonial-wrap,
            .contact-inner {
                grid-template-columns: 1fr;
            }

            .portrait {
                min-height: 390px;
            }

            .skills,
            .experience-list {
                grid-template-columns: 1fr;
            }

            .section-head {
                display: block;
            }
        }

        @media (max-width: 680px) {
            .container {
                width: min(100% - 28px, 1120px);
            }

            .nav-inner {
                height: 64px;
            }

            .brand span:last-child {
                max-width: 150px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .nav-actions .secondary {
                display: none;
            }

            .hero {
                min-height: auto;
                padding-top: 104px;
            }

            .hero-stats,
            .project-grid,
            .about-list {
                grid-template-columns: 1fr;
            }

            .note {
                position: relative;
                left: auto;
                bottom: auto;
                margin-top: -48px;
            }

            .section {
                padding: 62px 0;
            }

            .about-copy {
                padding: 24px;
            }

            .footer-inner {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header class="nav">
        <div class="container nav-inner">
            <a class="brand" href="#home" aria-label="{{ $brandName }}">
                <span class="brand-mark">{{ $initials }}</span>
                <span>{{ $brandName }}</span>
            </a>
            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="#tentang">Tentang</a>
                <a href="#keahlian">Keahlian</a>
                <a href="#karya">Karya</a>
                <a href="#pengalaman">Pengalaman</a>
                <a href="#kontak">Kontak</a>
            </nav>
            <div class="nav-actions">
                @auth
                    <a class="button secondary" href="/dashboard">Dashboard</a>
                @else
                    <a class="button secondary" href="/login">Login</a>
                @endauth
                <a class="button primary" href="#kontak">Kontak</a>
            </div>
        </div>
    </header>

    <main id="home">
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow">{{ $profile?->eyebrow ?? 'Web profile pribadi' }}</span>
                    <h1>{{ $profile?->headline ?? 'Membangun identitas digital yang jelas, rapi, dan mudah dipercaya.' }}</h1>
                    <p class="lead">{{ $profile?->subheadline ?? 'Saya membantu bisnis, komunitas, dan profesional menampilkan profil, keahlian, pengalaman, dan karya dalam satu website yang siap dipakai.' }}</p>
                    <div class="hero-actions">
                        <a class="button primary" href="{{ $profile?->primary_cta_url ?? '#karya' }}">{{ $profile?->primary_cta_label ?? 'Lihat Project' }}</a>
                        <a class="button secondary" href="{{ $profile?->secondary_cta_url ?? '#kontak' }}">{{ $profile?->secondary_cta_label ?? 'Hubungi Saya' }}</a>
                    </div>
                    <div class="hero-stats" aria-label="Ringkasan profil">
                        @foreach ($stats as $stat)
                            <div class="stat">
                                <strong>{{ $stat->value }}</strong>
                                <span>{{ $stat->label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="portrait" aria-label="Visual profil">
                    <img src="{{ $heroIllustrationUrl }}" alt="Ilustrasi profesional bekerja dengan laptop">
                    <div class="note">{{ $profile?->hero_note ?? 'Profile yang kuat membuat orang paham siapa kamu sebelum mereka bertanya lebih jauh.' }}</div>
                </div>
            </div>
        </section>

        <section id="tentang" class="section alt">
            <div class="container about-grid">
                <div class="about-photo" aria-hidden="true"></div>
                <article class="about-copy">
                    <span class="eyebrow">Tentang Saya</span>
                    <h2>{{ $brandName }}</h2>
                    <p>{{ $profile?->subheadline ?? 'Saya berfokus pada pembuatan pengalaman digital yang membantu orang memahami nilai, karya, dan cara terbaik untuk bekerja sama.' }}</p>
                    <p>Halaman ini dirancang sebagai pusat profil pribadi: ringkas untuk dibaca, cukup lengkap untuk dipercaya, dan mudah diperbarui dari CMS saat project atau pengalaman baru bertambah.</p>
                    <div class="about-list">
                        <div class="about-item">
                            <strong>Fokus</strong>
                            <span>Website, CMS, portfolio, dan personal branding.</span>
                        </div>
                        <div class="about-item">
                            <strong>Cara Kerja</strong>
                            <span>Terstruktur dari tujuan, konten, desain, sampai publikasi.</span>
                        </div>
                        <div class="about-item">
                            <strong>Output</strong>
                            <span>Profil online yang siap dibagikan ke klien, rekan, atau perusahaan.</span>
                        </div>
                        <div class="about-item">
                            <strong>Kontak</strong>
                            <span>{{ $profile?->contact_email ?? 'hello@namaanda.com' }}</span>
                        </div>
                    </div>
                </article>
            </div>
        </section>

        <section id="keahlian" class="section">
            <div class="container">
                <div class="section-head">
                    <div class="section-title">
                        <span class="eyebrow">Keahlian</span>
                        <h2>Area yang bisa langsung ditampilkan sebagai nilai utama.</h2>
                    </div>
                    <p>Kelola bagian ini dari menu Personal Branding pada dashboard CMS.</p>
                </div>
                <div class="skills">
                    @foreach ($skills as $skill)
                        <article class="skill">
                            <div class="skill-icon">
                                @if ($skill->icon_key === 'content')
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 6h16M4 12h10M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @elseif ($skill->icon_key === 'website')
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 5h14v10H5zM9 19h6M12 15v4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                @else
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M12 3l7 4v6c0 4.2-2.6 7.2-7 8-4.4-.8-7-3.8-7-8V7l7-4z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                    </svg>
                                @endif
                            </div>
                            <h3>{{ $skill->title }}</h3>
                            <p>{{ $skill->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="karya" class="section alt">
            <div class="container">
                <div class="section-head">
                    <div class="section-title">
                        <span class="eyebrow">Project</span>
                        <h2>Karya pilihan yang menunjukkan pengalaman secara konkret.</h2>
                    </div>
                </div>
                <div class="project-grid">
                    @foreach ($projects as $project)
                        <article class="project">
                            <div>
                                <div class="tags">
                                    @foreach (($project->tags ?? []) as $tag)
                                        <span>{{ $tag }}</span>
                                    @endforeach
                                </div>
                                <h3>{{ $project->title }}</h3>
                                <p>{{ $project->description }}</p>
                            </div>
                            <strong>{{ $project->result_label }}</strong>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="pengalaman" class="section">
            <div class="container">
                <div class="section-head">
                    <div class="section-title">
                        <span class="eyebrow">Pengalaman</span>
                        <h2>Timeline singkat agar perjalanan profesional mudah dipindai.</h2>
                    </div>
                    <p>Bagian ini memakai data Proses di CMS, jadi bisa kamu isi dengan tahun, posisi, project, atau milestone.</p>
                </div>
                <div class="experience-list">
                    @foreach ($experiences as $experience)
                        <article class="experience">
                            <strong>{{ $experience->step_number }}</strong>
                            <h3>{{ $experience->title }}</h3>
                            <p>{{ $experience->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section alt">
            <div class="container testimonial-wrap">
                <div class="testimonial-image" aria-hidden="true"></div>
                <article class="testimonial">
                    <blockquote>"{{ $testimonial->quote }}"</blockquote>
                    <p>{{ $testimonial->description }}</p>
                    @if (($testimonial->person_name ?? null) || ($testimonial->person_title ?? null))
                        <footer>
                            {{ $testimonial->person_name ?? '' }}
                            @if (($testimonial->person_name ?? null) && ($testimonial->person_title ?? null))
                                <span> / </span>
                            @endif
                            {{ $testimonial->person_title ?? '' }}
                        </footer>
                    @endif
                </article>
            </div>
        </section>

        <section id="kontak" class="section dark">
            <div class="container contact-inner">
                <div>
                    <span class="eyebrow">{{ $profile?->contact_eyebrow ?? 'Kontak' }}</span>
                    <h2>{{ $profile?->contact_headline ?? 'Siap membuat profil pribadi yang lebih rapi dan profesional?' }}</h2>
                    <p>{{ $profile?->contact_description ?? 'Kirim pesan untuk diskusi project, kolaborasi, atau pengembangan web profile berikutnya.' }}</p>
                </div>
                <a class="button" href="mailto:{{ $profile?->contact_email ?? 'hello@namaanda.com' }}">{{ $profile?->contact_email ?? 'hello@namaanda.com' }}</a>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} {{ $brandName }}. Dibangun dengan Laravel.</span>
            <div class="social" aria-label="Social links">
                @foreach ($socialLinks as $socialLink)
                    <a href="{{ $socialLink->url }}">{{ $socialLink->platform }}</a>
                @endforeach
            </div>
        </div>
    </footer>
</body>
</html>
