<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ghiras Academy</title>

    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="Style/CSS/home.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    


    <!-- CSS Files -->
    <link rel="stylesheet" href="Style/CSS/home.css">
    <link rel="stylesheet" href="Style/CSS/card.css">
    <link rel="stylesheet" href="Style/CSS/quote.css">
    <link rel="stylesheet" href="Style/CSS/feedback.css">
    <link rel="stylesheet" href="Style/CSS/cta.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>

/* REPLACE with this */
body {
    font-family: 'Amiri', serif;
    margin: 0;
    padding: 0;
    background-color: #f9f9f9;
}
    </style>
</head>


<body>

    <!-- ================= HERO SECTION ================= -->
    <section class="hero-section">

          <!-- ===== NAVBAR ===== -->
    <?php include 'navbar.php'; ?>
        <div class="hero-container">
            <div class="hero-left">
                <h1 class="hero-title">
                    Planting the<br>
                    Seeds of <span class="highlight">Faith</span> &<br>
                    Knowledge
                </h1>

                <p class="hero-description">
                    A structured and authentic path to Islamic knowledge with qualified teachers.
                </p>

                <div class="cta-buttons">
                    <a href="revertclass.php" class="btn btn-primary"> Explore Courses <span class="arrow">→</span></a>

                    <a href="aboutus.php" class="btn btn-secondary"> Learn More</a>

                </div>

                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Students</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">15+</div>
                        <div class="stat-label">Teachers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">30+</div>
                        <div class="stat-label">Courses</div>
                    </div>
                </div>
            </div>

            <div class="hero-right"></div>
        </div>
    </section>

    <!-- ================= SUPPORT SECTION ================= -->
    <section class="support-section">
        <div class="support-container">
            <div class="support-header">
                <div class="support-subtitle">Start Your Journey with Ghiras</div>
                <h2 class="support-title">Your Journey Begins Here</h2>
                <p class="support-description">
                    We provide comprehensive support for new Muslims with guidance,
                    resources, and a welcoming community.
                </p>
            </div>

            <div class="support-cards">
                <div class="support-card">
                    <div class="support-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 4" />
                        </svg>
                    </div>
                    <h3>Personalized Learning</h3>
                    <p>
                        Receive one-on-one guidance and structured
                        lessons designed specifically for your needs — from prayer and beliefs to daily practices.
                    </p>
                    <a href="revertclass.php" class="btn btn-primary">Learn More →</a>
                </div>

                <div class="support-card">
                    <div class="support-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 21s-7-4.35-7-10a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 5.65-7 10-7 10z" />
                        </svg>
                    </div>
                    <h3>Yearly Program</h3>
                    <p>
                        Follow a comprehensive yearly program covering everything you need to become a good Muslim
                        — from beliefs, prayer, and worship to ethics and daily practice.
                    </p>
                    <a href="revertclass.php" class="btn btn-primary">Learn More →</a>
                </div>

                <div class="support-card">
                    <div class="support-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <line x1="9" y1="3" x2="9" y2="21" />
                        </svg>
                    </div>
                    <h3>Knowledge Booster</h3>
                    <p>
                        Strengthen your Islamic knowledge with engaging lessons, interactive
                        sessions, and study resources designed to deepen your understanding and confidence.
                    </p>
                    <a href="strenght.php" class="btn btn-primary">Learn More →</a>
                </div>
            </div>
        </div>
    </section>



    <section class="hadith-section">
        <div class="hadith-container">

            <div class="hadith-main-text">
                <span class="hadith-line" dir="rtl" lang="ar">
                   يَرْفَعِ اللَّهُ الَّذِينَ آمَنُوا مِنكُمْ وَالَّذِينَ أُوتُوا الْعِلْمَ دَرَجَاتٍ
                </span>
            </div>

            <div class="hadith-source">
                “Allah will raise those who have believed among you and those who were given knowledge, by degrees.”
                <br>
                <strong>— Surah Al-Mujadila (58:11)</strong>
            </div>

        </div>
    </section>

    <section class="photo-section">
        <div class="photo-content testimonials-container">

            <!-- Right Side: Header Content -->
            <div class="testimonials-content">
                <p class="testimonials-subtitle">Student Testimonials</p>
                <h2 class="testimonials-title">What They Say About Us?</h2>
                <p class="testimonials-description">
                    Students enroll throughout the year and follow a structured learning pathway
                    designed to gradually build their knowledge and practice. The program is delivered
                    through an integrated educational system,
                    supported by qualified instructors and guided by the principles of sound Islamic learning.
                </p>
            </div>

            <!-- Left Side: Testimonial Cards -->
            <div class="testimonials-cards">
                <!-- Testimonial 1 -->
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <h3 class="testimonial-author">Radwan D.</h3>
                        <p class="testimonial-date">October 16, 2024</p>
                        <div class="testimonial-stars">
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        Exceptional teaching and dedicated instructors.
                        Ghiras offers a learning environment where Islamic knowledge grows and faith is strengthened.
                        I highly recommend it to anyone serious about seeking knowledge.
                    </p>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <h3 class="testimonial-author">hilfa bojang</h3>
                        <p class="testimonial-date">March 12, 2025</p>
                        <div class="testimonial-stars">
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        Ghiras transformed my understanding of Islam.
                        The structured learning paths and supportive environment
                        made my journey meaningful and motivating. I felt guided, supported, and encouraged at every
                        step.
                    </p>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <h3 class="testimonial-author">Sarah M.</h3>
                        <p class="testimonial-date">December 05, 2025</p>
                        <div class="testimonial-stars">
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        It was a journey filled with knowledge, learning, and advancement in the student's levels. The
                        Academy's excellence personally exceeded what I could repay or express. The sisters were
                        distinguished.
                    </p>
                </div>

                <!-- Testimonial 4 -->
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <h3 class="testimonial-author">Fatima Ghani</h3>
                        <p class="testimonial-date">May 02, 2025</p>
                        <div class="testimonial-stars">
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        May Allah reward the teachers and scholars of Ghiras
                        for their dedication and sincerity. Their commitment to teaching and guiding
                        students is truly admirable. May Allah bless this academy and grant it continued success.
                    </p>
                </div>

                <!-- Testimonial 5 -->
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <h3 class="testimonial-author">Iman rashid</h3>
                        <p class="testimonial-date">August 15, 2024</p>
                        <div class="testimonial-stars">
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        All praise is due to Allah for guiding us to seek knowledge through this academy.
                        Ghiras provided a noble learning environment, clear structure, and sincere teachers.
                        I benefited greatly from its well-organized and excellent system.
                    </p>
                </div>

                <!-- Testimonial 6 -->
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <h3 class="testimonial-author">Samira gunn</h3>
                        <p class="testimonial-date">January 10, 2023</p>
                        <div class="testimonial-stars">
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                            <span class="testimonial-star">★</span>
                        </div>
                    </div>
                    <p class="testimonial-text">
                        By the grace of Allah, these years of study have deeply benefited me in both knowledge and
                        character.
                        The teachers exemplified excellent manners and dedication.
                        I strongly recommend Ghiras to anyone seeking authentic Islamic education.
                    </p>
                </div>

            </div>
        </div>
    </section>
    <footer class="footer-cta">
        <div class="footer-container">
            <!-- Brand Section -->
            <div class="footer-brand">


                <div class="social-icons">
                    <a href="#" class="social-icon" aria-label="Facebook">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </a>
                    <a href="#" class="social-icon" aria-label="Twitter">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                    </a>
                    <a href="#" class="social-icon" aria-label="Instagram">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                </div>

                <p class="description">
                    Ghiras Academy is an online learning platform designed to help you grow in Islamic knowledge, wherever you are, through structured courses rooted in the Qur’an, the Sunnah, and the understanding of the righteous predecessors.
                </p>

            </div>

            <!-- About Section -->
            <div class="footer-section">
                <h3>GHIRAS ACADEMY</h3>
                <nav class="footer-links">
                    <a href="all.php">Home</a>
                    <a href="aboutus.php">Vision & Mission</a>
                    <a href="revertclass.php">revert classes</a>
                    <a href="strenght.php">beginners classes</a>
                    <a href="private.php">private classes</a>
                    <a href="Registration.php">E-Book</a>

                </nav>
            </div>

            <!-- More Section -->
            <div class="footer-section">
                <h3>MORE</h3>
                <nav class="footer-links">

                    <a href="login.php">Contact Us</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Cookies</a>
                    <a href="#">Sitemap</a>
                </nav>
            </div>
        </div>
    </footer>
<script src="Style/JS/navbar.js"></script>
</body>

</html>
<!-- ================= JAVASCRIPT ================= -->
<script>
    // Stats counter animation
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.stat-number').forEach(stat => {
            const target = parseInt(stat.textContent);
            const suffix = stat.textContent.replace(/[0-9]/g, '');
            let current = 0;

            const animate = () => {
                current += target / 50;
                if (current < target) {
                    stat.textContent = Math.ceil(current) + suffix;
                    requestAnimationFrame(animate);
                } else {
                    stat.textContent = target + suffix;
                }
            };
            animate();
        });
    });
</script>

</body>

</html>