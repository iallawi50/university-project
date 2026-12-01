<?php 
use App\Middleware\Auth;

component("header", [
    "title" => app_name() . " - AI-Powered ECG Analysis",
    "dir" => "ltr",
    "hide_nav" => true,
    "body_class" => "landing-page"
]);
?>

<!-- Navbar -->
<header class="landing-navbar">
    <div class="landing-nav-container">
        <!-- Brand Logo -->
        <a href="<?= home() ?>" class="landing-brand">
            <span class="landing-brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                    <polyline points="3.22 12 7.5 12 9.5 8 13.5 16 15.5 12 20.78 12" stroke="#ffffff" stroke-width="2"></polyline>
                </svg>
            </span>
            <span><?= app_name() ?></span>
        </a>

        <!-- Middle Nav Links -->
        <ul class="landing-nav-links">
            <li><a href="<?= home() ?>" class="landing-nav-link active">Home</a></li>
            <?php if (Auth::check()) : ?>
                <li><a href="<?= home() ?>/profiles" class="landing-nav-link">Profiles</a></li>
                <li><a href="<?= home() ?>/diagnose" class="landing-nav-link">Analysis</a></li>
                <li><a href="<?= home() ?>/statistics" class="landing-nav-link">Statistics</a></li>
                <?php if (Auth::isAdmin()) : ?>
                    <li><a href="<?= home() ?>/admin" class="landing-nav-link" style="color: #fbbf24; font-weight: 700;">Admin</a></li>
                <?php endif; ?>
            <?php else : ?>
                <li><a href="<?= home() ?>/diagnose" class="landing-nav-link">Try Analysis</a></li>
                <li><a href="#about" class="landing-nav-link">About</a></li>
                <li><a href="#how-it-work" class="landing-nav-link">How it works</a></li>
            <?php endif; ?>
        </ul>

        <!-- Right Nav Actions -->
        <div class="landing-nav-actions">
            <?php if (Auth::check()) : ?>
                <a href="<?= home() ?>/profiles" class="btn-nav-login">Profiles</a>
                <form action="<?= home() ?>/logout" method="post" style="margin: 0;">
                    <button type="submit" class="btn-nav-signup" style="background: none; border: none; cursor: pointer;">Sign Out</button>
                </form>
            <?php else : ?>
                <a href="<?= home() ?>/login" class="btn-nav-login">Login</a>
                <a href="<?= home() ?>/register" class="btn-nav-signup">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Main Container -->
