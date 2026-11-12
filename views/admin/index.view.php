<?php
use App\Middleware\Auth;

component("header", [
    "title" => "System Administration - " . app_name(),
    "dir" => "ltr",
    "hide_nav" => true,
    "body_class" => "landing-page admin-page"
]);

$successMessage = $_SESSION['admin_success'] ?? null;
$errorMessage = $_SESSION['admin_error'] ?? null;
unset($_SESSION['admin_success'], $_SESSION['admin_error']);

$currentUser = Auth::user();
$currentUserId = $_SESSION['user']->id ?? null;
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
            <li><a href="<?= home() ?>/profiles" class="landing-nav-link">Profiles</a></li>
            <li><a href="<?= home() ?>/diagnose" class="landing-nav-link">Analysis</a></li>
            <li><a href="<?= home() ?>/statistics" class="landing-nav-link">Statistics</a></li>
            <li><a href="<?= home() ?>/admin" class="landing-nav-link active" style="color: #00bfa5; font-weight: 700;">Admin</a></li>
        </ul>

        <!-- Right Nav Actions -->
        <div class="landing-nav-actions">
            <a href="<?= home() ?>/profiles" class="btn-nav-login">Profiles</a>
            <form action="<?= home() ?>/logout" method="post" style="margin: 0;">
                <button type="submit" class="btn-nav-signup" style="background: none; border: none; cursor: pointer;">Sign Out</button>
            </form>
        </div>
    </div>
</header>

