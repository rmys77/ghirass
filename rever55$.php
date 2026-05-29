<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Details - Ghiras Academy</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-image: url('Style/IMG/background.png');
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

        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .back-button {
            background: transparent;
            color: #8b7355;
            border: 2px solid #d4a574;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 1em;
            cursor: pointer;
            margin-bottom: 30px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .back-button:hover {
            background: #d4a574;
            color: white;
        }

        .program-overview {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .program-overview h2 {
            color: #8b7355;
            font-size: 2em;
            margin-bottom: 20px;
            font-weight: 300;
        }

        .program-overview p {
            color: #6b6b6b;
            font-size: 1.1em;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .curriculum-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .curriculum-section h2 {
            color: #8b7355;
            font-size: 2.2em;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 300;
        }

        .levels-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .levels-table thead {
            background: linear-gradient(135deg, #8b7355, #a08968);
            color: white;
        }

        .levels-table th {
            padding: 20px;
            text-align: left;
            font-weight: 500;
            font-size: 1.2em;
        }

        .levels-table th:first-child {
            width: 150px;
        }

        .levels-table tbody tr {
            border-bottom: 1px solid #e8dcc8;
        }

        .levels-table tbody tr:last-child {
            border-bottom: none;
        }

        .levels-table td {
            padding: 15px 20px;
            vertical-align: top;
            background: white;
        }

        .levels-table td:first-child {
            background: linear-gradient(135deg, #faf8f5, #f5f0e8);
            font-weight: 600;
            color: #8b7355;
            font-size: 1.1em;
            border-right: 2px solid #d4a574;
        }

        .topic-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .topic-list li {
            padding: 8px 0;
            border-bottom: 1px dashed #e8dcc8;
            display: flex;
            align-items: center;
        }

        .topic-list li:last-child {
            border-bottom: none;
        }

        .week-number {
            display: inline-block;
            width: 30px;
            height: 30px;
            background: #d4a574;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            font-size: 0.9em;
            margin-right: 15px;
            font-weight: 600;
        }

        .topic-text {
            color: #6b6b6b;
            font-size: 1em;
        }

        .level-description {
            margin-top: 15px;
            padding: 15px;
            background: #faf8f5;
            border-radius: 10px;
            color: #8b7355;
            font-style: italic;
            font-size: 0.95em;
            border-left: 3px solid #d4a574;
        }

        /* Payment button section */
        .payment-section {
            text-align: center;
            padding: 40px 20px;
            margin: 40px auto;
            max-width: 800px;
        }

        .payment-button {
            background: #8b7355;
            color: white;
            padding: 28px 70px;
            border: none;
            border-radius: 50px;
            font-size: 1.5em;
            font-weight: 100;
            cursor: pointer;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 8px 25px rgba(212, 165, 116, 0.4);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .payment-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(212, 165, 116, 0.5);
            background: linear-gradient(135deg, #c49563, #b38654);
        }

        .payment-note {
            margin-top: 20px;
            color: #8b7355;
            font-size: 0.95em;
            opacity: 0.9;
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

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2em;
            }

            .program-overview,
            .curriculum-section {
                padding: 25px;
            }

            .levels-table th,
            .levels-table td {
                padding: 12px;
            }

            .levels-table td:first-child {
                font-size: 1em;
            }

            .week-number {
                width: 25px;
                height: 25px;
                line-height: 25px;
                font-size: 0.8em;
                margin-right: 10px;
            }

            .topic-text {
                font-size: 0.9em;
            }
        }
    </style>
</head>

<body>
    <!-- ===== NAVBAR ===== -->
    <?php include __DIR__ . '/navbar.php'; ?>
    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <h1 id="programTitle">Program Name</h1>
    </section>

    <div class="container">
        <a href="revertclass.php" class="back-button">← Back to Programs</a>

        <!-- ===== PROGRAM OVERVIEW ===== -->
        <div class="program-overview">
            <h2>Program Overview</h2>
            <div id="programDescription"></div>
        </div>

        <!-- ===== CURRICULUM LEVELS ===== -->
        <div class="curriculum-section">
            <h2>Program Levels</h2>
            <table class="levels-table" id="levelsTable">
                <thead>
                    <tr>
                        <th>Level</th>
                        <th>Curriculum (6 Months)</th>
                    </tr>
                </thead>
                <tbody id="levelsBody">
                    <!-- Levels will be populated by JavaScript -->
                </tbody>
            </table>
        </div>

        <!-- ===== PAYMENT BUTTON SECTION ===== -->
        <!-- PAYMENT BUTTON -->
        <div class="payment-section">
            <a id="paymentButton" class="payment-button" href="#">Proceed to Payment</a>
            <div class="payment-note">
                Secure payment • Instant confirmation
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>© 2024 Ghiras Academy. All rights reserved.</p>
        <p style="margin-top: 10px;">Empowering Muslims through authentic Islamic education</p>
    </footer>

    <script>
        // Program data structure with 2 levels (each 3 months with 4 topics)
        const programData = {
            'islamic-studies': {
                title: 'Islamic Studies Program',
                description: `<p>This program is a complete journey for new Muslims, combining Islamic fundamentals with Quran recitation. Learn the core beliefs, daily acts of worship, and practical recitation skills in one structured and supportive course.
                    <br> <p>Students will gain a strong foundation in faith, master the Five Pillars and Six Pillars of Iman, and develop the ability to recite key Surahs correctly, building both knowledge and spiritual confidence.
                         `,
                levels: [
                    {
                        name: 'Level 1: ',
                        badge: "",
                       topics: [
                            'Wudu – Step-by-step practical training',
                            'Salah (Prayer) – Learning how to pray correctly',
                            'Five Pillars of Islam: An introduction', 
                            'Shahada and Salah in-depth understanding',
                            'Zakah (Charity) – Understanding its importance and calculation',
                            'Sawm (Fasting) – Rules and spiritual benefits',
                            'Hajj (Pilgrimage) – Overview of rituals and significance',
                            'Surah Al-Fatiha – Learn the opening chapter thoroughly.',
                            'Short Surahs from Juz Amma ',
                             "Understand basic Tajweed rules (Makharij & pronunciation)."


                        ]
                    },
                    {
                        name: 'Level 2: ',
                        badge: "",
                       topics: [
                            'Six Pillars of Iman (Faith) : an introduction',
                            'Belief in Allah – Recognizing His Oneness and attributes.',
                            'Belief in Angels – Their roles and presence in our lives.',
                            'Belief in Divine Books – The Quran and other revealed scriptures.',
                            'Belief in Prophets – Guidance through Allah’s messengers..',
                            'Belief in the Day of Judgment – Understanding life after death and accountability.',
                            'Belief in Divine Decree (Qadar) – Accepting Allah’s will in all matters.',
                            'Apply Tajweed rules in recitation'
                        ]
                    }
                ]
            },
    
        };

        // Get URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const programType = urlParams.get('program') || 'islamic-studies';
        const classId = urlParams.get('class_id') || 0;
        const programId = urlParams.get('program_id') || 0;

        // Load program data
        function loadProgramData() {
            const program = programData[programType];
            
            if (!program) {
                window.location.href = 'Registration.php';
                return;
            }

            // Set title
            document.getElementById('programTitle').textContent = program.title;
            document.getElementById('programDescription').innerHTML = program.description;

            // Populate levels table
            const tbody = document.getElementById('levelsBody');
            tbody.innerHTML = ''; // Clear existing content
            
            program.levels.forEach((level, index) => {
                const row = document.createElement('tr');
                
                // Level cell
                const levelCell = document.createElement('td');
                const badgeClass = index === 0 ? 'level-badge' : 'level-badge level2-badge';
                levelCell.innerHTML = `
                    <div style="font-weight: 600; margin-bottom: 5px;">${level.name}</div>
                    <span class="${badgeClass}">${level.badge}</span>
                `;
                
                // Topics cell
                const topicsCell = document.createElement('td');
                
                // Create topics list
                let topicsHtml = '<ul class="topic-list">';
                level.topics.forEach((topic, topicIndex) => {
                    topicsHtml += `
                        <li>
                            <span class="week-number">${topicIndex + 1}</span>
                            <span class="topic-text">${topic}</span>
                        </li>
                    `;
                });
                topicsHtml += '</ul>';
                
                // Add descriptio
                
                topicsCell.innerHTML = topicsHtml;
                
                row.appendChild(levelCell);
                row.appendChild(topicsCell);
                tbody.appendChild(row);
            });

            // Update payment button
            const paymentButton = document.getElementById('paymentButton');
            paymentButton.href = `pay55$.php?class_id=${classId}&program_id=${programId}&program=${programType}`;
        }

        // Load data on page load
        loadProgramData();

        // Navbar scroll effect
        

        // Mobile menu toggle
        const hamburger = document.querySelector(".hamburger");
        const navMenu = document.querySelector(".nav-menu");

        hamburger.addEventListener("click", () => {
            hamburger.classList.toggle("active");
            navMenu.classList.toggle("active");
        });
    </script>
<script src="Style/JS/navbar.js"></script>
</body>

</html>