<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll · Ghiras Academy</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>
        .course-preview {
    margin-top: 10px;
    background: #f5f0e8;
    padding: 12px 16px;
    border-radius: 12px;
    color: #6b4f3a;
    font-size: 0.9em;
    line-height: 1.6;
}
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

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .container {
            max-width: 1000px;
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
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .back-button:hover {
            background: #d4a574;
            color: white;
        }

        .enrollment-form {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .enrollment-form h2 {
            color: #8b7355;
            font-size: 2.2em;
            margin-bottom: 20px;
            font-weight: 300;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #8b7355;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 1.1em;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e8dcc8;
            border-radius: 10px;
            font-size: 1.1em;
            background: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .form-group select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238b7355' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 20px;
            padding-right: 50px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #d4a574;
            box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
        }

        /* ─── Billing Plan Toggle ─── */
        .plan-toggle {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .plan-card {
            border: 2px solid #e8dcc8;
            border-radius: 14px;
            padding: 20px 18px;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
            background: #fdfaf6;
            text-align: center;
        }

        .plan-card:hover {
            border-color: #d4a574;
        }

        .plan-card.active {
            border-color: #8b7355;
            background: #f5f0e8;
            box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.12);
        }

        .plan-card .plan-label {
            font-size: 1em;
            font-weight: 600;
            color: #8b7355;
            margin-bottom: 6px;
        }

        .plan-card .plan-price {
            font-size: 1.6em;
            font-weight: 700;
            color: #6b4f3a;
        }

        .plan-card .plan-price span {
            font-size: 0.55em;
            font-weight: 400;
            color: #aaa;
        }

        .plan-card .plan-note {
            font-size: 0.82em;
            color: #aaa;
            margin-top: 4px;
        }

        /* Discount badge */
        .discount-badge {
            position: absolute;
            top: -12px;
            right: 14px;
            background: linear-gradient(135deg, #e8622a, #c0392b);
            color: white;
            font-size: 0.72em;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Discount breakdown box */
        .discount-breakdown {
            background: linear-gradient(135deg, #fff8f0, #fdf0e0);
            border: 1.5px solid #f0c080;
            border-radius: 14px;
            padding: 20px 22px;
            margin-bottom: 25px;
            display: none;
        }

        .discount-breakdown.show {
            display: block;
            animation: fadeIn 0.35s ease;
        }

        .discount-breakdown h4 {
            color: #8b7355;
            font-size: 1em;
            font-weight: 700;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .breakdown-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px dashed #f0d8b0;
            font-size: 0.95em;
            color: #6b4f3a;
        }

        .breakdown-row:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 1.05em;
            padding-top: 12px;
            color: #8b7355;
        }

        .breakdown-row .strike {
            text-decoration: line-through;
            color: #bbb;
            font-size: 0.85em;
            margin-right: 6px;
        }

        .breakdown-row .saving-tag {
            background: #e8622a;
            color: white;
            font-size: 0.75em;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
        }

        /* ─── rest of existing styles ─── */
        .subscribe-btn {
            width: 100%;
            background: linear-gradient(135deg, #8b7355, #6b4f3a);
            color: white;
            padding: 20px;
            border: none;
            border-radius: 50px;
            font-size: 1.3em;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            margin-top: 30px;
        }

        .subscribe-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(139, 115, 85, 0.3);
        }

        .subscribe-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            padding: 20px;
            background: #f5f0e8;
            border-radius: 10px;
            color: #8b7355;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 50px;
            max-width: 600px;
            width: 90%;
            text-align: center;
            animation: slideIn 0.5s;
        }

        .payment-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .payment-options button {
            padding: 15px;
            border-radius: 10px;
            border: 2px solid #d4a574;
            background: white;
            color: #8b7355;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .payment-options button:hover {
            background: #d4a574;
            color: white;
        }

        .payment-details {
            background: #f5f0e8;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            color: #6b4f3a;
        }

        /* Upload Area Container */
        .upload-area {
            margin-top: 20px;
            margin-bottom: 15px;
            padding: 10px 0;
        }

        /* Main Card Container */
        .file-upload-card {
            background: #fefaf5;
            border: 2px dashed #d4a574;
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .file-upload-card:hover {
            border-color: #8b7355;
            background: #fff8f0;
            box-shadow: 0 4px 12px rgba(139, 115, 85, 0.15);
            transform: translateY(-2px);
        }

        /* Label (Clickable Area) */
        .file-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 5px 20px;
            cursor: pointer;
            text-align: center;
            gap: 12px;
            transition: all 0.2s ease;
        }

        .file-label:hover {
            background: rgba(212, 165, 116, 0.05);
        }

        .file-label:hover i {
            transform: scale(1.05);
        }

        /* Camera/Upload Icon */
        .file-label i:first-child {
            font-size: 3.5em;
            color: #d4a574;
            transition: all 0.2s ease;
            margin-bottom: 5px;
        }

        .file-label:hover i:first-child {
            color: #8b7355;
        }

        /* Upload Text */
        .upload-text {
            font-weight: 600;
            color: #8b7355;
            font-size: 1.1em;
            letter-spacing: 0.3px;
        }

        .upload-text i {
            font-size: 1em;
            margin-right: 5px;
            color: inherit;
        }

        /* Hint Text */
        .file-hint {
            font-size: 0.8em;
            color: #b89a7a;
            margin-top: 5px;
        }

        /* Hide the actual file input */
        .file-label input {
            display: none;
        }

        /* Preview Container (shown after file selection) */
        .file-preview {
            margin-top: 0;
            padding: 15px 20px;
            background: linear-gradient(135deg, #e8dcc8, #dfd0b8);
            border-top: 2px solid #d4a574;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            animation: slideUpFade 0.3s ease;
        }

        /* File Info Section */
        .file-info {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #5a3e2a;
            font-weight: 500;
            font-size: 0.95em;
            flex: 1;
            word-break: break-all;
        }

        .file-info i {
            font-size: 1.8em;
            color: #2c7a4d;
            filter: drop-shadow(0 1px 1px rgba(0, 0, 0, 0.1));
        }

        .file-info span {
            font-family: 'Segoe UI', monospace;
            font-weight: 500;
        }

        /* Remove Button */
        .remove-file-btn {
            background: rgba(200, 70, 50, 0.9);
            border: none;
            color: white;
            padding: 8px 18px;
            border-radius: 40px;
            font-size: 0.8em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: 0.3px;
        }

        .remove-file-btn:hover {
            background: #c0392b;
            transform: scale(0.96);
            box-shadow: 0 2px 6px rgba(192, 57, 43, 0.3);
        }

        .remove-file-btn:active {
            transform: scale(0.94);
        }

        /* Animation for preview */
        @keyframes slideUpFade {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .file-label {
                padding: 30px 15px;
            }

            .file-label i:first-child {
                font-size: 2.8em;
            }

            .upload-text {
                font-size: 0.95em;
            }

            .file-hint {
                font-size: 0.7em;
            }

            .file-preview {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px 16px;
            }

            .remove-file-btn {
                width: 100%;
                justify-content: center;
                padding: 10px;
            }

            .file-info {
                width: 100%;
            }
        }

        /* Optional: Add a subtle pulse effect when file is selected */
        @keyframes gentlePulse {

            0%,
            100% {
                border-color: #d4a574;
            }

            50% {
                border-color: #8b7355;
            }
        }

        .file-upload-card:has(.file-preview) {
            animation: gentlePulse 0.5s ease;
        }

        /* Success state (optional) */
        .file-upload-card.success {
            border-color: #4CAF50;
            background: #f0f9f0;
        }

        /* Dark mode support (if needed) */
        @media (prefers-color-scheme: dark) {
            .file-upload-card {
                background: #2c241a;
                border-color: #8b7355;
            }

            .file-upload-card:hover {
                background: #3a3024;
            }

            .upload-text {
                color: #d4a574;
            }

            .file-hint {
                color: #b89a7a;
            }

            .file-preview {
                background: #3a3024;
                border-top-color: #d4a574;
            }

            .file-info {
                color: #e8dcc8;
            }
        }


        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-icon {
            font-size: 5em;
            color: #4CAF50;
            margin-bottom: 20px;
        }

        .whatsapp-group {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 30px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            font-size: 1.2em;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .whatsapp-group:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(37, 211, 102, 0.3);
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

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .enrollment-form {
                padding: 30px;
            }

            .modal-content {
                padding: 30px;
            }

            .plan-toggle {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/navbar.php'; ?>

    <div class="container">
        <a href="javascript:history.back()" class="back-button"><i class="fas fa-arrow-left"></i> Back to Programs</a>

        <div class="enrollment-form">
            <h2><i class="fas fa-calendar-check"></i> Enroll</h2>
            <form id="enrollmentForm" method="POST" enctype="multipart/form-data">
                <!-- Price is set dynamically by JS based on chosen plan -->
                <input type="hidden" name="price" id="hiddenPrice" value="60">
                <input type="hidden" name="billing_plan" id="hiddenPlan" value="monthly">

                <?php
                $conn = new mysqli("localhost", "root", "", "ghiras_db");
                if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

                $class_id   = isset($_GET['class_id'])   ? intval($_GET['class_id'])   : 0;
                $program_id = isset($_GET['program_id']) ? intval($_GET['program_id']) : 0;

                $sql = "SELECT id, day, time, max_students, whatsapp_group_link,
                        (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) AS current_students
                        FROM courses c
                        WHERE program_id = ?
                        ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), time";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $program_id);
                $stmt->execute();
                $courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                $conn->close();
                ?>

                <div class="form-group">
                    <label><i class="fas fa-calendar-day"></i> Choose Your Preferred Course</label>
                    <div class="custom-select-wrapper">
                        <select id="preferredDay" name="preferredDay" required>
                            <option value="">-- Select a day --</option>
                            <?php foreach ($courses as $course):
                                $full  = $course['current_students'] >= $course['max_students'];
                                $label = $course['day'] . ' · ' . $course['time'] . ($full ? ' (Full)' : '');
                            ?>
                                <option
                                    value="<?= $course['id'] ?>"
                                    data-day="<?= $course['day'] ?>"
                                    data-time="<?= $course['time'] ?>"
                                    data-whatsapp="<?= $course['whatsapp_group_link'] ?>"
                                    <?= $full ? 'disabled' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="coursePreview" class="course-preview" style="display:none;"></div>
                </div>

                <!-- ─── BILLING PLAN ─── -->
                <div class="form-group">
                    <label><i class="fas fa-tags"></i> Choose Your Billing Plan</label>

                    <div class="plan-toggle">
                        <!-- Monthly -->
                        <div class="plan-card active" id="planMonthly" onclick="selectPlan('monthly')">
                            <div class="plan-label">Monthly</div>
                            <div class="plan-price">$49 <span>/ month</span></div>
                            <div class="plan-note">Billed each month</div>
                        </div>

                        <!-- 6-Month -->
                        <div class="plan-card" id="plan6month" onclick="selectPlan('6month')">
                            <span class="discount-badge">🔥 15% OFF </span>
                            <div class="plan-label">3 Month Plan</div>
                            <div class="plan-price">$124.95 <span>total</span></div>
                            <div class="plan-note" style="color: red; font-weight: bold;">
                                save $22.05
                            </div>
                        </div>
                    </div>

                    <!-- Discount breakdown (shown only for 6-month) -->
                    <div class="discount-breakdown" id="discountBreakdown">
                        <h4><i class="fas fa-gift" style="color:#e8622a;"></i> 6-Month Plan Breakdown</h4>

                        <div class="breakdown-row">
                            <span>Months 1 – 3 <span class="saving-tag">15% OFF</span></span>
                            <span>
                                <span class="strike">49$</span>
                                <strong>$41.65 / mo</strong>
                            </span>
                        </div>

                        <div class="breakdown-row">
                            <span>Months 4 – 6</span>
                            <span><strong>$49 / mo</strong></span>
                        </div>

                        <div class="breakdown-row">
                            <span>You save</span>
                            <span style="color:#e8622a;">$22.05 total</span>
                        </div>

                        <div class="breakdown-row">
                            <span>Total due today</span>
                            <span>$124.95</span>
                        </div>
                    </div>
                </div>
                <!-- ─── END BILLING PLAN ─── -->

                <div class="form-group"><label><i class="fas fa-user"></i> Full Name</label><input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required></div>
                <div class="form-group"><label><i class="fas fa-user"></i> Last Name</label><input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required></div>
                <div class="form-group"><label><i class="fas fa-envelope"></i> Email Address</label><input type="email" id="email" name="email" placeholder="your@email.com" required></div>
                <div class="form-group"><label><i class="fas fa-phone"></i> Phone (WhatsApp)</label><input type="tel" id="phone" name="phone" placeholder="+1 234 567 8900" required></div>

                <div class="form-group">
                    <label>Choose Payment Method</label>
                    <div class="payment-options">
                        <button type="button" onclick="selectPayment('taptap')">Taptap Send</button>
                        <button type="button" onclick="selectPayment('moneygram')">MoneyGram</button>
                        <button type="button" onclick="selectPayment('ria')">Ria</button>
                        <button type="button" onclick="selectPayment('western')">Western Union</button>
                    </div>
                </div>

                <div id="paymentDetails" class="payment-details" style="display:none;"></div>

                <div class="upload-area">
                    <div class="file-upload-card">
                        <label class="file-label" id="fileLabel">
                            <i class="fas fa-camera-retro"></i>
                            <span class="upload-text"> Upload payment proof / screenshot</span>
                            <span class="file-hint">PNG, JPG, PDF (Max 5MB)</span>
                            <input type="file" id="paymentProof" name="paymentProof" accept="image/*,application/pdf">
                        </label>
                        <div id="filePreviewContainer" style="display: none;" class="file-preview">
                            <div class="file-info" id="fileInfo">
                                <i class="fas fa-file-image"></i>
                                <span id="fileNameDisplay">screenshot.png</span>
                            </div>
                            <button type="button" id="removeFileBtn" class="remove-file-btn">
                                <i class="fas fa-trash-alt"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="subscribe-btn" id="submitBtn">
                    <i class="fas fa-check-circle"></i> Confirm Enrollment — <span id="btnPriceLabel">49$/ mo</span>
                </button>
            </form>

            <div class="secure-badge"><i class="fas fa-shield-alt"></i> Manual payment · Verified by our team</div>
        </div>
    </div>

<!-- Success Modal -->
<div id="successModal" class="modal">
    <div class="modal-content" style="max-width:380px; padding:35px 25px; text-align:center;">
        <div style="font-size:3em; margin-bottom:10px;">🎉</div>
        <h2 style="font-size:1.4em; color:#8b7355; margin-bottom:8px;">Welcome to Ghiras Academy!</h2>
        <p style="color:#999; font-size:0.9em; margin-bottom:22px;">Your enrollment is confirmed. Join your class group below.</p>
        <a href="#" id="whatsappLink" target="_blank" class="whatsapp-group" style="font-size:1em; padding:14px; margin:0 0 20px;">
            <i class="fab fa-whatsapp"></i> Join Your Study Group
        </a>
        <div onclick="closeModal()" style="cursor:pointer; color:#bbb; font-size:0.85em; margin-top:16px;">Close ✕</div>
    </div>
</div>

    <footer class="footer">
        <p>© 2024 Ghiras Academy. All rights reserved.</p>
        <p>Choose your day · authentic Islamic education</p>
    </footer>

    <script>
    document.getElementById('preferredDay').addEventListener('change', function() {
    const selected = this.selectedOptions[0];
    if (!selected.value) {
        document.getElementById('coursePreview').style.display = 'none';
        return;
    }

    const day = selected.dataset.day;
    const time = selected.dataset.time;
    const [hours, minutes] = time.split(':');

    const date = new Date();
    date.setHours(hours);
    date.setMinutes(minutes);

    const usaTime = new Intl.DateTimeFormat('en-US', {
        timeZone: 'America/New_York',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    }).format(date);

    const preview = document.getElementById('coursePreview');
    preview.innerHTML = `
        <i class="fas fa-clock"></i>
        <strong>${day}</strong><br>
        🇺🇸 USA Time (New York): ${usaTime}
    `;
    preview.style.display = 'block';
});

    /* ─── Billing plan ─── */
    const MONTHLY_PRICE  = 49;
    const THREE_M_PRICE  = 124.95;
    let currentPlan = 'monthly';

    function selectPlan(plan) {
        currentPlan = plan;
// Reset all cards
document.getElementById('planMonthly').classList.remove('active');
document.getElementById('plan6month').classList.remove('active');

        const breakdown = document.getElementById('discountBreakdown');

        if (plan === '6month') {
            document.getElementById('plan6month').classList.add('active');
            breakdown.classList.add('show');
            document.getElementById('hiddenPrice').value = THREE_M_PRICE;
            document.getElementById('hiddenPlan').value  = '3month';   // ✅ FIXED: was '3month' but plan was '6month'
            document.getElementById('btnPriceLabel').textContent = '$124.95 total (3 months)';
        } else {
            document.getElementById('planMonthly').classList.add('active');
            breakdown.classList.remove('show');
            document.getElementById('hiddenPrice').value = MONTHLY_PRICE;
            document.getElementById('hiddenPlan').value  = 'monthly';
            document.getElementById('btnPriceLabel').textContent = '$49 / mo';
        }
    }

    /* ─── Payment method ─── */
    let selectedPayment = '';

    function selectPayment(method) {
        selectedPayment = method;

        // Highlight selected button
        document.querySelectorAll('.payment-options button').forEach(btn => {
            btn.style.background = '';
            btn.style.color = '';
        });
        event.target.style.background = '#d4a574';
        event.target.style.color = 'white';

        const details = `
            <h3>Payment Instructions</h3>
            <p><strong>Bank:</strong> Banque Populaire</p>
            <p>Name: Mme KHALDI ROMAISSAE</p>
            <p>RIB: 164 640 211110154545000707</p>
            <p>IBAN: MA64 1646 4021 1101 5454 5000 707</p>
            <p>SWIFT: BCPOMAMC</p>
            <br>
            <p><strong>Cash pickup:</strong></p>
            <p>Full Name: Mme KHALDI ROMAISSAE</p>
            <p>Country: Morocco</p>
            <p>City: Tanger</p>
            <p>Phone Number: +212 771788720</p>
            <p>Purpose of Transfer: Service / Education</p>
            <br>
            <p style="color:#e8622a;font-weight:600;">⚠️ Please send the exact amount shown on your plan.</p>
        `;

        document.getElementById('paymentDetails').innerHTML = details;
        document.getElementById('paymentDetails').style.display = 'block';
        // ✅ FIXED: removed uploadSection reference that didn't exist
    }

    /* ─── File upload preview ─── */
    const fileInput          = document.getElementById('paymentProof');
    const previewContainer   = document.getElementById('filePreviewContainer');
    const fileNameSpan       = document.getElementById('fileNameDisplay');
    const removeBtn          = document.getElementById('removeFileBtn');
    const fileLabel          = document.getElementById('fileLabel');

    fileInput.addEventListener('change', function() {
        if (fileInput.files && fileInput.files[0]) {
            const file = fileInput.files[0];
            if (file.size > 5 * 1024 * 1024) {
                alert("File exceeds 5MB. Please choose a smaller file.");
                fileInput.value = '';
                return;
            }
            fileNameSpan.textContent = file.name;
            previewContainer.style.display = 'flex';
            fileLabel.style.padding = "10px 20px";
        }
    });

    removeBtn.addEventListener('click', function() {
        fileInput.value = '';
        previewContainer.style.display = 'none';
        fileLabel.style.padding = "25px 20px";
    });

    /* ─── Next billing date ─── */
    function getNextBillingDate() {
        const d = new Date();
        d.setMonth(d.getMonth() + (currentPlan === '6month' ? 3 : 1));
        return d.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    }

    /* ─── Form submit ─── */
    document.getElementById('enrollmentForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        if (!selectedPayment) {
            alert("Please choose a payment method first.");
            return;
        }

        const formData = new FormData(this);

        try {
            const res    = await fetch('enrollment.php', { method: 'POST', body: formData });
            const result = await res.json();

            if (result.status === 'success') {

                const wLink  = document.getElementById('whatsappLink');
                wLink.href   = result.whatsapp;
                wLink.innerHTML = `<i class="fab fa-whatsapp"></i> Join ${result.day} Study Group`;

                document.getElementById('successModal').classList.add('show');
                this.reset();
                previewContainer.style.display = 'none';
                document.getElementById('paymentDetails').style.display = 'none';
                selectedPayment = '';
                selectPlan('monthly');
            } else {
                alert(result.message || "Error occurred. Please try again.");
            }
        } catch (err) {
            console.error(err);
            alert("Server error. Please try again.");
        }
    });

    /* ─── Modal close ─── */
    function closeModal() {
        document.getElementById('successModal').classList.remove('show');
    }

    /* ─── Navbar hamburger ─── */
    const hamburger = document.querySelector(".hamburger");
    const navMenu   = document.querySelector(".nav-menu");
    if (hamburger) {
        hamburger.addEventListener("click", () => {
            hamburger.classList.toggle("active");
            navMenu.classList.toggle("active");
        });
    }
</script>
<script src="Style/JS/navbar.js"></script>
</body>

</html>