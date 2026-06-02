<?php
// membership-form.php loads config (Asia/Kolkata) first; keep consistent if template is reused elsewhere.
date_default_timezone_set('Asia/Kolkata');
$formFilledOnDisplay = date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require __DIR__ . '/../includes/seo-head.php'; ?>
    <?php require __DIR__ . '/../includes/favicon-links.php'; ?>
    <?php require __DIR__ . '/../includes/gtag.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Bebas+Neue&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --red: #e8251a;
            --black: #09090b;
            --white: #ffffff;
            --muted: rgba(255, 255, 255, 0.4);
            --border: rgba(255, 255, 255, 0.1);
            --glass: rgba(255, 255, 255, 0.03);
            --glass-active: rgba(232, 37, 26, 0.05);
        }

        body {
            background: radial-gradient(circle at top right, #1a0505, #000);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reg-container {
            width: 100%;
            max-width: 700px;
            background: rgba(18, 18, 20, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 50px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
            position: relative;
            overflow: hidden;
        }

        .reg-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 180deg at 50% 50%, transparent 0deg, var(--red) 360deg);
            opacity: 0.03;
            animation: rotate 20s linear infinite;
            z-index: -1;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .logo-box {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-box img {
            height: 60px;
            filter: drop-shadow(0 0 10px rgba(232, 37, 26, 0.2));
        }

        .reg-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .reg-header h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.8rem;
            letter-spacing: 2px;
            margin: 0;
            line-height: 1;
        }

        .reg-header p {
            color: var(--muted);
            margin-top: 10px;
            font-size: 0.95rem;
            font-weight: 300;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--white);
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.8;
            padding-left: 4px;
        }

        .form-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-left: 4px;
        }

        .form-label-row label {
            padding-left: 0;
            margin: 0;
        }

        .field-auto-badge {
            flex-shrink: 0;
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
            padding: 4px 10px;
            border-radius: 999px;
        }

        .form-group input.input-readonly,
        .form-group textarea.input-readonly {
            cursor: default;
            color: rgba(255, 255, 255, 0.92);
            background: rgba(0, 0, 0, 0.22);
            border-color: rgba(255, 255, 255, 0.08);
            font-variant-numeric: tabular-nums;
        }

        .form-group input.input-readonly:focus {
            border-color: rgba(255, 255, 255, 0.12);
            background: rgba(0, 0, 0, 0.22);
            box-shadow: none;
            transform: none;
        }

        .form-group input,
        .form-group textarea {
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 18px;
            color: #fff;
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--red);
            background: var(--glass-active);
            box-shadow: 0 0 20px rgba(232, 37, 26, 0.1);
            transform: translateY(-2px);
        }

        .signature-area {
            margin-top: 10px;
        }

        .signature-wrapper {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border);
            border-radius: 16px;
            position: relative;
            overflow: hidden;
        }

        canvas#signaturePad {
            width: 100%;
            height: 160px;
            cursor: crosshair;
            display: block;
        }

        .sig-actions {
            display: flex;
            justify-content: flex-end;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.02);
            border-top: 1px solid var(--border);
        }

        .sig-clear {
            background: transparent;
            border: none;
            color: var(--red);
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: opacity 0.2s;
        }

        .sig-clear:hover {
            opacity: 0.7;
        }

        .submit-btn {
            grid-column: span 2;
            background: var(--red);
            color: #fff;
            border: none;
            padding: 18px;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 700;
            font-family: 'Bebas Neue', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.4s;
            margin-top: 15px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(232, 37, 26, 0.4);
        }

        .submit-btn:hover::after {
            left: 100%;
        }

        .submit-btn:disabled {
            background: #444;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Responsive: tablet */
        @media (max-width: 768px) {
            body { padding: 24px 16px; align-items: flex-start; padding-top: 20px; }
            .reg-container {
                max-width: 100%;
                padding: 36px 28px;
                border-radius: 28px;
            }
            .reg-header h1 { font-size: 2.4rem; }
            .reg-header { margin-bottom: 32px; }
            .form-grid { gap: 18px; }
        }

        /* Responsive: mobile */
        @media (max-width: 600px) {
            body { padding: 16px 12px; min-height: 100vh; box-sizing: border-box; }
            .reg-container {
                padding: 24px 16px;
                border-radius: 20px;
                max-width: 100%;
                box-sizing: border-box;
            }
            .logo-box { margin-bottom: 20px; }
            .logo-box img { height: 48px; }
            .reg-header { margin-bottom: 24px; }
            .reg-header h1 { font-size: 2rem; letter-spacing: 1px; }
            .reg-header p { font-size: 0.85rem; }
            .form-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .full-width { grid-column: span 1; }
            .form-group input,
            .form-group textarea {
                padding: 12px 14px;
                font-size: 0.9rem;
            }
            .form-group label { font-size: 0.7rem; }
            .signature-wrapper { border-radius: 12px; }
            canvas#signaturePad { height: 140px; }
            .sig-actions { padding: 8px 12px; }
            .submit-btn {
                grid-column: span 1;
                padding: 16px;
                font-size: 1rem;
                margin-top: 10px;
            }
        }

        /* Small mobile */
        @media (max-width: 480px) {
            body { padding: 12px 10px; }
            .reg-container {
                padding: 20px 14px;
                border-radius: 16px;
            }
            .logo-box img { height: 42px; }
            .reg-header h1 { font-size: 1.75rem; }
            .reg-header p { font-size: 0.8rem; }
            .form-group input,
            .form-group textarea { padding: 10px 12px; font-size: 16px; }
            canvas#signaturePad { height: 120px; }
            .submit-btn { padding: 14px; font-size: 0.95rem; }
        }

        /* Prevent horizontal overflow everywhere */
        html { overflow-x: hidden; box-sizing: border-box; }
        *, *::before, *::after { box-sizing: inherit; }
        .reg-container { box-sizing: border-box; }
        .form-group input,
        .form-group textarea,
        .signature-wrapper { max-width: 100%; }

        /* Date input appearance fix */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            opacity: 0.5;
            cursor: pointer;
        }

        .regulations-block {
            margin-top: 4px;
        }

        .reg-details {
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .reg-details > summary {
            list-style: none;
            cursor: pointer;
            padding: 14px 18px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            user-select: none;
        }

        .reg-details > summary::-webkit-details-marker {
            display: none;
        }

        .reg-details > summary::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 0.7rem;
            opacity: 0.6;
            transition: transform 0.25s ease;
        }

        .reg-details[open] > summary::after {
            transform: rotate(180deg);
        }

        .reg-details > summary:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        .reg-scroll {
            max-height: 280px;
            overflow-y: auto;
            padding: 0 18px 18px;
            border-top: 1px solid var(--border);
            font-size: 0.88rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.85);
        }

        .reg-scroll h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.35rem;
            letter-spacing: 2px;
            margin: 16px 0 8px;
            color: var(--white);
        }

        .reg-scroll h4 {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 20px 0 10px;
            color: var(--red);
            font-weight: 700;
        }

        .reg-scroll p.intro {
            margin: 0 0 14px;
            color: var(--muted);
            font-size: 0.86rem;
        }

        .reg-scroll ul {
            margin: 0;
            padding-left: 1.15rem;
        }

        .reg-scroll li {
            margin-bottom: 10px;
        }

        .reg-scroll li strong {
            color: var(--white);
            font-weight: 600;
        }

        .accept-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 16px;
            padding: 14px 16px;
            background: rgba(232, 37, 26, 0.06);
            border: 1px solid rgba(232, 37, 26, 0.25);
            border-radius: 14px;
        }

        .accept-row input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 3px;
            flex-shrink: 0;
            accent-color: var(--red);
            cursor: pointer;
        }

        .accept-row label {
            font-size: 0.9rem;
            font-weight: 400;
            text-transform: none;
            letter-spacing: 0;
            opacity: 1;
            line-height: 1.45;
            cursor: pointer;
            padding-left: 0;
        }

        @media (max-width: 600px) {
            .reg-scroll {
                max-height: 220px;
                font-size: 0.82rem;
            }
        }
    </style>
