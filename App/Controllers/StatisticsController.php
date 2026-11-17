<?php

namespace App\Controllers;

use App\Models\Profile;
use App\Models\Diagnosis;
use App\QueryBuilder;
use App\Middleware\Auth;

class StatisticsController extends Controller
{
    public function index()
    {
        $data = $this->getStatisticsData();
        return view("statistics/index", $data);
    }

    public function report()
    {
        $data = $this->getStatisticsData();
        return view("statistics/report", $data);
    }

    private function getStatisticsData()
    {
        $userId = $_SESSION["user"]->id;
        $userProfiles = QueryBuilder::select("profiles", ["user_id", "=", $userId], false, Profile::class);

        if (empty($userProfiles)) {
            return [
                "selectedProfile" => null,
                "userProfiles" => [],
                "diagnoses" => [],
                "stats" => null,
                "period" => "all",
                "fromDate" => "",
                "toDate" => "",
                "periodLabel" => "All Time",
                "totalUnfilteredCount" => 0
            ];
        }

        // Determine which profile is selected
        $selectedProfileId = $_GET["profile_id"] ?? ($_SESSION["active_profile"]->id ?? $userProfiles[0]->id);
        $selectedProfile = null;

        foreach ($userProfiles as $p) {
            if ($p->id == $selectedProfileId) {
                $selectedProfile = $p;
                break;
            }
        }

        if (!$selectedProfile) {
            $selectedProfile = $userProfiles[0];
        }

        // Fetch all diagnoses for the selected profile
        $diagnoses = QueryBuilder::select("diagnoses", ["profile_id", "=", $selectedProfile->id], false, Diagnosis::class);
        if (!is_array($diagnoses)) {
            $diagnoses = [];
        }

        $totalUnfilteredCount = count($diagnoses);

        // ------------------------------------------------------------------
        // Date Filtering Logic:
        // - All (default)
        // - Last 3 Months
        // - Last 6 Months
        // - Last Year
        // - Custom Range (From & To)
        // ------------------------------------------------------------------
        $period = $_GET["period"] ?? "all";
        $fromDate = $_GET["from"] ?? "";
        $toDate = $_GET["to"] ?? "";

        $filterStartTime = null;
        $filterEndTime = null;
        $periodLabel = "All Time";

        $now = time();

        if ($period === "3months") {
            $filterStartTime = strtotime("-3 months", $now);
            $periodLabel = "Last 3 Months";
        } elseif ($period === "6months") {
            $filterStartTime = strtotime("-6 months", $now);
            $periodLabel = "Last 6 Months";
        } elseif ($period === "1year") {
            $filterStartTime = strtotime("-1 year", $now);
            $periodLabel = "Last Year";
        } elseif ($period === "custom" || !empty($fromDate) || !empty($toDate)) {
            $period = "custom";
            if (!empty($fromDate)) {
                $filterStartTime = strtotime($fromDate . " 00:00:00");
            }
            if (!empty($toDate)) {
                $filterEndTime = strtotime($toDate . " 23:59:59");
            }

            if (!empty($fromDate) && !empty($toDate)) {
                $periodLabel = "Custom: " . $fromDate . " to " . $toDate;
            } elseif (!empty($fromDate)) {
                $periodLabel = "From: " . $fromDate;
            } elseif (!empty($toDate)) {
                $periodLabel = "Until: " . $toDate;
            } else {
                $periodLabel = "Custom Date Range";
            }
        } else {
            $period = "all";
            $periodLabel = "All Time";
        }

        // Apply filter to diagnoses
        $filteredDiagnoses = [];
        foreach ($diagnoses as $d) {
            $dTime = strtotime($d->created_at);
            if ($filterStartTime !== null && $dTime < $filterStartTime) {
                continue;
            }
            if ($filterEndTime !== null && $dTime > $filterEndTime) {
                continue;
            }
            $filteredDiagnoses[] = $d;
        }

        // Chronological order (oldest to newest) for timeline charts
        $diagnosesChronological = $filteredDiagnoses;
        usort($diagnosesChronological, function ($a, $b) {
            return strtotime($a->created_at) <=> strtotime($b->created_at);
        });

        // Reverse order (newest to oldest) for recent history table
        $diagnosesDesc = array_reverse($diagnosesChronological);

        // Compute statistics on filtered data
        $totalDiagnoses = count($diagnosesChronological);
        $countsByClass = [
            "Normal" => 0,
            "Abnormal" => 0,
            "History_MI" => 0,
            "MI" => 0,
        ];

        $sumConfidence = 0;
        $maxConfidence = 0;
        $minConfidence = 100;
        $sumProbabilities = [
            "Normal" => 0,
            "Abnormal" => 0,
            "History_MI" => 0,
            "MI" => 0,
        ];

        $timelineLabels = [];
        $timelineStability = [];
        $timelineColors = [];
        $timelineDiagnoses = [];

        foreach ($diagnosesChronological as $idx => $d) {
            $cls = $d->predicted_class;
            if (isset($countsByClass[$cls])) {
                $countsByClass[$cls]++;
            } else {
                $countsByClass[$cls] = 1;
            }

            $conf = floatval($d->confidence);
            $sumConfidence += $conf;
            if ($conf > $maxConfidence) $maxConfidence = $conf;
            if ($conf < $minConfidence) $minConfidence = $conf;

            $probs = $d->getProbabilitiesArray();
            foreach (["Normal", "Abnormal", "History_MI", "MI"] as $k) {
                if (isset($probs[$k])) {
                    $sumProbabilities[$k] += floatval($probs[$k]);
                }
            }

            // Timeline points
            $dateLabel = date("M j, Y", strtotime($d->created_at));
            $timelineLabels[] = "Scan #" . ($idx + 1) . " (" . $dateLabel . ")";
            
            // Patient-facing metric: Normal Sinus Rhythm Stability %
            $normalPct = floatval($probs['Normal'] ?? ($cls === 'Normal' ? $conf : 0));
            $timelineStability[] = round($normalPct, 1);
            $timelineDiagnoses[] = $d->getClassLabel();

            // Point colors matching classification
            if ($cls === 'Normal') {
                $timelineColors[] = '#10b981';
            } elseif ($cls === 'Abnormal') {
                $timelineColors[] = '#f59e0b';
            } elseif ($cls === 'History_MI') {
                $timelineColors[] = '#38bdf8';
            } else {
                $timelineColors[] = '#ef4444';
            }
        }

        $avgConfidence = $totalDiagnoses > 0 ? round($sumConfidence / $totalDiagnoses, 2) : 0;
        $avgProbabilities = [];
        foreach ($sumProbabilities as $k => $sum) {
            $avgProbabilities[$k] = $totalDiagnoses > 0 ? round($sum / $totalDiagnoses, 2) : 0;
        }

        $latestDiagnosis = !empty($diagnosesDesc) ? $diagnosesDesc[0] : null;

        // Health Risk Ratio
        $normalCount = $countsByClass["Normal"] ?? 0;
        $abnormalRiskCount = $totalDiagnoses - $normalCount;
        $normalRatio = $totalDiagnoses > 0 ? round(($normalCount / $totalDiagnoses) * 100, 1) : 0;

        // Patient-Centric Cardiac Health Risk Assessment
        $miAvgProb = $avgProbabilities["MI"] ?? 0;
        $historyMiAvgProb = $avgProbabilities["History_MI"] ?? 0;
        $abnormalAvgProb = $avgProbabilities["Abnormal"] ?? 0;
        $normalAvgProb = $avgProbabilities["Normal"] ?? 0;

        if ($countsByClass["MI"] > 0 || ($latestDiagnosis && $latestDiagnosis->predicted_class === "MI")) {
            $riskAssessment = [
                "level" => "High Risk",
                "color" => "#ef4444",
                "badgeClass" => "badge-prediction-mi",
                "recommendation" => "Acute infarction signs detected — immediate medical care advised",
                "detail" => "Acute MI Probability: " . number_format($miAvgProb, 1) . "% (Urgent care needed)"
            ];
        } elseif ($countsByClass["History_MI"] > 0 || ($latestDiagnosis && $latestDiagnosis->predicted_class === "History_MI")) {
            $riskAssessment = [
                "level" => "Prior Infarction",
                "color" => "#38bdf8",
                "badgeClass" => "badge-prediction-history-mi",
                "recommendation" => "Prior infarction history recorded — routine cardiology follow-up advised",
                "detail" => "Prior Infarction Probability: " . number_format($historyMiAvgProb, 1) . "%"
            ];
        } elseif ($countsByClass["Abnormal"] > 0 || ($latestDiagnosis && $latestDiagnosis->predicted_class === "Abnormal") || $normalRatio < 70) {
            $riskAssessment = [
                "level" => "Moderate Risk",
                "color" => "#f59e0b",
                "badgeClass" => "badge-prediction-abnormal",
                "recommendation" => "Irregular cardiac rhythm detected — specialist review advised",
                "detail" => "Arrhythmia Probability: " . number_format($abnormalAvgProb, 1) . "%"
            ];
        } else {
            $riskAssessment = [
                "level" => "Low Risk",
                "color" => "#10b981",
                "badgeClass" => "badge-prediction-normal",
                "recommendation" => "Normal sinus rhythm — stable cardiac pattern observed",
                "detail" => "Normal Sinus Stability: " . number_format($normalAvgProb, 1) . "%"
            ];
        }

        $stats = [
            "total" => $totalDiagnoses,
            "countsByClass" => $countsByClass,
            "riskAssessment" => $riskAssessment,
            "avgConfidence" => $avgConfidence,
            "maxConfidence" => $maxConfidence,
            "minConfidence" => $totalDiagnoses > 0 ? $minConfidence : 0,
            "avgProbabilities" => $avgProbabilities,
            "latestDiagnosis" => $latestDiagnosis,
            "normalCount" => $normalCount,
            "abnormalRiskCount" => $abnormalRiskCount,
            "normalRatio" => $normalRatio,
            // Chart.js JSON-ready data:
            "pie" => [
                "labels" => ["Normal Rhythm", "Abnormal", "History of MI", "Myocardial Infarction (MI)"],
                "data" => [
                    $countsByClass["Normal"],
                    $countsByClass["Abnormal"],
                    $countsByClass["History_MI"],
                    $countsByClass["MI"]
                ],
                "colors" => ["#10b981", "#f59e0b", "#38bdf8", "#ef4444"]
            ],
            "doughnut" => [
                "labels" => ["Normal Rhythm", "Abnormal", "History of MI", "Myocardial Infarction (MI)"],
                "data" => [
                    $countsByClass["Normal"],
                    $countsByClass["Abnormal"],
                    $countsByClass["History_MI"],
                    $countsByClass["MI"]
                ],
                "colors" => ["#10b981", "#f59e0b", "#38bdf8", "#ef4444"]
            ],
            "timeline" => [
                "labels" => $timelineLabels,
                "stability" => $timelineStability,
                "diagnoses" => $timelineDiagnoses,
                "pointColors" => $timelineColors
            ],
            "bar" => [
                "labels" => ["Normal Sinus", "Abnormal", "Prior Infarction (History MI)", "Acute Infarction (MI)"],
                "data" => [
                    $avgProbabilities["Normal"],
                    $avgProbabilities["Abnormal"],
                    $avgProbabilities["History_MI"],
                    $avgProbabilities["MI"]
                ],
                "colors" => ["#10b981", "#f59e0b", "#38bdf8", "#ef4444"]
            ]
        ];

        return [
            "selectedProfile" => $selectedProfile,
            "userProfiles" => $userProfiles,
            "diagnoses" => $diagnosesDesc,
            "stats" => $stats,
            "period" => $period,
            "fromDate" => $fromDate,
            "toDate" => $toDate,
            "periodLabel" => $periodLabel,
            "totalUnfilteredCount" => $totalUnfilteredCount
        ];
    }
}
