<!DOCTYPE html>
<html lang="en">

<!-- ============================================================
     FILE 1 — Enrollment Page
     Price: $59/month · 3-Month Plan: $141.60 (20% OFF)
     Uses: enrollment.php (async fetch POST)
     Fixed: payment button IDs, coursePreview reset after submit
============================================================ -->

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll · Ghiras Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-image: url(Style/IMG/quoteback.png);
            min-height: 100vh;
            padding-top: 90px;
        }

        .navbar { position: fixed; top: 0; width: 100%; z-index: 1000; }
        .container { max-width: 1000px; margin: 50px auto; padding: 0 20px; }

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
        .back-button:hover { background: #d4a574; color: white; }

        .enrollment-form {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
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

        .form-group { margin-bottom: 25px; }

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
            box-shadow: 0 0 0 3px rgba(212,165,116,0.1);
        }

        /* Course preview */
        .course-preview {
            margin-top: 10px;
            background: #f5f0e8;
            padding: 12px 16px;
            border-radius: 12px;
            color: #6b4f3a;
            font-size: 0.9em;
            line-height: 1.6;
        }

        /* Billing Plan */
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
        .plan-card:hover { border-color: #d4a574; }
        .plan-card.active {
            border-color: #8b7355;
            background: #f5f0e8;
            box-shadow: 0 0 0 3px rgba(139,115,85,0.12);
        }
        .plan-card .plan-label { font-size: 1em; font-weight: 600; color: #8b7355; margin-bottom: 6px; }
        .plan-card .plan-price { font-size: 1.6em; font-weight: 700; color: #6b4f3a; }
        .plan-card .plan-price span { font-size: 0.55em; font-weight: 400; color: #aaa; }
        .plan-card .plan-note { font-size: 0.82em; color: #aaa; margin-top: 4px; }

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

        /* Discount breakdown */
        .discount-breakdown {
            background: linear-gradient(135deg, #fff8f0, #fdf0e0);
            border: 1.5px solid #f0c080;
            border-radius: 14px;
            padding: 20px 22px;
            margin-bottom: 25px;
            display: none;
        }
        .discount-breakdown.show { display: block; animation: fadeIn 0.35s ease; }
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
        .breakdown-row .strike { text-decoration: line-through; color: #bbb; font-size: 0.85em; margin-right: 6px; }
        .breakdown-row .saving-tag {
            background: #e8622a;
            color: white;
            font-size: 0.75em;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
        }

        /* Payment options */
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
        .payment-options button:hover,
        .payment-options button.selected { background: #d4a574; color: white; }

        .payment-details {
            background: #f5f0e8;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            color: #6b4f3a;
            line-height: 1.8;
        }

        /* File upload */
        .upload-area { margin-top: 20px; margin-bottom: 15px; padding: 10px 0; }

        .file-upload-card {
            background: #fefaf5;
            border: 2px dashed #d4a574;
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .file-upload-card:hover {
            border-color: #8b7355;
            background: #fff8f0;
            transform: translateY(-2px);
        }
        .file-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 20px;
            cursor: pointer;
            text-align: center;
            gap: 12px;
        }
        .file-label i:first-child { font-size: 3.5em; color: #d4a574; transition: 0.2s; }
        .file-label:hover i:first-child { color: #8b7355; }
        .upload-text { font-weight: 600; color: #8b7355; font-size: 1.1em; }
        .file-hint { font-size: 0.8em; color: #b89a7a; }
        .file-label input { display: none; }

        .file-preview {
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
        .file-info { display: flex; align-items: center; gap: 12px; color: #5a3e2a; font-weight: 500; font-size: 0.95em; flex: 1; word-break: break-all; }
        .file-info i { font-size: 1.8em; color: #2c7a4d; }
        .remove-file-btn {
            background: rgba(200,70,50,0.9);
            border: none;
            color: white;
            padding: 8px 18px;
            border-radius: 40px;
            font-size: 0.8em;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .remove-file-btn:hover { background: #c0392b; }

        /* Subscribe button */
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
            box-shadow: 0 10px 30px rgba(139,115,85,0.3);
        }
        .subscribe-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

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

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal.show { display: flex; }
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 50px;
            max-width: 600px;
            width: 90%;
            text-align: center;
            animation: slideIn 0.5s;
        }

        .success-icon { font-size: 5em; color: #4CAF50; margin-bottom: 20px; }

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
            box-shadow: 0 10px 30px rgba(37,211,102,0.3);
        }

        .footer {
            background: rgba(139,115,85,0.05);
            padding: 40px 20px;
            text-align: center;
            margin-top: 80px;
        }
        .footer p { color: #8b7355; font-size: 1em; }

        .navbar.scrolled {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to   { transform: translateY(0);     opacity: 1; }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .enrollment-form { padding: 30px; }
            .modal-content   { padding: 30px; }
            .plan-toggle     { grid-template-columns: 1fr; }
            .file-preview    { flex-direction: column; align-items: flex-start; }
            .remove-file-btn { width: 100%; justify-content: center; }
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

                <input type="hidden" name="price"        id="hiddenPrice" value="59">
                <input type="hidden" name="billing_plan" id="hiddenPlan"  value="monthly">
                <input type="hidden" name="total_due"    id="totalDue"    value="59">

                <?php
                $conn = new mysqli("localhost", "root", "", "ghiras_db");
                if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

                $program_id = isset($_GET['program_id']) ? intval($_GET['program_id']) : 0;

                $sql = "
                    SELECT c.id, c.day, c.time, c.max_students, c.whatsapp_group_link, c.is_available,
                           (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) AS current_students
                    FROM courses c
                    WHERE c.program_id = ?
                    ORDER BY FIELD(c.day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), c.time
                ";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $program_id);
                $stmt->execute();
                $courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
                $conn->close();
                ?>

                <!-- Course selection -->
                <div class="form-group">
                    <label><i class="fas fa-calendar-day"></i> Choose Your Preferred Course</label>
                    <select id="preferredDay" name="preferredDay" required>
                        <option value="">-- Select a course --</option>
                        <?php foreach ($courses as $course):
                            $formattedTime = date("H:i", strtotime($course['time']));
                            $full  = $course['current_students'] >= $course['max_students'] || $course['is_available'] == 0;
                            $label = $course['day'] . ' · ' . $formattedTime;
                            if ($course['is_available'] == 0) $label .= ' (Closed)';
                            elseif ($full) $label .= ' (Full)';
                        ?>
                            <option
                                value="<?= $course['id'] ?>"
                                data-day="<?= $course['day'] ?>"
                                data-time="<?= $formattedTime ?>"
                                data-whatsapp="<?= $course['whatsapp_group_link'] ?>"
                                <?= $full ? 'disabled' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="coursePreview" class="course-preview" style="display:none;"></div>
                </div>

                <!-- Billing Plan: $59/month OR $141.60 for 3 months (20% OFF) -->
                <div class="form-group">
                    <label><i class="fas fa-tags"></i> Choose Your Billing Plan</label>
                    <div class="plan-toggle">
                        <div class="plan-card active" id="planMonthly" onclick="selectPlan('monthly')">
                            <div class="plan-label">Monthly</div>
                            <div class="plan-price">$59 <span>/ month</span></div>
                            <div class="plan-note">Billed each month</div>
                        </div>
                        <div class="plan-card" id="plan3month" onclick="selectPlan('3month')">
                            <span class="discount-badge">🔥 Save 20%</span>
                            <div class="plan-label">3 Month Plan</div>
                            <div class="plan-price">$141.60 <span>total</span></div>
                            <div class="plan-note" style="color:#c0392b;font-weight:bold;">Just $47.20 / month</div>
                        </div>
                    </div>
                    <div class="discount-breakdown" id="discountBreakdown">
                        <h4><i class="fas fa-gift" style="color:#e8622a;"></i> 3-Month Plan Breakdown – 20% OFF</h4>
                        <div class="breakdown-row">
                            <span>Regular monthly price</span>
                            <span><span class="strike">$59</span> / month</span>
                        </div>
                        <div class="breakdown-row">
                            <span>Discounted rate (20% off)</span>
                            <span><strong>$47.20 / month</strong></span>
                        </div>
                        <div class="breakdown-row">
                            <span>Total for 3 months</span>
                            <span><strong>$141.60</strong></span>
                        </div>
                        <div class="breakdown-row">
                            <span>You save</span>
                            <span style="color:#e8622a;">$35.40 total</span>
                        </div>
                        <div class="breakdown-row">
                            <span>Due today</span>
                            <span>$141.60</span>
                        </div>
                    </div>
                </div>

                <!-- Personal info -->
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Last Name</label>
                    <input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" name="email" placeholder="your@email.com" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Phone (WhatsApp)</label>
                    <input type="tel" id="phone" name="phone" placeholder="+1 234 567 8900" required>
                </div>

                <!-- Payment method — buttons now have IDs for reliable highlighting -->
                <div class="form-group">
                    <label><i class="fas fa-credit-card"></i> Choose Payment Method</label>
                    <div class="payment-options">
                        <button type="button" id="btn-taptap"    onclick="selectPayment('taptap')">Taptap Send</button>
                        <button type="button" id="btn-moneygram" onclick="selectPayment('moneygram')">MoneyGram</button>
                        <button type="button" id="btn-ria"       onclick="selectPayment('ria')">Ria</button>
                        <button type="button" id="btn-western"   onclick="selectPayment('western')">Western Union</button>
                    </div>
                    <div id="paymentDetails" class="payment-details" style="display:none;"></div>
                </div>

                <!-- Upload proof -->
                <div class="upload-area">
                    <div class="file-upload-card">
                        <label class="file-label" id="fileLabel">
                            <i class="fas fa-camera-retro"></i>
                            <span class="upload-text">Upload payment proof / screenshot</span>
                            <span class="file-hint">PNG, JPG, PDF (Max 5MB)</span>
                            <input type="file" id="paymentProof" name="paymentProof" accept="image/*,application/pdf">
                        </label>
                        <div id="filePreviewContainer" class="file-preview" style="display:none;">
                            <div class="file-info">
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
                    <i class="fas fa-check-circle"></i> Confirm Enrollment — <span id="btnPriceLabel">$59 / month</span>
                </button>
            </form>

            <div class="secure-badge">
                <i class="fas fa-shield-alt"></i> Manual payment · Verified by our team
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content" style="max-width:420px; padding:35px 30px; text-align:center;">
            <div class="success-icon" style="font-size:3.5em; color:#4CAF50; margin-bottom:12px;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 style="font-size:1.5em; margin-bottom:8px;">Enrollment Confirmed! 🎉</h2>
            <p style="color:#888; margin-bottom:16px;">Welcome, <strong><span id="studentName"></span></strong>!</p>
            <div style="background:#f5f0e8; border-radius:10px; padding:14px 18px; text-align:left; font-size:0.9em; color:#6b4f3a; margin-bottom:18px;">
                <div style="margin-bottom:6px;"><strong>Lesson:</strong> <span id="modalDay">--</span></div>
                <div style="margin-bottom:6px;"><strong>Plan:</strong> <span id="modalPlan">Monthly</span></div>
                <div><strong>Next Billing:</strong> <span id="nextBilling"></span></div>
            </div>
            <a href="#" id="whatsappLink" target="_blank" class="whatsapp-group" style="font-size:1em; padding:14px; margin:0 0 14px;">
                <i class="fab fa-whatsapp"></i> Join Your Study Group
            </a>
            <p style="font-size:0.82em; color:#aaa; margin-bottom:18px;">
                <i class="fas fa-envelope"></i> Confirmation sent to: <span id="studentEmail"></span>
            </p>
            <div onclick="closeModal()" style="cursor:pointer; color:#bbb; font-size:0.85em;">Close ✕</div>
        </div>
    </div>

    <footer class="footer">
        <p>© 2024 Ghiras Academy. All rights reserved.</p>
        <p>Choose your day · authentic Islamic education</p>
    </footer>

    <script>
        /* ─── Pricing: $59/month · 3-month = $141.60 (20% OFF = $47.20/mo) ─── */
        const MONTHLY_PRICE     = 59;
        const THREE_MONTH_TOTAL = 141.60;
        let currentPlan     = 'monthly';
        let selectedPayment = '';

        const daySelect        = document.getElementById('preferredDay');
        const coursePreviewDiv = document.getElementById('coursePreview');

        /* ─── Course preview with USA time ─── */
        daySelect.addEventListener('change', function() {
            const selected = this.selectedOptions[0];
            if (!selected || !selected.value) {
                coursePreviewDiv.style.display = 'none';
                return;
            }
            const day  = selected.dataset.day;
            const time = selected.dataset.time;
            const [hours, minutes] = time.split(':');
            const date = new Date();
            date.setHours(hours);
            date.setMinutes(minutes);
            const usaTime = new Intl.DateTimeFormat('en-US', {
                timeZone: 'America/New_York',
                hour: '2-digit', minute: '2-digit', hour12: true
            }).format(date);
            coursePreviewDiv.innerHTML = `
                <i class="fas fa-clock"></i>
                <strong>${day}</strong><br>
                🇺🇸 USA Time (New York): ${usaTime}
            `;
            coursePreviewDiv.style.display = 'block';
        });

        /* ─── Billing plan ─── */
        function selectPlan(plan) {
            currentPlan = plan;
            document.getElementById('planMonthly').classList.toggle('active', plan === 'monthly');
            document.getElementById('plan3month').classList.toggle('active', plan === '3month');
            const breakdown = document.getElementById('discountBreakdown');
            if (plan === '3month') {
                breakdown.classList.add('show');
                document.getElementById('hiddenPrice').value = THREE_MONTH_TOTAL;
                document.getElementById('hiddenPlan').value  = '3month';
                document.getElementById('totalDue').value    = THREE_MONTH_TOTAL;
                document.getElementById('btnPriceLabel').innerHTML = '$141.60 total (3 months) · $47.20/mo';
            } else {
                breakdown.classList.remove('show');
                document.getElementById('hiddenPrice').value = MONTHLY_PRICE;
                document.getElementById('hiddenPlan').value  = 'monthly';
                document.getElementById('totalDue').value    = MONTHLY_PRICE;
                document.getElementById('btnPriceLabel').innerHTML = '$59 / month';
            }
            if (selectedPayment) selectPayment(selectedPayment);
        }

        /* ─── Payment method — uses IDs for reliable highlight ─── */
        function selectPayment(method) {
            selectedPayment = method;
            ['taptap','moneygram','ria','western'].forEach(m => {
                document.getElementById('btn-' + m).classList.toggle('selected', m === method);
            });
            const amountNote = currentPlan === '3month'
                ? `<p style="color:#e8622a;font-weight:600;">⚠️ Please send <strong>$141.60</strong> for the 3-month plan ($47.20/month).</p>`
                : `<p style="color:#8b7355;font-weight:600;">Amount to send: <strong>$59</strong> (monthly).</p>`;
            document.getElementById('paymentDetails').innerHTML = `
                <h3 style="margin-bottom:10px;"><i class="fas fa-university"></i> Payment Instructions</h3>
                <p><strong>Bank:</strong> Banque Populaire</p>
                <p>Account Holder: Mme KHALDI ROMAISSAE</p>
                <p>RIB: 164 640 211110154545000707</p>
                <p>IBAN: MA64 1646 4021 1101 5454 5000 707</p>
                <p>SWIFT: BCPOMAMC</p>
                <hr style="margin:12px 0; border-color:#d4a574;">
                <p><strong>📌 Cash pickup:</strong></p>
                <p>Full Name: Mme KHALDI ROMAISSAE</p>
                <p>Country: Morocco · City: Tangier</p>
                <p>Phone: +212 771788720</p>
                <p>Purpose: Education / Tuition Fee</p>
                ${amountNote}
                <p style="margin-top:12px; background:#fff0e0; padding:8px; border-radius:8px;">
                    <i class="fas fa-exclamation-triangle"></i> After sending, upload your receipt above.
                </p>
            `;
            document.getElementById('paymentDetails').style.display = 'block';
        }

        /* ─── File upload ─── */
        const fileInput        = document.getElementById('paymentProof');
        const previewContainer = document.getElementById('filePreviewContainer');
        const fileNameSpan     = document.getElementById('fileNameDisplay');
        const removeBtn        = document.getElementById('removeFileBtn');
        const fileLabel        = document.getElementById('fileLabel');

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
                fileLabel.style.display = 'none';
            }
        });

        removeBtn.addEventListener('click', function() {
            fileInput.value = '';
            previewContainer.style.display = 'none';
            fileLabel.style.display = 'flex';
        });

        /* ─── Helpers ─── */
        function getNextBillingDate() {
            const d = new Date();
            d.setMonth(d.getMonth() + (currentPlan === '3month' ? 3 : 1));
            return d.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }

        function getPlanDisplayName() {
            return currentPlan === '3month' ? '3-Month Plan (20% OFF · $47.20/mo)' : 'Monthly Plan ($59/mo)';
        }

        /* ─── Form submit ─── */
        document.getElementById('enrollmentForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            if (!selectedPayment) {
                alert("Please choose a payment method first.");
                return;
            }

            const selectedCourse = daySelect.selectedOptions[0];
            if (!selectedCourse || !selectedCourse.value) {
                alert("Please select a course day/time.");
                return;
            }

            const formData = new FormData(this);
            formData.append('payment_method', selectedPayment);
            formData.append('selected_day',   selectedCourse.dataset.day);
            formData.append('selected_time',  selectedCourse.dataset.time);
            formData.append('whatsapp_group', selectedCourse.dataset.whatsapp);

            try {
                const response = await fetch('enrollment.php', { method: 'POST', body: formData });
                const result   = await response.json();

                if (result.status === 'success') {
                    document.getElementById('studentName').innerText  = result.name  || (document.getElementById('fullName').value + ' ' + document.getElementById('lastName').value);
                    document.getElementById('studentEmail').innerText = result.email || document.getElementById('email').value;
                    document.getElementById('modalDay').innerText     = selectedCourse.dataset.day + ' · ' + selectedCourse.dataset.time;
                    document.getElementById('modalPlan').innerText    = getPlanDisplayName();
                    document.getElementById('nextBilling').innerText  = getNextBillingDate();

                    const wsLink     = document.getElementById('whatsappLink');
                    wsLink.href      = selectedCourse.dataset.whatsapp;
                    wsLink.innerHTML = `<i class="fab fa-whatsapp"></i> Join ${selectedCourse.dataset.day} Study Group`;

                    document.getElementById('successModal').classList.add('show');
                    this.reset();
                    previewContainer.style.display  = 'none';
                    fileLabel.style.display         = 'flex';
                    coursePreviewDiv.style.display  = 'none';  /* ✅ FIXED: reset course preview */
                    document.getElementById('paymentDetails').style.display = 'none';
                    selectedPayment = '';
                    selectPlan('monthly');
                } else {
                    alert(result.message || "Enrollment failed. Please contact support.");
                }
            } catch (err) {
                console.error(err);
                alert("Server error. Please try again later.");
            }
        });

        /* ─── Modal close ─── */
        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
            window.location.href = 'dashboard.php';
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