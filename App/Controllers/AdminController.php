<?php

namespace App\Controllers;

use App\Core\Request;
use App\Middleware\Auth;
use App\Models\User;
use App\Models\Profile;

class AdminController extends Controller
{
    public function index()
    {
        Auth::admin();

        $users = User::all();
        $profiles = Profile::all();

        // Count administrators
        $totalAdmins = 0;
        foreach ($users as $user) {
            if (!empty($user->is_admin)) {
                $totalAdmins++;
            }
        }

        $totalUsers = count($users);
        $totalProfiles = count($profiles);

        // Group profiles by user ID
        $profilesByUser = [];
        $userProfileCounts = [];
        foreach ($profiles as $profile) {
            $uId = $profile->user_id;
            $userProfileCounts[$uId] = ($userProfileCounts[$uId] ?? 0) + 1;
            $owner = $profile->user();
            $profilesByUser[$uId][] = [
                'id'            => $profile->id,
                'name'          => $profile->name,
                'relationship'  => $profile->relationship ?? 'Self',
                'gender'        => $profile->gender ?? 'Not specified',
                'date_of_birth' => $profile->date_of_birth,
                'age'           => $profile->getAge(),
                'initials'      => $profile->getInitials(),
                'user_id'       => $profile->user_id,
                'owner_email'   => $owner ? $owner->email : 'N/A',
                'created_at'    => date("M j, Y", strtotime($profile->created_at ?? 'now'))
            ];
        }

        return view("admin/index", [
            'users'             => $users,
            'profiles'          => $profiles,
            'profilesByUser'    => $profilesByUser,
            'totalUsers'        => $totalUsers,
            'totalProfiles'     => $totalProfiles,
            'totalAdmins'       => $totalAdmins,
            'userProfileCounts' => $userProfileCounts,
            'activeTab'         => Request::get('tab', 'users')
        ]);
    }

    public function updateUser()
    {
        Auth::admin();

        $userId = Request::get("user_id");
        $email = strtolower(trim(Request::get("email") ?? ""));
        $password = Request::get("password");

        if (empty($userId) || empty($email)) {
            $_SESSION['admin_error'] = "User ID and Email are required fields.";
            return redirect("admin?tab=users");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['admin_error'] = "Invalid email format.";
            return redirect("admin?tab=users");
        }

        // Check if email is already taken by another user
        $existing = User::find($email, "email");
        if ($existing && $existing->id != $userId) {
            $_SESSION['admin_error'] = "Email '$email' is already registered to another account.";
            return redirect("admin?tab=users");
        }

        $updateData = [
            'email' => $email
        ];

        $isAdminInput = Request::get("is_admin");
        if ($isAdminInput !== null && $isAdminInput !== '') {
            $newAdminValue = intval($isAdminInput) ? 1 : 0;
            $currentAdminId = $_SESSION['user']->id ?? null;
            if ($userId == $currentAdminId && $newAdminValue === 0) {
                // Security protection: do not let admin revoke themselves
            } else {
                $updateData['is_admin'] = $newAdminValue;
            }
        }

        // Optional password reset
        if (!empty($password)) {
            if (strlen($password) < 8) {
                $_SESSION['admin_error'] = "New password must be at least 8 characters long.";
                return redirect("admin?tab=users");
            }
            $updateData['password'] = sha1($password);
        }

        User::update($userId, $updateData);

        // Update session if editing own account
        if (isset($_SESSION['user']) && $_SESSION['user']->id == $userId) {
            $_SESSION['user']->email = $email;
        }

        $_SESSION['admin_success'] = "User #$userId ($email) has been updated successfully.";
        return redirect("admin?tab=users");
    }

    public function toggleAdmin()
    {
        Auth::admin();

        $userId = Request::get("user_id");
        $currentAdminId = $_SESSION['user']->id ?? null;

        if (empty($userId)) {
            $_SESSION['admin_error'] = "Invalid user specified.";
            return redirect("admin?tab=users");
        }

        if ($userId == $currentAdminId) {
            $_SESSION['admin_error'] = "Security Protection: You cannot revoke your own administrator privileges.";
            return redirect("admin?tab=users");
        }

        $targetUser = User::find($userId);
        if (!$targetUser) {
            $_SESSION['admin_error'] = "User not found.";
            return redirect("admin?tab=users");
        }

        $newAdminStatus = $targetUser->is_admin ? 0 : 1;
        User::update($userId, [
            'is_admin' => $newAdminStatus
        ]);

        $statusLabel = $newAdminStatus ? "promoted to Administrator" : "revoked from Administrator status";
        $_SESSION['admin_success'] = "Account #$userId ({$targetUser->email}) was successfully $statusLabel.";

        return redirect("admin?tab=users");
    }

