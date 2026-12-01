<?php 
use App\Middleware\Auth;

component("header", [
    "title" => "Profile Statistics - " . app_name(),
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
                <li><a href="<?= home() ?>/diagnose" class="landing-nav-link">Analysis</a></li>
                <li><a href="<?= home() ?>/statistics" class="landing-nav-link active">Statistics</a></li>
                <?php if (Auth::isAdmin()) : ?>
                    <li><a href="<?= home() ?>/admin" class="landing-nav-link" style="color: #fbbf24; font-weight: 700;">Admin</a></li>
                <?php endif; ?>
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

<main class="stats-container">

    <?php if (!$selectedProfile) : ?>

        <!-- No Profiles State -->
        <div class="profile-empty-state" style="margin-top: 60px;">
            <div class="profile-empty-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <h3 class="profile-empty-title">No Profiles Found</h3>
            <p class="profile-empty-desc">Please create a patient profile first to view ECG diagnosis statistics and analytics.</p>
            <a href="<?= home() ?>/profiles" class="empty-state-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Create Profile</span>
            </a>
        </div>

    <?php else : ?>

        <!-- Top Header & Profile Switcher -->
        <div class="stats-top-bar">
            <div>
                <h1 class="stats-title">Health Analytics & ECG Statistics</h1>
                <p class="stats-subtitle">
                    Comprehensive cardiac screening metrics and diagnosis history for 
                    <strong style="color: #00bfa5;"><?= htmlspecialchars($selectedProfile->name) ?></strong>
                    <?php if (!empty($selectedProfile->relationship)) : ?>
                        (<?= htmlspecialchars($selectedProfile->relationship) ?>)
                    <?php endif; ?>
                </p>
            </div>

            <!-- Profile Selector Dropdown -->
            <div class="d-flex align-items-center gap-2">
                <div class="stats-profile-selector">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#00bfa5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <select class="stats-profile-select" onchange="if(this.value) window.location.href='<?= home() ?>/statistics?profile_id=' + this.value">
                        <?php foreach ($userProfiles as $p) : ?>
                            <option value="<?= $p->id ?>" <?= $p->id == $selectedProfile->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p->name) ?> (<?= htmlspecialchars($p->relationship ?: 'Profile') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <a href="<?= home() ?>/statistics/report?profile_id=<?= $selectedProfile->id ?>&period=<?= $period ?>&from=<?= urlencode($fromDate) ?>&to=<?= urlencode($toDate) ?>&download=1" target="_blank" class="btn-export-pdf" title="Export Clinical Statistics PDF Report">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="12" y1="18" x2="12" y2="12"></line>
                        <line x1="9" y1="15" x2="15" y2="15"></line>
                    </svg>
                    <span>Export PDF</span>
                </a>

                <a href="<?= home() ?>/diagnose" class="btn-hero-guest" style="padding: 9px 20px; font-size: 14px; text-decoration: none;">
                    + New ECG
                </a>
            </div>
        </div>

        <!-- Filter Bar with Date Range Options -->
        <div class="stats-filter-bar">
            <!-- Filter Pills -->
            <div class="stats-filter-pills">
                <span class="stats-filter-label">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -2px; margin-right: 4px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Period:
                </span>

                <a href="<?= home() ?>/statistics?profile_id=<?= $selectedProfile->id ?>&period=all" class="stats-filter-btn <?= $period === 'all' ? 'active' : '' ?>">
                    All
                </a>

                <a href="<?= home() ?>/statistics?profile_id=<?= $selectedProfile->id ?>&period=3months" class="stats-filter-btn <?= $period === '3months' ? 'active' : '' ?>">
                    Last 3 Months
                </a>

                <a href="<?= home() ?>/statistics?profile_id=<?= $selectedProfile->id ?>&period=6months" class="stats-filter-btn <?= $period === '6months' ? 'active' : '' ?>">
                    Last 6 Months
                </a>

                <a href="<?= home() ?>/statistics?profile_id=<?= $selectedProfile->id ?>&period=1year" class="stats-filter-btn <?= $period === '1year' ? 'active' : '' ?>">
                    Last Year
                </a>

                <button type="button" class="stats-filter-btn <?= $period === 'custom' ? 'active' : '' ?>" id="btnToggleCustom" onclick="toggleCustomRange()">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Custom Date Range
                </button>
            </div>

            <!-- Custom Date Range Form (From & To) -->
            <form action="<?= home() ?>/statistics" method="get" class="stats-custom-date-form <?= $period === 'custom' ? 'show' : '' ?>" id="customDateRangeForm">
                <input type="hidden" name="profile_id" value="<?= $selectedProfile->id ?>">
                <input type="hidden" name="period" value="custom">

                <div class="stats-date-input-wrap">
                    <label for="from_date" class="stats-date-label">From:</label>
                    <input type="date" name="from" id="from_date" value="<?= htmlspecialchars($fromDate) ?>" class="stats-date-input" required>
                </div>

                <div class="stats-date-input-wrap">
                    <label for="to_date" class="stats-date-label">To:</label>
                    <input type="date" name="to" id="to_date" value="<?= htmlspecialchars($toDate) ?>" class="stats-date-input" required>
                </div>

                <button type="submit" class="stats-btn-apply">
                    Apply
                </button>

                <?php if ($period === 'custom') : ?>
                    <a href="<?= home() ?>/statistics?profile_id=<?= $selectedProfile->id ?>&period=all" class="stats-btn-reset" title="Clear Date Filter">
                        &times; Clear
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <?php if ($totalUnfilteredCount > 0 && (empty($stats) || $stats['total'] === 0)) : ?>

            <!-- Filtered Out Empty State -->
            <div class="profile-empty-state" style="margin-top: 30px; padding: 48px 24px;">
                <div class="profile-empty-icon" style="background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.3); color: #f59e0b;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
                <h3 class="profile-empty-title">No Scans Found in Selected Period</h3>
                <p class="profile-empty-desc">
                    There are no ECG examination records for <strong style="color: #00bfa5;"><bdi><?= htmlspecialchars($selectedProfile->name) ?></bdi></strong> matching 
                    <span style="color: #f59e0b; font-weight: 600;"><?= htmlspecialchars($periodLabel) ?></span>.
                    You can adjust the date range or view all historical records.
                </p>
                <a href="<?= home() ?>/statistics?profile_id=<?= $selectedProfile->id ?>&period=all" class="empty-state-btn">
                    <span>Show All Records</span>
                </a>
            </div>

        <?php elseif ($totalUnfilteredCount === 0) : ?>

            <!-- Empty Diagnoses State for this Profile -->
            <div class="profile-empty-state" style="margin-top: 40px; padding: 50px 24px;">
                <div class="profile-empty-icon" style="background: rgba(0, 191, 165, 0.1); border-color: rgba(0, 191, 165, 0.3); color: #00bfa5;">
                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                    </svg>
                </div>
                <h3 class="profile-empty-title">No ECG Scans Recorded Yet</h3>
                <p class="profile-empty-desc">
                    There are no verified ECG analyses saved for <strong style="color: #00bfa5;"><bdi><?= htmlspecialchars($selectedProfile->name) ?></bdi></strong> yet.
                    Upload an ECG strip to begin building their cardiac health profile.
                </p>
                <a href="<?= home() ?>/diagnose" class="empty-state-btn">
                    <span>Analyze First ECG Now</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>

        <?php else : ?>

            <!-- Top Compact AI Medical Disclaimer Notice -->
            <div class="stats-disclaimer-compact">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                    <line x1="12" y1="9" x2="12" y2="13"></line>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
                <span><strong>AI Disclaimer:</strong> All statistics, risk assessments, and ECG classifications are generated by an AI model that <strong>may be right or wrong</strong> and <strong>does not replace consulting a certified doctor or cardiologist</strong>.</span>
            </div>

            <!-- 4 Top KPI Cards -->
            <div class="stats-kpi-grid">
                <!-- Card 1: Total Scans -->
                <div class="stats-kpi-card">
                    <div class="stats-kpi-header">
                        <span class="stats-kpi-label">Total ECG Scans</span>
                        <div class="stats-kpi-icon" style="background: rgba(56, 189, 248, 0.12); color: #38bdf8;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                            </svg>
                        </div>
                    </div>
                    <div class="stats-kpi-value"><?= $stats['total'] ?></div>
                    <div class="stats-kpi-meta">
                        <span style="color: #38bdf8;">Recorded tests</span> in profile history
                    </div>
                </div>

                <!-- Card 2: Normal Rhythm Ratio -->
                <div class="stats-kpi-card">
                    <div class="stats-kpi-header">
                        <span class="stats-kpi-label">Normal Rhythm Ratio</span>
                        <div class="stats-kpi-icon" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="stats-kpi-value" style="color: <?= $stats['normalRatio'] >= 70 ? '#10b981' : ($stats['normalRatio'] >= 40 ? '#f59e0b' : '#ef4444') ?>;">
                        <?= $stats['normalRatio'] ?>%
                    </div>
                    <div class="stats-kpi-meta">
                        <span><?= $stats['normalCount'] ?> Normal</span> vs <span><?= $stats['abnormalRiskCount'] ?> At-Risk</span>
                    </div>
                </div>

                <!-- Card 3: Cardiac Risk Assessment (Patient Health Metric) -->
                <div class="stats-kpi-card">
                    <div class="stats-kpi-header">
                        <span class="stats-kpi-label">Cardiac Risk Assessment</span>
                        <div class="stats-kpi-icon" style="background: rgba(<?= $stats['riskAssessment']['color'] === '#10b981' ? '16, 185, 129' : ($stats['riskAssessment']['color'] === '#f59e0b' ? '245, 158, 11' : ($stats['riskAssessment']['color'] === '#38bdf8' ? '56, 189, 248' : '239, 68, 68')) ?>, 0.12); color: <?= $stats['riskAssessment']['color'] ?>;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="stats-kpi-value" style="color: <?= $stats['riskAssessment']['color'] ?>; font-size: 23px;">
                        <?= htmlspecialchars($stats['riskAssessment']['level']) ?>
                    </div>
                    <div class="stats-kpi-meta" style="line-height: 1.4;">
                        <span style="color: <?= $stats['riskAssessment']['color'] ?>; font-weight: 600;">
                            <?= htmlspecialchars($stats['riskAssessment']['recommendation']) ?>
                        </span>
                    </div>
                </div>

                <!-- Card 4: Latest Diagnosis -->
                <div class="stats-kpi-card">
                    <div class="stats-kpi-header">
                        <span class="stats-kpi-label">Latest Diagnosis</span>
                        <div class="stats-kpi-icon" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                    </div>
                    <?php if ($stats['latestDiagnosis']) : ?>
                        <div style="margin-bottom: 8px;">
                            <span class="<?= $stats['latestDiagnosis']->getBadgeClass() ?>" style="font-size: 13px; font-weight: 700;">
                                <?= htmlspecialchars($stats['latestDiagnosis']->getClassLabel()) ?>
                            </span>
                        </div>
                        <div class="stats-kpi-meta">
                            <span><?= date("M j, Y • H:i", strtotime($stats['latestDiagnosis']->created_at)) ?></span>
                        </div>
                    <?php else : ?>
                        <div class="stats-kpi-value" style="font-size: 20px;">N/A</div>
                        <div class="stats-kpi-meta">No test yet</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Charts Section (Grid of 3 Chart.js Canvases) -->
            <div class="stats-charts-grid">

                <!-- Chart 1: Pie Chart (Diagnoses Distribution) -->
                <div class="stats-chart-card">
                    <div class="stats-chart-header">
                        <div>
                            <h3 class="stats-chart-title">Diagnosis Distribution</h3>
                            <p class="stats-chart-desc">Proportional distribution across all classifications for this profile</p>
                        </div>
                    </div>
                    <div class="stats-chart-canvas-wrap">
                        <canvas id="diagnosesPieChart"></canvas>
                    </div>
                </div>

                <!-- Chart 2: Probabilities Bar Chart (Average Probabilities - Side by Side with Diagnosis Distribution) -->
                <div class="stats-chart-card">
                    <div class="stats-chart-header">
                        <div>
                            <h3 class="stats-chart-title">Average Classification Probabilities</h3>
                            <p class="stats-chart-desc">Mean softmax distribution probabilities calculated across all tests (%)</p>
                        </div>
                    </div>
                    <div class="stats-chart-canvas-wrap">
                        <canvas id="probabilitiesBarChart"></canvas>
                    </div>
                </div>

                <!-- Chart 3: Timeline Line Chart (Sinus Rhythm Stability & Evolution - Full Width) -->
                <div class="stats-chart-card stats-chart-full">
                    <div class="stats-chart-header">
                        <div>
                            <h3 class="stats-chart-title">Heart Rhythm Stability Timeline</h3>
                            <p class="stats-chart-desc">Normal sinus rhythm stability score across chronological tests (%)</p>
                        </div>
                    </div>
                    <div class="stats-chart-canvas-wrap">
                        <canvas id="timelineLineChart"></canvas>
                    </div>
                </div>

            </div>

            <!-- Diagnoses History Table -->
            <div class="stats-table-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="stats-chart-title" style="font-size: 19px;">ECG Examination Records</h3>
                        <p class="stats-chart-desc">Detailed logs of all authenticated deep learning ECG evaluations</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= home() ?>/statistics/report?profile_id=<?= $selectedProfile->id ?>&period=<?= $period ?>&from=<?= urlencode($fromDate) ?>&to=<?= urlencode($toDate) ?>" target="_blank" class="btn-report-outline" title="View Printable Medical Report">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                            <span>Clinical Report</span>
                        </a>

                        <a href="<?= home() ?>/diagnose" class="btn-hero-guest" style="padding: 8px 18px; font-size: 13px; text-decoration: none;">
                            + Upload New ECG
                        </a>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table class="stats-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ECG Strip</th>
                                <th>Date & Time</th>
                                <th>Primary Diagnosis</th>
                                <th>AI Confidence</th>
                                <th>Probability Breakdown</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($diagnoses as $idx => $diag) : ?>
                                <?php 
                                    $probs = $diag->getProbabilitiesArray();
                                    $fullImagePath = asset($diag->image_path);
                                ?>
                                <tr>
                                    <td style="color: #64748b; font-weight: 600;"><?= count($diagnoses) - $idx ?></td>
                                    <td>
                                        <button type="button"
                                                class="btn-preview-ecg"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ecgImageModal"
                                                data-image="<?= $fullImagePath ?>"
                                                data-date="<?= date("M j, Y - H:i:s", strtotime($diag->created_at)) ?>"
                                                data-diag="<?= htmlspecialchars($diag->getClassLabel()) ?>"
                                                data-badge="<?= $diag->getBadgeClass() ?>"
                                                data-confidence="<?= number_format($diag->confidence, 1) ?>%"
                                                title="View Full ECG Image"
                                                style="background: transparent; border: none; padding: 0; margin: 0; cursor: pointer; display: inline-block; vertical-align: middle;">
                                            <img src="<?= $fullImagePath ?>" alt="ECG Strip" class="stats-thumbnail">
                                        </button>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #ffffff;"><?= date("M j, Y", strtotime($diag->created_at)) ?></div>
                                        <div style="font-size: 12px; color: #64748b;"><?= date("H:i:s", strtotime($diag->created_at)) ?></div>
                                    </td>
                                    <td>
                                        <span class="<?= $diag->getBadgeClass() ?>">
                                            <?= htmlspecialchars($diag->getClassLabel()) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span style="font-weight: 700; color: #00bfa5;"><?= number_format($diag->confidence, 1) ?>%</span>
                                        </div>
                                    </td>
                                    <td style="min-width: 200px;">
                                        <?php if (!empty($probs)) : ?>
                                            <div style="font-size: 11.5px; color: #94a3b8; display: grid; grid-template-columns: 1fr 1fr; gap: 4px;">
                                                <div>Normal: <strong style="color: #10b981;"><?= number_format($probs['Normal'] ?? 0, 1) ?>%</strong></div>
                                                <div>Abnormal: <strong style="color: #f59e0b;"><?= number_format($probs['Abnormal'] ?? 0, 1) ?>%</strong></div>
                                                <div>Hist. MI: <strong style="color: #38bdf8;"><?= number_format($probs['History_MI'] ?? 0, 1) ?>%</strong></div>
                                                <div>MI: <strong style="color: #ef4444;"><?= number_format($probs['MI'] ?? 0, 1) ?>%</strong></div>
                                            </div>
                                        <?php else : ?>
                                            <span style="color: #64748b;">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button type="button"
                                                class="btn-choose-file btn-preview-ecg"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ecgImageModal"
                                                data-image="<?= $fullImagePath ?>"
                                                data-date="<?= date("M j, Y - H:i:s", strtotime($diag->created_at)) ?>"
                                                data-diag="<?= htmlspecialchars($diag->getClassLabel()) ?>"
                                                data-badge="<?= $diag->getBadgeClass() ?>"
                                                data-confidence="<?= number_format($diag->confidence, 1) ?>%"
                                                style="padding: 6px 14px; font-size: 12.5px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            <span>View</span>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php endif; ?>

    <?php endif; ?>

    <!-- Persistent Medical & AI Disclaimer Notice -->
    <div class="stats-disclaimer-banner">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
            <line x1="12" y1="9" x2="12" y2="13"></line>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
        <span><strong>Medical &amp; AI Model Disclaimer:</strong> All statistical analyses, predictions, and risk indicators are generated by an artificial intelligence (AI) model that <strong>may be right or wrong</strong> and is subject to errors or inaccuracies. This platform does not provide definitive medical diagnoses or treatment plans, and <strong>does not substitute for direct consultation with a qualified doctor or cardiologist</strong>.</span>
    </div>

</main>

<!-- ECG Image Preview Modal -->
<div class="modal fade" id="ecgImageModal" tabindex="-1" aria-labelledby="ecgImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content profile-modal-content" style="border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 25px 60px rgba(0, 0, 0, 0.7); background: #0c1424;">
            <div class="modal-header profile-modal-header d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding: 18px 24px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(0, 191, 165, 0.12); display: flex; align-items: center; justify-content: center; color: #00bfa5;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                    <div>
                        <h2 class="modal-title h5 mb-0" id="ecgImageModalLabel" style="color: #ffffff; font-weight: 700; font-size: 1.15rem;">ECG Strip Inspection</h2>
                        <div id="ecgModalSubtitle" style="font-size: 12.5px; color: #8fa0b5; margin-top: 2px;"></div>
                    </div>
                </div>
                <button type="button" class="profile-modal-close" data-bs-dismiss="modal" aria-label="Close" style="background: rgba(255, 255, 255, 0.06); border: none; border-radius: 8px; color: #94a3b8; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body profile-modal-body text-center" style="padding: 24px; background: #060a12; overflow: auto; max-height: calc(85vh - 140px);">
                <div style="display: inline-block; position: relative; border-radius: 10px; overflow: hidden; background: #0a0f1d; border: 1px solid rgba(255, 255, 255, 0.06);">
                    <img id="ecgModalImg" src="" alt="Full ECG Strip" style="max-width: 100%; height: auto; display: block; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.6);">
                </div>
                <div class="modal-disclaimer-note">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <span><strong>AI Disclaimer:</strong> This ECG prediction is generated by an AI model that may be right or wrong and does not substitute for consulting a certified physician.</span>
                </div>
            </div>
            <div class="modal-footer profile-modal-footer d-flex justify-content-between align-items-center" style="border-top: 1px solid rgba(255, 255, 255, 0.08); padding: 14px 24px; background: #0c1424;">
                <div id="ecgModalMeta" style="font-size: 13px; color: #94a3b8;"></div>
                <div class="d-flex align-items-center gap-2">
                    <a id="ecgModalDownload" href="#" download class="btn-choose-file" style="padding: 7px 16px; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <span>Download</span>
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px; font-size: 13px; padding: 7px 18px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); color: #cbd5e1;">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<?php if (!empty($stats) && $stats['total'] > 0) : ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Chart.js Default Dark Theme Styling
    Chart.defaults.color = '#94a3b8';
    Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
    Chart.defaults.font.size = 12;

    // Disable datalabels plugin by default so it only appears on charts that explicitly enable it (e.g. Pie chart)
    if (typeof ChartDataLabels !== 'undefined') {
        Chart.register(ChartDataLabels);
        if (Chart.defaults.plugins && Chart.defaults.plugins.datalabels) {
            Chart.defaults.plugins.datalabels.display = false;
        }
    }

    const tooltipConfig = {
        backgroundColor: '#0f172a',
        titleColor: '#ffffff',
        bodyColor: '#cbd5e1',
        borderColor: 'rgba(255, 255, 255, 0.1)',
        borderWidth: 1,
        padding: 12,
        cornerRadius: 8,
        displayColors: true
    };

    // -------------------------------------------------------------
    // 1. Pie Chart: Diagnoses Distribution with Slice Percentages
    // -------------------------------------------------------------
    const pieCtx = document.getElementById('diagnosesPieChart') || document.getElementById('diagnosesDoughnutChart');
    if (pieCtx) {
        const pieLabels = <?= json_encode($stats['pie']['labels'] ?? $stats['doughnut']['labels']) ?>;
        const pieData = <?= json_encode($stats['pie']['data'] ?? $stats['doughnut']['data']) ?>;
        const pieColors = <?= json_encode($stats['pie']['colors'] ?? $stats['doughnut']['colors']) ?>;
        const totalTests = pieData.reduce((acc, val) => acc + Number(val || 0), 0);

        // Fallback custom plugin in case ChartDataLabels CDN is unavailable
        const pieSlicePercentagesFallbackPlugin = {
            id: 'pieSlicePercentagesFallback',
            afterDraw(chart) {
                if (typeof ChartDataLabels !== 'undefined') return;
                const { ctx } = chart;
                const dataset = chart.data.datasets[0];
                if (!dataset) return;
                const total = dataset.data.reduce((acc, val) => acc + Number(val || 0), 0);
                if (total === 0) return;

                const meta = chart.getDatasetMeta(0);
                if (!meta || !meta.data) return;

                ctx.save();
                ctx.font = 'bold 13px "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';

                meta.data.forEach((element, i) => {
                    const val = Number(dataset.data[i] || 0);
                    if (val <= 0) return;
                    const pct = ((val / total) * 100).toFixed(1) + '%';
                    const pos = typeof element.tooltipPosition === 'function' 
                        ? element.tooltipPosition() 
                        : (typeof element.getCenterPoint === 'function' ? element.getCenterPoint() : null);
                    if (pos) {
                        ctx.shadowColor = 'rgba(0, 0, 0, 0.85)';
                        ctx.shadowBlur = 6;
                        ctx.shadowOffsetX = 0;
                        ctx.shadowOffsetY = 1;
                        ctx.fillStyle = '#ffffff';
                        ctx.fillText(pct, pos.x, pos.y);
                    }
                });
                ctx.restore();
            }
        };

        const piePlugins = [pieSlicePercentagesFallbackPlugin];
        if (typeof ChartDataLabels !== 'undefined') {
            piePlugins.push(ChartDataLabels);
        }

        new Chart(pieCtx, {
            type: 'pie',
            plugins: piePlugins,
            data: {
                labels: pieLabels,
                datasets: [{
                    data: pieData,
                    backgroundColor: pieColors,
                    borderColor: '#141f30',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 18,
                            usePointStyle: true,
                            boxWidth: 8,
                            color: '#cbd5e1'
                        }
                    },
                    tooltip: {
                        ...tooltipConfig,
                        callbacks: {
                            label: function (context) {
                                const label = context.label || '';
                                const value = Number(context.parsed || 0);
                                const pct = totalTests > 0 ? ((value / totalTests) * 100).toFixed(1) : '0.0';
                                return ` ${label}: ${value} tests (${pct}%)`;
                            }
                        }
                    },
                    datalabels: {
                        display: function (context) {
                            const val = Number(context.dataset.data[context.dataIndex] || 0);
                            return val > 0;
                        },
                        formatter: function (value) {
                            const val = Number(value || 0);
                            if (val <= 0 || totalTests <= 0) return '';
                            return ((val / totalTests) * 100).toFixed(1) + '%';
                        },
                        color: '#ffffff',
                        font: {
                            family: "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif",
                            weight: '700',
                            size: 13
                        },
                        textShadowColor: 'rgba(0, 0, 0, 0.85)',
                        textShadowBlur: 6,
                        textShadowOffsetX: 0,
                        textShadowOffsetY: 1
                    }
                }
            }
        });
    }

    // -------------------------------------------------------------
    // 2. Line Chart: Timeline & Confidence Evolution
    // -------------------------------------------------------------
    const timelineCtx = document.getElementById('timelineLineChart');
    if (timelineCtx) {
        new Chart(timelineCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($stats['timeline']['labels']) ?>,
                datasets: [{
                    label: 'Sinus Rhythm Stability (%)',
                    data: <?= json_encode($stats['timeline']['stability']) ?>,
                    borderColor: '#00bfa5',
                    backgroundColor: 'rgba(0, 191, 165, 0.08)',
                    pointBackgroundColor: <?= json_encode($stats['timeline']['pointColors']) ?>,
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        ...tooltipConfig,
                        callbacks: {
                            label: function (context) {
                                const idx = context.dataIndex;
                                const diags = <?= json_encode($stats['timeline']['diagnoses']) ?>;
                                const diag = diags[idx] || '';
                                return [
                                    'Stability Score: ' + context.parsed.y + '%',
                                    'Classification: ' + diag
                                ];
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: {
                            callback: function (val) { return val + '%'; }
                        }
                    },
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.03)' }
                    }
                }
            }
        });
    }

    // -------------------------------------------------------------
    // 3. Bar Chart: Average Classification Probabilities
    // -------------------------------------------------------------
    const barCtx = document.getElementById('probabilitiesBarChart');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($stats['bar']['labels']) ?>,
                datasets: [{
                    label: 'Average Probability (%)',
                    data: <?= json_encode($stats['bar']['data']) ?>,
                    backgroundColor: <?= json_encode($stats['bar']['colors']) ?>,
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 46
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipConfig
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: {
                            callback: function (val) { return val + '%'; }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

});
</script>
<?php endif; ?>

<script>
function toggleCustomRange() {
    const form = document.getElementById('customDateRangeForm');
    if (form) {
        form.classList.toggle('show');
        if (form.classList.contains('show')) {
            const fromInput = document.getElementById('from_date');
            if (fromInput) fromInput.focus();
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const ecgModal = document.getElementById('ecgImageModal');
    if (!ecgModal) return;

    const modalImg = document.getElementById('ecgModalImg');
    const modalSubtitle = document.getElementById('ecgModalSubtitle');
    const modalMeta = document.getElementById('ecgModalMeta');
    const modalDownload = document.getElementById('ecgModalDownload');

    function populateModal(triggerEl) {
        if (!triggerEl) return;
        const imgSrc = triggerEl.getAttribute('data-image');
        const dateStr = triggerEl.getAttribute('data-date');
        const diagStr = triggerEl.getAttribute('data-diag');
        const badgeClass = triggerEl.getAttribute('data-badge') || 'badge-normal';
        const confStr = triggerEl.getAttribute('data-confidence');

        if (modalImg) modalImg.src = imgSrc || '';
        if (modalDownload) modalDownload.href = imgSrc || '#';
        if (modalSubtitle) modalSubtitle.textContent = dateStr ? 'Examination Date: ' + dateStr : '';
        if (modalMeta) {
            modalMeta.innerHTML = '<strong style="color: #cbd5e1;">Diagnosis:</strong> <span class="' + badgeClass + '" style="margin-left: 6px;">' + (diagStr || 'N/A') + '</span> <span style="margin-left: 12px; color: #00bfa5; font-weight: 700;">' + (confStr || '') + ' Confidence</span>';
        }
    }

    // Bootstrap standard show.bs.modal hook
    ecgModal.addEventListener('show.bs.modal', function (event) {
        populateModal(event.relatedTarget);
    });

    // Explicit click listener as safety fallback
    document.querySelectorAll('.btn-preview-ecg').forEach(function (btn) {
        btn.addEventListener('click', function () {
            populateModal(this);
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const bsModal = bootstrap.Modal.getOrCreateInstance(ecgModal);
                bsModal.show();
            } else {
                ecgModal.classList.add('show');
                ecgModal.style.display = 'block';
                let backdrop = document.querySelector('.modal-backdrop');
                if (!backdrop) {
                    backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    document.body.appendChild(backdrop);
                }
            }
        });
    });

    ecgModal.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const bsModal = bootstrap.Modal.getInstance(ecgModal);
                if (bsModal) bsModal.hide();
            } else {
                ecgModal.classList.remove('show');
                ecgModal.style.display = 'none';
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();
            }
        });
    });
});
</script>

<?php component("footer") ?>

