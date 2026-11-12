<?php 
use App\Middleware\Auth;

component("header", [
    "title" => "Select Profile - " . app_name(),
    "dir" => "ltr",
    "hide_nav" => true,
    "body_class" => "landing-page profile-page"
]);
?>

<!-- Navbar -->
<header class="landing-navbar">
    <div class="landing-nav-container">
        <!-- Brand Logo -->
        <a href="<?= home() ?>" class="landing-brand">
            <span class="landing-brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                    <polyline points="3.22 12 7.5 12 9.5 8 13.5 16 15.5 12 20.78 12" stroke="#ffffff" stroke-width="2"></polyline>
                </svg>
            </span>
            <span><?= app_name() ?></span>
        </a>

        <!-- Middle Nav Links -->
        <ul class="landing-nav-links">
            <li><a href="<?= home() ?>" class="landing-nav-link">Home</a></li>
            <?php if (Auth::check()) : ?>
                <li><a href="<?= home() ?>/profiles" class="landing-nav-link active">Profiles</a></li>
                <li><a href="<?= home() ?>/diagnose" class="landing-nav-link">Analysis</a></li>
                <li><a href="<?= home() ?>/statistics" class="landing-nav-link">Statistics</a></li>
                <?php if (Auth::isAdmin()) : ?>
                    <li><a href="<?= home() ?>/admin" class="landing-nav-link" style="color: #fbbf24; font-weight: 700;">Admin</a></li>
                <?php endif; ?>
            <?php else : ?>
                <li><a href="<?= home() ?>/diagnose" class="landing-nav-link">Try Analysis</a></li>
            <?php endif; ?>
        </ul>

        <!-- Right Nav Actions -->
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

<!-- Main Container -->
<main class="profile-container">

    <div class="profile-hero">
        <h1 class="profile-hero-title">Who's using the application?</h1>
        <p class="profile-hero-subtitle">
            Choose a profile to access your ECG records and diagnoses, or create a new profile for a family member.
        </p>
    </div>

    <?php if (!empty($success)) : ?>
        <div class="auth-alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)) : ?>
        <div class="auth-alert" style="max-width: 640px; margin-left: auto; margin-right: auto;">
            <?= is_array($errors) ? implode('<br>', array_map('htmlspecialchars', (array)$errors)) : htmlspecialchars($errors) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($profiles)) : ?>
        <div class="profile-grid">
            <?php foreach ($profiles as $index => $profile) : 
                $gradIndex = $index % 6;
                $isActive = isset($activeProfile) && $activeProfile && $activeProfile->id == $profile->id;
                $age = $profile->getAge();
            ?>
                <div class="profile-card <?= $isActive ? 'active-profile' : '' ?>">
                    <?php if ($isActive) : ?>
                        <span class="profile-card-badge">Active</span>
                    <?php endif; ?>

                    <form action="<?= home() ?>/profiles/delete" method="post" onsubmit="return confirm('Are you sure you want to delete this profile?');">
                        <input type="hidden" name="profile_id" value="<?= $profile->id ?>">
                        <button type="submit" class="profile-btn-delete-card" title="Delete profile">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </form>

                    <div class="profile-avatar avatar-grad-<?= $gradIndex ?>">
                        <?= htmlspecialchars($profile->getInitials() ?: 'P') ?>
                    </div>

                    <h2 class="profile-name"><?= htmlspecialchars($profile->name) ?></h2>

                    <?php if (!empty($profile->relationship)) : ?>
                        <span class="profile-tag"><?= htmlspecialchars($profile->relationship) ?></span>
                    <?php endif; ?>

                    <div class="profile-meta">
                        <?php 
                            $metaParts = [];
                            if (!empty($profile->gender)) $metaParts[] = htmlspecialchars($profile->gender);
                            if ($age !== null) $metaParts[] = $age . ' yrs';
                            echo !empty($metaParts) ? implode(' • ', $metaParts) : 'Ready to record';
                        ?>
                    </div>

                    <div style="display: flex; gap: 8px; width: 100%; margin-top: auto;">
                        <form action="<?= home() ?>/profiles/select" method="post" style="flex: 1; margin: 0;">
                            <input type="hidden" name="profile_id" value="<?= $profile->id ?>">
                            <button type="submit" class="profile-btn-select" style="width: 100%;">
                                <span><?= $isActive ? 'Selected' : 'Select' ?></span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </button>
                        </form>
                        <a href="<?= home() ?>/statistics?profile_id=<?= $profile->id ?>" title="View Statistics" style="display: flex; align-items: center; justify-content: center; padding: 10px 14px; background: rgba(56, 189, 248, 0.12); border: 1px solid rgba(56, 189, 248, 0.35); border-radius: 12px; color: #38bdf8; text-decoration: none; transition: all 0.2s;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Add Profile Card in Grid -->
            <button type="button" class="profile-card-add" data-bs-toggle="modal" data-bs-target="#createProfileModal">
                <span class="profile-add-icon-wrap">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </span>
                <h3 class="profile-add-title">Add Profile</h3>
                <p class="profile-add-desc">Create a new profile for a patient or family member</p>
            </button>
        </div>

    <?php else : ?>

        <!-- Empty State -->
        <div class="profile-empty-state">
            <div class="profile-empty-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
            </div>
            <h2 class="profile-empty-title">Welcome! Create your first profile</h2>
            <p class="profile-empty-text">
                To start tracking ECG recordings and intelligent diagnoses, please set up a profile for yourself or someone in your care.
            </p>
            <button type="button" class="empty-state-btn" data-bs-toggle="modal" data-bs-target="#createProfileModal">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Create Profile</span>
            </button>
        </div>

    <?php endif; ?>

