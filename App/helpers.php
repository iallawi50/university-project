<?php

use App\App;
use App\Middleware\Auth;


function app_name($default = "CardioWeb")
{
    return App::$entries["config"]["app"]["name"] ?? $default;
}
function home()
{
    $scheme = $_SERVER["REQUEST_SCHEME"] ?? ((isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== 'off') ? "https" : "http");
    $host = $_SERVER["HTTP_HOST"] ?? ($_SERVER["SERVER_NAME"] ?? "localhost");
    $url = trim(App::$entries["config"]["app"]["url"] ?? "", "/");
    return rtrim($scheme . "://" . $host . "/" . $url, "/");
}

function asset($path = null)
{
    if (!$path) {
        return home() . "/public/";
    }

    $trimmed = ltrim($path, "/");
    $cleanPath = explode("?", $trimmed)[0];
    $filePath = dirname(__DIR__) . "/public/" . $cleanPath;

    $version = "";
    if (file_exists($filePath) && !str_contains($trimmed, "?")) {
        $version = "?v=" . filemtime($filePath);
    }

    return home() . "/public/" . $trimmed . $version;
}

function view($VIEW_NAME, $data = null)
{
    if ($data) {
        extract($data);
    }
    $file = dirname(__DIR__) . "/views/$VIEW_NAME.view.php";
    if (!file_exists($file) && file_exists(dirname(__DIR__) . "/views/" . ucfirst($VIEW_NAME) . ".view.php")) {
        $file = dirname(__DIR__) . "/views/" . ucfirst($VIEW_NAME) . ".view.php";
    }
    require $file;
}

function component($COMPONENT_NAME, $data = null)
{
    if ($data) {
        extract($data);
    }
    require dirname(__DIR__) . "/views/components/$COMPONENT_NAME.component.php";
}

function redirect($to)
{
    $to = ltrim($to, "/");
    header("Location: " . home() . "/" . $to);
    exit;
}

function redirect_home()
{
    redirect("");
}

function back()
{
    header("Location: " . ($_SERVER["HTTP_REFERER"] ?? (home() . "/")));
    exit;
}


function notfound()
{
    redirect(home() . "/404.php");
}


function notauthorized($msg = "غير مصرح")
{
    $_SESSION["not-authorized"] = $msg;
    return redirect_home();
}


function user()
{
    return Auth::user();
}
