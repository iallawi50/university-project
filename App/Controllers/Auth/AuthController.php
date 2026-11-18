<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\User;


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
