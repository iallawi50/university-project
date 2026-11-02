<?php

use App\App;
use App\Middleware\Auth;


function app_name($default = "Ali Framework")
{
    return App::$entries["config"]["app"]["name"] ?? $default;
}
function home()
{
    $scheme = $_SERVER["REQUEST_SCHEME"] ?? ((isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== 'off') ? "https" : "http");
    $host = $_SERVER["HTTP_HOST"] ?? ($_SERVER["SERVER_NAME"] ?? "localhost");
    $url = App::$entries["config"]["app"]["url"] ?? "";
    return $scheme . "://" . $host . "/" . $url;
}

function asset($path = null)
{
 
    return $path ? home() . "/public/" . $path : home() . "/public/";
}

function view($VIEW_NAME, $data = null)
{
    if ($data) {
        extract($data);
    }
    require "./views/$VIEW_NAME.view.php";
}

function component($COMPONENT_NAME, $data = null)
{
    if ($data) {
        extract($data);
    }
    require "./views/components/$COMPONENT_NAME.component.php";
}

function redirect($to)
{
    header("Location: " . home() . "/" . $to);
}

function redirect_home()
{
    redirect("");
}

function back()
{
    header("Location: " . $_SERVER["HTTP_REFERER"]);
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
