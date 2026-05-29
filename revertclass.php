<?php
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
$program_id = isset($_GET['program_id']) ? intval($_GET['program_id']) : 0;

// Example: Use $class_id and $program_id to load the correct program
// e.g., $class_id = 1 for Revert, $program_id = 1 for Basic, etc.
?>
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
            cursor: pointer;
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

        /* Flash sale banner - clean */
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
        <h1>Welcome New Muslims <span style="font-size: 0.6em;"></span></h1>
        <p>Specially designed programs for reverts to build a strong Islamic foundation — Save up to 25%</p>
    </section>

    <div class="container">
        <!-- Clean discount banner without stickers -->
        <div class="flash-sale-banner">
            <i class="fas fa-gift"></i>
            <span class="flash-sale-text"><strong>Limited time discount</strong> — Enjoy 15-25% OFF on all revert programs</span>
            <i class="fas fa-mosque"></i>
        </div>

        <div id="programSelection">
            <div class="section-title">
                <h2>Revert Programs</h2>
                <p>Start your journey with confidence - Discounted rates for new Muslims</p>
            </div>
            <div class="programs-grid">

                <!-- Basic Islam Program - Once a Week with discount -->
                <div class="program-card">
                    <div class="program-header">
                        <h3>Basic Islam</h3>
                        <div class="schedule">
                            Duration: 6 Months (2 Levels)
                            <br>
                            Schedule: Once a Week
                            <br>
                            Available Days: Monday, Wednesday & Sunday
                        </div>
                        <div class="price-wrapper">
                            <span class="original-price">$59</span>
                            <span class="current-price">$47.20</span>
                            <span class="price-period">/month</span>
                        </div>
                        <div class="discount-tag"> Save 20% — just $47.20/month</div>
                    </div>

                    <div class="program-body">
                        <ul class="features-list">
                            <li>Practical Wudu training</li>
                            <li>Practical Salah training</li>
                            <li>Meaning and importance of each of the Five Pillars of Islam</li>
                            <li>Meaning of each of the Six Pillars of Iman</li>
                            <li>Daily duas for beginners</li>
                        </ul>
                        <div class="savings-note"> Save $11.80 each month</div>
                        <button class="select-button"
                            onclick="window.location.href='revert35$.php?class_id=1&program_id=1&discount=20'">
                            Select This Program
                        </button>
                    </div>
                </div>

                <!-- Quran for Reverts - Once a week with discount -->
                <div class="program-card">
                    <div class="program-header">
                        <h3>Quran for Reverts</h3>
                        <div class="schedule">
                            Duration: Ongoing
                            <br>
                            Schedule: Once a Week
                            <br>
                            Available Days: Monday, Wednesday & Sunday
                        </div>
                        <div class="price-wrapper">
                            <span class="original-price">$45</span>
                            <span class="current-price">$38.25</span>
                            <span class="price-period">/month</span>
                        </div>
                        <div class="discount-tag"> 15% off — only $38.25/month</div>
                    </div>

                    <div class="program-body">
                        <ul class="features-list">
                            <li>Surah Al-Fatiha</li>
                            <li>Short Surahs from Juz Amma</li>
                            <li>Basic Tajweed rules (Makharij & pronunciation)</li>
                            <li>Step-by-step recitation practice</li>
                            <li>No Arabic required – Start from zero</li>
                        </ul>
                        <div class="savings-note">Save $6.75 each month</div>
                        <button class="select-button"
                            onclick="window.location.href='revert25$.php?class_id=1&program_id=2&discount=15'">
                            Select This Program
                        </button>
                    </div>
                </div>

                <!-- Complete Revert Program - Monday & Thursday (Best Value) -->
                <div class="program-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <div class="program-header">
                        <h3>Complete Revert Program</h3>
                        <div class="schedule"> Duration: 6 Months (2 Levels)<br>
                            Schedule: Twice a Week — Full curriculum</div>
                        <div class="price-wrapper">
                            <span class="original-price">$99</span>
                            <span class="current-price">$74.25</span>
                            <span class="price-period">/month</span>
                        </div>
                        <div class="discount-tag">Best value: 25% off — just $74.25/month</div>
                    </div>
                    <div class="program-body">
                        <ul class="features-list">
                            <li>All Basic Islam content program</li>
                            <li>All Quran for Reverts content program</li>
                            <li>Twice-weekly personalized guidance</li>
                            <li>Progress tracking & milestone certificates</li>
                        </ul>
                        <div class="savings-note">Massive savings: $24.75 off every month</div>
                        <button class="select-button"
                            onclick="window.location.href='rever55$.php?class_id=1&program_id=3&discount=25'">
                            Select This Program
                        </button>
                    </div>
                </div>

            </div>

            <!-- Additional Information for Reverts -->
            <div style="text-align: center; margin-top: 40px; padding: 30px; background: white; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.05);">
                <h3 style="color: #8b7355; font-size: 1.5em; margin-bottom: 20px; font-weight: 300;">
                    <i class="fas fa-heart" style="color: #d4a574;"></i> Specially Designed for Reverts
                </h3>
                <p style="color: #6b6b6b; font-size: 1.1em; line-height: 1.8; max-width: 800px; margin: 0 auto;">
                    All our revert programs start from absolute zero. No prior knowledge required.<br>
                    Learn at your own pace with patient teachers who understand your journey.
                </p>
                <div style="display: flex; justify-content: center; gap: 30px; margin-top: 30px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 10px; color: #8b7355;">
                        <i class="fas fa-check-circle" style="color: #d4a574; font-size: 1.3em;"></i>
                        <span>No Arabic required</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; color: #8b7355;">
                        <i class="fas fa-check-circle" style="color: #d4a574; font-size: 1.3em;"></i>
                        <span>Start from zero</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; color: #8b7355;">
                        <i class="fas fa-check-circle" style="color: #d4a574; font-size: 1.3em;"></i>
                        <span>Patient teachers</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; color: #8b7355;">
                        <i class="fas fa-check-circle" style="color: #d4a574; font-size: 1.3em;"></i>
                        <span>Private community</span>
                    </div>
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

        // Copy coupon code functionality - clean and simple
        const couponElement = document.querySelector('.coupon-code');
        if (couponElement) {
            couponElement.addEventListener('click', function(e) {
                const code = this.innerText.trim();
                navigator.clipboard.writeText(code).then(() => {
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
                    alert('Click to copy code: ' + code);
                });
            });
        }
    </script>
<script src="Style/JS/navbar.js"></script>
</body>

</html>