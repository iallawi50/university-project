<?php 
use App\Middleware\Auth;

component("header", [
    "title" => "ECG Analysis - " . app_name(),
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
            <li><a href="<?= home() ?>" class="landing-nav-link">Home</a></li>
            <?php if (Auth::check()) : ?>
                <li><a href="<?= home() ?>/profiles" class="landing-nav-link">Profiles</a></li>
                <li><a href="<?= home() ?>/diagnose" class="landing-nav-link active">Analysis</a></li>
                <li><a href="<?= home() ?>/statistics" class="landing-nav-link">Statistics</a></li>
                <?php if (Auth::isAdmin()) : ?>
                    <li><a href="<?= home() ?>/admin" class="landing-nav-link" style="color: #fbbf24; font-weight: 700;">Admin</a></li>
                <?php endif; ?>
            <?php else : ?>
                <li><a href="<?= home() ?>/diagnose" class="landing-nav-link active">Analysis</a></li>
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
<main class="diagnose-container">

    <!-- Header Section -->
    <div class="diagnose-header">
        <h1 class="diagnose-title">
            <?php if ($isGuest) : ?>
                Try ECG Analysis as a Guest
            <?php elseif ($guestMode) : ?>
                ECG Analysis (Guest Mode)
            <?php elseif ($activeProfile) : ?>
                ECG Analysis for <?= htmlspecialchars($activeProfile->name) ?>
            <?php else : ?>
                ECG Analysis
            <?php endif; ?>
        </h1>
        <p class="diagnose-subtitle">
            <?php if ($guestMode) : ?>
                Running in guest mode. Results will be analyzed by our AI model but will not be saved to the database.
            <?php else : ?>
                Upload an ECG file to perform deep learning waveform analysis.
            <?php endif; ?>
        </p>

        <?php if (!$isGuest) : ?>
            <div class="profile-active-bar" style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 12px;">
                <?php if ($guestMode) : ?>
                    <span style="display: inline-flex; align-items: center; gap: 6px; color: #f59e0b; font-weight: 700; font-size: 13.5px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        Guest Mode (Unsaved)
                    </span>
                    <?php if ($hasProfiles) : ?>
                        <span style="color: #475569;">&bull;</span>
                        <a href="<?= home() ?>/diagnose?mode=profile" class="profile-switch-link" style="color: #00bfa5; font-weight: 600;">&larr; Switch to Profile Mode</a>
                    <?php else : ?>
                        <span style="color: #475569;">&bull;</span>
                        <a href="<?= home() ?>/profiles" class="profile-switch-link" style="color: #00bfa5; font-weight: 600;">+ Create Profile to Save Records</a>
                    <?php endif; ?>
                <?php elseif ($activeProfile) : ?>
                    <span>Active Profile:</span>
                    <?php if (count($userProfiles) > 1) : ?>
                        <select onchange="window.location.href = '<?= home() ?>/diagnose?profile_id=' + this.value" class="profile-select-dropdown">
                            <?php foreach ($userProfiles as $p) : ?>
                                <option value="<?= $p->id ?>" <?= $p->id == $activeProfile->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p->name) ?><?= !empty($p->relationship) ? ' (' . htmlspecialchars($p->relationship) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else : ?>
                        <span class="profile-active-name"><?= htmlspecialchars($activeProfile->name) ?></span>
                        <?php if (!empty($activeProfile->relationship)) : ?>
                            <span style="color: #94a3b8;">(<?= htmlspecialchars($activeProfile->relationship) ?>)</span>
                        <?php endif; ?>
                    <?php endif; ?>
                    <span style="color: #475569;">&bull;</span>
                    <a href="<?= home() ?>/profiles" class="profile-switch-link">Manage Profiles &rarr;</a>
                    <span style="color: #475569;">&bull;</span>
                    <a href="<?= home() ?>/diagnose?mode=guest" class="profile-switch-link" style="color: #f59e0b; font-weight: 600;" title="Analyze as guest without saving to medical history">Try as Guest (Unsaved)</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Error Alert if any -->
    <?php if (!empty($error)) : ?>
        <div class="auth-alert" style="margin-bottom: 24px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Invalid Image / Confidence < 90 Alert Requirement -->
    <?php if (!empty($invalidImageError)) : ?>
        <div class="invalid-image-alert">
            <svg class="invalid-image-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                <h4 class="invalid-image-title">Invalid ECG Image</h4>
                <p class="invalid-image-desc"><?= htmlspecialchars($invalidImageError) ?></p>
                <p class="invalid-image-hint">Please make sure the uploaded image is a clear, standard 12-lead electrocardiogram strip with sufficient quality for the AI model to achieve at least 90% confidence.</p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$isGuest && !$hasProfiles && !$guestMode) : ?>
        <!-- Profile Required State for Logged-In Users with 0 Profiles -->
        <div class="diagnose-profile-required-card">
            <div class="diagnose-profile-required-icon">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <line x1="19" y1="8" x2="19" y2="14"></line>
                    <line x1="22" y1="11" x2="16" y2="11"></line>
                </svg>
            </div>
            <h3 class="diagnose-profile-required-title">Patient Profile Required</h3>
            <p class="diagnose-profile-required-desc">
                To perform an ECG analysis under your account and permanently record diagnostic findings in your medical history, you must first create a patient profile. You can also proceed using guest mode to test the AI without saving.
            </p>
            <div class="diagnose-profile-required-actions">
                <a href="<?= home() ?>/profiles" class="btn-primary-action">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                    <span>Create Patient Profile</span>
                </a>
                <a href="<?= home() ?>/diagnose?mode=guest" class="btn-secondary-action">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span>Analyze as Guest (Unsaved)</span>
                </a>
            </div>
        </div>
    <?php else : ?>
        <!-- Upload Dropzone Card -->
        <form action="<?= home() ?>/diagnose" method="post" enctype="multipart/form-data" id="ecgUploadForm">
            <input type="hidden" name="guest_mode" value="<?= $guestMode ? '1' : '0' ?>">
            <?php if ($activeProfile && !$guestMode) : ?>
                <input type="hidden" name="profile_id" value="<?= $activeProfile->id ?>">
            <?php endif; ?>

            <div class="diagnose-dropzone" id="dropzone">
                <!-- Loading Overlay -->
                <div class="diagnose-loading-overlay" id="loadingOverlay">
                    <div class="diagnose-spinner"></div>
                    <h4 style="color: #ffffff; font-size: 18px; margin: 0 0 6px 0;">Analyzing ECG with AI Model...</h4>
                    <p style="color: #8fa0b5; font-size: 13.5px; margin: 0;">Evaluating waveforms and cardiac intervals...</p>
                </div>

                <!-- Cloud Upload Icon -->
                <svg class="diagnose-cloud-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path>
                    <path d="M12 13v6"></path>
                    <path d="m9 16 3-3 3 3"></path>
                </svg>

                <h3 class="diagnose-drag-text">Drag and drop your ECG file here</h3>
                <p class="diagnose-or-text">or</p>

                <label for="ecgFileInput" class="btn-choose-file">
                    Choose File
                </label>
                <input type="file" name="file" id="ecgFileInput" accept=".png, .jpg, .jpeg, .pdf" style="display: none;">

                <p class="diagnose-formats">Supported formats : PDF , PNG , JPG</p>

                <div class="diagnose-note">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>Disclaimer: This is an AI model that may be right or wrong and can make mistakes. It does not replace professional medical diagnosis or consulting a doctor.</span>
                </div>
            </div>
        </form>
    <?php endif; ?>

    <!-- Results Section -->
    <div class="diagnose-results-wrap">
        <?php if (!empty($result)) : ?>
            <!-- REAL AI RESULT (Confidence >= 90) -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="diagnose-results-title mb-0">Analysis Result</h2>
                <span class="badge-prediction-normal px-3 py-1 rounded-pill" style="font-size: 13px; font-weight: 600;">
                    AI Confidence: <?= number_format($result['confidence'], 1) ?>%
                </span>
            </div>

            <div class="diagnose-demo-grid">
                <!-- Left: Uploaded Image Preview -->
                <div class="ecg-mockup-box" style="padding: 16px;">
                    <?php if (!empty($imagePath)) : ?>
                        <img src="<?= htmlspecialchars($imagePath) ?>" alt="Uploaded ECG Strip" style="max-width: 100%; max-height: 240px; border-radius: 12px; object-fit: contain;">
                    <?php else : ?>
                        <p style="color: #8fa0b5;">Uploaded ECG Image</p>
                    <?php endif; ?>
                </div>

                <!-- Right: Analysis Details Card -->
                <div class="diagnose-result-card">
                    <div class="diagnose-result-card-header d-flex justify-content-between align-items-center">
                        <span>AI Analysis Result</span>
                        <span class="text-success" style="font-size: 12.5px;">Verified (&ge; 90%)</span>
                    </div>

                    <!-- Row 1: Prediction Classification -->
                    <div class="diagnose-result-card-row">
                        <svg class="diagnose-row-icon text-danger" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                        </svg>
                        <div style="flex: 1;">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="diagnose-row-title"><?= htmlspecialchars($result['prediction'] ?? 'Unknown') ?></h4>
                                <span style="color: #00bfa5; font-weight: 700; font-size: 14px;">
                                    <?= number_format($result['confidence'], 1) ?>%
                                </span>
                            </div>
                            <p class="diagnose-row-subtitle">Primary Classified Heart Rhythm</p>
                        </div>
                    </div>

                    <!-- Row 2: Probabilities Breakdown -->
                    <div class="diagnose-result-card-row">
                        <svg class="diagnose-row-icon text-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                        <div style="flex: 1;">
                            <h4 class="diagnose-row-title" style="margin-bottom: 10px;">Classification Probabilities</h4>
                            <?php if (!empty($result['all_probabilities'])) : ?>
                                <?php foreach ($result['all_probabilities'] as $className => $pct) : ?>
                                    <div class="prob-item">
                                        <div class="prob-labels">
                                            <span class="prob-name"><?= htmlspecialchars($className) ?></span>
                                            <span class="prob-percent"><?= number_format($pct, 2) ?>%</span>
                                        </div>
                                        <div class="prob-track">
                                            <div class="prob-fill" style="width: <?= min(100, max(0, floatval($pct))) ?>%;"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Row 3: Status / Storage -->
                    <div class="diagnose-result-card-row">
                        <svg class="diagnose-row-icon <?= (!empty($resultWasGuest) || $guestMode) ? 'text-warning' : 'text-success' ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <div>
                            <?php if (empty($resultWasGuest) && !$guestMode && $activeProfile) : ?>
                                <h4 class="diagnose-row-title">Saved to <?= htmlspecialchars($activeProfile->name) ?>'s Records</h4>
                                <p class="diagnose-row-subtitle">This diagnosis is permanently recorded under this patient profile in your database.</p>
                            <?php elseif (!$isGuest) : ?>
                                <h4 class="diagnose-row-title" style="color: #fbbf24;">Guest Analysis Complete (Unsaved)</h4>
                                <p class="diagnose-row-subtitle">This analysis was performed in guest mode and was <strong>not saved to the database</strong>. <a href="<?= home() ?>/diagnose?mode=profile" style="color: #00bfa5; font-weight: 600;">Switch to Profile Mode</a> to save future analyses.</p>
                            <?php else : ?>
                                <h4 class="diagnose-row-title">Guest Analysis Complete</h4>
                                <p class="diagnose-row-subtitle"><a href="<?= home() ?>/register" style="color: #00bfa5;">Sign up</a> to save and track your history across multiple profiles.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AI Medical Disclaimer Banner -->
            <div class="diagnose-disclaimer-banner">
                <div class="diagnose-disclaimer-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <div class="diagnose-disclaimer-content">
                    <h4 class="diagnose-disclaimer-title">Medical &amp; AI Model Disclaimer</h4>
                    <p class="diagnose-disclaimer-text">
                        This result is generated by an artificial intelligence (AI) model, which <strong>may be right or wrong</strong> and is subject to errors or inaccuracies. It is intended for preliminary screening and informational purposes only and <strong>does not replace professional medical advice, clinical diagnosis, or consultation with a qualified doctor or cardiologist</strong>.
                    </p>
                </div>
            </div>

        <?php else : ?>

            <!-- Always-visible AI Medical Disclaimer Banner on Analysis Page -->
            <div class="diagnose-disclaimer-banner">
                <div class="diagnose-disclaimer-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <div class="diagnose-disclaimer-content">
                    <h4 class="diagnose-disclaimer-title">Medical &amp; AI Model Disclaimer</h4>
                    <p class="diagnose-disclaimer-text">
                        ECG analyses on this platform are powered by an artificial intelligence (AI) model that <strong>may be right or wrong</strong> and can make mistakes. Outputs are for informational and preliminary screening purposes only and <strong>do not substitute for consulting a qualified doctor or cardiologist</strong>.
                    </p>
                </div>
            </div>

        <?php endif; ?>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('ecgFileInput');
    const form = document.getElementById('ecgUploadForm');
    const loadingOverlay = document.getElementById('loadingOverlay');

    if (!dropzone || !fileInput || !form) return;

    // Click dropzone to open file dialog
    dropzone.addEventListener('click', function (e) {
        if (e.target !== fileInput && !e.target.closest('label[for="ecgFileInput"]') && !e.target.closest('a')) {
            fileInput.click();
        }
    });

    // Submit on file selected
    fileInput.addEventListener('change', function () {
        if (fileInput.files.length > 0) {
            loadingOverlay.style.display = 'flex';
            form.submit();
        }
    });

    // Drag & Drop events
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, function (e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, function (e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone.addEventListener('drop', function (e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            fileInput.files = files;
            loadingOverlay.style.display = 'flex';
            form.submit();
        }
    });
});
</script>

<?php component("footer") ?>
