<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Reserve Classes</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-image: url(Style/IMG/background.png);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 100px;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            max-width: 1000px;
            width: 100%;
            padding: 40px;
        }
        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { color: #2c3e50; font-size: 24px; font-weight: 600; margin-bottom: 12px; }
        .header p { color: #555; font-size: 15px; line-height: 1.6; }
        .form-group { margin-bottom: 24px; }
        label { display: block; color: #4a5568; font-size: 14px; font-weight: 500; margin-bottom: 8px; }
        input[type="text"], input[type="email"], input[type="tel"], select, textarea {
            width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0;
            border-radius: 6px; font-size: 15px; color: #2d3748;
            background: white; transition: all 0.2s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none; border-color: #4a90e2;
            box-shadow: 0 0 0 3px rgba(74,144,226,0.1);
        }
        input::placeholder, textarea::placeholder { color: #a0aec0; }
        select {
            cursor: pointer; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%234a5568' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 16px center; padding-right: 40px;
        }
        textarea { min-height: 100px; resize: vertical; font-family: inherit; }
        .radio-group { display: flex; gap: 24px; margin-top: 8px; }
        .radio-option { display: flex; align-items: center; gap: 8px; }
        .radio-option input[type="radio"] { width: 18px; height: 18px; cursor: pointer; accent-color: #4a90e2; }
        .radio-option label { margin: 0; cursor: pointer; font-weight: 400; }
        .hidden { display: none; }
        button {
            width: 100%; padding: 14px 24px; background: #4a90e2;
            color: white; border: none; border-radius: 6px;
            font-size: 16px; font-weight: 600; cursor: pointer;
            transition: all 0.2s; margin-top: 8px;
        }
        button:hover { background: #357abd; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(74,144,226,0.3); }
        button:disabled { background: #a0aec0; cursor: not-allowed; transform: none; }
        .success-message {
            background: #d4edda; color: #155724; padding: 16px;
            border-radius: 6px; margin-bottom: 20px;
            border: 1px solid #c3e6cb; display: none;
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <div class="header">
            <h1>Private Reserve Classes</h1>
            <p>We are happy to receive your <strong>inquiries and questions</strong>. We will contact you as soon as possible.</p>
        </div>

        <!-- SUCCESS MESSAGE - only once -->
        <div class="success-message" id="successMessage"></div>

        <form id="classForm">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label for="country">Country</label>
                <input type="text" id="country" name="country" placeholder="Enter your country" required>
            </div>
            <div class="form-group">
                <label>Are you a revert or born Muslim?</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="revert" name="muslimType" value="revert" required>
                        <label for="revert">Revert</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="bornMuslim" name="muslimType" value="born_muslim">
                        <label for="bornMuslim">Born Muslim</label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group hidden" id="revertLearning">
                <label for="revertSubject">What do you want to learn?</label>
                <select id="revertSubject" name="revertSubject">
                    <option value="">Select a topic</option>
                    <option value="basics_of_islam">Basics of Islam</option>
                    <option value="quran_recitation">Quran Recitation</option>
                    <option value="arabic_language">Arabic Language</option>
                    <option value="daily_prayers">Daily Prayers (Salah)</option>
                    <option value="islamic_history">Islamic History</option>
                    <option value="hadith_studies">Hadith Studies</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group hidden" id="bornMuslimLearning">
                <label for="bornMuslimSubject">What do you want to learn?</label>
                <select id="bornMuslimSubject" name="bornMuslimSubject">
                    <option value="">Select a topic</option>
                    <option value="quran_memorization">Quran Memorization (Hifz)</option>
                    <option value="quran_tafsir">Quran Tafsir (Interpretation)</option>
                    <option value="advanced_arabic">Advanced Arabic Studies</option>
                    <option value="fiqh">Fiqh (Islamic Jurisprudence)</option>
                    <option value="tajweed">Tajweed (Quran Recitation Rules)</option>
                    <option value="hadith_studies">Hadith Studies</option>
                    <option value="islamic_finance">Islamic Finance</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group hidden" id="customLearning">
                <label for="customSubject">Please specify what you want to learn:</label>
                <textarea id="customSubject" name="customSubject" placeholder="Describe what you would like to learn..."></textarea>
            </div>
            <!-- Optional Notes -->
<div class="form-group">
    <label for="notes">Additional Notes <span style="color:#a0aec0; font-weight:400;">(optional)</span></label>
    <textarea id="notes" name="notes" placeholder="Any additional information or questions..."></textarea>
</div>
            <button type="submit" id="submitBtn">Submit Registration</button>
        </form>
    </div>

    <script src="Style/JS/navbar.js"></script>
    <script>
        const form = document.getElementById('classForm');
        const revertRadio = document.getElementById('revert');
        const bornMuslimRadio = document.getElementById('bornMuslim');
        const revertLearning = document.getElementById('revertLearning');
        const bornMuslimLearning = document.getElementById('bornMuslimLearning');
        const customLearning = document.getElementById('customLearning');
        const revertSubject = document.getElementById('revertSubject');
        const bornMuslimSubject = document.getElementById('bornMuslimSubject');
        const successMessage = document.getElementById('successMessage');
        const submitBtn = document.getElementById('submitBtn');

        function updateLearningOptions() {
            if (revertRadio.checked) {
                revertLearning.classList.remove('hidden');
                bornMuslimLearning.classList.add('hidden');
                customLearning.classList.add('hidden');
                revertSubject.required = true;
                bornMuslimSubject.required = false;
                bornMuslimSubject.value = '';
            } else if (bornMuslimRadio.checked) {
                bornMuslimLearning.classList.remove('hidden');
                revertLearning.classList.add('hidden');
                customLearning.classList.add('hidden');
                bornMuslimSubject.required = true;
                revertSubject.required = false;
                revertSubject.value = '';
            }
        }

        function updateCustomInput() {
            const activeSelect = revertRadio.checked ? revertSubject : bornMuslimSubject;
            if (activeSelect.value === 'other') {
                customLearning.classList.remove('hidden');
                document.getElementById('customSubject').required = true;
            } else {
                customLearning.classList.add('hidden');
                document.getElementById('customSubject').required = false;
                document.getElementById('customSubject').value = '';
            }
        }

        revertRadio.addEventListener('change', updateLearningOptions);
        bornMuslimRadio.addEventListener('change', updateLearningOptions);
        revertSubject.addEventListener('change', updateCustomInput);
        bornMuslimSubject.addEventListener('change', updateCustomInput);

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            revertSubject.disabled = false;
            bornMuslimSubject.disabled = false;

            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';

            fetch('send_registration.php', {
                method: 'POST',
                body: new FormData(form)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    successMessage.style.display = 'block';
                    successMessage.style.background = '#d4edda';
                    successMessage.style.color = '#155724';
                    successMessage.textContent = '✅ Thank you! We will contact you soon.';
                    form.reset();
                    revertLearning.classList.add('hidden');
                    bornMuslimLearning.classList.add('hidden');
                    customLearning.classList.add('hidden');
                } else {
                    successMessage.style.display = 'block';
                    successMessage.style.background = '#f8d7da';
                    successMessage.style.color = '#721c24';
                    successMessage.textContent = '❌ Something went wrong. Please try again.';
                }
            })
            .catch(() => {
                successMessage.style.display = 'block';
                successMessage.style.background = '#f8d7da';
                successMessage.style.color = '#721c24';
                successMessage.textContent = '❌ Network error. Please try again.';
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Submit Registration';
            });
        });
    </script>
</body>
</html>