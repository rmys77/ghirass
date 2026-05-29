<!DOCTYPE html>
<html lang="en">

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
        :root {
            --brown:        #8b7355;
            --brown-dark:   #6b4f3a;
            --brown-light:  #d4a574;
            --cream:        #f5f0e8;
            --cream-soft:   #fdfaf6;
            --border:       #e8dcc8;
            --red-accent:   #e8622a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('Style/IMG/quoteback.png');
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            padding-top: 90px;
        }

        .navbar { position: fixed; top: 0; width: 100%; z-index: 1000; }
        .container { max-width: 1000px; margin: 50px auto; padding: 0 20px; }

        /* ── Back button ── */
        .back-button {
            background: transparent;
            color: var(--brown);
            border: 2px solid var(--brown-light);
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 1em;
            cursor: pointer;
            margin-bottom: 30px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .back-button:hover { background: var(--brown-light); color: white; }

        /* ── Card ── */
        .enrollment-form {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .enrollment-form h2 {
            color: var(--brown);
            font-size: 2.2em;
            margin-bottom: 8px;
            font-weight: 300;
            text-align: center;
        }

        .form-subtitle {
            text-align: center;
            color: #aaa;
            font-size: 0.88em;
            margin-bottom: 32px;
        }

        /* ── Form groups ── */
        .form-group { margin-bottom: 25px; }

        .form-group label {
            display: block;
            color: var(--brown);
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 1em;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-size: 1em;
            font-family: 'Poppins', sans-serif;
            background: white;
            color: #333;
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
            border-color: var(--brown-light);
            box-shadow: 0 0 0 3px rgba(212,165,116,0.1);
        }

        /* ── Course preview — single definition, no duplicate ── */
        .course-preview {
            margin-top: 10px;
            background: var(--cream);
            padding: 12px 16px;
            border-radius: 12px;
            color: var(--brown-dark);
            font-size: 0.88em;
            line-height: 1.7;
            border-left: 3px solid var(--brown-light);
            display: none;
        }

        /* ── Billing Plan ── */
        .plan-toggle {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .plan-card {
            border: 2px solid var(--border);
            border-radius: 14px;
            padding: 20px 18px;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
            background: var(--cream-soft);
            text-align: center;
        }
        .plan-card:hover { border-color: var(--brown-light); }
        .plan-card.active {
            border-color: var(--brown);
            background: var(--cream);
            box-shadow: 0 0 0 3px rgba(139,115,85,0.12);
        }
        .plan-label { font-size: 1em; font-weight: 600; color: var(--brown); margin-bottom: 6px; }
        .plan-price { font-size: 1.6em; font-weight: 700; color: var(--brown-dark); }
        .plan-price span { font-size: 0.55em; font-weight: 400; color: #aaa; }
        .plan-note { font-size: 0.82em; color: #aaa; margin-top: 4px; }

        .discount-badge {
            position: absolute;
            top: -12px; right: 14px;
            background: linear-gradient(135deg, var(--red-accent), #c0392b);
            color: white;
            font-size: 0.72em;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ── Discount breakdown ── */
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
            color: var(--brown);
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
            color: var(--brown-dark);
        }
        .breakdown-row:last-child { border-bottom: none; font-weight: 700; font-size: 1.05em; padding-top: 12px; color: var(--brown); }
        .breakdown-row .strike { text-decoration: line-through; color: #bbb; font-size: 0.85em; margin-right: 6px; }
        .breakdown-row .saving-tag { background: var(--red-accent); color: white; font-size: 0.75em; padding: 2px 8px; border-radius: 10px; font-weight: 600; }

        /* ── Payment options ── */
        .payment-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .payment-options button {
            padding: 15px;
            border-radius: 10px;
            border: 2px solid var(--brown-light);
            background: white;
            color: var(--brown);
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: 0.3s;
        }
        .payment-options button:hover,
        .payment-options button.selected { background: var(--brown-light); color: white; }

        .payment-details {
            background: var(--cream);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            color: var(--brown-dark);
            line-height: 1.8;
            font-size: 0.95em;
            display: none;
        }

        /* ── File upload ── */
        .upload-area { margin-top: 20px; margin-bottom: 15px; padding: 10px 0; }

        .file-upload-card {
            background: #fefaf5;
            border: 2px dashed var(--brown-light);
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .file-upload-card:hover { border-color: var(--brown); background: #fff8f0; transform: translateY(-2px); }

        .file-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            cursor: pointer;
            text-align: center;
            gap: 12px;
        }
        .file-label i.upload-icon { font-size: 3.5em; color: var(--brown-light); transition: 0.2s; }
        .file-label:hover i.upload-icon { color: var(--brown); }
        .upload-text { font-weight: 600; color: var(--brown); font-size: 1.1em; }
        .file-hint   { font-size: 0.8em; color: #b89a7a; margin-top: 5px; }
        .file-label input { display: none; }

        .file-preview {
            padding: 15px 20px;
            background: linear-gradient(135deg, var(--border), #dfd0b8);
            border-top: 2px solid var(--brown-light);
            display: none;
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
            border: none; color: white;
            padding: 8px 18px;
            border-radius: 40px;
            font-size: 0.8em;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Poppins', sans-serif;
        }
        .remove-file-btn:hover { background: #c0392b; }

        /* ── Subscribe button ── */
        .subscribe-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--brown), var(--brown-dark));
            color: white;
            padding: 20px;
            border: none;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            margin-top: 30px;
        }
        .subscribe-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(139,115,85,0.3); }
        .subscribe-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            padding: 20px;
            background: var(--cream);
            border-radius: 10px;
            color: var(--brown);
            font-size: 0.9em;
        }

        /* ── Inline validation errors ── */
        .field-error {
            color: #c0392b;
            font-size: 0.8em;
            margin-top: 6px;
            display: none;
        }
        .field-error.show { display: block; }

        /* ── Modal ── */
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
            padding: 45px 35px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            animation: slideIn 0.5s;
        }
        .success-icon { font-size: 4.5em; color: #4CAF50; margin-bottom: 16px; }

        .whatsapp-group {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            padding: 18px;
            border-radius: 14px;
            margin: 24px 0 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }
        .whatsapp-group:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(37,211,102,0.3); }

        .subscription-details {
            background: var(--cream);
            padding: 15px 18px;
            border-radius: 12px;
            margin: 18px 0;
            text-align: left;
        }
        .subscription-details div { margin: 8px 0; font-size: 0.95em; color: var(--brown-dark); }

        /* FIX: login link style was missing */
        .login-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--brown);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9em;
            padding: 10px 20px;
            border: 2px solid var(--border);
            border-radius: 50px;
            transition: 0.3s;
            margin-top: 4px;
        }
        .login-link:hover { background: var(--cream); border-color: var(--brown-light); }

        /* ── Footer ── */
        .footer {
            background: rgba(139,115,85,0.05);
            padding: 40px 20px;
            text-align: center;
            margin-top: 80px;
        }
        .footer p { color: var(--brown); font-size: 1em; line-height: 2; }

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
            .enrollment-form { padding: 30px 20px; }
            .modal-content   { padding: 30px 20px; }
            .plan-toggle     { grid-template-columns: 1fr; }
            .form-row        { grid-template-columns: 1fr; }
            .file-preview    { flex-direction: column; align-items: flex-start; }
            .remove-file-btn { width: 100%; justify-content: center; }
            .payment-options { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/navbar.php'; ?>

    <div class="container">
        <a href="javascript:history.back()" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to Programs
        </a>

        <div class="enrollment-form">
            <h2><i class="fas fa-calendar-check"></i> Enroll</h2>
            <p class="form-subtitle">Secure your spot · authentic Islamic education</p>

            <form id="enrollmentForm" action="enrollment.php" method="POST" enctype="multipart/form-data" novalidate>

                <!-- FIX: all critical hidden fields present from the start so server always gets them -->
                <input type="hidden" name="price"          id="hiddenPrice"    value="45">
                <input type="hidden" name="billing_plan"   id="hiddenPlan"     value="monthly">
                <input type="hidden" name="payment_method" id="hiddenPayment"  value="">
                <input type="hidden" name="selected_day"   id="hiddenDay"      value="">
                <input type="hidden" name="selected_time"  id="hiddenTime"     value="">
                <input type="hidden" name="whatsapp_group" id="hiddenWhatsapp" value="">

                <?php
                $conn = new mysqli("localhost", "root", "", "ghiras_db");
                if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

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

                <!-- ── Course selection ── -->
                <div class="form-group">
                    <label><i class="fas fa-calendar-day"></i> Choose Your Preferred Course</label>
                    <select id="preferredDay" name="preferredDay" required>
                        <option value="">-- Select a course --</option>
                        <?php foreach ($courses as $course):
                            $full  = $course['current_students'] >= $course['max_students'];
                            $label = $course['day'] . ' · ' . $course['time'] . ($full ? ' (Full)' : '');
                        ?>
                            <option
                                value="<?= (int) $course['id'] ?>"
                                data-day="<?= htmlspecialchars($course['day'], ENT_QUOTES) ?>"
                                data-time="<?= htmlspecialchars($course['time'], ENT_QUOTES) ?>"
                                data-whatsapp="<?= htmlspecialchars($course['whatsapp_group_link'], ENT_QUOTES) ?>"
                                <?= $full ? 'disabled' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="coursePreview" class="course-preview"></div>
                    <div class="field-error" id="err-course">Please select a course.</div>
                </div>

                <!-- ── Billing plan ── -->
                <div class="form-group">
                    <label><i class="fas fa-tags"></i> Choose Your Billing Plan</label>
                    <div class="plan-toggle">
                        <div class="plan-card active" id="planMonthly" onclick="selectPlan('monthly')">
                            <div class="plan-label">Monthly</div>
                            <div class="plan-price">$45 <span>/ month</span></div>
                            <div class="plan-note">Billed each month · cancel anytime</div>
                        </div>
                        <div class="plan-card" id="plan3month" onclick="selectPlan('3month')">
                            <span class="discount-badge">🔥 15% OFF</span>
                            <div class="plan-label">3-Month Plan</div>
                            <div class="plan-price">$114.75 <span>total</span></div>
                            <div class="plan-note" style="color:#c0392b;font-weight:bold;">$38.25/month · save $20.25</div>
                        </div>
                    </div>

                    <div class="discount-breakdown" id="discountBreakdown">
                        <h4><i class="fas fa-gift" style="color:var(--red-accent);"></i> 3-Month Plan · 15% OFF</h4>
                        <div class="breakdown-row">
                            <span>Regular monthly price</span>
                            <span><span class="strike">$45</span> / month</span>
                        </div>
                        <div class="breakdown-row">
                            <span>Discounted rate (15% off)</span>
                            <span><strong>$38.25 / month</strong></span>
                        </div>
                        <div class="breakdown-row">
                            <span>Total for 3 months</span>
                            <span><strong>$114.75</strong></span>
                        </div>
                        <div class="breakdown-row">
                            <span>You save total</span>
                            <span style="color:var(--red-accent);">$20.25</span>
                        </div>
                        <div class="breakdown-row">
                            <span>Due today</span>
                            <span>$114.75</span>
                        </div>
                    </div>
                </div>

                <!-- ── Personal info ── -->
                <!-- FIX: "Full Name" correctly labeled as "First Name" -->
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> First Name</label>
                        <input type="text" id="firstName" name="firstName" placeholder="Enter your first name" required>
                        <div class="field-error" id="err-firstName">Please enter your first name.</div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Last Name</label>
                        <input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required>
                        <div class="field-error" id="err-lastName">Please enter your last name.</div>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" name="email" placeholder="your@email.com" required>
                    <div class="field-error" id="err-email">Please enter a valid email address.</div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Phone (WhatsApp)</label>
                    <input type="tel" id="phone" name="phone" placeholder="+1 234 567 8900" required>
                    <div class="field-error" id="err-phone">Please enter your phone number.</div>
                </div>

                <!-- ── Payment method ── -->
                <div class="form-group">
                    <label><i class="fas fa-credit-card"></i> Choose Payment Method</label>
                    <div class="payment-options">
                        <button type="button" id="btn-taptap"    onclick="selectPayment('taptap')">Taptap Send</button>
                        <button type="button" id="btn-moneygram" onclick="selectPayment('moneygram')">MoneyGram</button>
                        <button type="button" id="btn-ria"       onclick="selectPayment('ria')">Ria</button>
                        <button type="button" id="btn-western"   onclick="selectPayment('western')">Western Union</button>
                    </div>
                    <div id="paymentDetails" class="payment-details"></div>
                    <div class="field-error" id="err-payment">Please choose a payment method.</div>
                </div>

                <!-- ── Upload proof ── -->
                <div class="form-group">
                    <label><i class="fas fa-camera-retro"></i> Payment Proof</label>
                    <div class="upload-area">
                        <div class="file-upload-card">
                            <label class="file-label" id="fileLabel">
                                <i class="fas fa-camera-retro upload-icon"></i>
                                <span class="upload-text">Upload payment receipt / screenshot</span>
                                <span class="file-hint">PNG, JPG, PDF · Max 5 MB</span>
                                <input type="file" id="paymentProof" name="paymentProof" accept="image/*,application/pdf">
                            </label>
                            <div id="filePreviewContainer" class="file-preview">
                                <div class="file-info">
                                    <i class="fas fa-file-image"></i>
                                    <span id="fileNameDisplay"></span>
                                </div>
                                <button type="button" id="removeFileBtn" class="remove-file-btn">
                                    <i class="fas fa-trash-alt"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="field-error" id="err-proof">Please upload your payment receipt.</div>
                </div>

                <button type="submit" class="subscribe-btn" id="submitBtn">
                    <i class="fas fa-check-circle"></i>
                    Confirm Enrollment — <span id="btnPriceLabel">$45 / month</span>
                </button>
            </form>

            <div class="secure-badge">
                <i class="fas fa-shield-alt"></i> Manual payment · Verified by our team
            </div>
        </div>
    </div>

    <!-- ── Success Modal ── -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <div class="success-icon"><i class="fas fa-check-circle"></i></div>
            <h2>Enrollment Confirmed! 🎉</h2>
            <p style="color:#888;margin:8px 0 4px;">Welcome, <strong><span id="studentName"></span></strong>!</p>
            <div class="subscription-details">
                <div><strong>Lesson Day:</strong> <span id="modalDay">--</span></div>
                <div><strong>Selected Plan:</strong> <span id="modalPlan">Monthly</span></div>
                <div><strong>Next Billing:</strong> <span id="nextBilling"></span></div>
            </div>
            <a href="#" id="whatsappLink" target="_blank" class="whatsapp-group">
                <i class="fab fa-whatsapp"></i> Join Your Study Group
            </a>
            <p style="font-size:0.82em;color:#aaa;margin-bottom:16px;">
                <i class="fas fa-envelope"></i> Confirmation sent to: <span id="studentEmail"></span>
            </p>
            <a href="login.php" class="login-link">
                <i class="fas fa-sign-in-alt"></i> Go to Student Dashboard
            </a>
            <div onclick="closeModal()" style="margin-top:22px;cursor:pointer;color:#bbb;font-size:0.85em;">Close ✕</div>
        </div>
    </div>

    <footer class="footer">
        <!-- FIX: dynamic year instead of hardcoded 2024 -->
        <p>© <?= date('Y') ?> Ghiras Academy. All rights reserved.</p>
        <p>Choose your day · authentic Islamic education</p>
    </footer>

    <script>
        const MONTHLY_PRICE     = 45;
        const THREE_MONTH_TOTAL = 114.75;
        let currentPlan     = 'monthly';
        let selectedPayment = '';

        // FIX: declare daySelect before any use
        const daySelect = document.getElementById('preferredDay');

        /* ─── Course preview — FIX: UTC-based conversion, no local-tz shift ─── */
        daySelect.addEventListener('change', function () {
            const opt = this.selectedOptions[0];

            // Sync hidden fields
            document.getElementById('hiddenDay').value      = opt.dataset.day      || '';
            document.getElementById('hiddenTime').value     = opt.dataset.time     || '';
            document.getElementById('hiddenWhatsapp').value = opt.dataset.whatsapp || '';

            if (!opt || !opt.value) {
                document.getElementById('coursePreview').style.display = 'none';
                return;
            }

            const day      = opt.dataset.day;
            const time     = opt.dataset.time;
            const [hh, mm] = time.split(':').map(Number);

            // Build a UTC timestamp so conversion to New York is always correct
            const now = new Date();
            const utc = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate(), hh, mm, 0);
            const d   = new Date(utc);

            const usaTime = new Intl.DateTimeFormat('en-US', {
                timeZone: 'America/New_York',
                hour:     '2-digit',
                minute:   '2-digit',
                hour12:   true
            }).format(d);

            const ukTime = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Europe/London',
                hour:     '2-digit',
                minute:   '2-digit',
                hour12:   false
            }).format(d);

            // FIX: use textContent for user data to prevent XSS
            const preview = document.getElementById('coursePreview');
            preview.innerHTML = '';
            const strong = document.createElement('strong');
            strong.textContent = day;
            preview.append(document.createTextNode('📅 '), strong);
            preview.innerHTML += `<br>🇺🇸 USA (New York): ${usaTime} &nbsp;|&nbsp; 🇬🇧 UK: ${ukTime}`;
            preview.style.display = 'block';

            clearError('err-course');
        });

        /* ─── Billing plan ─── */
        function selectPlan(plan) {
            currentPlan = plan;
            document.getElementById('planMonthly').classList.toggle('active', plan === 'monthly');
            document.getElementById('plan3month').classList.toggle('active', plan === '3month');

            const breakdown = document.getElementById('discountBreakdown');

            if (plan === '3month') {
                breakdown.classList.add('show');
                document.getElementById('hiddenPrice').value       = THREE_MONTH_TOTAL;
                document.getElementById('hiddenPlan').value        = '3month';
                document.getElementById('btnPriceLabel').innerHTML = '$114.75 total (3 months) · $38.25/mo';
            } else {
                breakdown.classList.remove('show');
                document.getElementById('hiddenPrice').value       = MONTHLY_PRICE;
                document.getElementById('hiddenPlan').value        = 'monthly';
                document.getElementById('btnPriceLabel').innerHTML = '$45 / month';
            }

            if (selectedPayment) selectPayment(selectedPayment);
        }

        /* ─── Payment method ─── */
        function selectPayment(method) {
            selectedPayment = method;
            document.getElementById('hiddenPayment').value = method; // FIX: sync hidden field

            ['taptap','moneygram','ria','western'].forEach(m => {
                document.getElementById('btn-' + m).classList.toggle('selected', m === method);
            });

            const monthlyNote = currentPlan === '3month'
                ? `<p style="color:var(--red-accent);font-weight:600;margin-top:10px;">⚠️ Please send <strong>$114.75</strong> for the full 3-month plan ($38.25/month).</p>`
                : `<p style="color:var(--brown);font-weight:600;margin-top:10px;">Amount to send: <strong>$45</strong> (monthly).</p>`;

            document.getElementById('paymentDetails').innerHTML = `
                <h3 style="margin-bottom:10px;"><i class="fas fa-university"></i> Payment Instructions</h3>
                <p><strong>Bank:</strong> Banque Populaire</p>
                <p>Name: Mme KHALDI ROMAISSAE</p>
                <p>RIB: 164 640 211110154545000707</p>
                <p>IBAN: MA64 1646 4021 1101 5454 5000 707</p>
                <p>SWIFT: BCPOMAMC</p>
                <hr style="margin:12px 0;border-color:var(--brown-light);">
                <p><strong>📌 Cash pickup:</strong></p>
                <p>Full Name: Mme KHALDI ROMAISSAE</p>
                <p>Country: Morocco · City: Tangier</p>
                <p>Phone: +212 771788720</p>
                <p>Purpose: Education / Tuition Fee</p>
                ${monthlyNote}
                <p style="margin-top:12px;background:#fff0e0;padding:8px;border-radius:8px;font-size:0.88em;">
                    <i class="fas fa-exclamation-triangle"></i> After sending, upload your receipt above.
                </p>
            `;
            document.getElementById('paymentDetails').style.display = 'block';
            clearError('err-payment');
        }

        /* ─── File upload ─── */
        const fileInput        = document.getElementById('paymentProof');
        const previewContainer = document.getElementById('filePreviewContainer');
        const fileNameSpan     = document.getElementById('fileNameDisplay');
        const removeBtn        = document.getElementById('removeFileBtn');
        const fileLabelDiv     = document.getElementById('fileLabel');

        fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files[0]) {
                const file = fileInput.files[0];
                if (file.size > 5 * 1024 * 1024) {
                    alert("File exceeds 5 MB. Please choose a smaller file.");
                    fileInput.value = '';
                    return;
                }
                fileNameSpan.textContent        = file.name;
                previewContainer.style.display  = 'flex';
                fileLabelDiv.style.display      = 'none';
                clearError('err-proof');
            } else {
                previewContainer.style.display = 'none';
                fileLabelDiv.style.display     = 'flex';
            }
        });

        removeBtn.addEventListener('click', function () {
            fileInput.value                = '';
            previewContainer.style.display = 'none';
            fileLabelDiv.style.display     = 'flex';
        });

        /* ─── Helpers ─── */
        function getNextBillingDate() {
            const d = new Date();
            d.setMonth(d.getMonth() + (currentPlan === '3month' ? 3 : 1));
            return d.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }

        function getPlanLabel() {
            return currentPlan === '3month'
                ? '3-Month Plan ($38.25/mo · 15% OFF)'
                : 'Monthly Plan ($45/mo)';
        }

        function showError(id)  { document.getElementById(id).classList.add('show'); }
        function clearError(id) { document.getElementById(id).classList.remove('show'); }

        /* ─── Form submit ─── */
        document.getElementById('enrollmentForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            let valid = true;

            // Validate course
            if (!daySelect.value) { showError('err-course');    valid = false; } else clearError('err-course');

            // Validate first name
            if (!document.getElementById('firstName').value.trim()) { showError('err-firstName'); valid = false; } else clearError('err-firstName');

            // Validate last name
            if (!document.getElementById('lastName').value.trim()) { showError('err-lastName'); valid = false; } else clearError('err-lastName');

            // Validate email
            const email = document.getElementById('email').value.trim();
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError('err-email'); valid = false; } else clearError('err-email');

            // Validate phone
            if (!document.getElementById('phone').value.trim()) { showError('err-phone'); valid = false; } else clearError('err-phone');

            // Validate payment method
            if (!selectedPayment) { showError('err-payment'); valid = false; } else clearError('err-payment');

            // FIX: validate proof of payment
            if (!fileInput.files || !fileInput.files[0]) { showError('err-proof'); valid = false; } else clearError('err-proof');

            if (!valid) return;

            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing…';

            const formData = new FormData(this);

            try {
                const response = await fetch('enrollment.php', { method: 'POST', body: formData });
                const result   = await response.json();

                if (result.status === 'success') {
                    const opt = daySelect.selectedOptions[0];

                    // FIX: use result data (not empty post-redirect fields)
                    document.getElementById('studentName').textContent  = result.name  || (document.getElementById('firstName').value.trim() + ' ' + document.getElementById('lastName').value.trim());
                    document.getElementById('studentEmail').textContent = result.email || email;
                    document.getElementById('modalDay').textContent     = (opt.dataset.day || '') + ' · ' + (opt.dataset.time || '');
                    document.getElementById('modalPlan').textContent    = getPlanLabel();
                    document.getElementById('nextBilling').textContent  = getNextBillingDate();

                    const wsLink     = document.getElementById('whatsappLink');
                    wsLink.href      = opt.dataset.whatsapp || '#';
                    wsLink.innerHTML = `<i class="fab fa-whatsapp"></i> Join ${opt.dataset.day} Study Group`;

                    document.getElementById('successModal').classList.add('show');

                    // Reset form state
                    this.reset();
                    previewContainer.style.display = 'none';
                    fileLabelDiv.style.display     = 'flex';
                    document.getElementById('paymentDetails').style.display = 'none';
                    document.getElementById('coursePreview').style.display  = 'none';
                    selectedPayment = '';
                    selectPlan('monthly');
                } else {
                    alert(result.message || "Enrollment failed. Please contact support.");
                }
            } catch (err) {
                console.error(err);
                alert("Server error. Please try again later.");
            } finally {
                btn.disabled = false;
                btn.innerHTML = `<i class="fas fa-check-circle"></i> Confirm Enrollment — <span id="btnPriceLabel">${currentPlan === '3month' ? '$114.75 total (3 months) · $38.25/mo' : '$45 / month'}</span>`;
            }
        });

        /* ─── Modal close ─── */
        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
            window.location.href = 'dashboard.php';
        }

        // Close on backdrop click
        document.getElementById('successModal').addEventListener('click', function (e) {
            if (e.target === this) closeModal();
        });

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
    <script src="/Style/JS/navbar.js"></script>
</body>
</html>