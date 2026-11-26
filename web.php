<?php

require __DIR__ . "/__init.php";

use App\Core\Route;
use App\Core\Request;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\ProfileController;
use App\Controllers\DiagnosisController;
use App\Controllers\StatisticsController;
use App\Controllers\AdminController;

Route::make()
->get("", [HomeController::class, "index"])
// Authentication
->get("register", [AuthController::class, "register"], "guest")
->post("register", [AuthController::class, "store"], "guest")
->get("verify-email", [AuthController::class, "showVerify"], "guest")
->post("verify-email", [AuthController::class, "verify"], "guest")
->post("verify-email/resend", [AuthController::class, "resendCode"], "guest")
->post("verify-email/cancel", [AuthController::class, "cancelVerification"], "guest")
->get("login", [AuthController::class, "login"], "guest")
->post("login", [AuthController::class, "authentication"], "guest")
->post("logout", [AuthController::class, "logout"], "auth")
// Profiles
->get("profiles", [ProfileController::class, "index"], "auth")
->post("profiles", [ProfileController::class, "store"], "auth")
->post("profiles/select", [ProfileController::class, "select"], "auth")
->post("profiles/delete", [ProfileController::class, "delete"], "auth")
// Diagnosis
->get("diagnose", [DiagnosisController::class, "index"])
->post("diagnose", [DiagnosisController::class, "predict"])
// Statistics
->get("statistics", [StatisticsController::class, "index"], "auth")
->get("statistics/report", [StatisticsController::class, "report"], "auth")
// Admin Management (General Administration Only - No Clinical Telemetry/Report Access)
->get("admin", [AdminController::class, "index"], "admin")
->post("admin/users/update", [AdminController::class, "updateUser"], "admin")
->post("admin/users/toggle-admin", [AdminController::class, "toggleAdmin"], "admin")
->post("admin/users/delete", [AdminController::class, "deleteUser"], "admin")
->post("admin/profiles/update", [AdminController::class, "updateProfile"], "admin")
->post("admin/profiles/delete", [AdminController::class, "deleteProfile"], "admin")
->post("admin/profiles/create", [AdminController::class, "createProfile"], "admin")

->resolve(Request::uri(), Request::method());
