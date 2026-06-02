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
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@500;600;700&family=Oswald:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS (use /bootstrap/css/bootstrap.min.css for local) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= h_asset('/css/style.css') ?>">
    <link rel="stylesheet" href="<?= h_asset('/css/responsive.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <!-- Bootstrap responsive navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-fit24" id="navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="/"><img src="/img/logo.png" alt="FIT24 Logo" width="140" height="42" fetchpriority="high"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav" role="navigation" aria-label="Main navigation">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center" role="list">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#classes">Fitness</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Facilities</a></li>
                    <li class="nav-item"><a class="nav-link" href="#trainers">Trainers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link" href="/bmi-calculator.php">BMI Calculator</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact Us</a></li>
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

    <!-- MODALS -->
    <div class="modal-overlay" id="loginModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModals()">×</button>
            <div class="modal-title">ACCESS PORTAL</div>
            <div id="loginError" class="error-msg">Invalid email or password</div>
            <form id="loginForm" onsubmit="event.preventDefault();">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="loginEmail" required placeholder="Enter your email" />
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="loginPassword" required placeholder="Enter your password" />
                </div>
                <button type="submit" class="modal-btn">Sign In</button>
            </form>
            <div class="modal-switch">
                New to FIT24? <button type="button" onclick="switchModal('registerModal')">Create Account</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="registerModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModals()">×</button>
            <div class="modal-title">JOIN THE ELITE</div>
            <div id="registerError" class="error-msg">Email already registered</div>
            <form id="registerForm" onsubmit="event.preventDefault();">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="regName" required placeholder="Enter your full name" />
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="regEmail" required placeholder="Enter your email" />
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="regPassword" required placeholder="Create a password" />
                </div>
                <button type="submit" class="modal-btn">Register</button>
            </form>
            <div class="modal-switch">
                Already a member? <button type="button" onclick="switchModal('loginModal')">Sign In</button>
            </div>
        </div>
    </div>

    <!-- HERO (Bootstrap grid + responsive) -->
    <section class="hero">
        <video class="hero-video-bg" autoplay loop muted playsinline poster="/img/about-facility.png">
            <source src="/video/video.mp4" type="video/mp4">
        </video>
        <div class="hero-bg" aria-hidden="true"></div>
        <div class="ticker" aria-hidden="true">FIT24</div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row">
                <div class="col-12 col-lg-10 col-xl-8">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            TRAIN<br />
                            <span class="outline">WITHOUT</span><br />
                            <span class="red">LIMITS</span>
                        </h1>
                        <p class="hero-sub">Elite fitness facility built for those who refuse to settle. World-class equipment,
                            expert coaching, zero excuses.</p>
                        <div class="hero-actions">
                            <a href="#pricing" class="btn-primary">Start Free Trial</a>
                            <a href="#classes" class="btn-ghost">Explore Classes &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-hint">
            <div class="scroll-line"></div>
            Scroll
        </div>
    </section>

    <!-- MARQUEE -->
    <div class="marquee-wrap">
        <div class="marquee-track">
            <span>TRANSFORMATION</span><span class="dot">✦</span>
            <span>S&amp;C</span><span class="dot">✦</span>
            <span>FAT LOSS</span><span class="dot">✦</span>
            <span>MUSCLE GAIN</span><span class="dot">✦</span>
            <span>EXPERIENCE EXCELLENCE</span><span class="dot">✦</span>
            <span>TRANSFORMATION</span><span class="dot">✦</span>
            <span>S&amp;C</span><span class="dot">✦</span>
            <span>FAT LOSS</span><span class="dot">✦</span>
            <span>MUSCLE GAIN</span><span class="dot">✦</span>
            <span>EXPERIENCE EXCELLENCE</span><span class="dot">✦</span>
        </div>
    </div>

    <!-- ABOUT -->
    <section id="about" style="padding: 120px 60px;">
        <div class="about reveal">
            <div class="about-visual">
                <div class="about-visual-inner about-visual-inner--facility" role="img" aria-label="FIT24 reception with backlit Fit24 logo, desk, and spin bikes"></div>
                <div class="about-badge">
                    <div class="about-badge-num">2019</div>
                    <div class="about-badge-text">Est. in the city</div>
                </div>
            </div>
            <div class="about-text">
                <div class="section-label">About FIT24</div>
                <h2 class="section-title">MORE THAN<br />A <span style="color: var(--red);">GYM</span></h2>
                <p>FIT24 was built on a simple belief — that access to elite training shouldn't be a privilege. We
                    created a space where beginners and professionals train side by side, fueled by the same fire.</p>
                <p>From cutting-edge equipment to world-class coaches, every detail is engineered to unlock your best
                    performance — day or night.</p>
            </div>
        </div>
    </section>

    <!-- CLASSES — premium program grid (dark / gold, real floor photos) -->
    <section class="classes-section classes-section--photo classes-section--premium" style="padding: 0;" aria-labelledby="classes-heading">
        <div class="classes-section__head classes-section__head--premium" style="padding: 80px 60px 48px;">
            <div class="section-label reveal">Our Programs</div>
            <h2 id="classes-heading" class="section-title reveal">FIND YOUR<br /><span class="classes-section__accent">DISCIPLINE</span></h2>
        </div>
        <!-- #classes: hash target sits at grid top so Fitness / Explore scrolls to cards, not the heading -->
        <div id="classes" class="classes-scroll-anchor" tabindex="-1" aria-hidden="true"></div>
        <div class="classes-grid reveal classes-grid--four classes-grid--premium">
            <article class="class-card" aria-label="Transformation program">
                <div class="class-card-bg"></div>
                <div class="class-card-pattern"></div>
                <div class="class-card-content">
                    <div class="class-card-icon" aria-hidden="true"><i class="fa-solid fa-arrows-rotate"></i></div>
                    <div class="class-tag">Results</div>
                    <h3 class="class-name">Transformation</h3>
                    <p class="class-desc">Structured coaching to reshape habits, confidence, and performance.</p>
                </div>
                <div class="class-hover" role="button" tabindex="0" onclick="openChatWithPlan('Transformation')">BOOK NOW &rarr;</div>
            </article>
            <article class="class-card" aria-label="Strength and conditioning program">
                <div class="class-card-bg"></div>
                <div class="class-card-pattern"></div>
                <div class="class-card-content">
                    <div class="class-card-icon" aria-hidden="true"><i class="fa-solid fa-dumbbell"></i></div>
                    <div class="class-tag">Performance</div>
                    <h3 class="class-name">S&amp;C</h3>
                    <p class="class-desc">Strength and conditioning built for real-world power and durability.</p>
                </div>
                <div class="class-hover" role="button" tabindex="0" onclick='openChatWithPlan("S&amp;C")'>BOOK NOW &rarr;</div>
            </article>
            <article class="class-card" aria-label="Fat loss program">
                <div class="class-card-bg"></div>
                <div class="class-card-pattern"></div>
                <div class="class-card-content">
                    <div class="class-card-icon" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></div>
                    <div class="class-tag">Body comp</div>
                    <h3 class="class-name">Fat Loss</h3>
                    <p class="class-desc">Sustainable training and guidance focused on dropping fat, not muscle.</p>
                </div>
                <div class="class-hover" role="button" tabindex="0" onclick="openChatWithPlan('Fat Loss')">BOOK NOW &rarr;</div>
            </article>
            <article class="class-card" aria-label="Muscle gain program">
                <div class="class-card-bg"></div>
                <div class="class-card-pattern"></div>
                <div class="class-card-content">
                    <div class="class-card-icon" aria-hidden="true"><i class="fa-solid fa-hand-fist"></i></div>
                    <div class="class-tag">Hypertrophy</div>
                    <h3 class="class-name">Muscle Gain</h3>
                    <p class="class-desc">Progressive overload and programming to build size and strength.</p>
                </div>
                <div class="class-hover" role="button" tabindex="0" onclick="openChatWithPlan('Muscle Gain')">BOOK NOW &rarr;</div>
            </article>
        </div>
    </section>

    <!-- PRICING (elite card layout — reference design) -->
    <section id="pricing" class="pricing pricing--elite">
        <div class="pricing-body reveal pricing-body--elite">
            <h2 class="pricing-heading-main reveal">MEMBERSHIP</h2>

            <h3 class="pricing-heading-tier">Gym membership</h3>
            <div class="pricing-grid-elite reveal">
                <article class="pricing-card-elite">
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
                <article class="pricing-card-elite">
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
                <article class="pricing-card-elite">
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
                <article class="pricing-card-elite">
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

            <h3 class="pricing-heading-tier">Personal training</h3>
            <p class="pricing-card-elite__duration" style="margin: -12px auto 20px; text-align: center;">12 sessions</p>
            <div class="pricing-grid-elite pricing-grid-elite--pair reveal">
                <article class="pricing-card-elite">
                    <div class="pricing-card-elite__duration">One-on-one</div>
                    <div class="pricing-card-elite__name">Level 1</div>
                    <div class="pricing-card-elite__price">₹11,999</div>
                    <ul class="pricing-card-elite__features">
                        <li>12 PT sessions</li>
                        <li>Dedicated coach</li>
                        <li>Structured programming</li>
                    </ul>
                    <button type="button" class="pricing-card-elite__cta" onclick="openChatWithPlan('Personal Training Level 1 — 12 sessions — ₹11,999')">Get started</button>
                </article>
                <article class="pricing-card-elite">
                    <div class="pricing-card-elite__duration">One-on-one</div>
                    <div class="pricing-card-elite__name">Level 2</div>
                    <div class="pricing-card-elite__price">₹14,999</div>
                    <ul class="pricing-card-elite__features">
                        <li>12 PT sessions</li>
                        <li>Dedicated coach</li>
                        <li>Structured programming</li>
                    </ul>
                    <button type="button" class="pricing-card-elite__cta" onclick="openChatWithPlan('Personal Training Level 2 — 12 sessions — ₹14,999')">Get started</button>
                </article>
            </div>

            <h3 class="pricing-heading-tier">Couple training</h3>
            <p class="pricing-card-elite__duration" style="margin: -12px auto 20px; text-align: center;">12 sessions</p>
            <div class="pricing-grid-elite pricing-grid-elite--pair reveal">
                <article class="pricing-card-elite">
                    <div class="pricing-card-elite__duration">Train together</div>
                    <div class="pricing-card-elite__name">Level 1</div>
                    <div class="pricing-card-elite__price">₹17,999</div>
                    <ul class="pricing-card-elite__features">
                        <li>12 sessions (pair)</li>
                        <li>Shared coaching</li>
                        <li>Partner-friendly schedule</li>
                    </ul>
                    <button type="button" class="pricing-card-elite__cta" onclick="openChatWithPlan('Couple Training Level 1 — 12 sessions — ₹17,999')">Get started</button>
                </article>
                <article class="pricing-card-elite">
                    <div class="pricing-card-elite__duration">Train together</div>
                    <div class="pricing-card-elite__name">Level 2</div>
                    <div class="pricing-card-elite__price">₹21,999</div>
                    <ul class="pricing-card-elite__features">
                        <li>12 sessions (pair)</li>
                        <li>Shared coaching</li>
                        <li>Partner-friendly schedule</li>
                    </ul>
                    <button type="button" class="pricing-card-elite__cta" onclick="openChatWithPlan('Couple Training Level 2 — 12 sessions — ₹21,999')">Get started</button>
                </article>
            </div>
        </div>
    </section>


    <!-- BMI CTA SECTION -->
    <section id="bmi" class="bmi-cta bmi-cta--compact">
        <div class="container reveal">
            <div class="bmi-icon-badge" style="margin: 0 auto 24px;">
                <i class="fa-solid fa-gauge-high"></i>
                <span>BMI TOOL</span>
            </div>
            <h2 class="section-title">CHECK YOUR<br /><span style="color: var(--red);">BODY METRICS</span></h2>
            <p style="max-width: 600px; margin: 24px auto; color: var(--muted);">Track your progress with our advanced
                BMI calculator and get expert recommendations on which fitness program fits your goals.</p>
            <a href="/bmi-calculator.php" class="btn-primary" style="margin-top: 24px; display: inline-block;">Open BMI
                Calculator</a>
        </div>
    </section>



    <!-- TRANSFORMATIONS CAROUSEL — same card shell as “Leaders in Fitness” (photo + trainer-info strip) -->
    <section class="trainers-section transformations-section" aria-labelledby="transformations-heading">
        <div class="trainers-container" style="padding: 0 60px;">
            <header class="trainers-section__head">
                <div class="section-label reveal">REAL RESULTS</div>
                <h2 id="transformations-heading" class="section-title reveal trainers-section__title">OUR SUCCESS<br /><span class="trainers-section__accent">STORIES</span></h2>
            </header>
            <div id="transformations" class="trainers-scroll-anchor" tabindex="-1" aria-hidden="true"></div>
            <div class="trainers-wrapper reveal">
                <div class="trainers-grid" id="transformationsGrid">
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation1.jpg');" role="img" aria-label="Transformation 1"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation2.jpg');" role="img" aria-label="Transformation 2"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation3.jpg');" role="img" aria-label="Transformation 3"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation4.jpg');" role="img" aria-label="Transformation 4"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation6.jpg');" role="img" aria-label="Transformation 6"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation7.jpg');" role="img" aria-label="Transformation 7"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation8.jpg');" role="img" aria-label="Transformation 8"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation9.jpg');" role="img" aria-label="Transformation 9"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/transformation10.jpg');" role="img" aria-label="Transformation 10"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Results</h3>
                            <p class="trainer-tagline">Before &amp; after</p>
                        </div>
                    </article>
                </div>
            </div>
            <div class="trainers-dots" id="transformationsDots" aria-label="Transformations carousel position"></div>
        </div>
    </section>

    <!-- TRAINERS CAROUSEL -->
    <section class="trainers-section" aria-labelledby="trainers-heading">
        <div class="trainers-container" style="padding: 0 60px;">
            <header class="trainers-section__head">
                <div class="section-label reveal">OUR EXPERTS</div>
                <h2 id="trainers-heading" class="section-title reveal trainers-section__title">LEADERS IN<br /><span class="trainers-section__accent">FITNESS</span></h2>
            </header>
            <!-- #trainers: hash target at carousel so nav scrolls to cards, not the heading -->
            <div id="trainers" class="trainers-scroll-anchor" tabindex="-1" aria-hidden="true"></div>
            <div class="trainers-wrapper reveal">
                <div class="trainers-grid" id="trainersGrid">
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/trainer2.jpg');" role="img" aria-label="Sanjay, Personal trainer"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Sanjay</h3>
                            <p class="trainer-tagline">Personal trainer</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/trainer1.jpg');" role="img" aria-label="Divya, Member coordinator"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Divya</h3>
                            <p class="trainer-tagline">Member coordinator</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/trainer3.jpg');" role="img" aria-label="Syed Junaid, Personal trainer"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Syed Junaid</h3>
                            <p class="trainer-tagline">Personal trainer</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/trainer4.jpg');" role="img" aria-label="Arjun, Personal trainer"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Arjun</h3>
                            <p class="trainer-tagline">Personal trainer</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/trainer5.jpg');" role="img" aria-label="Bramesh, Personal trainer"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Bramesh</h3>
                            <p class="trainer-tagline">Personal trainer</p>
                        </div>
                    </article>
                    <article class="trainer-card">
                        <div class="trainer-img" style="background-image: url('/img/trainer6.jpg');" role="img" aria-label="Nikhil B, Personal trainer"></div>
                        <div class="trainer-info">
                            <h3 class="trainer-name">Nikhil B</h3>
                            <p class="trainer-tagline">Personal trainer</p>
                        </div>
                    </article>
                </div>
            </div>
            <div class="trainers-dots" id="trainersDots" aria-label="Trainer carousel position"></div>
        </div>
    </section>

    <!-- THE ARENA GALLERY CAROUSEL -->
    <section class="arena-section reveal" aria-labelledby="gallery-heading">
        <div class="arena-header">
            <div class="header-content">
                <span class="section-label">Gallery</span>
                <h2 id="gallery-heading" class="section-title">THE <span class="red">ARENA</span></h2>
            </div>
        </div>
        <!-- #gallery: hash target at carousel so Facilities scrolls to images, not the heading -->
        <div id="gallery" class="arena-scroll-anchor" tabindex="-1" aria-hidden="true"></div>
        <div class="arena-carousel-wrapper">
            <button type="button" class="arena-nav-btn arena-nav-btn--side arena-nav-btn--prev" id="galleryPrev" aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="arena-nav-btn arena-nav-btn--side arena-nav-btn--next" id="galleryNext" aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
            <div id="galleryGrid" class="arena-carousel" role="region" aria-label="Gallery carousel">
                <!-- Dynamically loaded -->
            </div>
            <div class="arena-nav-bottom">
                <button type="button" class="arena-nav-btn arena-nav-btn--bottom" id="galleryPrevBottom" aria-label="Previous image"><i class="fas fa-chevron-left"></i> Prev</button>
                <button type="button" class="arena-nav-btn arena-nav-btn--bottom" id="galleryNextBottom" aria-label="Next image">Next <i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- Gallery fullscreen lightbox -->
    <div id="galleryLightbox" class="gallery-lightbox" role="dialog" aria-modal="true" aria-label="Image lightbox" hidden>
        <button type="button" class="gallery-lightbox__close" id="lightboxClose" aria-label="Close"><i class="fas fa-times"></i></button>
        <button type="button" class="gallery-lightbox__nav gallery-lightbox__nav--prev" id="lightboxPrev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
        <button type="button" class="gallery-lightbox__nav gallery-lightbox__nav--next" id="lightboxNext" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
        <div class="gallery-lightbox__content">
            <img id="lightboxImg" src="" alt="Gallery image" />
        </div>
    </div>

    <!-- TESTIMONIALS - Modern Carousel -->
    <section id="testimonials" class="testi-section">
        <h2 class="testi-section-title reveal">What Our Members Say</h2>
        <div class="testi-rating-summary reveal">
            <span class="testi-google-logo" aria-label="Google"><svg viewBox="0 0 24 24" width="32" height="32"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg></span>
            <span class="testi-rating-text">4.8 / 5 Google Rating</span>
            <span class="testi-rating-label">120+ Reviews</span>
        </div>
        <div class="testi-view-reviews-wrap">
            <a href="https://www.google.com/search?q=fit24+jpnagar#lrd=0x3bae1553d90b1605:0x241f0a3c847cb555,1,,,," target="_blank" rel="noopener noreferrer" class="testi-view-reviews">
            <span class="testi-view-reviews-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg></span>
            View All Google Reviews
            </a>
        </div>
        <div class="testi-carousel-wrapper reveal">
            <button type="button" class="testi-carousel-btn testi-carousel-btn--prev" id="testiPrev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="testi-carousel-btn testi-carousel-btn--next" id="testiNext" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            <div class="testi-carousel-track" id="testiCarousel">
                <div class="testi-card">
                    <div class="testi-card-quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p class="testi-card-name">Rahul Mehta</p>
                    <div class="testi-card-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-card-quote">The gym is well-equipped, spacious, and always kept clean. Hygienic and comfortable workout environment.</p>
                    <span class="testi-card-badge">Verified Member</span>
                </div>
                <div class="testi-card">
                    <div class="testi-card-quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p class="testi-card-name">Priya Sharma</p>
                    <div class="testi-card-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-card-quote">Trainers are exceptional, especially Arjun Sir. The overall vibe is great — nothing but good experiences.</p>
                    <span class="testi-card-badge">Verified Member</span>
                </div>
                <div class="testi-card">
                    <div class="testi-card-quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p class="testi-card-name">Arjun Nair</p>
                    <div class="testi-card-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-card-quote">My first gym experience and it's been amazing! Top-notch equipment, clean setup, and a super-positive vibe.</p>
                    <span class="testi-card-badge">New Member</span>
                </div>
                <div class="testi-card">
                    <div class="testi-card-quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p class="testi-card-name">Meera Krishnan</p>
                    <div class="testi-card-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-card-quote">5 months in and incredible transformation — physically and mentally. Best decision I made.</p>
                    <span class="testi-card-badge">5-Month Member</span>
                </div>
                <div class="testi-card">
                    <div class="testi-card-quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p class="testi-card-name">Sneha Kapoor</p>
                    <div class="testi-card-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-card-quote">Premium equipment, genuinely challenging classes. The community keeps you accountable.</p>
                    <span class="testi-card-badge">Verified Member</span>
                </div>
                <div class="testi-card">
                    <div class="testi-card-quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p class="testi-card-name">Rohan Desai</p>
                    <div class="testi-card-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-card-quote">Clean, modern, and motivating. Results within months. Highly recommend FIT24 JP Nagar.</p>
                    <span class="testi-card-badge">Verified Member</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="cta-bg"></div>
        <div class="section-label reveal">Take The First Step</div>
        <h2 class="section-title reveal" style="margin-bottom: 24px; color: var(--black);">READY TO COMMIT?</h2>
        <p class="cta-sub reveal">Join the elite. Start your fitness journey today and experience the difference.</p>
        <div class="cta-actions reveal">
            <a href="#pricing" class="btn-white">Membership</a>

        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" style="padding: 100px 60px; background: #0a0a0a;">
        <div style="text-align: center; margin-bottom: 60px;">
            <span
                style="font-size: 0.7rem; font-weight: 700; letter-spacing: 4px; text-transform: uppercase; color: var(--red); display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 16px;">
                <span style="display:inline-block; width:30px; height:2px; background:var(--red);"></span>
                Get In Touch
            </span>
            <h2
                style="font-family: 'Bebas Neue', sans-serif; font-size: clamp(3rem, 6vw, 5rem); letter-spacing: 2px; color: var(--white); line-height: 1;">
                CONTACT US</h2>
            <p style="color: var(--muted); margin-top: 16px; font-size: 1rem;">We're here for you — anytime, any day.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; max-width: 900px; margin: 0 auto;">

            <!-- Contact Card (Phone & Email) -->
            <div style="background: #fde047; border-radius: 16px; padding: 48px 36px; text-align: center; transition: all 0.3s; position: relative; overflow: hidden;"
                onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.2)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <h3
                    style="font-family: 'Bebas Neue', sans-serif; font-size: 1.4rem; letter-spacing: 3px; color: #000; margin-bottom: 32px;">
                    GET IN TOUCH</h3>
                <div style="display: flex; flex-direction: column; gap: 20px; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div
                            style="width: 44px; height: 44px; background: rgba(0,0,0,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-phone" style="font-size: 1rem; color: #000;"></i>
                        </div>
                        <a href="tel:+919743777871"
                            style="color: #000; text-decoration: none; font-size: 1.1rem; font-weight: 500; transition: opacity 0.2s;"
                            onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">+91 97437
                            77871</a>
                    </div>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div
                            style="width: 44px; height: 44px; background: rgba(0,0,0,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-envelope" style="font-size: 1rem; color: #000;"></i>
                        </div>
                        <a href="mailto:contact@fit24.fitness"
                            style="color: #000; text-decoration: none; font-size: 1.1rem; font-weight: 500; transition: opacity 0.2s;"
                            onmouseover="this.style.opacity='0.7'"
                            onmouseout="this.style.opacity='1'">contact@fit24.fitness</a>
                    </div>
                </div>
            </div>

            <!-- Address Card (clickable -> Google Maps) -->
            <a href="https://www.google.com/maps/place/Fit24+India+-+Best+gym+in+JP+Nagar/@12.9109078,77.5783034,849m/data=!3m1!1e3!4m10!1m2!2m1!1sVishnu+Tower+3rd+Floor+Above+Girias+1st+Phase+JP+Nagar+Bengaluru+Karnataka+560078!3m6!1s0x3bae1553d90b1605:0x241f0a3c847cb555!8m2!3d12.9109107!4d77.5809062!15sClFWaXNobnUgVG93ZXIgM3JkIEZsb29yIEFib3ZlIEdpcmlhcyAxc3QgUGhhc2UgSlAgTmFnYXIgQmVuZ2FsdXJ1IEthcm5hdGFrYSA1NjAwNzgiA4gBAVpTIlF2aXNobnUgdG93ZXIgM3JkIGZsb29yIGFib3ZlIGdpcmlhcyAxc3QgcGhhc2UganAgbmFnYXIgYmVuZ2FsdXJ1IGthcm5hdGFrYSA1NjAwNziSAQNneW3gAQA!16s%2Fg%2F11h4_d_v3r?entry=ttu&g_ep=EgoyMDI2MDMxMC4wIKXMDSoASAFQAw%3D%3D"
                target="_blank" style="text-decoration: none; display: block;">
                <div style="background: #fde047; border-radius: 16px; padding: 48px 36px; text-align: center; transition: all 0.3s; cursor: pointer; height: 100%;"
                    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.2)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                    <h3
                        style="font-family: 'Bebas Neue', sans-serif; font-size: 1.4rem; letter-spacing: 3px; color: #000; margin-bottom: 32px;">
                        OUR LOCATION</h3>
                    <div
                        style="display: flex; align-items: center; justify-content: center; gap: 20px; text-align: left;">
                        <div
                            style="width: 44px; height: 44px; background: rgba(0,0,0,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-location-dot" style="font-size: 1.1rem; color: #000;"></i>
                        </div>
                        <p style="color: #000; font-size: 0.95rem; line-height: 1.6; margin: 0; font-weight: 500;">9th
                            Cross, Indra Gandhi Circle,<br>20 Vishnu Tower, 3rd Floor,<br>Above Girias, 1st
                            Phase,<br>J.P. Nagar, Bengaluru</p>
                    </div>
                    <div style="margin-top: 24px;">
                        <span
                            style="color: #000; font-size: 0.8rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;"><i
                                class="fa-solid fa-map-pin" style="margin-right: 6px;"></i>Open in Maps ↗</span>
                    </div>
                </div>
            </a>

        </div>
    </section>

    <!-- FOOTER -->
    <footer id="footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="/" class="logo"><img src="/img/logo.png" alt="FIT24 Logo"
                        style="height: 70px; width: auto;" width="180" height="70" loading="lazy" decoding="async"></a>
                <p>Elite fitness for everyone. No limits, no excuses.</p>
            </div>
            <div class="footer-col" role="navigation" aria-label="Programs">
                <h4>Programs</h4>
                <ul role="list">
                    <li><a href="#classes">Transformation</a></li>
                    <li><a href="#classes">S&amp;C</a></li>
                    <li><a href="#classes">Fat Loss</a></li>
                    <li><a href="#classes">Muscle Gain</a></li>
                </ul>
            </div>
            <div class="footer-col" role="navigation" aria-label="Company">
                <h4>Company</h4>
                <ul role="list">
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#trainers">Our Coaches</a></li>
                </ul>
            </div>
            <div class="footer-col" role="navigation" aria-label="Support">
                <h4>Support</h4>
                <ul role="list">
                    <li><a href="#" onclick="toggleChat(); return false;">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© 2026 FIT24. All rights reserved.</span>
            <span>Bengaluru &middot; JP Nagar</span>
        </div>
    </footer>

    <!-- WhatsApp Form Panel (gym-themed, responsive, no overlap) -->
    <div class="wa-overlay" id="waOverlay" aria-hidden="true" onclick="toggleChat()"></div>
    <div class="chat-window" id="chatWindow" role="dialog" aria-label="Connect via WhatsApp"
        style="opacity: 0; pointer-events: none; transform: translateY(20px);">
        <div class="chat-window__inner">
            <header class="chat-window__header">
                <span class="chat-window__icon"><i class="fa-brands fa-whatsapp"></i></span>
                <div>
                    <h3 class="chat-window__title">Connect with FIT24</h3>
                    <p class="chat-window__subtitle">Share your details and we’ll reach out on WhatsApp.</p>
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

    <!-- Bootstrap JS (use /bootstrap/js/bootstrap.bundle.min.js for local) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous" defer></script>
    <script src="<?= h_asset('/js/main.js') ?>" defer></script>
</body>

</html>