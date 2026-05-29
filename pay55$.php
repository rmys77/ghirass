<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll · Ghiras Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>
        :root {
            --brown:       #8b7355;
            --brown-dark:  #6b4f3a;
            --brown-light: #d4a574;
            --cream:       #f5f0e8;
            --cream-soft:  #fdfaf6;
            --border:      #e8dcc8;
            --red-accent:  #e8622a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-image: url('Style/IMG/background.png');
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            padding-top: 90px;
        }

        .navbar { position: fixed; top: 0; width: 100%; z-index: 1000; }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
        }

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
            font-family: 'DM Sans', sans-serif;
        }
        .back-button:hover { background: var(--brown-light); color: white; }

        /* ── Card ── */
        .enrollment-form {
            background: white;
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 12px 50px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .enrollment-form h2 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--brown);
            font-size: 2.4em;
            margin-bottom: 8px;
            font-weight: 600;
            text-align: center;
        }

        .form-subtitle {
            text-align: center;
            color: #aaa;
            font-size: 0.9em;
            margin-bottom: 36px;
        }

        /* ── Form groups ── */
        .form-group { margin-bottom: 25px; }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--brown);
            margin-bottom: 10px;
            font-weight: 500;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1em;
            font-family: 'DM Sans', sans-serif;
            background: white;
            color: #333;
            transition: 0.3s;
        }

        .form-group select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238b7355' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 18px;
            padding-right: 48px;
            cursor: pointer;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--brown-light);
            box-shadow: 0 0 0 4px rgba(212,165,116,0.12);
        }

        /* ── Course preview ── */
        .course-preview {
            margin-top: 12px;
            background: var(--cream);
            padding: 14px 18px;
            border-radius: 12px;
            color: var(--brown-dark);
            font-size: 0.92em;
            line-height: 1.7;
            border-left: 3px solid var(--brown-light);
            display: none;
        }

        /* ── Billing plans ── */
        .plan-toggle {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .plan-card {
            border: 2px solid var(--border);
            border-radius: 16px;
            padding: 22px 18px;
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
        .plan-label  { font-size: 0.9em; font-weight: 600; color: var(--brown); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .plan-price  { font-family: 'Cormorant Garamond', serif; font-size: 1.9em; font-weight: 700; color: var(--brown-dark); }
        .plan-price span { font-size: 0.5em; font-weight: 400; color: #aaa; }
        .plan-note   { font-size: 0.8em; color: #aaa; margin-top: 4px; }

        .discount-badge {
            position: absolute;
            top: -12px; right: 14px;
            background: linear-gradient(135deg, var(--red-accent), #c0392b);
            color: white;
            font-size: 0.7em;
            font-weight: 700;
            padding: 4px 12px;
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
            margin-bottom: 20px;
            display: none;
        }
        .discount-breakdown.show { display: block; animation: fadeIn 0.35s ease; }
        .discount-breakdown h4 {
            color: var(--brown);
            font-size: 0.95em;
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
            font-size: 0.93em;
            color: var(--brown-dark);
        }
        .breakdown-row:last-child { border-bottom: none; font-weight: 700; font-size: 1.02em; padding-top: 12px; color: var(--brown); }
        .breakdown-row .strike { text-decoration: line-through; color: #bbb; font-size: 0.85em; margin-right: 6px; }
        .breakdown-row .saving-tag { background: var(--red-accent); color: white; font-size: 0.75em; padding: 2px 8px; border-radius: 10px; font-weight: 600; }

        /* ── Payment options ── */
        .payment-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .payment-options button {
            padding: 14px;
            border-radius: 12px;
            border: 2px solid var(--brown-light);
            background: white;
            color: var(--brown);
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.95em;
        }
        .payment-options button:hover,
        .payment-options button.selected { background: var(--brown-light); color: white; border-color: var(--brown-light); }

        .payment-details {
            background: var(--cream);
            padding: 22px;
            border-radius: 12px;
            margin-top: 16px;
            color: var(--brown-dark);
            line-height: 1.9;
            font-size: 0.95em;
            display: none;
        }

        /* ── File upload ── */
        .upload-area { margin: 8px 0 20px; }

        .file-upload-card {
            background: var(--cream-soft);
            border: 2px dashed var(--brown-light);
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
        }
        .file-upload-card:hover { border-color: var(--brown); background: #fff8f0; transform: translateY(-2px); }

        .file-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
            cursor: pointer;
            text-align: center;
            gap: 10px;
        }
        .file-label i.upload-icon { font-size: 3em; color: var(--brown-light); transition: 0.2s; }
        .file-label:hover i.upload-icon { color: var(--brown); }
        .upload-text { font-weight: 600; color: var(--brown); font-size: 1.05em; }
        .file-hint   { font-size: 0.8em; color: #b89a7a; }
        .file-label input { display: none; }

        .file-preview {
            padding: 14px 20px;
            background: linear-gradient(135deg, var(--border), #dfd0b8);
            border-top: 2px solid var(--brown-light);
            display: none;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            animation: slideUpFade 0.3s ease;
        }
        .file-info { display: flex; align-items: center; gap: 12px; color: #5a3e2a; font-weight: 500; font-size: 0.9em; flex: 1; word-break: break-all; }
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
            gap: 6px;
            font-family: 'DM Sans', sans-serif;
        }
        .remove-file-btn:hover { background: #c0392b; }

        /* ── Submit ── */
        .subscribe-btn {
            width: 100%;
            background: linear-gradient(135deg, var(--brown), var(--brown-dark));
            color: white;
            padding: 20px;
            border: none;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            margin-top: 30px;
        }
        .subscribe-btn:hover { transform: translateY(-3px); box-shadow: 0 12px 35px rgba(139,115,85,0.35); }
        .subscribe-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 24px;
            padding: 18px;
            background: var(--cream);
            border-radius: 10px;
            color: var(--brown);
            font-size: 0.9em;
        }

        /* ── Validation error ── */
        .field-error {
            color: #c0392b;
            font-size: 0.82em;
            margin-top: 6px;
            display: none;
        }
        .field-error.show { display: block; }
        input.invalid, select.invalid { border-color: #e74c3c !important; }

        /* ── Modal ── */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.65);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal.show { display: flex; }
        .modal-content {
            background: white;
            border-radius: 24px;
            padding: 40px 35px;
            max-width: 440px;
            width: 90%;
            text-align: center;
            animation: slideIn 0.4s cubic-bezier(0.34,1.56,0.64,1);
        }
        .success-icon { font-size: 3.8em; color: #4CAF50; margin-bottom: 14px; }

        .whatsapp-group {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            padding: 16px;
            border-radius: 14px;
            margin: 24px 0 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 1.05em;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }
        .whatsapp-group:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(37,211,102,0.3); }

        .subscription-details {
            background: var(--cream);
            padding: 14px 18px;
            border-radius: 12px;
            margin: 18px 0;
            text-align: left;
        }
        .subscription-details div { margin: 7px 0; font-size: 0.95em; color: var(--brown-dark); }

        /* ── Footer ── */
        .footer {
            background: rgba(139,115,85,0.05);
            padding: 40px 20px;
            text-align: center;
            margin-top: 80px;
        }
        .footer p { color: var(--brown); font-size: 0.95em; line-height: 2; }

        /* ── Navbar scroll ── */
        .navbar.scrolled {
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        }

        /* ── Animations ── */
        @keyframes slideIn {
            from { transform: scale(0.88) translateY(-20px); opacity: 0; }
            to   { transform: scale(1)    translateY(0);     opacity: 1; }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .enrollment-form { padding: 28px 20px; }
            .modal-content   { padding: 28px 20px; }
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

                <!-- Hidden fields always present so they reach the server even if JS fails -->
                <input type="hidden" name="price"          id="hiddenPrice"   value="99">
                <input type="hidden" name="billing_plan"   id="hiddenPlan"    value="monthly">
                <input type="hidden" name="payment_method" id="hiddenPayment" value="">
                <input type="hidden" name="selected_day"   id="hiddenDay"     value="">
                <input type="hidden" name="selected_time"  id="hiddenTime"    value="">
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
                            <div class="plan-price">$99 <span>/ month</span></div>
                            <div class="plan-note">Billed each month · flexible</div>
                        </div>
                        <div class="plan-card" id="plan3month" onclick="selectPlan('3month')">
                            <span class="discount-badge">🌟 25% OFF</span>
                            <div class="plan-label">3-Month Plan</div>
                            <div class="plan-price">$222.75 <span>total</span></div>
                            <div class="plan-note" style="color:#c0392b;font-weight:600;">$74.25/mo · save $74.25</div>
                        </div>
                    </div>

                    <div class="discount-breakdown" id="discountBreakdown">
                        <h4><i class="fas fa-star" style="color:var(--red-accent);"></i> 3-Month Plan · Best Value! 25% OFF</h4>
                        <div class="breakdown-row">
                            <span>Regular monthly price</span>
                            <span><span class="strike">$99</span> / month</span>
                        </div>
                        <div class="breakdown-row">
                            <span>Discounted rate (25% off)</span>
                            <span><strong>$74.25 / month</strong></span>
                        </div>
                        <div class="breakdown-row">
                            <span>Total for 3 months</span>
                            <span><strong>$222.75</strong></span>
                        </div>
                        <div class="breakdown-row">
                            <span>You save total</span>
                            <span style="color:var(--red-accent);">$74.25</span>
                        </div>
                        <div class="breakdown-row">
                            <span>Due today</span>
                            <span>$222.75</span>
                        </div>
                    </div>
                </div>

                <!-- ── Personal info ── -->
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> First Name</label>
                        <!-- FIX: was mislabeled "Full Name" -->
                        <input type="text" id="firstName" name="firstName" placeholder="e.g. Aisha" required>
                        <div class="field-error" id="err-firstName">Please enter your first name.</div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Last Name</label>
                        <input type="text" id="lastName" name="lastName" placeholder="e.g. Al-Rashid" required>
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
                    <div class="field-error" id="err-proof">Please upload proof of payment.</div>
                </div>

                <button type="submit" class="subscribe-btn" id="submitBtn">
                    <i class="fas fa-check-circle"></i>
                    Confirm Enrollment — <span id="btnPriceLabel">$99 / month</span>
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
            <h2 style="font-family:'Cormorant Garamond',serif;font-size:1.8em;margin-bottom:8px;">Enrollment Confirmed! 🎉</h2>
            <p style="color:#888;margin-bottom:4px;">Welcome, <strong><span id="studentName"></span></strong>!</p>
            <div class="subscription-details">
                <div><strong>Lesson:</strong> <span id="modalDay">--</span></div>
                <div><strong>Plan:</strong> <span id="modalPlan">Monthly</span></div>
                <div><strong>Next Billing:</strong> <span id="nextBilling"></span></div>
            </div>
            <a href="#" id="whatsappLink" target="_blank" class="whatsapp-group">
                <i class="fab fa-whatsapp"></i> Join Your Study Group
            </a>
            <p style="font-size:0.82em;color:#aaa;margin-bottom:18px;">
                <i class="fas fa-envelope"></i> Confirmation sent to: <span id="studentEmail"></span>
            </p>
            <div onclick="closeModal()" style="cursor:pointer;color:#bbb;font-size:0.85em;">Close ✕</div>
        </div>
    </div>

    <footer class="footer">
        <p>© <?= date('Y') ?> Ghiras Academy. All rights reserved.</p>
        <p>Choose your day · authentic Islamic education</p>
    </footer>

    <script>
        const MONTHLY_PRICE     = 99;
        const THREE_MONTH_TOTAL = 222.75;
        let currentPlan     = 'monthly';
        let selectedPayment = '';

        const daySelect        = document.getElementById('preferredDay');
        const coursePreviewDiv = document.getElementById('coursePreview');

        /* ─── Course preview — FIX: uses UTC to avoid local-tz shift ─── */
        daySelect.addEventListener('change', function () {
            const opt = this.selectedOptions[0];

            // Update hidden fields
            document.getElementById('hiddenDay').value      = opt.dataset.day      || '';
            document.getElementById('hiddenTime').value     = opt.dataset.time     || '';
            document.getElementById('hiddenWhatsapp').value = opt.dataset.whatsapp || '';

            if (!opt || !opt.value) {
                coursePreviewDiv.style.display = 'none';
                return;
            }

            const day  = opt.dataset.day;
            const time = opt.dataset.time; // e.g. "14:30:00"
            const [hh, mm] = time.split(':').map(Number);

            // FIX: build a UTC date so toLocaleString timezone conversion is accurate
            // regardless of the user's local timezone
            const now  = new Date();
            const utc  = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate(), hh, mm, 0);
            const date = new Date(utc);

            const usaTime = new Intl.DateTimeFormat('en-US', {
                timeZone: 'America/New_York',
                hour:     '2-digit',
                minute:   '2-digit',
                hour12:   true
            }).format(date);

            const ukTime = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Europe/London',
                hour:     '2-digit',
                minute:   '2-digit',
                hour12:   false
            }).format(date);

            // Use textContent for user-data to prevent XSS
            const dayStrong = document.createElement('strong');
            dayStrong.textContent = day;

            coursePreviewDiv.innerHTML = '';
            coursePreviewDiv.appendChild(document.createTextNode('📅 '));
            coursePreviewDiv.appendChild(dayStrong);
            coursePreviewDiv.innerHTML += `<br>🇺🇸 USA (New York): ${usaTime} &nbsp;|&nbsp; 🇬🇧 UK: ${ukTime}`;
            coursePreviewDiv.style.display = 'block';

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
                document.getElementById('btnPriceLabel').innerHTML = '$222.75 total (3 months) · $74.25/mo';
            } else {
                breakdown.classList.remove('show');
                document.getElementById('hiddenPrice').value       = MONTHLY_PRICE;
                document.getElementById('hiddenPlan').value        = 'monthly';
                document.getElementById('btnPriceLabel').innerHTML = '$99 / month';
            }

            if (selectedPayment) selectPayment(selectedPayment);
        }

        /* ─── Payment method ─── */
        function selectPayment(method) {
            selectedPayment = method;
            document.getElementById('hiddenPayment').value = method; // FIX: always sync hidden field

            ['taptap','moneygram','ria','western'].forEach(m => {
                document.getElementById('btn-' + m).classList.toggle('selected', m === method);
            });

            const amountNote = currentPlan === '3month'
                ? `<p style="color:var(--red-accent);font-weight:600;margin-top:10px;">⚠️ Please send <strong>$222.75</strong> for the 3-month plan ($74.25/month).</p>`
                : `<p style="color:var(--brown);font-weight:600;margin-top:10px;">Amount to send: <strong>$99</strong> (monthly).</p>`;

            const details = document.getElementById('paymentDetails');
            details.innerHTML = `
                <h3 style="margin-bottom:12px;font-family:'Cormorant Garamond',serif;font-size:1.2em;"><i class="fas fa-university"></i> Payment Instructions</h3>
                <p><strong>Bank:</strong> Banque Populaire</p>
                <p><strong>Name:</strong> Mme KHALDI ROMAISSAE</p>
                <p><strong>RIB:</strong> 164 640 211110154545000707</p>
                <p><strong>IBAN:</strong> MA64 1646 4021 1101 5454 5000 707</p>
                <p><strong>SWIFT:</strong> BCPOMAMC</p>
                <hr style="margin:12px 0;border-color:var(--brown-light);">
                <p><strong>📌 Cash pickup:</strong></p>
                <p>Full Name: Mme KHALDI ROMAISSAE</p>
                <p>Country: Morocco · City: Tangier</p>
                <p>Phone: +212 771788720</p>
                <p>Purpose: Education / Tuition Fee</p>
                ${amountNote}
                <p style="margin-top:12px;background:#fff0e0;padding:10px 14px;border-radius:8px;font-size:0.88em;">
                    <i class="fas fa-exclamation-triangle"></i> After sending, upload your receipt above.
                </p>
            `;
            details.style.display = 'block';
            clearError('err-payment');
        }

        /* ─── File upload ─── */
        const fileInput        = document.getElementById('paymentProof');
        const previewContainer = document.getElementById('filePreviewContainer');
        const fileNameSpan     = document.getElementById('fileNameDisplay');
        const removeBtn        = document.getElementById('removeFileBtn');
        const fileLabel        = document.getElementById('fileLabel');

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
                fileLabel.style.display         = 'none';
                clearError('err-proof');
            }
        });

        removeBtn.addEventListener('click', function () {
            fileInput.value                = '';
            previewContainer.style.display = 'none';
            fileLabel.style.display        = 'flex';
        });

        /* ─── Helpers ─── */
        function getNextBillingDate() {
            const d = new Date();
            d.setMonth(d.getMonth() + (currentPlan === '3month' ? 3 : 1));
            return d.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }

        function getPlanDisplayName() {
            return currentPlan === '3month'
                ? '3-Month Plan (25% OFF · $74.25/mo)'
                : 'Monthly Plan ($99/mo)';
        }

        function showError(id)  { document.getElementById(id).classList.add('show'); }
        function clearError(id) { document.getElementById(id).classList.remove('show'); }

        /* ─── Form submit ─── */
        document.getElementById('enrollmentForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            let valid = true;

            // Validate course
            if (!daySelect.value) { showError('err-course');    valid = false; }
            else clearError('err-course');

            // Validate first name
            const firstName = document.getElementById('firstName').value.trim();
            if (!firstName) { showError('err-firstName'); valid = false; }
            else clearError('err-firstName');

            // Validate last name
            const lastName = document.getElementById('lastName').value.trim();
            if (!lastName) { showError('err-lastName'); valid = false; }
            else clearError('err-lastName');

            // Validate email
            const email = document.getElementById('email').value.trim();
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { showError('err-email'); valid = false; }
            else clearError('err-email');

            // Validate phone
            const phone = document.getElementById('phone').value.trim();
            if (!phone) { showError('err-phone'); valid = false; }
            else clearError('err-phone');

            // Validate payment method
            if (!selectedPayment) { showError('err-payment'); valid = false; }
            else clearError('err-payment');

            // FIX: validate proof of payment is uploaded
            if (!fileInput.files || !fileInput.files[0]) { showError('err-proof'); valid = false; }
            else clearError('err-proof');

            if (!valid) return;

            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing…';

            const formData = new FormData(this);

            try {
                const response = await fetch('enrollment.php', { method: 'POST', body: formData });
                const result   = await response.json();

                if (result.status === 'success') {
                    const selectedCourse = daySelect.selectedOptions[0];

                    document.getElementById('studentName').textContent  = result.name  || (firstName + ' ' + lastName);
                    document.getElementById('studentEmail').textContent = result.email || email;
                    document.getElementById('modalDay').textContent     = (selectedCourse.dataset.day || '') + ' · ' + (selectedCourse.dataset.time || '');
                    document.getElementById('modalPlan').textContent    = getPlanDisplayName();
                    document.getElementById('nextBilling').textContent  = getNextBillingDate();

                    const wsLink     = document.getElementById('whatsappLink');
                    wsLink.href      = selectedCourse.dataset.whatsapp || '#';
                    wsLink.innerHTML = `<i class="fab fa-whatsapp"></i> Join ${selectedCourse.dataset.day} Study Group`;

                    document.getElementById('successModal').classList.add('show');

                    // Reset form state
                    this.reset();
                    previewContainer.style.display = 'none';
                    fileLabel.style.display        = 'flex';
                    document.getElementById('paymentDetails').style.display = 'none';
                    coursePreviewDiv.style.display = 'none';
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
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Confirm Enrollment — <span id="btnPriceLabel">' +
                    (currentPlan === '3month' ? '$222.75 total (3 months) · $74.25/mo' : '$99 / month') + '</span>';
            }
        });

        /* ─── Modal close ─── */
        function closeModal() {
            document.getElementById('successModal').classList.remove('show');
            window.location.href = 'dashboard.php';
        }

        /* ─── Close modal on backdrop click ─── */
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