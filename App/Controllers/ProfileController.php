<?php

namespace App\Controllers;

use App\Core\Request;
use App\Models\Profile;
use App\Models\User;
use App\Middleware\Auth;
use App\QueryBuilder;

class ProfileController extends Controller
{
    public function index()
    {
        Auth::auth();

        $userId = $_SESSION["user"]->id;
        $profiles = QueryBuilder::select("profiles", ["user_id", "=", $userId], false, Profile::class);

        $errors = $_SESSION["profile_errors"] ?? [];
        $success = $_SESSION["profile_success"] ?? null;
        unset($_SESSION["profile_errors"], $_SESSION["profile_success"]);

        return view("profiles/index", [
            "profiles" => $profiles,
            "activeProfile" => $_SESSION["active_profile"] ?? null,
            "errors" => $errors,
            "success" => $success,
        ]);
    }

    public function store()
    {
        Auth::auth();

        $name = trim(Request::get("name") ?? "");
        $relationship = trim(Request::get("relationship") ?? "");
        $gender = trim(Request::get("gender") ?? "");
        $dob = trim(Request::get("date_of_birth") ?? "");

        $errors = [];

        if (empty($name)) {
            $errors["name"] = "يرجى كتابة اسم الملف الشخصي (Profile Name)";
        }

        if (!empty($errors)) {
            $_SESSION["profile_errors"] = $errors;
            return redirect("profiles");
        }

        $data = [
            "name" => $name,
            "relationship" => !empty($relationship) ? $relationship : null,
            "gender" => !empty($gender) ? $gender : null,
            "date_of_birth" => !empty($dob) ? $dob : null,
            "user_id" => $_SESSION["user"]->id,
        ];

        Profile::create($data);

        // Fetch newly created profile and set as active profile
        $userProfiles = QueryBuilder::select("profiles", ["user_id", "=", $_SESSION["user"]->id], false, Profile::class);
        if (!empty($userProfiles)) {
            $_SESSION["active_profile"] = end($userProfiles);
        }

        $_SESSION["profile_success"] = "تم إنشاء البروفايل بنجاح!";
        return redirect("profiles");
    }

    public function select()
    {
        Auth::auth();

        $profileId = Request::get("profile_id");
        $userId = $_SESSION["user"]->id;

        $profile = Profile::find($profileId);

        if ($profile && $profile->user_id == $userId) {
            $_SESSION["active_profile"] = $profile;
            return redirect("diagnose");
        }

        return redirect("profiles");
    }

    public function delete()
    {
        Auth::auth();

        $profileId = Request::get("profile_id");
        $userId = $_SESSION["user"]->id;

        $profile = Profile::find($profileId);

        if ($profile && $profile->user_id == $userId) {
            Profile::delete($profileId);
            if (isset($_SESSION["active_profile"]) && $_SESSION["active_profile"]->id == $profileId) {
                unset($_SESSION["active_profile"]);
            }
            $_SESSION["profile_success"] = "تم حذف البروفايل بنجاح";
        }

        return redirect("profiles");
    }
}

