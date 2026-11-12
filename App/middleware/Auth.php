<?php

namespace App\Middleware;

use App\Models\User;

class Auth
{

    public static function user()
    {
        if (self::check()) {
            $user = new User;
            $user->id= $_SESSION["user"]->id;
            $user->name=$_SESSION["user"]->name;
            $user->username=$_SESSION["user"]->username;
        } else {
            $user = new User;
            $user->id = null;
        }
        return $user;
    }

    public static function check()
    {


        if (isset($_SESSION['user']) && !is_null($_SESSION['user'])) {
            return true;
        } else {
            return false;
        }
    }


    public static function auth()
    {
        if (!self::check()) {
            return redirect_home();
        }
    }

    public static function guest()
    {
        if (self::check()) {
            return redirect_home();
        }
    }

    public static function isAdmin()
    {
        if (!self::check()) {
            return false;
        }
        $userId = $_SESSION["user"]->id ?? null;
        if (!$userId) {
            return false;
        }
        $user = User::find($userId);
        return $user && !empty($user->is_admin);
    }

    public static function admin()
    {
        self::auth();
        if (!self::isAdmin()) {
            return notauthorized("Admin access required.");
        }
    }
}
