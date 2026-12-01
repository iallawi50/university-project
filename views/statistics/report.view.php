<?php
use App\Middleware\Auth;

$reportRef = "CW-REP-" . date("Ymd") . "-" . ($selectedProfile ? $selectedProfile->id : '0');
$pdfFileName = "CardioWeb_ECG_Report_" . ($selectedProfile ? preg_replace('/[^a-zA-Z0-9_-]/', '_', $selectedProfile->name) : 'Patient') . "_" . date("Y-m-d") . ".pdf";
?>
<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinical ECG Report - <?= $selectedProfile ? htmlspecialchars($selectedProfile->name) : 'Patient' ?> - <?= app_name() ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= asset("logo.png") ?>">

    <style>
        :root {
            --primary: #00897b;
            --primary-dark: #00695c;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --border: #e2e8f0;
            --bg-light: #f8fafc;
            --danger: #dc2626;
            --warning: #d97706;
            --info: #0284c7;
            --success: #16a34a;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f1f5f9;
            color: var(--text-dark);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Top Action Bar (Screen Only) */
        .report-actions-bar {
            background: #0f172a;
            color: #ffffff;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .report-actions-left {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: #94a3b8;
        }

        .report-actions-left a {
            color: #38bdf8;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .report-actions-left a:hover {
            text-decoration: underline;
        }

        .report-actions-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-report-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-report-pdf {
            background-color: #00bfa5;
            color: #ffffff;
        }

        .btn-report-pdf:hover {
            background-color: #00ad95;
            transform: translateY(-1px);
        }

        .btn-report-print {
            background-color: #334155;
            color: #ffffff;
        }

        .btn-report-print:hover {
            background-color: #475569;
        }

        /* Printable Sheet / Document Container */
        .report-page-container {
            max-width: 960px;
            margin: 32px auto;
            background: #ffffff;
            padding: 48px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border);
        }

        /* Document Header */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 24px;
            border-bottom: 2px solid var(--primary);
            margin-bottom: 28px;
        }

        .report-brand-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .report-brand-icon {
            width: 44px;
            height: 44px;
            background: #00897b;
            color: #ffffff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .report-brand-title {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        .report-brand-subtitle {
            font-size: 12.5px;
            color: var(--text-muted);
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .report-meta-box {
            text-align: right;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .report-meta-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .report-meta-item {
            margin-bottom: 2px;
        }

        .report-meta-item strong {
            color: var(--text-dark);
        }

        /* Patient Info Card */
        .report-patient-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            background: var(--bg-light);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 28px;
        }

        .patient-info-item {
            display: flex;
            flex-direction: column;
        }

        .patient-info-label {
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .patient-info-val {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
        }

        /* Section Title */
        .report-section-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .report-section-title::before {
            content: "";
            display: inline-block;
            width: 4px;
            height: 16px;
            background-color: var(--primary);
            border-radius: 2px;
        }

        /* Risk Assessment Banner */
        .report-risk-banner {
            border: 1.5px solid;
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .risk-banner-low {
            background-color: #f0fdf4;
            border-color: #86efac;
            color: #166534;
        }

        .risk-banner-moderate {
            background-color: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        .risk-banner-high {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .risk-banner-prior {
            background-color: #f0f9ff;
            border-color: #bae6fd;
            color: #075985;
        }

        .risk-level-badge {
            font-size: 18px;
            font-weight: 800;
            display: inline-block;
            margin-bottom: 4px;
        }

        .risk-rec-text {
            font-size: 13.5px;
            line-height: 1.4;
            font-weight: 500;
        }

        .risk-stats-group {
            display: flex;
            gap: 24px;
            flex-shrink: 0;
            text-align: right;
        }

        .risk-stat-item {
            display: flex;
            flex-direction: column;
        }

        .risk-stat-num {
            font-size: 24px;
            font-weight: 800;
            line-height: 1.1;
        }

        .risk-stat-desc {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 600;
            opacity: 0.85;
        }

        /* Key Metrics Row */
        .report-kpi-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .report-kpi-card {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px;
            background: #ffffff;
        }

        .report-kpi-title {
            font-size: 11.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 6px;
        }

        .report-kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .report-kpi-sub {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Distribution Bars */
        .dist-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .dist-card {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 14px 18px;
            background: #ffffff;
        }

        .dist-header {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .dist-bar-track {
            height: 8px;
            background: #e2e8f0;
            border-radius: 9999px;
            overflow: hidden;
        }

        .dist-bar-fill {
            height: 100%;
            border-radius: 9999px;
        }

        /* Examination Table */
        .report-table-wrap {
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 32px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
            text-align: left;
        }

        .report-table th {
            background-color: var(--bg-light);
            color: var(--text-dark);
            padding: 10px 14px;
            font-weight: 700;
            border-bottom: 1.5px solid var(--border);
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        .report-table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            color: #334155;
            vertical-align: middle;
        }

        .report-table tr:last-child td {
            border-bottom: none;
        }

        .report-table tr:nth-child(even) {
            background-color: #fafafa;
        }

        .report-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .report-badge-normal {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
        }

        .report-badge-abnormal {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .report-badge-history-mi {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .report-badge-mi {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* Top Concise AI Disclaimer Banner */
        .report-top-disclaimer {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #d97706;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 22px;
            font-size: 11.5px;
            color: #78350f;
            line-height: 1.5;
        }

        .report-top-disclaimer strong {
            color: #92400e;
        }

        /* Sign-off & Disclaimer Footer */
        .report-signoff-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-top: 36px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
        }

        .report-disclaimer-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 8px;
            padding: 14px 18px;
            font-size: 11px;
            color: #78350f;
            line-height: 1.6;
        }

        .report-disclaimer-box strong {
            color: #92400e;
        }

        .signature-line-box {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            text-align: center;
        }

        .signature-line {
            border-bottom: 1.5px solid var(--text-dark);
            margin-bottom: 6px;
            width: 100%;
        }

        .signature-label {
            font-size: 11.5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .report-page-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 11px;
            color: var(--text-muted);
        }

        /* Print Specific Rules */
        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }

            .report-actions-bar {
                display: none !important;
            }

            .report-page-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
            }

            .report-header {
                border-bottom: 2px solid #000000 !important;
            }

            .report-risk-banner,
            .report-patient-grid,
            .report-kpi-card,
            .dist-card,
            .report-table-wrap,
            .report-top-disclaimer,
            .report-signoff-grid,
            .report-disclaimer-box {
                break-inside: avoid;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <!-- Top Screen Action Bar -->
    <div class="report-actions-bar">
        <div class="report-actions-left">
            <a href="<?= home() ?>/statistics<?= $selectedProfile ? '?profile_id=' . $selectedProfile->id : '' ?>">
                &larr; Back to Statistics Dashboard
            </a>
            <span>&bull;</span>
            <span>Patient: <strong><?= $selectedProfile ? htmlspecialchars($selectedProfile->name) : 'N/A' ?></strong></span>
        </div>

        <div class="report-actions-right">
            <button type="button" class="btn-report-action btn-report-print" onclick="window.print()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                <span>Print Report</span>
            </button>

            <button type="button" class="btn-report-action btn-report-pdf" id="btnDownloadPdf" onclick="downloadPdfDirectly()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span id="btnPdfText">Download PDF</span>
            </button>
        </div>
    </div>

    <!-- Main Printable Clinical Document Sheet -->
    <div class="report-page-container" id="reportContent">

        <!-- 1. Header with Hospital / Platform Branding -->
        <header class="report-header">
            <div class="report-brand-wrap">
                <div class="report-brand-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                        <polyline points="3.22 12 7.5 12 9.5 8 13.5 16 15.5 12 20.78 12" stroke="#ffffff" stroke-width="2"></polyline>
                    </svg>
                </div>
                <div>
                    <h1 class="report-brand-title"><?= app_name() ?> Health Systems</h1>
                    <p class="report-brand-subtitle">AI-Assisted Electrocardiogram (ECG) Diagnostic Report</p>
                </div>
            </div>

            <div class="report-meta-box">
                <div class="report-meta-title">Cardiac Analytics Summary</div>
                <div class="report-meta-item">Ref No: <strong><?= $reportRef ?></strong></div>
                <div class="report-meta-item">Issue Date: <strong><?= date("M j, Y • H:i") ?></strong></div>
                <div class="report-meta-item">Period: <strong><?= htmlspecialchars($periodLabel) ?></strong></div>
            </div>
        </header>

        <!-- Top AI Medical Disclaimer Notice (Always visible on Page 1 & PDF) -->
        <div class="report-top-disclaimer">
            <strong>IMPORTANT AI DISCLAIMER:</strong> This report is generated by an artificial intelligence (AI) model, which <strong>may be right or wrong</strong> and is subject to errors or misclassifications. It is intended for preliminary screening only and <strong>does not substitute for professional medical advice, clinical diagnosis, or consultation with a qualified doctor or cardiologist</strong>.
        </div>

        <?php if (!$selectedProfile || empty($stats) || $stats['total'] === 0) : ?>
            <div style="text-align: center; padding: 60px 20px;">
                <h3 style="font-size: 18px; margin-bottom: 8px;">No Recorded Examination Data</h3>
                <p style="color: var(--text-muted); font-size: 14px;">There are no validated ECG test records found for this profile in the selected period.</p>
            </div>
        <?php else : ?>

            <!-- 2. Patient Demographics Summary -->
            <div class="report-patient-grid">
                <div class="patient-info-item">
                    <span class="patient-info-label">Patient Name</span>
                    <span class="patient-info-val"><?= htmlspecialchars($selectedProfile->name) ?></span>
                </div>
                <div class="patient-info-item">
                    <span class="patient-info-label">Relationship / Role</span>
                    <span class="patient-info-val"><?= htmlspecialchars($selectedProfile->relationship ?: 'Primary Patient') ?></span>
                </div>
                <div class="patient-info-item">
                    <span class="patient-info-label">Medical Record Ref</span>
                    <span class="patient-info-val">PID-<?= str_pad($selectedProfile->id, 5, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div class="patient-info-item">
                    <span class="patient-info-label">Total Tests Recorded</span>
                    <span class="patient-info-val"><?= $stats['total'] ?> Examination<?= $stats['total'] > 1 ? 's' : '' ?></span>
                </div>
            </div>

            <!-- 3. Executive Cardiac Risk Assessment Banner -->
            <?php 
                $risk = $stats['riskAssessment'];
                $bannerClass = 'risk-banner-low';
                if ($risk['color'] === '#ef4444') $bannerClass = 'risk-banner-high';
                elseif ($risk['color'] === '#f59e0b') $bannerClass = 'risk-banner-moderate';
                elseif ($risk['color'] === '#38bdf8') $bannerClass = 'risk-banner-prior';
            ?>
            <div class="report-risk-banner <?= $bannerClass ?>">
                <div>
                    <span class="risk-level-badge"><?= htmlspecialchars($risk['level']) ?> Assessment</span>
                    <p class="risk-rec-text"><?= htmlspecialchars($risk['recommendation']) ?></p>
                    <p style="font-size: 12px; margin-top: 4px; opacity: 0.9;"><?= htmlspecialchars($risk['detail']) ?></p>
                </div>
                <div class="risk-stats-group">
                    <div class="risk-stat-item">
                        <span class="risk-stat-num"><?= $stats['normalRatio'] ?>%</span>
                        <span class="risk-stat-desc">Sinus Rhythm</span>
                    </div>
                    <div class="risk-stat-item">
                        <span class="risk-stat-num"><?= number_format($stats['avgConfidence'], 1) ?>%</span>
                        <span class="risk-stat-desc">Mean AI Conf.</span>
                    </div>
                </div>
            </div>

            <!-- 4. Key Performance Indicators Row -->
            <div class="report-kpi-row">
                <div class="report-kpi-card">
                    <div class="report-kpi-title">Total Tests Evaluated</div>
                    <div class="report-kpi-val"><?= $stats['total'] ?></div>
                    <div class="report-kpi-sub">In selected timeframe</div>
                </div>

                <div class="report-kpi-card">
                    <div class="report-kpi-title">Normal Sinus Rhythm</div>
                    <div class="report-kpi-val" style="color: #16a34a;"><?= $stats['normalCount'] ?> <span style="font-size: 14px; font-weight: 500;">(<?= $stats['normalRatio'] ?>%)</span></div>
                    <div class="report-kpi-sub">Stable cardiac rhythm</div>
                </div>

                <div class="report-kpi-card">
                    <div class="report-kpi-title">At-Risk / Abnormal Tests</div>
                    <div class="report-kpi-val" style="color: <?= $stats['abnormalRiskCount'] > 0 ? '#d97706' : '#16a34a' ?>;"><?= $stats['abnormalRiskCount'] ?></div>
                    <div class="report-kpi-sub"><?= $stats['countsByClass']['MI'] > 0 ? $stats['countsByClass']['MI'] . ' acute MI scan(s)' : 'Arrhythmia / prior MI' ?></div>
                </div>

                <div class="report-kpi-card">
                    <div class="report-kpi-title">Latest Examination</div>
                    <div class="report-kpi-val" style="font-size: 16px; margin-top: 4px;">
                        <?php if ($stats['latestDiagnosis']) : ?>
                            <?= htmlspecialchars($stats['latestDiagnosis']->getClassLabel()) ?>
                        <?php else : ?>
                            N/A
                        <?php endif; ?>
                    </div>
                    <div class="report-kpi-sub">
                        <?= $stats['latestDiagnosis'] ? date("M j, Y", strtotime($stats['latestDiagnosis']->created_at)) : '' ?>
                    </div>
                </div>
            </div>

            <!-- 5. Diagnosis Distribution Summary -->
            <h2 class="report-section-title">Classification & Softmax Distribution Analysis</h2>
            <div class="dist-grid">
                <?php
                    $classes = [
                        ['key' => 'Normal', 'label' => 'Normal Sinus Rhythm', 'color' => '#16a34a'],
                        ['key' => 'Abnormal', 'label' => 'Abnormal ECG Rhythm', 'color' => '#d97706'],
                        ['key' => 'History_MI', 'label' => 'History of Myocardial Infarction', 'color' => '#0284c7'],
                        ['key' => 'MI', 'label' => 'Acute Myocardial Infarction (MI)', 'color' => '#dc2626'],
                    ];
                    foreach ($classes as $c) :
                        $count = $stats['countsByClass'][$c['key']] ?? 0;
                        $pct = $stats['total'] > 0 ? round(($count / $stats['total']) * 100, 1) : 0;
                        $meanProb = $stats['avgProbabilities'][$c['key']] ?? 0;
                ?>
                    <div class="dist-card">
                        <div class="dist-header">
                            <span style="color: <?= $c['color'] ?>; font-weight: 700;"><?= $c['label'] ?></span>
                            <span><strong><?= $count ?></strong> scan<?= $count != 1 ? 's' : '' ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="dist-bar-track">
                            <div class="dist-bar-fill" style="width: <?= $pct ?>%; background-color: <?= $c['color'] ?>;"></div>
                        </div>
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 6px; display: flex; justify-content: space-between;">
                            <span>Average Model Probability:</span>
                            <strong><?= number_format($meanProb, 1) ?>%</strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- 6. Chronological Examination Table -->
            <h2 class="report-section-title">Verified Examination History Log</h2>
            <div class="report-table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>Date & Time</th>
                            <th>Primary Classification</th>
                            <th>AI Confidence</th>
                            <th>Probabilities Breakdown</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($diagnoses as $idx => $d) : 
                            $probs = $d->getProbabilitiesArray();
                            $badgeClass = 'report-badge-normal';
                            if ($d->predicted_class === 'Abnormal') $badgeClass = 'report-badge-abnormal';
                            elseif ($d->predicted_class === 'History_MI') $badgeClass = 'report-badge-history-mi';
                            elseif ($d->predicted_class === 'MI') $badgeClass = 'report-badge-mi';
                        ?>
                            <tr>
                                <td style="font-weight: 700; color: var(--text-muted);"><?= count($diagnoses) - $idx ?></td>
                                <td>
                                    <strong><?= date("M j, Y", strtotime($d->created_at)) ?></strong>
                                    <div style="font-size: 11px; color: var(--text-muted);"><?= date("H:i:s", strtotime($d->created_at)) ?></div>
                                </td>
                                <td>
                                    <span class="report-badge <?= $badgeClass ?>">
                                        <?= htmlspecialchars($d->getClassLabel()) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong style="color: var(--primary);"><?= number_format($d->confidence, 1) ?>%</strong>
                                </td>
                                <td>
                                    <div style="font-size: 11px; display: grid; grid-template-columns: 1fr 1fr; gap: 2px 12px;">
                                        <span>Normal: <strong><?= number_format($probs['Normal'] ?? 0, 1) ?>%</strong></span>
                                        <span>Abnormal: <strong><?= number_format($probs['Abnormal'] ?? 0, 1) ?>%</strong></span>
                                        <span>Hist. MI: <strong><?= number_format($probs['History_MI'] ?? 0, 1) ?>%</strong></span>
                                        <span>MI: <strong><?= number_format($probs['MI'] ?? 0, 1) ?>%</strong></span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- 7. Disclaimer & Physician Review Area -->
            <div class="report-signoff-grid">
                <div class="report-disclaimer-box">
                    <strong>MEDICAL &amp; AI MODEL DISCLAIMER:</strong><br>
                    This diagnostic report was generated by an artificial intelligence (AI) model. AI models are assistive screening tools that <strong>may be accurate or inaccurate</strong> and may be subject to errors or misclassifications. These results <strong>do not substitute for professional medical advice, clinical diagnosis, or consultation with a certified doctor or cardiologist</strong>. Clinical diagnosis and treatment decisions must always be confirmed by a licensed medical practitioner in conjunction with full patient examination and diagnostic tests.
                </div>

                <div class="signature-line-box">
                    <div class="signature-line"></div>
                    <span class="signature-label">Reviewing Physician / Cardiologist Signature</span>
                    <span style="font-size: 10px; color: var(--text-muted); margin-top: 2px;">Date: _____ / _____ / 2026</span>
                </div>
            </div>

            <footer class="report-page-footer">
                <p>&copy; <?= date("Y") ?> <?= app_name() ?> Diagnostic Platform &bull; Document Reference: <?= $reportRef ?> &bull; Confidential Medical Record</p>
            </footer>

        <?php endif; ?>

    </div>

    <!-- Offline Local html2pdf bundle -->
    <script src="<?= asset('html2pdf.bundle.min.js') ?>"></script>

    <script>
        function downloadPdfDirectly() {
            const btn = document.getElementById('btnDownloadPdf');
            const btnText = document.getElementById('btnPdfText');
            const element = document.getElementById('reportContent');

            if (!element) return;

            btn.disabled = true;
            btnText.innerText = 'Generating PDF...';

            const opt = {
                margin:       [10, 10, 10, 10],
                filename:     <?= json_encode($pdfFileName) ?>,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, logging: false },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                btn.disabled = false;
                btnText.innerText = 'Download PDF';
            }).catch(err => {
                console.error('PDF error:', err);
                btn.disabled = false;
                btnText.innerText = 'Download PDF';
                window.print();
            });
        }

        // Auto trigger if ?download=1 is in URL
        window.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('download') === '1') {
                setTimeout(downloadPdfDirectly, 600);
            }
        });
    </script>
</body>

</html>

