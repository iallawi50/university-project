<?php component("header", [
    "title" => "Verify Email - " . app_name(),
    "dir" => "ltr",
    "hide_nav" => true,
    "body_class" => "auth-page"
]) ?>

<div class="auth-container">
    <div class="auth-card">

        <div class="auth-header">
            <div class="verify-icon-badge">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
            </div>
            <h1 class="auth-title">Verify Your Email</h1>
            <p class="auth-subtitle">
                Please enter the 4-digit code sent to<br>
                <strong style="color: #00bfa5;"><?= htmlspecialchars($email ?? '') ?></strong>
            </p>
        </div>

        <?php if (!empty($errors)) : ?>
            <div class="auth-alert">
                <?= is_array($errors) ? implode('<br>', array_map('htmlspecialchars', (array)$errors)) : htmlspecialchars($errors) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)) : ?>
            <div class="auth-alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($devOtp)) : ?>
            <div class="auth-dev-badge">
                <span class="auth-dev-tag">LOCAL DEV</span>
                <span>Verification Code: <strong style="color: #00bfa5; font-size: 16px; letter-spacing: 2px;"><?= htmlspecialchars($devOtp) ?></strong></span>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= home() ?>/verify-email" id="otpForm">
            <input type="hidden" name="code" id="fullOtpInput" value="">

            <div class="otp-inputs-wrap">
                <input type="text" name="d1" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]*" autofocus autocomplete="one-time-code">
                <input type="text" name="d2" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]*">
                <input type="text" name="d3" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]*">
                <input type="text" name="d4" maxlength="1" class="otp-box" inputmode="numeric" pattern="[0-9]*">
            </div>

            <button type="submit" class="auth-btn-signin" style="margin-top: 12px;">Verify & Proceed</button>
        </form>

        <div class="auth-footer" style="margin-top: 24px; display: flex; flex-direction: column; gap: 10px;">
            <form method="post" action="<?= home() ?>/verify-email/resend" style="margin: 0;">
                <span>Didn't receive the code? </span>
                <button type="submit" class="auth-link-button">Resend Code</button>
            </form>

            <form method="post" action="<?= home() ?>/verify-email/cancel" style="margin: 0;">
                <button type="submit" class="auth-link-button" style="color: #64748b; font-size: 13px;">
                    &larr; Wrong email address? Change email
                </button>
            </form>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const boxes = document.querySelectorAll('.otp-box');
    const fullInput = document.getElementById('fullOtpInput');
    const form = document.getElementById('otpForm');

    if (!boxes.length) return;

    function updateFullCode() {
        let code = '';
        boxes.forEach(b => code += b.value);
        if (fullInput) fullInput.value = code;
    }

    boxes.forEach((box, index) => {
        // Auto-advance on input
        box.addEventListener('input', function (e) {
            const val = this.value.replace(/[^0-9]/g, '');
            this.value = val ? val[val.length - 1] : '';
            updateFullCode();

            if (this.value && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }

            // Auto-submit when all 4 digits are entered
            let allFilled = true;
            boxes.forEach(b => { if (!b.value) allFilled = false; });
            if (allFilled && index === boxes.length - 1) {
                form.submit();
            }
        });

        // Backspace to move to previous box
        box.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && !this.value && index > 0) {
                boxes[index - 1].focus();
            }
        });

        // Paste support: paste 4 digits at once
        box.addEventListener('paste', function (e) {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text').trim().replace(/[^0-9]/g, '');
            if (!text) return;

            for (let i = 0; i < boxes.length; i++) {
                boxes[i].value = text[i] || '';
            }
            updateFullCode();

            const nextIndex = Math.min(text.length, boxes.length - 1);
            boxes[nextIndex].focus();

            if (text.length >= 4) {
                form.submit();
            }
        });
    });
});
</script>

<?php component("footer") ?>
