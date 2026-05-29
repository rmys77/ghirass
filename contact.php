<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-image: url('Style/IMG/backcont.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 90px;
        }
        .form-container {
            max-width: 650px;
            width: 100%;
            padding: 50px 40px;
            border-radius: 15px;
            position: relative;
            z-index: 1;
        }
        .form-header { text-align: center; margin-bottom: 40px; }
        .form-header p { color: #333; font-size: 1.3em; line-height: 1.8; }
        .form-header strong { color: #000; font-weight: 600; }
        .form-group { margin-bottom: 25px; }
        label { display: block; color: #666; font-size: 0.95em; margin-bottom: 8px; }
        input[type="text"], input[type="email"], input[type="tel"], select, textarea {
            width: 100%; padding: 15px; border: 1px solid #ddd;
            border-radius: 8px; font-size: 1em; font-family: inherit;
            transition: border-color 0.3s ease;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #4a90e2; }
        textarea { min-height: 120px; resize: vertical; }
        select {
            cursor: pointer; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 15px center; padding-right: 40px;
        }
        .submit-btn {
            width: 100%; padding: 15px; background: #4a90e2;
            color: white; border: none; border-radius: 8px;
            font-size: 1.1em; font-weight: 500; cursor: pointer;
            transition: background 0.3s ease; margin-top: 10px;
        }
        .submit-btn:hover { background: #357abd; }
        .submit-btn:disabled { background: #a0aec0; cursor: not-allowed; }
        .whatsapp-link {
            display: flex; align-items: center; justify-content: center;
            gap: 8px; color: #666; text-decoration: none;
            font-size: 0.95em; margin-top: 20px; padding: 12px;
            transition: color 0.3s ease;
        }
        .whatsapp-link:hover { color: #25D366; }
        .whatsapp-icon { width: 24px; height: 24px; }
        .success-message {
            padding: 16px; border-radius: 6px;
            margin-bottom: 20px; display: none;
        }
        @media (max-width: 768px) {
            .form-container { padding: 40px 25px; }
            .form-header p { font-size: 1em; }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/navbar.php'; ?>

    <div class="form-container">
        <div class="form-header">
            <p>We are happy to receive your <strong>inquiries and questions</strong>. We will contact you as soon as possible.</p>
        </div>

        <!-- SUCCESS MESSAGE -->
        <div class="success-message" id="successMessage"></div>

        <form id="contactForm">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" placeholder="Enter your phone number" required>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <select name="subject" required>
                    <option value="">Select a subject</option>
                    <option value="general">General Inquiry</option>
                    <option value="registration">Registration</option>
                    <option value="technical">Technical Support</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea name="message" placeholder="Write your message here..." required></textarea>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">Send</button>

            <a href="https://wa.me/212688045219" class="whatsapp-link" target="_blank">
                <svg class="whatsapp-icon" fill="#25D366" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                Contact us on WhatsApp
            </a>
        </form>
    </div>

    <script src="Style/JS/navbar.js"></script>
    <script>
        const form = document.getElementById('contactForm');
        const successMessage = document.getElementById('successMessage');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';

            fetch('send_contact.php', {
                method: 'POST',
                body: new FormData(form)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    successMessage.style.display = 'block';
                    successMessage.style.background = '#d4edda';
                    successMessage.style.color = '#155724';
                    successMessage.style.border = '1px solid #c3e6cb';
                    successMessage.textContent = '✅ Thank you! We will contact you soon.';
                    form.reset();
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
                submitBtn.textContent = 'Send';
            });
        });
    </script>
</body>
</html>