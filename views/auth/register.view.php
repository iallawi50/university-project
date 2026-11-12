<?php component("header", [
    "title" => "Create Account - " . app_name(),
    "dir" => "ltr",
    "hide_nav" => true,
    "body_class" => "auth-page"
]) ?>

<div class="auth-container">
    <form method="post" action="<?= home() ?>/register" class="auth-card">

        <div class="auth-header">
            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">Sign up to get started with your account</p>
        </div>

        <?php if (!empty($errors)) : ?>
            <div class="auth-alert">
                <?= is_array($errors) ? implode('<br>', array_map('htmlspecialchars', array_filter($errors))) : htmlspecialchars($errors) ?>
            </div>
        <?php endif; ?>

        <div class="auth-input-pill">
            <span class="auth-input-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
            </span>
            <input type="email" name="email" value="<?= htmlspecialchars($email ?? $username ?? '') ?>" placeholder="Email" class="auth-input" required autocomplete="email">
        </div>

        <div class="auth-input-pill">
            <span class="auth-input-icon">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5zm3 8V7a3 3 0 0 0-6 0v3h6z" clip-rule="evenodd" />
                </svg>
            </span>
            <input type="password" name="password" placeholder="Password" class="auth-input" required autocomplete="new-password">
        </div>

        <div class="auth-input-pill">
            <span class="auth-input-icon">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                    <path fill-rule="evenodd" d="M12 2a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V7a5 5 0 0 0-5-5zm3 8V7a3 3 0 0 0-6 0v3h6z" clip-rule="evenodd" />
                </svg>
            </span>
            <input type="password" name="confirmpassword" placeholder="Confirm Password" class="auth-input" required autocomplete="new-password">
        </div>

        <button type="submit" class="auth-btn-signin" style="margin-top: 8px;">Sign up</button>
<!-- 
        <div class="auth-divider">
            <span class="auth-divider-line"></span>
            <span class="auth-divider-text">or</span>
            <span class="auth-divider-line"></span>
        </div> -->

        <!-- <button type="button" class="auth-btn-social">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="#000000">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
            </svg>
            <span>Continue with Google</span>
        </button> -->
<!-- 
        <button type="button" class="auth-btn-social">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="#000000">
                <rect x="2" y="2" width="9.5" height="9.5" />
                <rect x="12.5" y="2" width="9.5" height="9.5" />
                <rect x="2" y="12.5" width="9.5" height="9.5" />
                <rect x="12.5" y="12.5" width="9.5" height="9.5" />
            </svg>
            <span>Continue with Microsoft</span>
        </button> -->

        <p class="auth-footer">
            Already have an account ? <a href="<?= home() ?>/login" class="auth-signup-link">Sign In</a>
        </p>
    </form>
</div>

<?php component("footer") ?>