</main>

<!-- Create Profile Modal -->
<div class="modal fade" id="createProfileModal" tabindex="-1" aria-labelledby="createProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content profile-modal-content">
            <div class="modal-header profile-modal-header d-flex justify-content-between align-items-center">
                <h2 class="profile-modal-title" id="createProfileModalLabel">Create New Profile</h2>
                <button type="button" class="profile-modal-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <form action="<?= home() ?>/profiles" method="post">
                <div class="modal-body profile-modal-body">

                    <!-- Name -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Profile Name *</label>
                        <div class="auth-input-pill">
                            <span class="auth-input-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input type="text" name="name" placeholder="Full Name (e.g. Ahmed, Sarah, Mom)" class="auth-input" required autocomplete="name">
                        </div>
                    </div>

                    <!-- Relationship -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Relationship</label>
                        <select name="relationship" class="profile-select-pill">
                            <option value="">Select Relationship</option>
                            <option value="Self">Self</option>
                            <option value="Parent">Parent</option>
                            <option value="Child">Child</option>
                            <option value="Spouse">Spouse</option>
                            <option value="Sibling">Sibling</option>
                            <option value="Patient">Patient</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Gender -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Gender</label>
                        <div class="profile-gender-group">
                            <label style="cursor: pointer; margin: 0;">
                                <input type="radio" name="gender" value="Male" class="profile-gender-input" checked>
                                <span class="profile-gender-option">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="10" cy="14" r="5"></circle>
                                        <line x1="19" y1="5" x2="13.6" y2="10.4"></line>
                                        <polyline points="19 9 19 5 15 5"></polyline>
                                    </svg>
                                    <span>Male</span>
                                </span>
                            </label>

                            <label style="cursor: pointer; margin: 0;">
                                <input type="radio" name="gender" value="Female" class="profile-gender-input">
                                <span class="profile-gender-option">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="9" r="5"></circle>
                                        <line x1="12" y1="14" x2="12" y2="21"></line>
                                        <line x1="9" y1="18" x2="15" y2="18"></line>
                                    </svg>
                                    <span>Female</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div style="margin-bottom: 24px;">
                        <label class="profile-form-label">Date of Birth</label>
                        <div class="auth-input-pill">
                            <span class="auth-input-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </span>
                            <input type="date" name="date_of_birth" class="auth-input" lang="en" style="color-scheme: dark;">
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="auth-btn-signin" style="margin-top: 10px;">
                        Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('createProfileModal');
    if (!modalEl) return;
    
    document.querySelectorAll('[data-bs-target="#createProfileModal"]').forEach(btn => {
        btn.addEventListener('click', function () {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            } else {
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
                let backdrop = document.querySelector('.modal-backdrop');
                if (!backdrop) {
                    backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    document.body.appendChild(backdrop);
                }
            }
        });
    });

    modalEl.querySelectorAll('[data-bs-dismiss="modal"]').forEach(btn => {
        btn.addEventListener('click', function () {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            } else {
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();
            }
        });
    });
});
</script>

<?php component("footer") ?>