<main class="landing-container">

    <!-- Hero Section -->
    <section class="landing-hero">
        <div class="hero-content">
            <h1 class="hero-title">
                Ai-Powerd<br>
                ECG Analysis
            </h1>
            <p class="hero-subtitle">
                Upload your ECG and get instant AI analysis to help you understand your heart health
            </p>
            <div class="hero-buttons">
                <?php if (Auth::check()) : ?>
                    <a href="<?= home() ?>/diagnose" class="btn-hero-guest">
                        Diagnose Now
                    </a>
                <?php else : ?>
                    <a href="<?= home() ?>/diagnose" class="btn-hero-guest">
                        Try Now (Guest)
                    </a>
                <?php endif; ?>
                <a href="#how-it-work" class="btn-hero-learn">
                    Learn More
                </a>
            </div>
        </div>

        <!-- Right Hero Illustration Card -->
        <div class="hero-card">
            <div class="hero-art-container">
                <!-- Anatomical Heart Line Art -->
                <svg class="hero-art-heart" width="130" height="150" viewBox="0 0 100 120" fill="none" stroke="#2c3e56" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <!-- Great vessels / Aorta top arches -->
                    <path d="M44 14 C44 7, 52 5, 58 5 C64 5, 68 9, 68 15 L68 28" />
                    <path d="M52 5 L52 25" />
                    <path d="M60 5 L60 22" />
                    <!-- Pulmonary artery & branches -->
                    <path d="M68 22 C76 22, 82 27, 84 34 C86 41, 80 46, 72 48" />
                    <path d="M38 24 C30 24, 25 29, 23 36 C22 43, 26 48, 32 50" />
                    <!-- Left ventricle & right ventricle contour -->
                    <path d="M32 50 C20 58, 18 74, 25 88 C32 102, 48 110, 54 110 C62 110, 78 100, 84 82 C88 66, 82 52, 72 48" />
                    <!-- Septum division / Sulcus -->
                    <path d="M54 30 C50 48, 46 68, 54 110" />
                    <!-- Coronary sulcus & blood vessels details -->
                    <path d="M46 56 C40 66, 38 78, 42 88" />
                    <path d="M56 68 C62 76, 70 82, 74 92" />
                    <path d="M36 68 C40 72, 43 78, 45 84" />
                </svg>

                <!-- ECG Rhythm Waveform -->
                <svg class="hero-art-wave" width="220" height="110" viewBox="0 0 220 110" fill="none" stroke="#2c3e56" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="10 55, 45 55, 60 55, 70 35, 82 85, 96 10, 112 100, 122 42, 132 55, 155 55, 168 45, 182 55, 210 55" />
                </svg>
            </div>
        </div>
    </section>

    <!-- Bottom Feature Cards (4 Cards) -->
    <section class="features-grid">
        <!-- Card 1: Fast Analysis -->
        <a href="<?= home() ?>/diagnose" class="landing-feature-card">
            <div class="landing-feature-icon">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <rect x="9" y="11" width="6" height="5" rx="1"></rect>
                    <path d="M10 11V9a2 2 0 0 1 4 0v2"></path>
                </svg>
            </div>
            <h3 class="landing-feature-title">Fast Analysis</h3>
            <p class="landing-feature-desc">Try it as a guest</p>
        </a>

        <!-- Card 2: No Account Needed -->
        <a href="<?= home() ?>/diagnose" class="landing-feature-card">
            <div class="landing-feature-icon">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <line x1="19" y1="8" x2="19" y2="14"></line>
                    <line x1="22" y1="11" x2="16" y2="11"></line>
                </svg>
            </div>
            <h3 class="landing-feature-title">No Account Needed</h3>
            <p class="landing-feature-desc">Try it as a guest</p>
        </a>

        <!-- Card 3: Secure & Private -->
        <a href="<?= home() ?>/diagnose" class="landing-feature-card">
            <div class="landing-feature-icon">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <rect x="9" y="11" width="6" height="5" rx="1"></rect>
                    <path d="M10 11V9a2 2 0 0 1 4 0v2"></path>
                </svg>
            </div>
            <h3 class="landing-feature-title">Secure & Private</h3>
            <p class="landing-feature-desc">Try it as a guest</p>
        </a>

        <!-- Card 4: For Families (3 Interlocking Gears) -->
        <a href="<?= home() ?>/diagnose" class="landing-feature-card">
            <div class="landing-feature-icon">
                <svg width="46" height="46" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                    <!-- Top Gear -->
                    <circle cx="36" cy="20" r="6" />
                    <path d="M36 10v3 M36 27v3 M26 20h3 M43 20h3 M29 13l2.5 2.5 M40.5 24.5l2.5 2.5 M29 27l2.5-2.5 M40.5 15.5l2.5-2.5" />
                    <!-- Bottom Left Gear -->
                    <circle cx="23" cy="42" r="6" />
                    <path d="M23 32v3 M23 49v3 M13 42h3 M30 42h3 M16 35l2.5 2.5 M27.5 46.5l2.5 2.5 M16 49l2.5-2.5 M27.5 37.5l2.5-2.5" />
                    <!-- Bottom Right Gear -->
                    <circle cx="45" cy="42" r="6" />
                    <path d="M45 32v3 M45 49v3 M35 42h3 M52 42h3 M38 35l2.5 2.5 M49.5 46.5l2.5 2.5 M38 49l2.5-2.5 M49.5 37.5l2.5-2.5" />
                </svg>
            </div>
            <h3 class="landing-feature-title">For Families</h3>
            <p class="landing-feature-desc">Try it as a guest</p>
        </a>
    </section>

    <!-- How It Works Section -->
    <!-- <section id="how-it-work" class="landing-info-section">
        <span class="section-badge">How It Works</span>
        <h2 class="section-title">Instant ECG Analysis in 3 Simple Steps</h2>
        <p class="section-desc">
            Our deep learning model processes standard 12-lead ECG recordings to detect cardiac abnormalities in seconds.
        </p>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3 class="step-title">Upload ECG Recording</h3>
                <p class="step-text">
                    Take a clear photo or upload an image file of your standard electrocardiogram strip.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <h3 class="step-title">AI Signal Processing</h3>
                <p class="step-text">
                    Our convolutional neural network segments waveforms and extracts P-Q-R-S-T cardiac intervals.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <h3 class="step-title">Detailed Diagnostic Report</h3>
                <p class="step-text">
                    Receive classified predictions, confidence metrics, and probability breakdowns immediately.
                </p>
            </div>
        </div>
    </section> -->

    <!-- About Section -->
    <!-- <section id="about" class="landing-info-section" style="margin-bottom: 40px;">
        <span class="section-badge">About the Project</span>
        <h2 class="section-title">Empowering Early Detection of Cardiac Arrhythmias</h2>
        <p class="section-desc" style="max-width: 800px;">
            CardioWeb is an advanced university research system dedicated to providing accessible, high-accuracy electrocardiogram evaluation. By harnessing artificial intelligence, our mission is to aid healthcare professionals and patients with rapid, reliable triage and family-centered health tracking.
        </p>
    </section> -->

</main>

<!-- Footer -->
<footer class="landing-footer">
    <p style="margin: 0 0 8px 0;">
        &copy; <?= date('Y') ?> <?= app_name() ?> Health System. All rights reserved. Developed for university research and patient care.
    </p>
    <p style="margin: 0; font-size: 12px; color: #94a3b8;">
        <strong style="color: #fbbf24;">Medical &amp; AI Disclaimer:</strong> ECG analyses are generated by an AI model that may be right or wrong and does not substitute for consulting a certified doctor or cardiologist.
    </p>
</footer>

<?php component("footer") ?>
