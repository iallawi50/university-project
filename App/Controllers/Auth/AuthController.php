<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\User;
use App\Services\Mailer;


class AuthController extends Controller
{

    public function __construct()
    {
        // Middleware is handled at the route level in web.php
    }


    public function register()
    {

        return view("auth/register");
    }

    public function store()
    {

        $email = strtolower(trim(Request::get("email") ?? Request::get("username") ?? ""));
        $password = Request::get("password");
        $confirmpassword = Request::get("confirmpassword");
        $send = true;
        $data = [
            "email" => $email,
            "errors" => [],
        ];

        // Email Validate
        if (empty($email)) {
            $data["errors"]["email"] = 'Email field is required.';
            $send = false;
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $data["errors"]["email"] = 'Invalid email format.';
            $send = false;
        } else if (User::find($email, "email")) {
            $data["errors"]["email"] = 'Email is already registered.';
            $send = false;
        }


        // Password Validate

        if (empty($password)) {
            $data["errors"]["password"] = 'Password field is required.';
            $send = false;
        } else if (strlen($password) < 8) {
            $data["errors"]["password"] = 'Password must be at least 8 characters.';
            $send = false;
        } else if (!preg_match('/[A-Z]/', $password)) {
            $data["errors"]["password"] = 'Password must contain at least one uppercase letter.';
            $send = false;
        } else if (!preg_match('/[a-z]/', $password)) {
            $data["errors"]["password"] = 'Password must contain at least one lowercase letter.';
            $send = false;
        } else if (!preg_match('/[0-9]/', $password)) {
            $data["errors"]["password"] = 'Password must contain at least one number.';
            $send = false;
        } else if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
            $data["errors"]["password"] = 'Password must contain at least one special character.';
            $send = false;
        } else if ($password != $confirmpassword) {
            $data["errors"]["password"] = 'Passwords do not match.';
            $send = false;
        }

        if ($send) {
            // Check if email verification is enabled in configuration (.env)
            if (Mailer::isEnabled()) {
                $otp = str_pad((string)random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

                $_SESSION['pending_registration'] = [
                    'email' => $email,
                    'password' => $password,
                    'otp' => $otp,
                    'expires_at' => time() + (15 * 60), // 15 minutes validity
                    'created_at' => time()
                ];

                $sendResult = Mailer::sendVerificationCode($email, $otp);
                if (!$sendResult['success']) {
                    $data["errors"]["email"] = "Could not send verification email: " . ($sendResult['error'] ?? 'Please check mail configuration in .env.');
                    unset($_SESSION['pending_registration']);
                    return view("auth/register", $data);
                }

                if (!empty($sendResult['logged'])) {
                    $_SESSION['dev_otp_notice'] = $otp;
                }

                $_SESSION['verify_success'] = "A 4-digit verification code has been sent to {$email}.";
                return redirect("verify-email");
            }

            // Direct registration when email verification is disabled (MAIL_ENABLED=false)
            User::create([
                "email" => $email,
                "password" => sha1($password),
            ]);

            $user = User::find($email, "email");
            $_SESSION['user'] = $user;

            return redirect("profiles");
        }


        return view("auth/register", $data);
    }

    public function showVerify()
    {
        if (!isset($_SESSION['pending_registration'])) {
            return redirect("register");
        }

        $pending = $_SESSION['pending_registration'];
        $errors = $_SESSION['verify_errors'] ?? [];
        $success = $_SESSION['verify_success'] ?? null;
        $devOtp = $_SESSION['dev_otp_notice'] ?? null;

        unset($_SESSION['verify_errors'], $_SESSION['verify_success']);

        return view("auth/verify", [
            "email" => $pending['email'],
            "errors" => $errors,
            "success" => $success,
            "devOtp" => $devOtp,
        ]);
    }

