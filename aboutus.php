<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — Ghiras Academy</title>
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>
        :root {
            --sand:       #f5f5f5;
            --parchment:  #f5e8d4;
            --warm-mid:   #d9bc96;
            --gold:       #c9a068;
            --deep-brown: #5a3e28;
            --ink:        #3a2a1a;
            --cream:      #fefcf8;
            --accent-g:   #3a8f5c;
            --accent-g-light: #e8f5ee;
            --accent-g-mid:   #5aad78;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--cream);
            color: var(--ink);
            min-height: 100vh;
            padding-top: 90px;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 50% at 15% 20%, rgba(201,160,104,.14) 0%, transparent 60%),
                radial-gradient(ellipse 60% 45% at 85% 75%, rgba(58,143,92,.13) 0%, transparent 55%),
                radial-gradient(ellipse 40% 35% at 60% 10%, rgba(90,173,120,.07) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── HERO ── */
        .hero {
            position: relative;
            z-index: 1;
            padding: 80px 24px 60px;
            text-align: center;
            overflow: hidden;
        }

        .hero-eyebrow {
            display: inline-block;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--accent-g);
            border: 1px solid var(--accent-g-mid);
            padding: 6px 20px;
            border-radius: 40px;
            margin-bottom: 28px;
            animation: fadeUp .6s ease both;
            background: var(--accent-g-light);
        }

        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.8rem, 7vw, 5.5rem);
            font-weight: 300;
            line-height: 1.08;
            color: var(--deep-brown);
            margin-bottom: 22px;
            animation: fadeUp .7s .1s ease both;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--gold);
        }

        .hero-sub {
            font-size: clamp(1rem, 2vw, 1.15rem);
            color: #7a6350;
            max-width: 620px;
            margin: 0 auto;
            line-height: 1.75;
            font-weight: 300;
            animation: fadeUp .8s .2s ease both;
        }

        /* ── ORNAMENT ── */
        .ornament {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin: 0 auto 16px;
            width: fit-content;
        }
        .ornament-line { width: 60px; height: 1px; background: linear-gradient(to right, transparent, var(--accent-g-mid)); }
        .ornament-line.right { background: linear-gradient(to left, transparent, var(--accent-g-mid)); }
        .ornament-diamond { width: 8px; height: 8px; background: var(--accent-g); transform: rotate(45deg); }

        /* ── SECTION WRAP ── */
        .section-wrap {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .section-head {
            text-align: center;
            margin-bottom: 56px;
        }

        .section-head h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 300;
            color: var(--deep-brown);
            margin-bottom: 10px;
        }

        .section-head p {
            color: var(--accent-g);
            font-size: 1rem;
            font-weight: 300;
        }

        /* ── MISSION / VISION ── */
        .mv-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-bottom: 80px;
        }

        .mv-card {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 4px 24px rgba(62,44,28,.07);
            border: 1px solid rgba(201,168,124,.2);
            overflow: hidden;
            transition: transform .4s cubic-bezier(.22,1,.36,1), box-shadow .4s ease;
            animation: fadeUp .7s ease both;
        }

        .mv-card:nth-child(2) { animation-delay: .1s; }

        .mv-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 18px 55px rgba(62,44,28,.13);
        }

        .mv-band {
            height: 6px;
            background: linear-gradient(90deg, var(--accent-g), var(--accent-g-mid), var(--gold));
        }

        .mv-inner {
            padding: 44px 40px;
        }

        .mv-icon {
            width: 50px; height: 50px;
            border-radius: 14px;
            background: var(--accent-g);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            color: #fff;
            margin-bottom: 22px;
        }

        .mv-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 400;
            color: var(--deep-brown);
            margin-bottom: 16px;
        }

        .mv-card p {
            color: #5a4a38;
            font-size: .97rem;
            line-height: 1.8;
            font-weight: 300;
        }

        /* ── WHY US ── */
        .why-section {
            margin-bottom: 80px;
        }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .why-card {
            background: #fff;
            border-radius: 20px;
            padding: 36px 30px;
            border: 1px solid rgba(201,168,124,.18);
            border-left: 3px solid transparent;
            box-shadow: 0 4px 18px rgba(62,44,28,.06);
            transition: transform .35s ease, box-shadow .35s ease, border-left-color .3s ease;
            animation: fadeUp .7s ease both;
        }

        .why-card:nth-child(2) { animation-delay: .08s; }
        .why-card:nth-child(3) { animation-delay: .16s; }
        .why-card:nth-child(4) { animation-delay: .24s; }
        .why-card:nth-child(5) { animation-delay: .32s; }
        .why-card:nth-child(6) { animation-delay: .40s; }

        .why-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 40px rgba(58,143,92,.13);
            border-left-color: var(--accent-g);
        }

        .why-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 300;
            color: rgba(58,143,92,.2);
            line-height: 1;
            margin-bottom: 14px;
        }

        .why-card h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--deep-brown);
            margin-bottom: 10px;
            letter-spacing: .2px;
        }

        .why-card p {
            font-size: .88rem;
            color: #7a6350;
            line-height: 1.7;
            font-weight: 300;
        }

        .why-card-top {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }

        .why-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent-g), var(--accent-g-mid));
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: .9rem;
            flex-shrink: 0;
        }

        .why-card:nth-child(2n) .why-icon {
            background: linear-gradient(135deg, var(--gold), var(--warm-mid));
        }

        /* ── CTA DARK ── */
        .cta-wrap {
            margin-bottom: 80px;
        }

        .cta-box {
            background: linear-gradient(135deg, #2a3d2e 0%, var(--deep-brown) 60%);
            border-radius: 28px;
            padding: 70px 50px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-box::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 60% at 10% 50%, rgba(58,143,92,.15), transparent 55%),
                radial-gradient(ellipse 50% 70% at 90% 50%, rgba(201,160,104,.12), transparent 50%);
        }

        .cta-box h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 300;
            color: var(--parchment);
            margin-bottom: 16px;
            position: relative;
        }

        .cta-box h2 em { font-style: italic; color: #a8e6be; }

        .cta-box p {
            font-size: 1rem;
            color: #c9d8cc;
            margin-bottom: 36px;
            font-weight: 300;
            line-height: 1.7;
            position: relative;
        }

        .cta-btn {
            display: inline-block;
            background: var(--accent-g);
            color: #fff;
            padding: 16px 44px;
            border-radius: 14px;
            font-family: 'Outfit', sans-serif;
            font-size: .95rem;
            font-weight: 500;
            letter-spacing: .5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all .3s ease;
            position: relative;
        }

        .cta-btn:hover {
            background: var(--accent-g-mid);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(58,143,92,.4);
        }

        /* ── FOOTER ── */
        footer {
            position: relative;
            z-index: 1;
            margin-top: 20px;
            padding: 36px 24px;
            text-align: center;
            border-top: 1px solid rgba(201,168,124,.2);
        }

        footer p {
            font-size: .85rem;
            color: #a08870;
            font-weight: 300;
            line-height: 1.9;
        }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .why-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .mv-grid { grid-template-columns: 1fr; }
            .why-grid { grid-template-columns: 1fr; }
            .cta-box { padding: 50px 24px; }
            .mv-inner { padding: 32px 26px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <?php include __DIR__ . '/navbar.php'; ?>

    <!-- HERO -->
    <section class="hero">
        <h1>About <em>Ghiras</em><br>Academy</h1>
        <p class="hero-sub">
            Empowering Muslims through authentic Islamic education — rooted in the Quran and Sunnah, delivered with compassion and excellence.
        </p>
    </section>

    <!-- MISSION & VISION -->
    <div class="section-wrap">
        <div class="section-head" style="margin-top: 20px;">
            <div class="ornament">
                <div class="ornament-line"></div>
                <div class="ornament-diamond"></div>
                <div class="ornament-line right"></div>
            </div>
            <h2>Our Purpose</h2>
            <p>The foundation that guides everything we do</p>
        </div>

        <div class="mv-grid">
            <div class="mv-card">
                <div class="mv-band"></div>
                <div class="mv-inner">
                    <div class="mv-icon"><i class="fas fa-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>To provide accessible, authentic, and structured Islamic education that empowers Muslims to understand and practice their faith with confidence. We strive to create a supportive learning environment where students can grow spiritually and intellectually.</p>
                </div>
            </div>
            <div class="mv-card">
                <div class="mv-band"></div>
                <div class="mv-inner">
                    <div class="mv-icon"><i class="fas fa-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>To be a leading platform for Islamic learning, recognized for our commitment to authenticity, quality teaching, and student success. We envision a global community of confident, knowledgeable Muslims practicing Islam with understanding and peace.</p>
                </div>
            </div>
        </div>

        <!-- WHY CHOOSE US -->
        <div class="why-section">
            <div class="section-head">
                <div class="ornament">
                    <div class="ornament-line"></div>
                    <div class="ornament-diamond"></div>
                    <div class="ornament-line right"></div>
                </div>
                <h2>Why Choose Us?</h2>
                <p>What makes our learning experience unique</p>
            </div>

            <div class="why-grid">
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon"><i class="fas fa-scroll"></i></div>
                        <div class="why-num">01</div>
                    </div>
                    <h4>Authentic Curriculum</h4>
                    <p>Developed by qualified scholars and reviewed regularly to ensure authenticity and relevance to modern Muslim life.</p>
                </div>
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon"><i class="fas fa-user-graduate"></i></div>
                        <div class="why-num">02</div>
                    </div>
                    <h4>Qualified Teachers</h4>
                    <p>All teachers hold formal Islamic education, ijazat, and experience guiding diverse students on their journey.</p>
                </div>
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon"><i class="fas fa-calendar-check"></i></div>
                        <div class="why-num">03</div>
                    </div>
                    <h4>Flexible Learning</h4>
                    <p>Choose once-weekly or twice-weekly schedules. Learn at your own pace with sessions designed around your life.</p>
                </div>
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon"><i class="fas fa-users"></i></div>
                        <div class="why-num">04</div>
                    </div>
                    <h4>Supportive Community</h4>
                    <p>Join study groups, interact with teachers, and grow alongside fellow students in a warm, private environment.</p>
                </div>
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon"><i class="fas fa-hand-holding-heart"></i></div>
                        <div class="why-num">05</div>
                    </div>
                    <h4>Affordable Education</h4>
                    <p>Quality Islamic education at accessible prices, with special discounts for new Muslims and flexible monthly plans.</p>
                </div>
                <div class="why-card">
                    <div class="why-card-top">
                        <div class="why-icon"><i class="fas fa-chart-line"></i></div>
                        <div class="why-num">06</div>
                    </div>
                    <h4>Continuous Improvement</h4>
                    <p>We constantly update programs based on student feedback and the latest educational best practices.</p>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="cta-wrap">
            <div class="cta-box">
                <h2>Ready to Begin Your <em>Journey?</em></h2>
                <p>Join students from around the world learning with Ghiras Academy</p>
                <a href="revertclass.php" class="cta-btn">Explore Our Programs</a>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>© 2024 Ghiras Academy. All rights reserved.</p>
        <p>Empowering Muslims through authentic Islamic education</p>
    </footer>

<script src="Style/JS/navbar.js"></script>
</body>
</html>