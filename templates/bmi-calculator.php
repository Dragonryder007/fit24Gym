<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require __DIR__ . '/../includes/seo-head.php'; ?>
    <?php require __DIR__ . '/../includes/favicon-links.php'; ?>
    <?php require __DIR__ . '/../includes/gtag.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700&family=Bebas+Neue&family=Oswald:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= h_asset('/css/index.css') ?>">
    <link rel="stylesheet" href="<?= h_asset('/css/style.css') ?>">
    <link rel="stylesheet" href="<?= h_asset('/css/responsive.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .bmi-page-hero {
            padding: 160px 60px 40px;
            background: linear-gradient(to bottom, #111, var(--black));
            text-align: center;
        }

        .bmi-section {
            padding-top: 40px !important;
            padding-bottom: 20px !important;
        }

        .pricing-header-compact {
            padding: 40px 60px 0 !important;
        }

        .footer-compact {
            padding-top: 20px !important;
        }

        .unit-selector .gender-btn { font-size: 0.95rem; }
        @media (max-width: 480px) {
            .unit-selector .gender-btn { font-size: 0.85rem; padding: 12px 8px; }
        }
    </style>
</head>

<body>

    <!-- Bootstrap responsive navbar (same as index page) -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-fit24" id="navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="/"><img src="/img/logo.png" alt="FIT24 Logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav" role="navigation" aria-label="Main navigation">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center" role="list">
                    <li class="nav-item"><a class="nav-link" href="/#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#classes">Fitness</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#gallery">Facilities</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#trainers">Trainers</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#pricing">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/bmi-calculator.php">BMI Calculator</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#contact">Contact Us</a></li>
                </ul>
                <div id="authActions" class="ms-lg-3">
                    <!-- Auth actions will be injected here -->
                </div>
                <div id="userProfile" class="ms-lg-3">
                    <span id="userNameDisplay">John Doe</span>
                    <button type="button" class="btn btn-link p-0 text-decoration-none" onclick="alert('Logout clicked')">Logout</button>
                </div>
            </div>
        </div>
    </nav>

    <section class="bmi-page-hero">
        <div class="section-label reveal">Fitness Tools</div>
        <h2 class="section-title reveal">TRACK YOUR<br /><span style="color: var(--red);">PROGRESS</span></h2>
        <p class="reveal" style="max-width: 600px; margin: 24px auto; color: var(--muted);">Use our advanced BMI
            calculator to understand your body composition and get personalized fitness package recommendations.</p>
    </section>

    <!-- BMI CALCULATOR SECTION -->
    <section id="bmi" class="bmi-section" style="background: var(--black);">
        <div class="container">
            <div class="bmi-header-group">
                <div class="bmi-icon-badge">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>BMI</span>
                </div>
                <h2 class="bmi-title">BMI Calculator</h2>
            </div>

            <div class="bmi-card-wrapper">
                <div class="bmi-form-side">
                    <form id="bmiFormStatic">
                        <div class="field-group">
                            <label class="field-label">Gender</label>
                            <div class="gender-selector">
                                <button type="button" class="gender-btn active" id="genderMale">
                                    <i class="fa-solid fa-mars"></i> Male
                                </button>
                                <button type="button" class="gender-btn" id="genderFemale">
                                    <i class="fa-solid fa-venus"></i> Female
                                </button>
                            </div>
                        </div>

                        <div class="field-group">
                            <label class="field-label">Units</label>
                            <div class="gender-selector unit-selector">
                                <button type="button" class="gender-btn active" id="unitMetric" title="Height in cm, Weight in kg">
                                    <i class="fa-solid fa-ruler"></i> <span class="unit-btn-text">cm & kg</span>
                                </button>
                                <button type="button" class="gender-btn" id="unitImperial" title="Height in ft & in, Weight in lbs">
                                    <i class="fa-solid fa-weight-hanging"></i> <span class="unit-btn-text">ft & lbs</span>
                                </button>
                            </div>
                        </div>

                        <div class="field-group">
                            <label class="field-label">Age</label>
                            <div class="input-box">
                                <input type="number" id="bmiAge" value="30">
                                <span class="box-unit">years</span>
                            </div>
                        </div>

                        <div class="field-row">
                            <div class="field-group">
                                <label class="field-label" id="heightLabel">Height</label>
                                <div id="heightInputArea">
                                    <div class="input-box combined">
                                        <input class="small-in" id="heightCm" value="175">
                                        <span class="inner-unit unit-label">cm</span>
                                    </div>
                                </div>
                            </div>
                            <div class="field-group">
                                <label class="field-label">Weight</label>
                                <div class="input-box">
                                    <input id="bmiWeightStatic" value="80">
                                    <span class="box-unit unit-label" id="weightUnitLabel">kg</span>
                                </div>
                            </div>
                        </div>

                        <div class="bmi-form-footer" style="justify-content: flex-end;">
                            <button type="submit" class="action-calculate">Calculate</button>
                        </div>
                    </form>
                </div>

                <div class="bmi-result-side">
                    <div class="result-tag">BODY MASS INDEX</div>
                    <div class="result-main">
                        <div class="meter-scale-labels">
                            <span>Underweight</span>
                            <span>Normal</span>
                            <span>Overweight</span>
                            <span>Obesity</span>
                        </div>
                        <div class="meter-line-container">
                            <div class="scale-pointer" id="scalePointer" style="left: 48.5%"></div>
                        </div>

                        <table class="analysis-table">
                            <tbody>
                                <tr>
                                    <td>Body Mass Index (BMI)</td>
                                    <td><strong id="outBmi">24.2 kg/m²</strong></td>
                                </tr>
                                <tr>
                                    <td>BMI Category</td>
                                    <td id="outCategory">Healthy weight</td>
                                </tr>
                                <tr>
                                    <td>Healthy BMI range</td>
                                    <td id="outRange">18.5 kg/m² - 25 kg/m²</td>
                                </tr>
                                <tr>
                                    <td>Healthy weight for the height</td>
                                    <td id="outHealthyWeight">135.1 lbs - 182.6 lbs</td>
                                </tr>
                                <tr>
                                    <td>Gain to reach a BMI of 18.5 kg/m²</td>
                                    <td id="outGain">-</td>
                                </tr>
                                <tr>
                                    <td>Lose to reach a BMI of 25 kg/m²</td>
                                    <td id="outLose">-</td>
                                </tr>
                                <tr>
                                    <td>Ponderal Index</td>
                                    <td id="outPonderal">13.27 kg/m³</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING SECTION (elite cards — same as homepage) -->
    <section id="pricing" class="pricing pricing--elite"
        style="background: #000; border-top: 1px solid rgba(253,224,71,0.12);">
        <div class="pricing-header-compact">
            <div class="section-label reveal">Recommended memberships</div>
            <h2 class="section-title reveal">SELECT YOUR<br /><span style="color: var(--red);">PLAN</span></h2>
        </div>
        <div style="padding: 0 24px 32px;">
            <div class="pricing-grid-elite reveal">
                <article class="pricing-card-elite" id="package-1">
                    <div class="pricing-card-elite__duration">1 month</div>
                    <div class="pricing-card-elite__name">Monthly package</div>
                    <div class="pricing-card-elite__price">₹3,000</div>
                    <ul class="pricing-card-elite__features">
                        <li>Gym floor access</li>
                        <li>Equipment &amp; facilities</li>
                        <li>Locker access</li>
                    </ul>
                    <button type="button" class="pricing-card-elite__cta" onclick="openChatWithPlan('1 Month Gym — ₹3,000')">Get started</button>
                </article>
                <article class="pricing-card-elite" id="package-3">
                    <div class="pricing-card-elite__duration">3 months</div>
                    <div class="pricing-card-elite__name">Quarterly package</div>
                    <div class="pricing-card-elite__price">₹7,000</div>
                    <ul class="pricing-card-elite__features">
                        <li>Gym floor access</li>
                        <li>Equipment &amp; facilities</li>
                        <li>Locker access</li>
                    </ul>
                    <button type="button" class="pricing-card-elite__cta" onclick="openChatWithPlan('3 Month Gym — ₹7,000')">Get started</button>
                </article>
                <article class="pricing-card-elite" id="package-6">
                    <div class="pricing-card-elite__duration">6 months</div>
                    <div class="pricing-card-elite__name">6-month package</div>
                    <div class="pricing-card-elite__price">₹10,000</div>
                    <ul class="pricing-card-elite__features">
                        <li>Gym floor access</li>
                        <li>Equipment &amp; facilities</li>
                        <li>Locker access</li>
                    </ul>
                    <button type="button" class="pricing-card-elite__cta" onclick="openChatWithPlan('6 Month Gym — ₹10,000')">Get started</button>
                </article>
                <article class="pricing-card-elite" id="package-12">
                    <div class="pricing-card-elite__duration">12 months</div>
                    <div class="pricing-card-elite__name">Annual package</div>
                    <div class="pricing-card-elite__price">₹13,999</div>
                    <ul class="pricing-card-elite__features">
                        <li>Gym floor access</li>
                        <li>Equipment &amp; facilities</li>
                        <li>Locker access</li>
                    </ul>
                    <button type="button" class="pricing-card-elite__cta" onclick="openChatWithPlan('12 Month Gym — ₹13,999')">Get started</button>
                </article>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-compact">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="/" class="logo"><img src="/img/logo.png" alt="FIT24 Logo"
                        style="height: 70px; width: auto;"></a>
                <p>Elite fitness for everyone. No limits, no excuses.</p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 FIT24. All rights reserved.</span>
        </div>
    </footer>

    <!-- WhatsApp Form Panel (same design as index page) -->
    <div class="wa-overlay" id="waOverlay" aria-hidden="true" onclick="toggleChat()"></div>
    <div class="chat-window" id="chatWindow" role="dialog" aria-label="Connect via WhatsApp"
        style="opacity: 0; pointer-events: none; transform: translateY(20px);">
        <div class="chat-window__inner">
            <header class="chat-window__header">
                <span class="chat-window__icon"><i class="fa-brands fa-whatsapp"></i></span>
                <div>
                    <h3 class="chat-window__title">Connect with FIT24</h3>
                    <p class="chat-window__subtitle">Share your details and we'll reach out on WhatsApp.</p>
                </div>
            </header>
            <div id="enquirySuccess" class="chat-window__success" style="display: none;">
                <p class="chat-window__success-title">Thank you!</p>
                <p class="chat-window__success-text">Redirecting to WhatsApp...</p>
            </div>
            <form id="whatsappForm" class="wa-form">
                <label class="wa-form__label">Full Name</label>
                <input type="text" id="waName" class="wa-form__input" required placeholder="Your name" autocomplete="name">
                <label class="wa-form__label">Email</label>
                <input type="email" id="waEmail" class="wa-form__input" required placeholder="your@email.com" autocomplete="email">
                <label class="wa-form__label">Contact Number</label>
                <input type="tel" id="waPhone" class="wa-form__input" required placeholder="10-digit number" autocomplete="tel">
                <button type="submit" class="wa-form__submit">Submit & Chat on WhatsApp</button>
            </form>
        </div>
    </div>
    <button id="chatToggle" onclick="toggleChat()" aria-label="Toggle WhatsApp Chat" class="chat-toggle">
        <i class="fa-brands fa-whatsapp" id="chatIcon"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous" defer></script>
    <script src="<?= h_asset('/js/main.js') ?>" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let currentGender = 'male';
            let unitSystem = 'metric';
            const heightInputArea = document.getElementById('heightInputArea');
            const weightInput = document.getElementById('bmiWeightStatic');
            const weightUnitLabel = document.getElementById('weightUnitLabel');
            const genderMale = document.getElementById('genderMale');
            const genderFemale = document.getElementById('genderFemale');
            const unitMetric = document.getElementById('unitMetric');
            const unitImperial = document.getElementById('unitImperial');

            if (genderMale && genderFemale) {
                genderMale.addEventListener('click', function () {
                    currentGender = 'male';
                    genderMale.classList.add('active');
                    genderFemale.classList.remove('active');
                });
                genderFemale.addEventListener('click', function () {
                    currentGender = 'female';
                    genderFemale.classList.add('active');
                    genderMale.classList.remove('active');
                });
            }

            function getHeightMeters() {
                if (unitSystem === 'metric') {
                    const cm = parseFloat(document.getElementById('heightCm').value) || 0;
                    return cm / 100;
                } else {
                    const ft = parseFloat(document.getElementById('heightFt').value) || 0;
                    const inVal = parseFloat(document.getElementById('heightIn').value) || 0;
                    return ((ft * 12) + inVal) * 0.0254;
                }
            }

            function getWeightKg() {
                const val = parseFloat(weightInput.value) || 0;
                return unitSystem === 'metric' ? val : val * 0.453592;
            }

            function updateUnitUI() {
                if (unitSystem === 'metric') {
                    unitMetric.classList.add('active');
                    unitImperial.classList.remove('active');
                    let cm = 175;
                    if (document.getElementById('heightFt')) {
                        const ft = parseFloat(document.getElementById('heightFt').value) || 5;
                        const inVal = parseFloat(document.getElementById('heightIn').value) || 11;
                        cm = Math.round(((ft * 12) + inVal) * 2.54);
                    }
                    heightInputArea.innerHTML = '<div class="input-box combined"><input class="small-in" id="heightCm" value="' + cm + '" style="width: 100%;"><span class="inner-unit unit-label">cm</span></div>';
                    if (weightUnitLabel && weightUnitLabel.textContent === 'lbs') {
                        weightInput.value = (parseFloat(weightInput.value) * 0.453592).toFixed(1);
                    }
                    if (weightUnitLabel) weightUnitLabel.textContent = 'kg';
                } else {
                    unitImperial.classList.add('active');
                    unitMetric.classList.remove('active');
                    let ft = 5, inVal = 11;
                    if (document.getElementById('heightCm')) {
                        const cm = parseFloat(document.getElementById('heightCm').value) || 175;
                        const totalIn = cm / 2.54;
                        ft = Math.floor(totalIn / 12);
                        inVal = (totalIn % 12).toFixed(1);
                    }
                    heightInputArea.innerHTML = '<div class="input-box combined"><input class="small-in" id="heightFt" value="' + ft + '"><span class="inner-unit unit-label">ft</span><input class="small-in" id="heightIn" value="' + inVal + '"><span class="inner-unit unit-label">in</span></div>';
                    if (weightUnitLabel && weightUnitLabel.textContent === 'kg') {
                        weightInput.value = (parseFloat(weightInput.value) / 0.453592).toFixed(1);
                    }
                    if (weightUnitLabel) weightUnitLabel.textContent = 'lbs';
                }
            }

            if (unitMetric && unitImperial) {
                unitMetric.addEventListener('click', function () {
                    if (unitSystem === 'imperial') {
                        unitSystem = 'metric';
                        updateUnitUI();
                    }
                });
                unitImperial.addEventListener('click', function () {
                    if (unitSystem === 'metric') {
                        unitSystem = 'imperial';
                        updateUnitUI();
                    }
                });
            }

            const bmiForm = document.getElementById('bmiFormStatic');
            if (!bmiForm) return;
            bmiForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const hMeters = getHeightMeters();
                const wKgs = getWeightKg();

                if (hMeters > 0 && wKgs > 0) {
                    const bmi = (wKgs / (hMeters * hMeters)).toFixed(1);
                    let category = '';
                    if (bmi < 18.5) category = 'Underweight';
                    else if (bmi < 25) category = 'Healthy weight';
                    else if (bmi < 30) category = 'Overweight';
                    else category = 'Obesity';

                    document.getElementById('outBmi').innerText = bmi + ' kg/m²';
                    document.getElementById('outCategory').innerText = category;

                    const minW = 18.5 * hMeters * hMeters;
                    const maxW = 25 * hMeters * hMeters;
                    document.getElementById('outRange').innerText = '18.5 kg/m² - 25 kg/m²';
                    if (unitSystem === 'metric') {
                        document.getElementById('outHealthyWeight').innerText = minW.toFixed(1) + ' kg - ' + maxW.toFixed(1) + ' kg';
                    } else {
                        document.getElementById('outHealthyWeight').innerText = (minW / 0.453592).toFixed(1) + ' lbs - ' + (maxW / 0.453592).toFixed(1) + ' lbs';
                    }

                    const gain18 = 18.5 * hMeters * hMeters - wKgs;
                    const lose25 = wKgs - 25 * hMeters * hMeters;
                    if (gain18 > 0) {
                        document.getElementById('outGain').innerText = unitSystem === 'metric' ? (gain18.toFixed(1) + ' kg') : (gain18 / 0.453592).toFixed(1) + ' lbs';
                    } else {
                        document.getElementById('outGain').innerText = '-';
                    }
                    if (lose25 > 0) {
                        document.getElementById('outLose').innerText = unitSystem === 'metric' ? (lose25.toFixed(1) + ' kg') : (lose25 / 0.453592).toFixed(1) + ' lbs';
                    } else {
                        document.getElementById('outLose').innerText = '-';
                    }

                    const ponderal = (wKgs / (hMeters * hMeters * hMeters)).toFixed(2);
                    document.getElementById('outPonderal').innerText = ponderal + ' kg/m³';

                    const percent = Math.min(Math.max((bmi - 15) * (100 / 25), 0), 100);
                    document.getElementById('scalePointer').style.left = percent + '%';

                    document.querySelectorAll('#pricing [id^="package-"]').forEach(function (c) { c.classList.remove('recommended-plan'); });
                    let pkg = 'package-1';
                    if (bmi >= 18.5 && bmi <= 24.5) pkg = 'package-1';
                    else if (bmi < 18.5) {
                        if (bmi >= 16.5) pkg = 'package-3';
                        else if (bmi >= 14.5) pkg = 'package-6';
                        else pkg = 'package-12';
                    } else {
                        if (bmi <= 27) pkg = 'package-3';
                        else if (bmi <= 29) pkg = 'package-6';
                        else pkg = 'package-12';
                    }
                    var pkgEl = document.getElementById(pkg);
                    if (pkgEl) {
                        pkgEl.classList.add('recommended-plan');
                        pkgEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        });

        // toggleChat and openChatWithPlan are provided by main.js
    </script>
</body>

</html>