    public function verify()
    {
        if (!isset($_SESSION['pending_registration'])) {
            return redirect("register");
        }

        $pending = $_SESSION['pending_registration'];
        $code = trim(Request::get("code") ?? "");
        if (empty($code)) {
            $code = trim(
                (Request::get("d1") ?? "") .
                (Request::get("d2") ?? "") .
                (Request::get("d3") ?? "") .
                (Request::get("d4") ?? "")
            );
        }

        if (empty($code)) {
            $_SESSION['verify_errors'] = ["code" => "Please enter the 4-digit verification code."];
            return redirect("verify-email");
        }

        if (strlen($code) !== 4 || !ctype_digit($code)) {
            $_SESSION['verify_errors'] = ["code" => "Verification code must be exactly 4 digits."];
            return redirect("verify-email");
        }

        if (time() > $pending['expires_at']) {
            $_SESSION['verify_errors'] = ["code" => "Verification code has expired. Please request a new code."];
            return redirect("verify-email");
        }

        if ($code !== $pending['otp']) {
            $_SESSION['verify_errors'] = ["code" => "Incorrect verification code. Please check and try again."];
            return redirect("verify-email");
        }

        // Verification successful: Ensure email is not registered in the meantime
        if (User::find($pending['email'], "email")) {
            unset($_SESSION['pending_registration']);
            $_SESSION['verify_errors'] = ["general" => "This email address is already registered."];
            return redirect("login");
        }

        // Create verified user
        User::create([
            "email" => $pending['email'],
            "password" => sha1($pending['password']),
        ]);

        $user = User::find($pending['email'], "email");
        unset(
            $_SESSION['pending_registration'],
            $_SESSION['verify_errors'],
            $_SESSION['verify_success'],
            $_SESSION['dev_otp_notice']
        );

        $_SESSION['user'] = $user;
        $_SESSION['profile_success'] = "Email verified successfully! Welcome to " . app_name() . ".";

        return redirect("profiles");
    }

    public function resendCode()
    {
        if (!isset($_SESSION['pending_registration'])) {
            return redirect("register");
        }

        $email = $_SESSION['pending_registration']['email'];
        $otp = str_pad((string)random_int(1000, 9999), 4, '0', STR_PAD_LEFT);

        $_SESSION['pending_registration']['otp'] = $otp;
        $_SESSION['pending_registration']['expires_at'] = time() + (15 * 60);

        $sendResult = Mailer::sendVerificationCode($email, $otp);
        if (!$sendResult['success']) {
            $_SESSION['verify_errors'] = ["general" => "Could not resend email: " . ($sendResult['error'] ?? 'Please try again later.')];
            return redirect("verify-email");
        }

        if (!empty($sendResult['logged'])) {
            $_SESSION['dev_otp_notice'] = $otp;
        } else {
            unset($_SESSION['dev_otp_notice']);
        }

        $_SESSION['verify_success'] = "A new 4-digit verification code has been sent to {$email}.";
        return redirect("verify-email");
    }

    public function cancelVerification()
    {
        unset(
            $_SESSION['pending_registration'],
            $_SESSION['verify_errors'],
            $_SESSION['verify_success'],
            $_SESSION['dev_otp_notice']
        );
        return redirect("register");
    }

    public function login()
    {
        return view("auth/login");
    }

    public function authentication()
    {
        $loginInput = strtolower(trim(Request::get("email") ?? Request::get("username") ?? ""));
        $password = Request::get("password");
        $user = User::find($loginInput, "email", "=");
        if (!$user) {
            $user = User::find($loginInput, "username", "=");
        }
        
        $data = [
            "email" => $loginInput,
        ];

        if (!empty($loginInput) && !empty($password)) {
            $hashedPassword = sha1($password);
            if ($user) {
                $userIdentifier = $user->email ?? $user->username ?? "";
                if (strtolower($userIdentifier) == $loginInput && $user->getPassword() == $hashedPassword) {
                    $_SESSION["user"] = $user;
                    return redirect("profiles");
                } else {
                    $data["errors"] = "The provided credentials do not match our records.";
                }
            } else {
                $data["errors"] = "The provided credentials do not match our records.";
            }
        } else {
            $data["errors"] = "Please fill in all required fields.";
        }

        return view("auth/login", $data);
    }


    public function logout()
    {
        unset($_SESSION["user"]);
        unset($_SESSION["active_profile"]);
        return back();
    }
}
