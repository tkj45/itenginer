<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f8fc">
    <meta name="description" content="Profil tenaga IT rumah sakit dan layanan dukungan teknologi informasi.">
    <title>Profil {{ $profile['name'] }} — Tenaga IT Rumah Sakit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --ink: #17243b;
            --muted: #64748b;
            --blue: #1769e0;
            --blue-dark: #1056bd;
            --mint: #dff7f0;
            --line: #e6edf5;
            --surface: #fff;
            --page: #f5f8fc;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: var(--page);
            color: var(--ink);
            font-family: "DM Sans", sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        .shell { width: min(1120px, calc(100% - 48px)); margin: 0 auto; }
        .topbar { height: 82px; display: flex; align-items: center; justify-content: space-between; }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-mark {
            width: 42px; height: 42px; display: grid; place-items: center;
            border-radius: 13px; color: white; background: var(--blue);
            box-shadow: 0 8px 18px #1769e033;
        }
        .brand-mark svg { width: 23px; height: 23px; }
        .brand-name { font: 800 15px/1.2 Manrope, sans-serif; letter-spacing: -.03em; }
        .brand-caption { display: block; color: var(--muted); font-size: 11px; margin-top: 4px; }
        .nav { display: flex; align-items: center; gap: 34px; }
        .nav a { font-size: 13px; font-weight: 600; color: #53627a; text-decoration: none; }
        .nav a:hover { color: var(--blue); }
        .nav .nav-contact { padding: 11px 17px; color: var(--blue); border: 1px solid #cfe0f8; border-radius: 10px; }
        .hero {
            position: relative; overflow: hidden; display: grid; grid-template-columns: 1.08fr .92fr;
            align-items: center; gap: 38px; min-height: 480px; padding: 58px 68px;
            border: 1px solid #e8eef6; border-radius: 24px;
            background: linear-gradient(115deg, #fff 42%, #f1f8ff 100%);
            box-shadow: 0 20px 55px #183e6b0b;
        }
        .hero::after {
            content: ""; position: absolute; width: 340px; height: 340px; right: 3%; top: -190px;
            border: 1px solid #d6e8fa; border-radius: 50%; pointer-events: none;
        }
        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px;
            color: #20736a; background: #eaf8f3; border-radius: 999px;
            font-size: 11px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase;
        }
        .eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #22a889; }
        h1, h2, h3, p { margin-top: 0; }
        h1, h2, h3 { font-family: Manrope, sans-serif; }
        h1 { max-width: 580px; margin: 21px 0 15px; font-size: clamp(36px, 5vw, 54px); line-height: 1.12; letter-spacing: -.055em; }
        h1 span { color: var(--blue); }
        .intro { max-width: 490px; margin-bottom: 25px; color: var(--muted); font-size: 15px; line-height: 1.8; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        .button {
            min-height: 46px; display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            padding: 0 17px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .button:hover { transform: translateY(-2px); }
        .button-primary { color: white; background: var(--blue); box-shadow: 0 8px 17px #1769e02e; }
        .button-primary:hover { background: var(--blue-dark); box-shadow: 0 10px 22px #1769e03d; }
        .button-quiet { color: #455670; background: white; border: 1px solid var(--line); }
        .button svg { width: 17px; height: 17px; }
        .profile-art { position: relative; display: grid; place-items: center; min-height: 340px; }
        .art-halo { position: absolute; width: 300px; height: 300px; border-radius: 50%; background: #e4f1ff; }
        .portrait {
            position: relative; width: 220px; height: 260px; overflow: hidden; display: grid; place-items: center;
            border: 8px solid white; border-radius: 110px 110px 32px 32px;
            background: linear-gradient(145deg, #cce8ff, #eaf5ff 58%, #b4e7db);
            box-shadow: 0 24px 48px #24517f1c;
        }
        .portrait-initials {
            width: 132px; height: 132px; display: grid; place-items: center; margin-top: -28px;
            border: 7px solid #fff9; border-radius: 50%; color: white;
            background: linear-gradient(140deg, #227be6, #1656aa);
            font: 800 42px Manrope, sans-serif; letter-spacing: -.07em;
        }
        .portrait-coat { position: absolute; bottom: -48px; width: 176px; height: 106px; border-radius: 70px 70px 12px 12px; background: white; }
        .portrait-coat::before { content: ""; position: absolute; left: 78px; top: 0; width: 20px; height: 34px; background: #b7d9f3; }
        .floating-card {
            position: absolute; display: flex; align-items: center; gap: 11px; padding: 13px 15px;
            border: 1px solid #edf1f7; border-radius: 14px; background: white;
            box-shadow: 0 12px 28px #183e6b14;
        }
        .floating-card strong { display: block; font-size: 12px; }
        .floating-card small { display: block; margin-top: 4px; color: var(--muted); font-size: 10px; }
        .floating-icon { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 10px; color: var(--blue); background: #edf5ff; }
        .floating-icon svg { width: 18px; height: 18px; }
        .float-status { right: 0; top: 42px; }
        .float-exp { left: 0; bottom: 40px; }
        .section { padding: 76px 0 8px; }
        .section-heading { display: flex; align-items: end; justify-content: space-between; gap: 20px; margin-bottom: 27px; }
        .section-kicker { margin-bottom: 8px; color: var(--blue); font-size: 11px; font-weight: 800; letter-spacing: .11em; text-transform: uppercase; }
        h2 { margin-bottom: 0; font-size: clamp(25px, 3vw, 32px); line-height: 1.2; letter-spacing: -.04em; }
        .section-note { max-width: 370px; margin: 0 0 2px; color: var(--muted); font-size: 13px; line-height: 1.7; }
        .service-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 17px; }
        .service-card { padding: 24px; border: 1px solid var(--line); border-radius: 16px; background: var(--surface); transition: transform .2s ease, box-shadow .2s ease; }
        .service-card:hover { transform: translateY(-4px); box-shadow: 0 16px 34px #183e6b0d; }
        .service-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 23px; }
        .service-icon { width: 44px; height: 44px; display: grid; place-items: center; color: var(--blue); border-radius: 13px; background: #edf5ff; }
        .service-icon svg { width: 21px; height: 21px; }
        .service-number { color: #a7b3c2; font-size: 11px; font-weight: 700; }
        .service-card h3 { margin-bottom: 9px; font-size: 15px; letter-spacing: -.02em; }
        .service-card p { margin-bottom: 0; color: var(--muted); font-size: 12px; line-height: 1.75; }
        .about {
            display: grid; grid-template-columns: .8fr 1.2fr; gap: 44px; align-items: center;
            margin: 66px 0 76px; padding: 34px 40px; border: 1px solid var(--line); border-radius: 18px; background: white;
        }
        .about h2 { margin-bottom: 12px; }
        .about-copy { margin-bottom: 0; color: var(--muted); font-size: 13px; line-height: 1.8; }
        .skill-list { display: flex; flex-wrap: wrap; gap: 9px; }
        .skill { padding: 9px 12px; color: #455670; border: 1px solid var(--line); border-radius: 8px; background: #fbfcfe; font-size: 11px; font-weight: 600; }
        .contact-band {
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
            padding: 27px 32px; border-radius: 16px; color: white;
            background: linear-gradient(110deg, #145fc6, #237fe8);
            box-shadow: 0 15px 32px #1769e022;
        }
        .contact-band h2 { margin-bottom: 6px; font-size: 21px; }
        .contact-band p { margin-bottom: 0; color: #dfedff; font-size: 12px; }
        .contact-band .button { flex-shrink: 0; color: var(--blue); background: white; }
        footer { display: flex; justify-content: space-between; gap: 16px; padding: 25px 0 28px; color: #78869a; font-size: 11px; }
        footer a { text-decoration: none; }
        footer a:hover { color: var(--blue); }

        @media (max-width: 800px) {
            .hero { grid-template-columns: 1fr .8fr; gap: 12px; padding: 42px 34px; }
            .profile-art { transform: scale(.88); }
            .service-grid { grid-template-columns: 1fr; }
            .service-card { display: grid; grid-template-columns: 54px 1fr; column-gap: 12px; align-items: center; }
            .service-top { grid-row: span 2; margin: 0; }
            .service-card h3 { margin: 0 0 5px; }
            .about { grid-template-columns: 1fr; gap: 20px; }
        }
        @media (max-width: 600px) {
            .shell { width: min(100% - 32px, 460px); }
            .topbar { height: 70px; }
            .nav { gap: 14px; }
            .nav a { font-size: 11px; }
            .nav a:first-child, .nav a:nth-child(2) { display: none; }
            .nav .nav-contact { padding: 9px 12px; }
            .hero { grid-template-columns: 1fr; gap: 2px; padding: 30px 24px 22px; }
            h1 { font-size: 39px; }
            .intro { font-size: 13px; }
            .profile-art { min-height: 285px; transform: scale(.82); margin: -8px 0; }
            .section { padding-top: 58px; }
            .section-heading { display: block; }
            .section-note { margin-top: 10px; }
            .about { margin: 48px 0; padding: 26px 23px; }
            .contact-band { align-items: flex-start; flex-direction: column; padding: 25px 22px; }
            footer { flex-direction: column; padding-bottom: 22px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<header class="shell topbar">
    <a class="brand" href="#beranda" aria-label="Beranda profil IT">
        <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3v18M3 12h18" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
        </span>
        <span><span class="brand-name">SAN<span style="color: var(--blue)">TECH</span></span><span class="brand-caption">Teknologi untuk pelayanan</span></span>
    </a>
    <nav class="nav" aria-label="Navigasi utama">
        <a href="#layanan">Layanan</a>
        <a href="#keahlian">Keahlian</a>
        <a class="nav-contact" href="#kontak">Hubungi saya</a>
    </nav>
</header>

<main class="shell">
    <section class="hero" id="beranda" aria-labelledby="profile-title">
        <div>
            <span class="eyebrow"><span class="eyebrow-dot"></span>{{ $profile['availability'] }}</span>
            <h1 id="profile-title">Teknologi andal untuk <span>layanan kesehatan.</span></h1>
            <p class="intro">
                Halo, saya <strong>{{ $profile['name'] }}</strong>, {{ strtolower($profile['role']) }}.
                Saya membantu menjaga sistem dan teknologi rumah sakit agar tenaga kesehatan dapat fokus melayani pasien.
            </p>
            <div class="actions">
                <a class="button button-primary" href="mailto:{{ $profile['email'] }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16v12H4zM4 7l8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    Hubungi saya
                </a>
                <a class="button button-quiet" href="#layanan">Lihat layanan <span aria-hidden="true">↓</span></a>
            </div>
        </div>
        <div class="profile-art" aria-label="Ilustrasi profil tenaga IT">
            <div class="art-halo"></div>
            <div class="portrait" aria-hidden="true">
                <div class="portrait-initials">AP</div>
                <div class="portrait-coat"></div>
            </div>
            <div class="floating-card float-status">
                <span class="floating-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3 19 6v5c0 4.5-2.9 7.8-7 10-4.1-2.2-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span><strong>Sistem terjaga</strong><small>Dukungan teknologi</small></span>
            </div>
            <div class="floating-card float-exp">
                <span class="floating-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span><strong>{{ $profile['experience'] }}</strong><small>Pengalaman profesional</small></span>
            </div>
        </div>
    </section>

    <section class="section" id="layanan" aria-labelledby="services-title">
        <div class="section-heading">
            <div><p class="section-kicker">Yang saya kerjakan</p><h2 id="services-title">Dukungan IT yang menyeluruh</h2></div>
            <p class="section-note">Mendampingi tim rumah sakit dengan dukungan teknologi yang responsif, aman, dan berorientasi pada pelayanan.</p>
        </div>
        <div class="service-grid">
            @foreach ($services as $service)
                <article class="service-card">
                    <div class="service-top">
                        <span class="service-icon" aria-hidden="true">
                            @if ($service['icon'] === 'support')
                                <svg viewBox="0 0 24 24" fill="none"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13H3v4h4v-5H4Zm16 0h1v4h-4v-5h3ZM17 19c-1 1-2.7 1.5-5 1.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @elseif ($service['icon'] === 'network')
                                <svg viewBox="0 0 24 24" fill="none"><rect x="9" y="3" width="6" height="5" rx="1" stroke="currentColor" stroke-width="1.7"/><rect x="3" y="16" width="6" height="5" rx="1" stroke="currentColor" stroke-width="1.7"/><rect x="15" y="16" width="6" height="5" rx="1" stroke="currentColor" stroke-width="1.7"/><path d="M12 8v4m-6 4v-2h12v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="13" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 21h8m-4-4v4m-3-11h6m-3-3v6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @endif
                        </span>
                        <span class="service-number">{{ $service['number'] }}</span>
                    </div>
                    <h3>{{ $service['title'] }}</h3>
                    <p>{{ $service['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="about" id="keahlian" aria-labelledby="skills-title">
        <div>
            <p class="section-kicker">Tentang saya</p>
            <h2 id="skills-title">Mendukung teknologi, menjaga pelayanan</h2>
            <p class="about-copy">{{ $profile['department'] }} · {{ $profile['role'] }}</p>
        </div>
        <div class="skill-list" aria-label="Keahlian">
            @foreach ($skills as $skill)
                <span class="skill">{{ $skill }}</span>
            @endforeach
        </div>
    </section>

    <section class="contact-band" id="kontak" aria-labelledby="contact-title">
        <div>
            <h2 id="contact-title">Ada kendala atau ingin berdiskusi?</h2>
            <p>Saya siap membantu kebutuhan teknologi informasi rumah sakit.</p>
        </div>
        <a class="button" href="mailto:{{ $profile['email'] }}">
            Kirim email
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </section>
</main>

<footer class="shell">
    <span>© {{ date('Y') }} {{ $profile['name'] }} · {{ $profile['department'] }}</span>
    <a href="mailto:{{ $profile['email'] }}">{{ $profile['email'] }}</a>
</footer>
</body>
</html>