    public function deleteUser()
    {
        Auth::admin();

        $userId = Request::get("user_id");
        $currentAdminId = $_SESSION['user']->id ?? null;

        if (empty($userId)) {
            $_SESSION['admin_error'] = "Invalid user specified.";
            return redirect("admin?tab=users");
        }

        if ($userId == $currentAdminId) {
            $_SESSION['admin_error'] = "Security Protection: You cannot delete your own logged-in account.";
            return redirect("admin?tab=users");
        }

        $targetUser = User::find($userId);
        if ($targetUser) {
            User::delete($userId);
            $_SESSION['admin_success'] = "User #$userId ({$targetUser->email}) and all affiliated profiles were permanently deleted.";
        }

        return redirect("admin?tab=users");
    }

    public function createProfile()
    {
        Auth::admin();

        $name = trim(Request::get("name") ?? "");
        $userId = Request::get("user_id");
        $relationship = trim(Request::get("relationship") ?? "");
        $gender = trim(Request::get("gender") ?? "");
        $dob = Request::get("date_of_birth");
        $redirectTab = Request::get("redirect_tab", "users");

        if (empty($name) || empty($userId)) {
            $_SESSION['admin_error'] = "Profile Name and User Owner are required.";
            return redirect("admin?tab=" . $redirectTab);
        }

        $owner = User::find($userId);
        if (!$owner) {
            $_SESSION['admin_error'] = "Selected user account does not exist.";
            return redirect("admin?tab=" . $redirectTab);
        }

        Profile::create([
            'name'          => $name,
            'relationship'  => !empty($relationship) ? $relationship : null,
            'gender'        => !empty($gender) ? $gender : null,
            'date_of_birth' => !empty($dob) ? $dob : null,
            'user_id'       => $userId
        ]);

        $_SESSION['admin_success'] = "New profile '$name' was successfully created for {$owner->email}.";
        return redirect("admin?tab=" . $redirectTab);
    }

    public function updateProfile()
    {
        Auth::admin();

        $profileId = Request::get("profile_id");
        $name = trim(Request::get("name") ?? "");
        $relationship = trim(Request::get("relationship") ?? "");
        $gender = trim(Request::get("gender") ?? "");
        $dob = Request::get("date_of_birth");
        $userId = Request::get("user_id");
        $redirectTab = Request::get("redirect_tab", "profiles");

        if (empty($profileId) || empty($name)) {
            $_SESSION['admin_error'] = "Profile ID and Profile Name are required.";
            return redirect("admin?tab=" . $redirectTab);
        }

        // Validate user owner
        $owner = User::find($userId);
        if (!$owner) {
            $_SESSION['admin_error'] = "Selected owner user account does not exist.";
            return redirect("admin?tab=" . $redirectTab);
        }

        Profile::update($profileId, [
            'name'          => $name,
            'relationship'  => !empty($relationship) ? $relationship : null,
            'gender'        => !empty($gender) ? $gender : null,
            'date_of_birth' => !empty($dob) ? $dob : null,
            'user_id'       => $userId
        ]);

        $_SESSION['admin_success'] = "Profile #$profileId ('$name') has been updated successfully.";
        return redirect("admin?tab=" . $redirectTab);
    }

    public function deleteProfile()
    {
        Auth::admin();

        $profileId = Request::get("profile_id");
        $redirectTab = Request::get("redirect_tab", "profiles");

        if (empty($profileId)) {
            $_SESSION['admin_error'] = "Invalid profile specified.";
            return redirect("admin?tab=" . $redirectTab);
        }

        $profile = Profile::find($profileId);
        if ($profile) {
            Profile::delete($profileId);
            $_SESSION['admin_success'] = "Profile #$profileId ('{$profile->name}') was permanently deleted.";
        }

        return redirect("admin?tab=" . $redirectTab);
    }
}