<!-- Main Admin Dashboard Container -->
<main class="admin-container">

    <!-- Header Section -->
    <div class="admin-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="admin-badge-top">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span>General Administration</span>
                </span>
                <h1 class="admin-title">System Directory & Access Control</h1>
                <p class="admin-subtitle">Manage registered users, inspect and edit user profiles, and manage system administrators.</p>
            </div>
            <div>
                <span style="font-size: 13px; color: #8fa0b5; background: #141f30; padding: 10px 16px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.08); display: inline-flex; align-items: center; gap: 8px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#00bfa5" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Logged in as: <strong style="color: #00bfa5;"><?= htmlspecialchars($_SESSION['user']->email ?? '') ?></strong></span>
                </span>
            </div>
        </div>
    </div>

    <!-- Medical Data Privacy & Segregation Alert -->
    <div class="admin-privacy-alert">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>
        <div>
            <strong style="color: #ffffff; display: block; margin-bottom: 2px;">Patient Clinical Privacy Enforced:</strong>
            Administrative privileges are strictly limited to user accounts and patient profile directories. Clinical electrocardiogram analyses, waveforms, and diagnostic reports remain private and accessible only to their respective profile owners.
        </div>
    </div>

    <!-- Flash Notifications -->
    <?php if ($successMessage) : ?>
        <div class="alert alert-success d-flex align-items-center gap-2" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4); color: #34d399; border-radius: 14px; padding: 14px 20px; margin-bottom: 24px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span><?= htmlspecialchars($successMessage) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage) : ?>
        <div class="alert alert-danger d-flex align-items-center gap-2" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); color: #f87171; border-radius: 14px; padding: 14px 20px; margin-bottom: 24px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span><?= htmlspecialchars($errorMessage) ?></span>
        </div>
    <?php endif; ?>

    <!-- 4 Summary KPI Cards -->
    <div class="admin-kpi-grid">
        <!-- Card 1: Total Users -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-icon" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div>
                <div class="admin-kpi-value"><?= number_format($totalUsers) ?></div>
                <div class="admin-kpi-label">Registered Users</div>
            </div>
        </div>

        <!-- Card 2: Total Profiles -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-icon" style="background: rgba(0, 191, 165, 0.15); color: #00bfa5;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <div>
                <div class="admin-kpi-value"><?= number_format($totalProfiles) ?></div>
                <div class="admin-kpi-label">Patient Profiles</div>
            </div>
        </div>

        <!-- Card 3: Total Admins -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-icon" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
            </div>
            <div>
                <div class="admin-kpi-value"><?= number_format($totalAdmins) ?></div>
                <div class="admin-kpi-label">Administrators</div>
            </div>
        </div>

        <!-- Card 4: Clinical Isolation Status -->
        <div class="admin-kpi-card">
            <div class="admin-kpi-icon" style="background: rgba(16, 185, 129, 0.15); color: #34d399;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div>
                <div class="admin-kpi-value" style="font-size: 20px; color: #34d399;">Protected</div>
                <div class="admin-kpi-label">Medical Data Isolated</div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="admin-tabs">
        <a href="#users" class="admin-tab-btn <?= ($activeTab !== 'profiles') ? 'active' : '' ?>" id="tabUsersBtn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
            </svg>
            <span>Users Directory</span>
            <span class="admin-tab-badge"><?= count($users) ?></span>
        </a>
        <a href="#profiles" class="admin-tab-btn <?= ($activeTab === 'profiles') ? 'active' : '' ?>" id="tabProfilesBtn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <line x1="19" y1="8" x2="19" y2="14"></line>
                <line x1="22" y1="11" x2="16" y2="11"></line>
            </svg>
            <span>Patient Profiles</span>
            <span class="admin-tab-badge"><?= count($profiles) ?></span>
        </a>
    </div>

    <!-- SECTION 1: Users Directory -->
    <div id="sectionUsers" style="<?= ($activeTab === 'profiles') ? 'display: none;' : '' ?>">
        <div class="admin-table-card">
            <!-- Toolbar -->
            <div class="admin-table-toolbar">
                <div class="admin-search-wrap">
                    <svg class="admin-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" id="searchUsersInput" placeholder="Filter users by email or ID..." class="admin-search-input">
                </div>
                <div style="font-size: 13px; color: #8fa0b5;">
                    Total: <strong style="color: #ffffff;"><?= count($users) ?></strong> accounts
                </div>
            </div>

            <!-- Users Table -->
            <div class="admin-table-responsive">
                <table class="admin-table" id="usersTable">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>User Account</th>
                            <th>Role / Privilege</th>
                            <th>Profiles Owned</th>
                            <th>Registered At</th>
                            <th style="text-align: right; min-width: 280px;">Admin Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user) : ?>
                            <?php 
                                $isAdmin = !empty($user->is_admin);
                                $isSelf = ($user->id == $currentUserId);
                                $pCount = $userProfileCounts[$user->id] ?? 0;
                            ?>
                            <tr class="user-row" data-search="<?= strtolower($user->email . ' ' . $user->id) ?>">
                                <td style="color: #64748b; font-weight: 700;">#<?= $user->id ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 34px; height: 34px; border-radius: 50%; background: <?= $isAdmin ? 'rgba(245, 158, 11, 0.2)' : 'rgba(255, 255, 255, 0.08)' ?>; display: flex; align-items: center; justify-content: center; color: <?= $isAdmin ? '#fbbf24' : '#cbd5e1' ?>;">
                                            <?php if ($isAdmin) : ?>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                                </svg>
                                            <?php else : ?>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="12" cy="7" r="4"></circle>
                                                </svg>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: #ffffff;"><?= htmlspecialchars($user->email) ?></div>
                                            <?php if ($isSelf) : ?>
                                                <span style="font-size: 11px; color: #00bfa5;">(Current Logged-in Account)</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($isAdmin) : ?>
                                        <span class="badge-role-admin" title="is_admin = true">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                            </svg>
                                            Admin (is_admin = true)
                                        </span>
                                    <?php else : ?>
                                        <span class="badge-role-user" title="is_admin = false">
                                            User (is_admin = false)
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- Interactive User Profiles Inspection Button -->
                                    <button type="button" 
                                            class="btn-user-profiles-trigger btn-open-user-profiles"
                                            data-user-id="<?= $user->id ?>"
                                            data-user-email="<?= htmlspecialchars($user->email) ?>"
                                            title="Click to view and edit patient profiles belonging to <?= htmlspecialchars($user->email) ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                        </svg>
                                        <span><?= $pCount ?> <?= $pCount === 1 ? 'profile' : 'profiles' ?></span>
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </button>
                                </td>
                                <td style="color: #94a3b8; font-size: 13px;">
                                    <?= date("M j, Y", strtotime($user->created_at ?? 'now')) ?>
                                </td>
                                <td style="text-align: right;">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <!-- View User Profiles Action Button -->
                                        <button type="button" 
                                                class="btn-action-view-profiles btn-open-user-profiles"
                                                data-user-id="<?= $user->id ?>"
                                                data-user-email="<?= htmlspecialchars($user->email) ?>"
                                                title="View & Edit patient profiles for this user">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            <span>Profiles (<?= $pCount ?>)</span>
                                        </button>

                                        <!-- Edit User Credentials -->
                                        <button type="button" 
                                                class="btn-action-edit btn-edit-user"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editUserModal"
                                                data-id="<?= $user->id ?>"
                                                data-email="<?= htmlspecialchars($user->email) ?>"
                                                data-admin="<?= $isAdmin ? '1' : '0' ?>"
                                                title="Edit user email & reset password">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </button>

                                        <!-- Toggle Admin Promotion/Demotion -->
                                        <form action="<?= home() ?>/admin/users/toggle-admin" method="post" style="margin: 0; display: inline;">
                                            <input type="hidden" name="user_id" value="<?= $user->id ?>">
                                            <?php if ($isAdmin) : ?>
                                                <button type="submit" 
                                                        class="btn-action-revoke"
                                                        <?= $isSelf ? 'disabled title="You cannot revoke your own admin access"' : 'onclick="return confirm(\'Revoke administrator privileges for ' . htmlspecialchars($user->email) . '?\')"' ?>>
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                                    </svg>
                                                    <span>Revoke Admin</span>
                                                </button>
                                            <?php else : ?>
                                                <button type="submit" 
                                                        class="btn-action-promote"
                                                        onclick="return confirm('Promote <?= htmlspecialchars($user->email) ?> to Administrator?')">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                                    </svg>
                                                    <span>Promote to Admin</span>
                                                </button>
                                            <?php endif; ?>
                                        </form>

                                        <!-- Delete User -->
                                        <form action="<?= home() ?>/admin/users/delete" method="post" style="margin: 0; display: inline;">
                                            <input type="hidden" name="user_id" value="<?= $user->id ?>">
                                            <button type="submit" 
                                                    class="btn-action-delete"
                                                    <?= $isSelf ? 'disabled title="You cannot delete your own account"' : 'onclick="return confirm(\'Permanently delete user ' . htmlspecialchars($user->email) . ' and all their profiles?\')"' ?>
                                                    title="Delete user">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- SECTION 2: Patient Profiles Directory -->
    <div id="sectionProfiles" style="<?= ($activeTab !== 'profiles') ? 'display: none;' : '' ?>">
        <div class="admin-table-card">
            <!-- Toolbar -->
            <div class="admin-table-toolbar">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="admin-search-wrap">
                        <svg class="admin-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" id="searchProfilesInput" placeholder="Filter profiles by name, owner, or relation..." class="admin-search-input">
                    </div>

                    <!-- Filter by Account Owner -->
                    <select id="filterByOwnerSelect" class="admin-select-filter">
                        <option value="">All Users (<?= count($profiles) ?> profiles)</option>
                        <?php foreach ($users as $u) : ?>
                            <option value="<?= $u->id ?>">User: <?= htmlspecialchars($u->email) ?> (<?= $userProfileCounts[$u->id] ?? 0 ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn-choose-file" data-bs-toggle="modal" data-bs-target="#createProfileAdminModal" style="padding: 7px 16px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>+ Create Profile</span>
                    </button>
                    <div style="font-size: 13px; color: #8fa0b5;">
                        Total: <strong style="color: #ffffff;" id="profilesFilteredCount"><?= count($profiles) ?></strong> profiles
                    </div>
                </div>
            </div>

            <!-- Profiles Table -->
            <div class="admin-table-responsive">
                <table class="admin-table" id="profilesTable">
                    <thead>
                        <tr>
                            <th style="width: 70px;">ID</th>
                            <th>Profile Name</th>
                            <th>Account Owner</th>
                            <th>Relationship</th>
                            <th>Gender</th>
                            <th>Age / Date of Birth</th>
                            <th>Created At</th>
                            <th style="text-align: right; min-width: 140px;">Admin Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($profiles as $profile) : ?>
                            <?php 
                                $owner = $profile->user();
                                $ownerEmail = $owner ? $owner->email : 'Orphan Profile';
                                $age = $profile->getAge();
                            ?>
                            <tr class="profile-row" data-user-id="<?= $profile->user_id ?>" data-search="<?= strtolower($profile->name . ' ' . $ownerEmail . ' ' . ($profile->relationship ?? '') . ' ' . $profile->id) ?>">
                                <td style="color: #64748b; font-weight: 700;">#<?= $profile->id ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: rgba(0, 191, 165, 0.15); border: 1px solid rgba(0, 191, 165, 0.3); display: flex; align-items: center; justify-content: center; color: #00bfa5; font-weight: 700; font-size: 13px;">
                                            <?= $profile->getInitials() ?>
                                        </div>
                                        <div style="font-weight: 600; color: #ffffff; font-size: 14.5px;">
                                            <?= htmlspecialchars($profile->name) ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; font-size: 12.5px; color: #38bdf8;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        <?= htmlspecialchars($ownerEmail) ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="color: #cbd5e1; font-weight: 500;">
                                        <?= htmlspecialchars($profile->relationship ?? 'Self') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($profile->gender === 'Male') : ?>
                                        <span style="color: #38bdf8; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                            &#9794; Male
                                        </span>
                                    <?php elseif ($profile->gender === 'Female') : ?>
                                        <span style="color: #f472b6; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                            &#9792; Female
                                        </span>
                                    <?php else : ?>
                                        <span style="color: #64748b;">Not specified</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($age !== null) : ?>
                                        <span style="color: #ffffff; font-weight: 600;"><?= $age ?> yrs</span>
                                        <span style="color: #64748b; font-size: 12px; margin-left: 4px;">(<?= htmlspecialchars($profile->date_of_birth) ?>)</span>
                                    <?php else : ?>
                                        <span style="color: #64748b;">Not specified</span>
                                    <?php endif; ?>
                                </td>
                                <td style="color: #94a3b8; font-size: 13px;">
                                    <?= date("M j, Y", strtotime($profile->created_at ?? 'now')) ?>
                                </td>
                                <td style="text-align: right;">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <!-- Edit Profile Trigger -->
                                        <button type="button" 
                                                class="btn-action-edit btn-edit-profile"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editProfileModal"
                                                data-id="<?= $profile->id ?>"
                                                data-name="<?= htmlspecialchars($profile->name) ?>"
                                                data-relationship="<?= htmlspecialchars($profile->relationship ?? '') ?>"
                                                data-gender="<?= htmlspecialchars($profile->gender ?? '') ?>"
                                                data-dob="<?= htmlspecialchars($profile->date_of_birth ?? '') ?>"
                                                data-user-id="<?= $profile->user_id ?>"
                                                data-redirect-tab="profiles"
                                                title="Edit Profile Information">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </button>

                                        <!-- Delete Profile -->
                                        <form action="<?= home() ?>/admin/profiles/delete" method="post" style="margin: 0; display: inline;">
                                            <input type="hidden" name="profile_id" value="<?= $profile->id ?>">
                                            <input type="hidden" name="redirect_tab" value="profiles">
                                            <button type="submit" 
                                                    class="btn-action-delete"
                                                    onclick="return confirm('Permanently delete profile \'<?= htmlspecialchars($profile->name) ?>\'?')"
                                                    title="Delete Profile">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</main>

<!-- ===================================================
     MODAL 1: User Profiles Inspection & Management Modal
     =================================================== -->
<div class="modal fade" id="userProfilesModal" tabindex="-1" aria-labelledby="userProfilesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content profile-modal-content" style="background: #141f30; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6); border-radius: 20px;">
            <div class="modal-header profile-modal-header d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding: 18px 24px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 40px; height: 40px; border-radius: 12px; background: rgba(0, 191, 165, 0.12); border: 1px solid rgba(0, 191, 165, 0.3); display: flex; align-items: center; justify-content: center; color: #00bfa5;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="userProfilesModalLabel" style="font-size: 18px; font-weight: 700; color: #ffffff;">
                            Patient Profiles for User
                        </h5>
                        <div id="userProfilesModalSubtitle" style="font-size: 12.5px; color: #8fa0b5; margin-top: 2px;"></div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body profile-modal-body" style="padding: 22px 24px; max-height: 65vh; overflow-y: auto;">
                <div id="userProfilesListContainer">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between align-items-center" style="border-top: 1px solid rgba(255, 255, 255, 0.08); padding: 14px 24px; background: rgba(255, 255, 255, 0.02);">
                <div id="userProfilesModalCount" style="font-size: 13px; color: #8fa0b5;"></div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btnAddNewProfileForUser" class="btn-choose-file" style="padding: 7px 16px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>Add Profile for this User</span>
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px; font-size: 13px; padding: 7px 18px; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); color: #cbd5e1;">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===================================================
     MODAL 2: Edit User Modal
     =================================================== -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content profile-modal-content" style="background: #141f30; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 20px;">
            <div class="modal-header profile-modal-header d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding: 18px 24px;">
                <h5 class="modal-title" id="editUserModalLabel" style="font-size: 19px; font-weight: 700; color: #ffffff;">
                    Edit User Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?= home() ?>/admin/users/update" method="post">
                <div class="modal-body profile-modal-body" style="padding: 22px 24px;">
                    <input type="hidden" name="user_id" id="editUserId">

                    <!-- User ID Badge Display -->
                    <div style="margin-bottom: 16px;">
                        <span style="font-size: 12px; color: #8fa0b5;">Target Account ID:</span>
                        <strong style="color: #00bfa5; font-size: 14px; margin-left: 6px;" id="displayUserId">#--</strong>
                    </div>

                    <!-- Email Input -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Email Address *</label>
                        <div class="auth-input-pill">
                            <span class="auth-input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </span>
                            <input type="email" name="email" id="editUserEmail" class="auth-input" required autocomplete="email">
                        </div>
                    </div>

                    <!-- Password Reset Input -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">New Password (Optional)</label>
                        <div class="auth-input-pill">
                            <span class="auth-input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input type="password" name="password" id="editUserPassword" placeholder="Leave blank to keep current password" class="auth-input" autocomplete="new-password">
                        </div>
                        <p style="font-size: 12px; color: #64748b; margin: 6px 0 0 8px;">Minimum 8 characters if resetting.</p>
                    </div>

                    <!-- Role / is_admin Selection -->
                    <div style="margin-bottom: 8px;">
                        <label class="profile-form-label">Account Privilege (is_admin)</label>
                        <select name="is_admin" id="editUserIsAdmin" class="profile-select-pill">
                            <option value="0">Standard User (`is_admin = false / 0`)</option>
                            <option value="1">Administrator (`is_admin = true / 1`)</option>
                        </select>
                        <p style="font-size: 12px; color: #64748b; margin: 6px 0 0 8px;">Admins have access to system user & profile directory management.</p>
                    </div>
                </div>

                <div class="modal-footer" style="border-top: 1px solid rgba(255, 255, 255, 0.08); padding: 16px 24px;">
                    <button type="button" class="btn" data-bs-dismiss="modal" style="color: #94a3b8; font-weight: 500;">Cancel</button>
                    <button type="submit" class="empty-state-btn" style="padding: 10px 24px; min-height: 42px; font-size: 14px;">
                        Save User Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===================================================
     MODAL 3: Edit Profile Modal
     =================================================== -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content profile-modal-content" style="background: #141f30; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 20px;">
            <div class="modal-header profile-modal-header d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding: 18px 24px;">
                <h5 class="modal-title" id="editProfileModalLabel" style="font-size: 19px; font-weight: 700; color: #ffffff;">
                    Edit Patient Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?= home() ?>/admin/profiles/update" method="post">
                <input type="hidden" name="profile_id" id="editProfileId">
                <input type="hidden" name="redirect_tab" id="editProfileRedirectTab" value="profiles">

                <div class="modal-body profile-modal-body" style="padding: 22px 24px;">
                    <!-- Profile ID Badge Display -->
                    <div style="margin-bottom: 16px;">
                        <span style="font-size: 12px; color: #8fa0b5;">Target Profile ID:</span>
                        <strong style="color: #00bfa5; font-size: 14px; margin-left: 6px;" id="displayProfileId">#--</strong>
                    </div>

                    <!-- Profile Name -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Profile Full Name *</label>
                        <div class="auth-input-pill">
                            <span class="auth-input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input type="text" name="name" id="editProfileName" class="auth-input" required autocomplete="name">
                        </div>
                    </div>

                    <!-- Owner Account Reassignment -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Assigned Account Owner *</label>
                        <select name="user_id" id="editProfileUserId" class="profile-select-pill" required>
                            <?php foreach ($users as $u) : ?>
                                <option value="<?= $u->id ?>"><?= htmlspecialchars($u->email) ?> (ID: #<?= $u->id ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Relationship -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Relationship</label>
                        <select name="relationship" id="editProfileRelationship" class="profile-select-pill">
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
                        <select name="gender" id="editProfileGender" class="profile-select-pill">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <!-- Date of Birth -->
                    <div style="margin-bottom: 12px;">
                        <label class="profile-form-label">Date of Birth</label>
                        <div class="auth-input-pill">
                            <span class="auth-input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </span>
                            <input type="date" name="date_of_birth" id="editProfileDob" class="auth-input" lang="en" style="color-scheme: dark;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="border-top: 1px solid rgba(255, 255, 255, 0.08); padding: 16px 24px;">
                    <button type="button" class="btn" data-bs-dismiss="modal" style="color: #94a3b8; font-weight: 500;">Cancel</button>
                    <button type="submit" class="empty-state-btn" style="padding: 10px 24px; min-height: 42px; font-size: 14px;">
                        Save Profile Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===================================================
     MODAL 4: Create Profile as Admin Modal
     =================================================== -->
<div class="modal fade" id="createProfileAdminModal" tabindex="-1" aria-labelledby="createProfileAdminModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content profile-modal-content" style="background: #141f30; border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 20px;">
            <div class="modal-header profile-modal-header d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding: 18px 24px;">
                <h5 class="modal-title" id="createProfileAdminModalLabel" style="font-size: 19px; font-weight: 700; color: #ffffff;">
                    Create Patient Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?= home() ?>/admin/profiles/create" method="post">
                <input type="hidden" name="redirect_tab" id="createProfileRedirectTab" value="profiles">
                <div class="modal-body profile-modal-body" style="padding: 22px 24px;">
                    <!-- Owner Account -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Assign to Account Owner *</label>
                        <select name="user_id" id="createProfileUserId" class="profile-select-pill" required>
                            <?php foreach ($users as $u) : ?>
                                <option value="<?= $u->id ?>"><?= htmlspecialchars($u->email) ?> (ID: #<?= $u->id ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Profile Name -->
                    <div style="margin-bottom: 18px;">
                        <label class="profile-form-label">Profile Full Name *</label>
                        <div class="auth-input-pill">
                            <span class="auth-input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                        <select name="gender" class="profile-select-pill">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <!-- Date of Birth -->
                    <div style="margin-bottom: 12px;">
                        <label class="profile-form-label">Date of Birth</label>
                        <div class="auth-input-pill">
                            <span class="auth-input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </span>
                            <input type="date" name="date_of_birth" class="auth-input" lang="en" style="color-scheme: dark;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="border-top: 1px solid rgba(255, 255, 255, 0.08); padding: 16px 24px;">
                    <button type="button" class="btn" data-bs-dismiss="modal" style="color: #94a3b8; font-weight: 500;">Cancel</button>
                    <button type="submit" class="empty-state-btn" style="padding: 10px 24px; min-height: 42px; font-size: 14px;">
                        Create Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Profiles Data by User for Instant Client Rendering -->
<script>
const profilesByUserData = <?= json_encode($profilesByUser ?? []) ?>;
const homeUrl = '<?= home() ?>';

document.addEventListener('DOMContentLoaded', function () {
    // 1. Tab Switching
    const tabUsersBtn = document.getElementById('tabUsersBtn');
    const tabProfilesBtn = document.getElementById('tabProfilesBtn');
    const sectionUsers = document.getElementById('sectionUsers');
    const sectionProfiles = document.getElementById('sectionProfiles');

    function switchTab(target) {
        if (target === 'profiles') {
            sectionUsers.style.display = 'none';
            sectionProfiles.style.display = 'block';
            tabUsersBtn.classList.remove('active');
            tabProfilesBtn.classList.add('active');
            history.replaceState(null, null, '#profiles');
        } else {
            sectionUsers.style.display = 'block';
            sectionProfiles.style.display = 'none';
            tabUsersBtn.classList.add('active');
            tabProfilesBtn.classList.remove('active');
            history.replaceState(null, null, '#users');
        }
    }

    tabUsersBtn.addEventListener('click', function (e) {
        e.preventDefault();
        switchTab('users');
    });

    tabProfilesBtn.addEventListener('click', function (e) {
        e.preventDefault();
        switchTab('profiles');
    });

    if (window.location.hash === '#profiles') {
        switchTab('profiles');
    }

    // 2. Client-side Search Filter for Users Table
    const searchUsersInput = document.getElementById('searchUsersInput');
    const userRows = document.querySelectorAll('.user-row');

    if (searchUsersInput) {
        searchUsersInput.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            userRows.forEach(row => {
                const data = row.getAttribute('data-search') || '';
                row.style.display = data.includes(query) ? '' : 'none';
            });
        });
    }

    // 3. Client-side Search Filter and Owner Filter for Profiles Table
    const searchProfilesInput = document.getElementById('searchProfilesInput');
    const filterByOwnerSelect = document.getElementById('filterByOwnerSelect');
    const profileRows = document.querySelectorAll('.profile-row');
    const profilesFilteredCount = document.getElementById('profilesFilteredCount');

    function applyProfileFilters() {
        const query = searchProfilesInput ? searchProfilesInput.value.trim().toLowerCase() : '';
        const ownerId = filterByOwnerSelect ? filterByOwnerSelect.value : '';
        let visibleCount = 0;

        profileRows.forEach(row => {
            const searchData = row.getAttribute('data-search') || '';
            const rowUserId = row.getAttribute('data-user-id') || '';

            const matchesQuery = !query || searchData.includes(query);
            const matchesOwner = !ownerId || rowUserId === ownerId;

            if (matchesQuery && matchesOwner) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (profilesFilteredCount) {
            profilesFilteredCount.textContent = visibleCount;
        }
    }

    if (searchProfilesInput) {
        searchProfilesInput.addEventListener('input', applyProfileFilters);
    }
    if (filterByOwnerSelect) {
        filterByOwnerSelect.addEventListener('change', applyProfileFilters);
    }

    // 4. Populate Edit User Modal
    document.querySelectorAll('.btn-edit-user').forEach(btn => {
        btn.addEventListener('click', function () {
            const userId = this.getAttribute('data-id');
            const email = this.getAttribute('data-email');
            const isAdmin = this.getAttribute('data-admin');

            document.getElementById('editUserId').value = userId;
            document.getElementById('displayUserId').textContent = '#' + userId;
            document.getElementById('editUserEmail').value = email;
            document.getElementById('editUserIsAdmin').value = isAdmin === '1' ? '1' : '0';
            document.getElementById('editUserPassword').value = '';
        });
    });

    // 5. Populate Edit Profile Modal
    function openEditProfile(p, redirectTab = 'profiles') {
        document.getElementById('editProfileId').value = p.id;
        document.getElementById('displayProfileId').textContent = '#' + p.id;
        document.getElementById('editProfileName').value = p.name;
        document.getElementById('editProfileUserId').value = p.user_id;
        document.getElementById('editProfileRelationship').value = p.relationship || 'Self';
        document.getElementById('editProfileGender').value = p.gender || 'Male';
        document.getElementById('editProfileDob').value = p.date_of_birth || '';
        document.getElementById('editProfileRedirectTab').value = redirectTab;

        // Close userProfilesModal if open and show editProfileModal
        const userProfilesModalEl = document.getElementById('userProfilesModal');
        const editProfileModalEl = document.getElementById('editProfileModal');

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const upModalInstance = bootstrap.Modal.getInstance(userProfilesModalEl);
            if (upModalInstance) upModalInstance.hide();

            const epModal = bootstrap.Modal.getOrCreateInstance(editProfileModalEl);
            epModal.show();
        }
    }

    document.querySelectorAll('.btn-edit-profile').forEach(btn => {
        btn.addEventListener('click', function () {
            const p = {
                id: this.getAttribute('data-id'),
                name: this.getAttribute('data-name'),
                relationship: this.getAttribute('data-relationship'),
                gender: this.getAttribute('data-gender'),
                date_of_birth: this.getAttribute('data-dob'),
                user_id: this.getAttribute('data-user-id')
            };
            const redirectTab = this.getAttribute('data-redirect-tab') || 'profiles';
            openEditProfile(p, redirectTab);
        });
    });

    // 6. User Profiles Modal Logic (View profiles for a specific user & edit them)
    const userProfilesModalEl = document.getElementById('userProfilesModal');
    const userProfilesListContainer = document.getElementById('userProfilesListContainer');
    const userProfilesModalSubtitle = document.getElementById('userProfilesModalSubtitle');
    const userProfilesModalCount = document.getElementById('userProfilesModalCount');
    const btnAddNewProfileForUser = document.getElementById('btnAddNewProfileForUser');

    let currentSelectedUserId = null;
    let currentSelectedUserEmail = '';

    document.querySelectorAll('.btn-open-user-profiles').forEach(btn => {
        btn.addEventListener('click', function () {
            const userId = this.getAttribute('data-user-id');
            const userEmail = this.getAttribute('data-user-email');
            currentSelectedUserId = userId;
            currentSelectedUserEmail = userEmail;

            const userProfiles = profilesByUserData[userId] || [];

            userProfilesModalSubtitle.textContent = `User: ${userEmail} (ID: #${userId}) • ${userProfiles.length} patient ${userProfiles.length === 1 ? 'profile' : 'profiles'}`;
            userProfilesModalCount.textContent = `Displaying ${userProfiles.length} profile(s)`;

            if (userProfiles.length === 0) {
                userProfilesListContainer.innerHTML = `
                    <div style="text-align: center; padding: 36px 16px; background: rgba(255, 255, 255, 0.02); border-radius: 14px; border: 1px dashed rgba(255, 255, 255, 0.1);">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(255, 255, 255, 0.05); display: inline-flex; align-items: center; justify-content: center; color: #8fa0b5; margin-bottom: 12px;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        </div>
                        <h6 style="color: #ffffff; font-weight: 600; margin-bottom: 4px;">No Patient Profiles Found</h6>
                        <p style="color: #8fa0b5; font-size: 13.5px; margin-bottom: 18px;">This user has not registered any patient profiles yet.</p>
                        <button type="button" class="btn-choose-file btn-trigger-add-for-current-user" style="padding: 8px 18px; font-size: 13px;">
                            + Create First Profile for this User
                        </button>
                    </div>
                `;
            } else {
                let html = '';
                userProfiles.forEach((p, idx) => {
                    const initials = p.initials || 'P';
                    const ageText = p.age !== null ? `${p.age} yrs` : 'Age N/A';
                    const dobText = p.date_of_birth ? `(${p.date_of_birth})` : '';
                    const genderBadge = p.gender === 'Male' 
                        ? '<span style="color: #38bdf8; font-weight: 600;">&#9794; Male</span>' 
                        : (p.gender === 'Female' ? '<span style="color: #f472b6; font-weight: 600;">&#9792; Female</span>' : '<span style="color: #8fa0b5;">Unspecified</span>');

                    html += `
                        <div class="user-profile-item">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 42px; height: 42px; border-radius: 50%; background: rgba(0, 191, 165, 0.15); border: 1px solid rgba(0, 191, 165, 0.35); display: flex; align-items: center; justify-content: center; color: #00bfa5; font-weight: 700; font-size: 15px; flex-shrink: 0;">
                                    ${initials}
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <strong style="color: #ffffff; font-size: 15px;">${escapeHtml(p.name)}</strong>
                                        <span style="font-size: 11px; padding: 2px 8px; border-radius: 6px; background: rgba(255, 255, 255, 0.08); color: #cbd5e1; font-weight: 500;">
                                            ${escapeHtml(p.relationship)}
                                        </span>
                                        <span style="font-size: 11.5px; color: #64748b;">#${p.id}</span>
                                    </div>
                                    <div style="font-size: 12.5px; color: #8fa0b5; margin-top: 4px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                        <span>Gender: ${genderBadge}</span>
                                        <span>•</span>
                                        <span>Age: <strong style="color: #ffffff;">${ageText}</strong> <span style="font-size: 11.5px; color: #64748b;">${dobText}</span></span>
                                        <span>•</span>
                                        <span>Created: ${p.created_at}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <button type="button" class="btn-action-edit btn-modal-edit-profile" data-profile-id="${p.id}" data-user-id="${userId}" title="Edit this profile">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                    </svg>
                                    <span>Edit</span>
                                </button>
                                <form action="${homeUrl}/admin/profiles/delete" method="post" style="margin: 0; display: inline;">
                                    <input type="hidden" name="profile_id" value="${p.id}">
                                    <input type="hidden" name="redirect_tab" value="users">
                                    <button type="submit" class="btn-action-delete" onclick="return confirm('Permanently delete profile \\'${escapeHtml(p.name)}\\'?')" title="Delete this profile">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    `;
                });
                userProfilesListContainer.innerHTML = html;

                // Wire up edit buttons inside the dynamic list
                userProfilesListContainer.querySelectorAll('.btn-modal-edit-profile').forEach(editBtn => {
                    editBtn.addEventListener('click', function () {
                        const profId = this.getAttribute('data-profile-id');
                        const profList = profilesByUserData[currentSelectedUserId] || [];
                        const targetProfile = profList.find(item => item.id == profId);
                        if (targetProfile) {
                            openEditProfile(targetProfile, 'users');
                        }
                    });
                });
            }

            // Wire up "Create First Profile" if rendered in empty state
            const btnCreateFirst = userProfilesListContainer.querySelector('.btn-trigger-add-for-current-user');
            if (btnCreateFirst) {
                btnCreateFirst.addEventListener('click', function () {
                    openAddProfileForCurrentUser();
                });
            }

            // Show User Profiles Modal
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(userProfilesModalEl);
                modal.show();
            }
        });
    });

    // Function to open Create Profile Modal with the currently selected user pre-chosen
    function openAddProfileForCurrentUser() {
        const createProfileModalEl = document.getElementById('createProfileAdminModal');
        const userSelect = document.getElementById('createProfileUserId');
        const redirectTabInput = document.getElementById('createProfileRedirectTab');

        if (userSelect && currentSelectedUserId) {
            userSelect.value = currentSelectedUserId;
        }
        if (redirectTabInput) {
            redirectTabInput.value = 'users';
        }

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const upModalInstance = bootstrap.Modal.getInstance(userProfilesModalEl);
            if (upModalInstance) upModalInstance.hide();

            const cpModal = bootstrap.Modal.getOrCreateInstance(createProfileModalEl);
            cpModal.show();
        }
    }

    if (btnAddNewProfileForUser) {
        btnAddNewProfileForUser.addEventListener('click', function () {
            openAddProfileForCurrentUser();
        });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});
</script>

<?php component("footer") ?>
