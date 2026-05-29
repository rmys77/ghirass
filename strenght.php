<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revert Classes - Ghiras Academy</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
        background-image: url(Style/IMG/quoteback.png);
            min-height: 100vh;
            padding-top: 90px;
        }

        .hero-section {
            background: linear-gradient(135deg, rgba(212, 165, 116, 0.1), rgba(139, 115, 85, 0.1));
            padding: 60px 20px;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 3em;
            color: #8b7355;
            margin-bottom: 15px;
            font-weight: 300;
        }

        .hero-section p {
            font-size: 1.3em;
            color: #a08968;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            color: #8b7355;
            font-size: 2.5em;
            margin-bottom: 15px;
            font-weight: 300;
        }

        .section-title p {
            color: #a08968;
            font-size: 1.1em;
        }

        /* ===== PROGRAM CARDS ===== */
        .programs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
            margin-bottom: 60px;
            align-items: stretch;
        }

        .program-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(139, 115, 85, 0.2);
        }

        .program-card.popular {
            border: 2px solid #e8dcc8;
            position: relative;
        }

        .popular-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #8b7355;
            color: white;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 0.85em;
            font-weight: 600;
            letter-spacing: 0.5px;
            z-index: 10;
        }

        .status-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #c94c4c;
            color: white;
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 0.85em;
            font-weight: 600;
            z-index: 10;
        }

        /* Clean discount integration - no stickers, just elegant price strikethrough */
        .program-header {
            min-height: 220px;
            background: linear-gradient(135deg, #8b7355, #a08968);
            padding: 35px 30px;
            text-align: center;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .program-header h3 {
            font-size: 1.8em;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .program-header .schedule {
            font-size: 0.95em;
            opacity: 0.9;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .price-wrapper {
            margin: 10px 0 5px;
        }

        .current-price {
            font-size: 2.5em;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .original-price {
            font-size: 1.2em;
            text-decoration: line-through;
            opacity: 0.75;
            margin-right: 12px;
            font-weight: 400;
        }

        .price-period {
            font-size: 0.9em;
            opacity: 0.85;
            font-weight: normal;
        }

        .discount-tag {
            display: inline-block;
            background: rgba(255, 215, 150, 0.25);
            backdrop-filter: blur(2px);
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 10px;
            letter-spacing: 0.3px;
        }

        .program-body {
            padding: 35px 30px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .features-list {
            list-style: none;
            margin-bottom: 30px;
            flex: 1;
        }

        .features-list li {
            padding: 12px 0;
            color: #5a5a5a;
            font-size: 1em;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .features-list li:before {
            content: "✓";
            color: #d4a574;
            font-weight: bold;
            font-size: 1.2em;
        }

        .features-list li:last-child {
            border-bottom: none;
        }

        .bonus-item {
            background: #fef7e8;
            margin-top: 8px;
            padding: 8px 12px;
            border-radius: 12px;
            font-size: 0.85em;
            color: #8b7355;
        }

        .bonus-item:before {
            content: "🎁";
            margin-right: 8px;
        }

        .select-button {
            background: linear-gradient(135deg, #d4a574, #c49563);
            color: white;
            padding: 16px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .select-button:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(212, 165, 116, 0.4);
        }

        /* Special callout for savings - clean text */
        .savings-note {
            font-size: 0.85rem;
            text-align: center;
            margin-top: 12px;
            color: #2c6e2c;
            font-weight: 500;
            background: #e8f5e8;
            padding: 5px 12px;
            border-radius: 50px;
            display: inline-block;
            width: auto;
        }

        .footer {
            background: rgba(139, 115, 85, 0.05);
            padding: 40px 20px;
            text-align: center;
            margin-top: 80px;
        }

        .footer p {
            color: #8b7355;
            font-size: 1em;
        }

        /* Flash sale banner (no stickers, clean bar) */
        .flash-sale-banner {
            background: linear-gradient(90deg, #f9f1e0, #fff6ea);
            border-radius: 60px;
            padding: 14px 24px;
            text-align: center;
            margin-bottom: 40px;
            border: 1px solid #e8d5b5;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .flash-sale-banner i {
            color: #c0392b;
            font-size: 1.4rem;
        }

        .flash-sale-text {
            font-size: 1rem;
            color: #6b4c2c;
            font-weight: 500;
        }

        .coupon-code {
            background: #2c3e2b;
            color: #f7d44a;
            padding: 5px 16px;
            border-radius: 50px;
            font-family: monospace;
            font-weight: bold;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.2s;
        }

        .coupon-code:hover {
            background: #1f2e1e;
            transform: scale(1.02);
        }

        @media (max-width: 768px) {
            .programs-grid {
                grid-template-columns: 1fr;
            }

            .hero-section h1 {
                font-size: 2em;
            }

            .program-header h3 {
                font-size: 1.5em;
            }

            .current-price {
                font-size: 2em;
            }
        }
    </style>
</head>

<body>
    <!-- ===== NAVBAR ===== -->
    <?php include __DIR__ . '/navbar.php'; ?>
    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <h1>Choose Your Learning Path</h1>
        <p>Planting the seeds of the light of faith and knowledge — Exclusive savings inside</p>
    </section>

    <div class="container">
        <!-- Elegant discount banner without stickers -->
        <div class="flash-sale-banner">
            <i class="fas fa-percent"></i>
            <span class="flash-sale-text"><strong>Limited enrollment discount</strong> — Save up to 25% on your first 3 months</span>

        </div>

        <div id="programSelection">
            <div class="section-title">
                <h2>Our Programs</h2>
                <p>Start your journey with confidence - Special discounted rates</p>
            </div>
            <div class="programs-grid">

                <!-- Program 1: Beginners Islamic Studies - with discount embedded elegantly -->
                <div class="program-card">
                    <div class="status-badge">Full – Next Batch Soon</div>
                    <div class="program-header">
                        <br>
                        <h3>Beginners Islamic Studies</h3>
                        <div class="schedule">
                            Duration: 6 Months (2 Levels)<br>
                            Schedule: Once a Week<br>
                        </div>
                        <div class="price-wrapper">
                            <span class="original-price">$66</span>
                            <span class="current-price">$52.80</span>
                            <span class="price-period">/month</span>
                        </div>
                        <div class="discount-tag">✨ Save 20% — just $52.80/month</div>
                    </div>

                    <div class="program-body">
                        <ul class="features-list">
                            <li>Seerah of the Prophet (PBUH)</li>
                            <li>Fiqh (Islamic rulings)</li>
                            <li>Akhlaq (Islamic character)</li>
                            <li>Tazkiya (Purification of the heart)</li>
                        </ul>
                        <div class="savings-note">💰 Save $13.20 each month</div>
                        <button class="select-button"
                            onclick="window.location.href='beg40$.php?class_id=2&program_id=4&discount=20'">
                            Select This Program
                        </button>
                    </div>
                </div>

                <!-- Program 2: Quran Memorize & Recitation - clean discount integration -->
                <div class="program-card">
                    <div class="status-badge">Full – Next Batch Soon</div>
                    <div class="program-header">
                        <br>
                        <h3>Quran Memorization & Recitation</h3>
                        <div class="schedule">
                            Duration: Ongoing<br>Schedule: Once a Week<br>
                        </div>
                        <div class="price-wrapper">
                            <span class="original-price">$49</span>
                            <span class="current-price">$41.65</span>
                            <span class="price-period">/month</span>
                        </div>
                        <div class="discount-tag">📖 15% off — only $41.65/month</div>
                    </div>

                    <div class="program-body">
                        <ul class="features-list">
                            <li>Basic Tajweed rules</li>
                            <li>Proper pronunciation (Makharij)</li>
                            <li>Memorization techniques</li>
                            <li>Step-by-step recitation practice</li>
                        </ul>
                        <div class="savings-note">⭐ Save $7.35 each month</div>
                        <button class="select-button" onclick="window.location.href='beg30$.php?class_id=2&program_id=5&discount=15'">
                            Select This Program
                        </button>
                    </div>
                </div>

                <!-- Program 3: Complete Program (Most Popular) - best discount value -->
                <div class="program-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <div class="status-badge">No Seats Available</div>
                    <div class="program-header">
                        <br>
                        <h3>Complete Program for Beginners</h3>
                        <div class="schedule">
                            Duration: 6 Months (2 Levels)<br>
                            Schedule: Twice a Week — Full curriculum
                        </div>
                        <div class="price-wrapper">
                            <span class="original-price">$114</span>
                            <span class="current-price">$85.50</span>
                            <span class="price-period">/month</span>
                        </div>
                        <div class="discount-tag">🌟 Best value: 25% off — just $85.50/month</div>
                    </div>

                    <div class="program-body">
                        <ul class="features-list">
                            <li>All Beginners Islamic Studies content</li>
                            <li>All Quran Memorization & Recitation program</li>
                            <li>Intensive twice-weekly personalized sessions</li>
                            <li>Progress tracking & certificates</li>
                        </ul>
                        <div class="savings-note">💰 Massive savings: $28.50 off every month</div>
                        <button class="select-button" onclick="window.location.href='beg60$.php?class_id=2&program_id=6&discount=25'">
                            Select This Program
                        </button>
                    </div>
                </div>
            </div>

            <!-- Additional discount information / coupon section - clean and no stickers -->
            <div style="text-align: center; margin: 30px 0 20px; background: linear-gradient(120deg, #fff7e0, #fff0d0); border-radius: 60px; padding: 18px 20px; border-left: 6px solid #f39c12; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; justify-content: center; gap: 20px; flex-wrap: wrap;">
                    <i class="fas fa-bell" style="font-size: 2rem; color:#e67e22;"></i>
                    <span style="font-size: 1.25rem; font-weight: bold; color:#6b3f00;">🎁 COUPON CODE: <span style="background:#2c3e50; color:#f1c40f; padding: 5px 12px; border-radius: 50px;">RAMADAN25</span> — Extra 5% off any plan (stackable!)</span>
                    <span style="background:#e67e22; color:white; padding: 6px 18px; border-radius: 40px; font-weight: bold;">Limited time</span>
                </div>
            </div>

            <!-- Information for reverts / beginners -->
            <div style="text-align: center; margin-top: 40px; padding: 30px; background: white; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.05);">
                <h3 style="color: #8b7355; font-size: 1.5em; margin-bottom: 20px; font-weight: 300;">
                    <i class="fas fa-heart" style="color: #d4a574;"></i> Specially Designed for Beginners
                </h3>
                <p style="color: #6b6b6b; font-size: 1.1em; line-height: 1.8; max-width: 800px; margin: 0 auto;">
                    All our programs are designed for those starting their journey from the very beginning.<br>
                    No prior knowledge is required — we guide you step by step with clarity and care.
                </p>
                <div style="display: flex; justify-content: center; gap: 30px; margin-top: 30px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 10px; color: #8b7355;">
                        <i class="fas fa-check-circle" style="color: #d4a574; font-size: 1.3em;"></i>
                        <span>Simple Arabic required</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; color: #8b7355;">
                        <i class="fas fa-check-circle" style="color: #d4a574; font-size: 1.3em;"></i>
                        <span>Step-by-step guidance</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; color: #8b7355;">
                        <i class="fas fa-check-circle" style="color: #d4a574; font-size: 1.3em;"></i>
                        <span>Patient teachers</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; color: #8b7355;">
                        <i class="fas fa-check-circle" style="color: #d4a574; font-size: 1.3em;"></i>
                        <span>Supportive learning environment</span>
                    </div>
                </div>
                
            </div>
        </div>

        <footer class="footer">
            <p>© 2024 Ghiras Academy. All rights reserved.</p>
            <p style="margin-top: 10px;">Empowering Muslims through authentic Islamic education</p>
        </footer>

        <!-- Font Awesome for icons -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

        <script>
            // Navbar scroll effect
            

            // Mobile menu toggle
            const hamburger = document.querySelector(".hamburger");
            const navMenu = document.querySelector(".nav-menu");

            hamburger.addEventListener("click", () => {
                hamburger.classList.toggle("active");
                navMenu.classList.toggle("active");
            });

            // Copy coupon code functionality - clean and simple without popup stickers
            const couponElement = document.querySelector('.coupon-code');
            if (couponElement) {
                couponElement.addEventListener('click', function(e) {
                    const code = this.innerText.trim();
                    navigator.clipboard.writeText(code).then(() => {
                        // Create a temporary subtle notification (non-intrusive)
                        const toast = document.createElement('div');
                        toast.innerText = '✓ Coupon copied!';
                        toast.style.position = 'fixed';
                        toast.style.bottom = '30px';
                        toast.style.left = '50%';
                        toast.style.transform = 'translateX(-50%)';
                        toast.style.backgroundColor = '#2c5e2a';
                        toast.style.color = 'white';
                        toast.style.padding = '10px 24px';
                        toast.style.borderRadius = '50px';
                        toast.style.fontSize = '0.9rem';
                        toast.style.fontWeight = '500';
                        toast.style.zIndex = '9999';
                        toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
                        toast.style.fontFamily = 'inherit';
                        document.body.appendChild(toast);
                        setTimeout(() => {
                            toast.style.opacity = '0';
                            setTimeout(() => toast.remove(), 300);
                        }, 1800);
                    }).catch(() => {
                        // fallback
                        alert('Click to copy code: ' + code);
                    });
                });
            }
        </script>
<script src="/Style/JS/navbar.js"></script>
</body>

</html>