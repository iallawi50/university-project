<?php

use App\App;
use App\Models\User;
use App\Middleware\Auth;

if (isset($_SESSION["user"])) {
  $freshUser = User::find($_SESSION["user"]->id);
  if (!$freshUser) {
    unset($_SESSION["user"]);
  } else {
    $_SESSION["user"]->is_admin = $freshUser->is_admin;
  }
}

$isRtl = ($dir ?? 'rtl') === 'rtl';
?>


<!doctype html>
<html lang="<?= $isRtl ? 'ar' : 'en' ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? app_name() ?></title>
  <?php if ($isRtl) : ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" integrity="sha384-nU14brUcp6StFntEOOEBvcJm4huWjB0OcIeQ3fltAfSmuZFrkAif0T+UtNGlKKQv" crossorigin="anonymous">
  <?php else : ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="<?= asset("logo.png") ?>">
  <link rel="stylesheet" href="<?= asset("css/app.css") ?>">
  <?php if (!empty($styles)) : ?>
    <?php foreach ((array)$styles as $style) : ?>
      <link rel="stylesheet" href="<?= asset($style) ?>">
    <?php endforeach; ?>
  <?php endif; ?>
</head>

<body dir="<?= $isRtl ? 'rtl' : 'ltr' ?>" class="<?= $body_class ?? '' ?>">
  <?php if (!($hide_nav ?? false)) : ?>
  <header class="landing-navbar">
    <div class="landing-nav-container">
      <a href="<?= home() ?>" class="landing-brand">
        <span class="landing-brand-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
            <polyline points="3.22 12 7.5 12 9.5 8 13.5 16 15.5 12 20.78 12" stroke="#ffffff" stroke-width="2"></polyline>
          </svg>
        </span>
        <span><?= app_name() ?></span>
      </a>

      <ul class="landing-nav-links">
        <li><a href="<?= home() ?>" class="landing-nav-link">Home</a></li>
        <?php if (Auth::check()) : ?>
          <li><a href="<?= home() ?>/profiles" class="landing-nav-link">Profiles</a></li>
          <li><a href="<?= home() ?>/diagnose" class="landing-nav-link">Analysis</a></li>
          <li><a href="<?= home() ?>/statistics" class="landing-nav-link">Statistics</a></li>
          <?php if (Auth::isAdmin()) : ?>
            <li><a href="<?= home() ?>/admin" class="landing-nav-link" style="color: #fbbf24; font-weight: 700;">Admin</a></li>
          <?php endif; ?>
        <?php else : ?>
          <li><a href="<?= home() ?>/diagnose" class="landing-nav-link">Try Analysis</a></li>
          <li><a href="<?= home() ?>#about" class="landing-nav-link">About</a></li>
          <li><a href="<?= home() ?>#how-it-work" class="landing-nav-link">How it works</a></li>
        <?php endif; ?>
      </ul>

      <div class="landing-nav-actions">
        <?php if (Auth::check()) : ?>
          <a href="<?= home() ?>/profiles" class="btn-nav-login">Profiles</a>
          <form action="<?= home() ?>/logout" method="post" style="margin: 0;">
            <button type="submit" class="btn-nav-signup" style="background: none; border: none; cursor: pointer;">Sign Out</button>
          </form>
        <?php else : ?>
          <a href="<?= home() ?>/login" class="btn-nav-login">Login</a>
          <a href="<?= home() ?>/register" class="btn-nav-signup">Sign Up</a>
        <?php endif; ?>
      </div>
    </div>
  </header>
  <?php endif; ?>

  <?php
  if (isset($_SESSION["not-authorized"])) : ?>

    <div class="alert alert-danger text-center"><?= $_SESSION["not-authorized"] ?></div>

    <?php unset($_SESSION["not-authorized"]); ?>

  <?php elseif (isset($_SESSION["post-deleted"])) : ?>

    <div class="alert alert-success text-center"><?= $_SESSION["authorized"] ?></div>

    <?php unset($_SESSION["authorized"]); ?>

  <?php endif ?>