</head>

<body>

    <div class="reg-container">
        <div class="logo-box">
            <img src="/img/logo.png" alt="FIT24 Logo">
        </div>

        <div class="reg-header">
            <h1>MEMBERSHIP <span style="color:var(--red)">ENROLLMENT</span></h1>
            <p>Join the elite fitness community</p>
        </div>

        <form id="adminRegForm" class="form-grid">
            <div class="form-group full-width">
                <label>Full Name</label>
                <input type="text" id="fullName" required placeholder="Ex: John Doe">
            </div>

            <div class="form-group full-width">
                <label>Residential Address</label>
                <textarea id="address" rows="2" required placeholder="Complete address..."></textarea>
            </div>

            <div class="form-group">
                <label>Primary Contact</label>
                <input type="tel" id="primaryNo" required placeholder="+91 ...">
            </div>

            <div class="form-group">
                <label>Emergency Contact</label>
                <input type="tel" id="secondaryNo" placeholder="Alternative number">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" required placeholder="name@email.com">
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" id="dob" required>
            </div>

            <div class="form-group full-width">
                <div class="form-label-row">
                    <label for="formFilledDateDisplay">Date</label>
                    <span class="field-auto-badge" title="Value is set by the system">Auto</span>
                </div>
                <input type="text" id="formFilledDateDisplay" class="input-readonly" readonly autocomplete="off" tabindex="0" aria-readonly="true" value="<?= htmlspecialchars($formFilledOnDisplay, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group full-width regulations-block">
                <label>Club regulations</label>
                <details class="reg-details">
                    <summary>Expand to read club regulations &amp; workout guidelines</summary>
                    <div class="reg-scroll">
                        <h3>Club regulation</h3>
                        <p class="intro">Below rules are formulated to ensure safe &amp; optimum use of facilities. Request all members to co-operate.</p>
                        <ul>
                            <li><strong>Working hours:</strong> Monday to Saturday: 5:00 AM – 10:00 PM </br>
                            Sunday: 8:00 AM – 1:30 PM</li>
                            <li><strong>Biometric access:</strong> Members are requested to place the palm on the machine to capture attendance on a daily basis.</li>
                            <li><strong>Club usage:</strong> You will be eligible to use the club facility only after complete payment.</li>
                            <li><strong>Valuables:</strong> The club holds no responsibility for theft and loss of valuables.</li>
                            <li><strong>Hygiene and cleanliness:</strong> We request you to carry a separate pair of shoes to workout in the club and avoid damage to equipment by dust.</li>
                            <li><strong>Offers:</strong> Prices and offers are subjected to change at any time as per business requirements at the sole discretion of Fit24 JP Nagar.</li>
                            <li><strong>Fitness assessments:</strong> Shall be offered on appointments only.</li>
                            <li><strong>Injury clause:</strong> In the event of injury while on Fit24 JP Nagar premises or during a Fit24 JP Nagar sponsored event, management will not hold anybody responsible and the club will not provide any form of damage or relief, including claims.</li>
                            <li><strong>Medical clearance:</strong> Members with medical conditions are requested to carry a Doctor&rsquo;s clearance certificate before taking up any exercise program. Members below 16 years should be accompanied by an adult above 18 years.</li>
                            <li><strong>Membership cancellation:</strong> No refunds will be given in the event of membership cancellation.</li>
                            <li><strong>Membership transfer:</strong> Cannot be transferred.</li>
                            <li><strong>Upgrade option:</strong> A membership benefit that allows an eligible member to upgrade to a longer duration or higher time slot by paying the difference within 10 days of enrollment date.</li>
                            <li><strong>Queries/feedback:</strong> For any queries, feedback or suggestions, write to <a href="mailto:contact@fit24.fitness" style="color: var(--red);">contact@fit24.fitness</a></li>
                        </ul>
                        <h4>Member guidelines</h4>
                        <ul>
                            <li>Members enjoy one check-in per day for an exclusive and focused experience.</li>
                            <li>To ensure the highest standards of training and safety, sessions are conducted only by our in-house certified trainers.</li>
                            <li>We request you to kindly re-rack all weights after use and place them in their designated areas.</li>
                            <li>For the comfort and safety of all members, dropping weights is not permitted.</li>
                            <li>Memberships are non-refundable.</li>
                            <li>All guidelines are curated by the management to maintain a premium training environment.</li>
                        </ul>
                        <h4>Guidelines to start your workout plan</h4>
                        <ul>
                            <li>Please ask for a 3-day orientation plan.</li>
                            <li>Fix an appointment with a fitness trainer to understand your fitness level.</li>
                            <li>Carry your workout clothes &amp; shoes when you come for assessment.</li>
                            <li>Maintain a meal gap of 2–3 hours for accurate fitness test results. Do not come on an empty stomach.</li>
                            <li>Collect your exercise prescription from the trainers.</li>
                        </ul>
                    </div>
                </details>
                <div class="accept-row">
                    <input type="checkbox" id="acceptRegulations" name="acceptRegulations" value="1">
                    <label for="acceptRegulations">I have read and accept the club regulations and workout guidelines above.</label>
                </div>
            </div>

            <div class="form-group full-width signature-area">
                <label>Authorization Signature</label>
                <div class="signature-wrapper">
                    <canvas id="signaturePad"></canvas>
                    <div class="sig-actions">
                        <button type="button" class="sig-clear" onclick="clearSignature()">Clear Canvas</button>
                    </div>
                </div>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">Complete Registration</button>
        </form>
    </div>

    <script>
        // Signature Pad Logic
        const canvas = document.getElementById('signaturePad');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            ctx.scale(ratio, ratio);

            // Re-apply styles after scale
            ctx.strokeStyle = '#fff';
            ctx.lineWidth = 2.5;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: clientX - rect.left,
                y: clientY - rect.top
            };
        }

        function start(e) {
            isDrawing = true;
            const pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            if (e.cancelable) e.preventDefault();
        }

        function draw(e) {
            if (!isDrawing) return;
            const pos = getPos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            if (e.cancelable) e.preventDefault();
        }

        function stop() {
            isDrawing = false;
        }

        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', draw);
        window.addEventListener('mouseup', stop);

        canvas.addEventListener('touchstart', start, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        window.addEventListener('touchend', stop);

        function clearSignature() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }

        // Validation Logic
        const form = document.getElementById('adminRegForm');
        const fullNameEl = document.getElementById('fullName');
        const emailEl = document.getElementById('email');
        const primaryNoEl = document.getElementById('primaryNo');
        const secondaryNoEl = document.getElementById('secondaryNo');
        const dobEl = document.getElementById('dob');
        const acceptRegEl = document.getElementById('acceptRegulations');

        form.noValidate = true;

        function clearValidity(el) {
            if (el) el.setCustomValidity('');
        }
        [fullNameEl, emailEl, primaryNoEl, secondaryNoEl, dobEl].forEach(el => {
            if (el) el.addEventListener('input', () => clearValidity(el));
        });
        if (acceptRegEl) {
            acceptRegEl.addEventListener('change', () => clearValidity(acceptRegEl));
        }

        function normalizePhone(val) {
            let digits = String(val || '').replace(/\D/g, '');
            if (digits.length === 12 && digits.substring(0, 2) === '91') digits = digits.substring(2);
            while (digits.length > 10 && digits.charAt(0) === '0') digits = digits.substring(1);
            return digits;
        }

        function isValidIndianPhone(val) {
            const digits = normalizePhone(val);
            return digits.length === 10 && /^[5-9]\d{9}$/.test(digits);
        }

        function validateMembershipForm() {
            let valid = true;
            const name = (fullNameEl && fullNameEl.value) ? String(fullNameEl.value).trim() : '';
            const email = (emailEl && emailEl.value) ? String(emailEl.value).trim() : '';
            const primary = (primaryNoEl && primaryNoEl.value) ? String(primaryNoEl.value).trim() : '';
            const secondary = (secondaryNoEl && secondaryNoEl.value) ? String(secondaryNoEl.value).trim() : '';
            const dob = (dobEl && dobEl.value) ? String(dobEl.value).trim() : '';

            if (fullNameEl) {
                fullNameEl.setCustomValidity('');
                if (!name || name.length < 2) {
                    fullNameEl.setCustomValidity('Please enter your full name (at least 2 characters)');
                    valid = false;
                }
            }
            if (emailEl) {
                emailEl.setCustomValidity('');
                const emailRe = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!email || !emailRe.test(email)) {
                    emailEl.setCustomValidity('Please enter a valid email address');
                    valid = false;
                }
            }
            if (primaryNoEl) {
                primaryNoEl.setCustomValidity('');
                if (!primary) {
                    primaryNoEl.setCustomValidity('Please enter your contact number');
                    valid = false;
                } else if (!isValidIndianPhone(primary)) {
                    primaryNoEl.setCustomValidity('Enter a valid 10-digit mobile number');
                    valid = false;
                }
            }
            if (secondaryNoEl && secondary) {
                secondaryNoEl.setCustomValidity('');
                if (!isValidIndianPhone(secondary)) {
                    secondaryNoEl.setCustomValidity('Enter a valid 10-digit mobile number');
                    valid = false;
                }
            } else if (secondaryNoEl) {
                secondaryNoEl.setCustomValidity('');
            }
            if (dobEl) {
                dobEl.setCustomValidity('');
                if (!dob) {
                    dobEl.setCustomValidity('Please select your date of birth');
                    valid = false;
                } else {
                    const dobDate = new Date(dob);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    if (dobDate > today) {
                        dobEl.setCustomValidity('Date of birth cannot be in the future');
                        valid = false;
                    } else {
                        const age = Math.floor((today - dobDate) / (365.25 * 24 * 60 * 60 * 1000));
                        if (age < 14) {
                            dobEl.setCustomValidity('You must be at least 14 years old to register');
                            valid = false;
                        } else if (age > 120) {
                            dobEl.setCustomValidity('Please enter a valid date of birth');
                            valid = false;
                        }
                    }
                }
            }
            if (acceptRegEl) {
                acceptRegEl.setCustomValidity('');
                if (!acceptRegEl.checked) {
                    acceptRegEl.setCustomValidity('Please accept the club regulations to continue');
                    valid = false;
                }
            }
            return valid;
        }

        // Submission Logic
        document.getElementById('adminRegForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            validateMembershipForm();
            if (!form.reportValidity()) return;

            // Check if signature is empty (basic check)
            const blank = document.createElement('canvas');
            blank.width = canvas.width;
            blank.height = canvas.height;
            if (canvas.toDataURL() === blank.toDataURL()) {
                alert('Please provide a signature for authorization.');
                return;
            }

            const btn = document.getElementById('submitBtn');
            btn.textContent = 'Enrolling...';
            btn.disabled = true;

            const userData = {
                name: document.getElementById('fullName').value,
                address: document.getElementById('address').value,
                primaryNo: document.getElementById('primaryNo').value,
                secondaryNo: document.getElementById('secondaryNo').value,
                email: document.getElementById('email').value,
                dob: document.getElementById('dob').value,
                signature: canvas.toDataURL('image/png'),
                regulationsAccepted: true
            };

            try {
                const response = await fetch('/api/register-user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(userData)
                });

                if (response.ok) {
                    alert('Registration Successful! Welcome to the team.');
                    location.reload();
                } else {
                    alert('Submission failed. Please check your connection.');
                }
            } catch (err) {
                console.error(err);
                alert('A network error occurred.');
            } finally {
                btn.textContent = 'Complete Registration';
                btn.disabled = false;
            }
        });
    </script>
</body>

</html>