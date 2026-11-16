<?php

namespace App\Controllers;

use App\App;
use App\Core\Request;
use App\Models\Diagnosis;
use App\Models\Profile;
use App\Middleware\Auth;
use App\QueryBuilder;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class DiagnosisController extends Controller
{
    public function index()
    {
        $activeProfile = null;
        $userProfiles = [];
        $recentDiagnoses = [];

        if (Auth::check()) {
            $userId = $_SESSION["user"]->id;
            $userProfiles = QueryBuilder::select("profiles", ["user_id", "=", $userId], false, Profile::class);

            if (isset($_SESSION["active_profile"])) {
                // Ensure active profile still belongs to this user
                $found = false;
                foreach ($userProfiles as $p) {
                    if ($p->id == $_SESSION["active_profile"]->id) {
                        $activeProfile = $p;
                        $_SESSION["active_profile"] = $p;
                        $found = true;
                        break;
                    }
                }
                if (!$found && !empty($userProfiles)) {
                    $activeProfile = $userProfiles[0];
                    $_SESSION["active_profile"] = $activeProfile;
                }
            } else if (!empty($userProfiles)) {
                $activeProfile = $userProfiles[0];
                $_SESSION["active_profile"] = $activeProfile;
            }

            if ($activeProfile) {
                $recentDiagnoses = QueryBuilder::select("diagnoses", ["profile_id", "=", $activeProfile->id], false, Diagnosis::class);
                if (is_array($recentDiagnoses)) {
                    $recentDiagnoses = array_reverse($recentDiagnoses);
                }
            }
        }

        $result = $_SESSION["diagnose_result"] ?? null;
        $invalidImageError = $_SESSION["diagnose_invalid_image"] ?? null;
        $error = $_SESSION["diagnose_error"] ?? null;
        $imagePath = $_SESSION["diagnose_image"] ?? null;

        unset(
            $_SESSION["diagnose_result"],
            $_SESSION["diagnose_invalid_image"],
            $_SESSION["diagnose_error"],
            $_SESSION["diagnose_image"]
        );

        return view("diagnose/index", [
            "activeProfile" => $activeProfile,
            "userProfiles" => $userProfiles,
            "recentDiagnoses" => $recentDiagnoses,
            "result" => $result,
            "invalidImageError" => $invalidImageError,
            "error" => $error,
            "imagePath" => $imagePath,
            "isGuest" => !Auth::check(),
        ]);
    }

    public function predict()
    {
        // 1. Check file upload
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['diagnose_error'] = "Please select an ECG file to upload.";
            return redirect("diagnose");
        }

        $file = $_FILES['file'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions)) {
            $_SESSION['diagnose_error'] = "Unsupported file format. Allowed formats: PNG, JPG, JPEG, PDF.";
            return redirect("diagnose");
        }

        // 2. Save file to public/uploads/ecg/
        $uploadDir = __DIR__ . '/../../public/uploads/ecg/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . uniqid() . '.' . $ext;
        $destination = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $_SESSION['diagnose_error'] = "Failed to save file on the server.";
            return redirect("diagnose");
        }

        $publicImagePath = asset('uploads/ecg/' . $fileName);
        $_SESSION['diagnose_image'] = $publicImagePath;

        // 3. Send file to AI API endpoint using Guzzle
        $baseUrl = App::$entries['config']['ai']['base_url'] ?? $_ENV['AI_API_BASE_URL'];
        $apiUrl = rtrim($baseUrl, '/') . '/predict';

        $client = new Client([
            'timeout' => 30.0,
        ]);

        try {
            $response = $client->post($apiUrl, [
                'multipart' => [
                    [
                        'name'     => 'file',
                        'contents' => fopen($destination, 'r'),
                        'filename' => $file['name'],
                    ]
                ]
            ]);

            $statusCode = $response->getStatusCode();
            if ($statusCode !== 200) {
                $_SESSION['diagnose_error'] = "AI prediction server responded with unexpected status code: $statusCode";
                return redirect("diagnose");
            }

            $responseBody = (string) $response->getBody();
            $data = json_decode($responseBody, true);
        } catch (GuzzleException $e) {
            $_SESSION['diagnose_error'] = "Unable to connect to AI prediction server ($apiUrl): " . $e->getMessage();
            return redirect("diagnose");
        } catch (\Throwable $e) {
            $_SESSION['diagnose_error'] = "Unexpected error while processing request: " . $e->getMessage();
            return redirect("diagnose");
        }

        if (!$data || !isset($data['confidence'])) {
            $_SESSION['diagnose_error'] = "Unexpected response from AI prediction server.";
            return redirect("diagnose");
        }

        $confidence = floatval($data['confidence']);
        $prediction = $data['prediction'] ?? 'Unknown';
        $allProbabilities = $data['all_probabilities'] ?? [];

        // 4. Check confidence requirement:
        // If confidence is below 90%, report invalid ECG image
        // if ($confidence < 90.0) {
        //     $_SESSION['diagnose_invalid_image'] = "The uploaded image could not be verified as a valid ECG strip (AI confidence: " . number_format($confidence, 1) . "% is below 90%). Please upload a standard, clear ECG strip.";
        //     if (file_exists($destination)) {
        //         @unlink($destination);
        //     }
        //     unset($_SESSION['diagnose_image']);
        //     return redirect("diagnose");
        // }

        // 5. If confidence >= 90, store result
        $_SESSION['diagnose_result'] = $data;

        // If authenticated, save to database under active profile
        if (Auth::check()) {
            $activeProfile = $_SESSION['active_profile'] ?? null;
            if (!$activeProfile) {
                $userProfiles = QueryBuilder::select("profiles", ["user_id", "=", $_SESSION["user"]->id], false, Profile::class);
                if (!empty($userProfiles)) {
                    $activeProfile = $userProfiles[0];
                    $_SESSION['active_profile'] = $activeProfile;
                }
            }

            if ($activeProfile) {
                Diagnosis::create([
                    'profile_id' => $activeProfile->id,
                    'predicted_class' => $prediction,
                    'confidence' => $confidence,
                    'probabilities' => json_encode($allProbabilities),
                    'image_path' => 'uploads/ecg/' . $fileName,
                ]);
            }
        }

        return redirect("diagnose");
    }
}
