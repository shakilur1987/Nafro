<?php
/**
 * Admin Authentication Controller
 * Shuddho Food & Grocery E-Commerce Platform
 */

namespace App\Controllers\Admin;

use App\Services\AuthService;

class AuthController
{
    /**
     * Display the Admin Login Form
     */
    public function showLogin(): void
    {
        // If already authenticated, redirect directly to dashboard
        if (AuthService::check()) {
            redirect('/admin/dashboard');
            return;
        }

        $error = session_flash('error');
        $success = session_flash('success');

        require dirname(__DIR__, 3) . '/admin/views/auth/login.php';
    }

    /**
     * Handle Admin Login Submission
     */
    public function login(): void
    {
        // If already logged in, redirect
        if (AuthService::check()) {
            redirect('/admin/dashboard');
            return;
        }

        $identifier = $_POST['username_or_email'] ?? '';
        $password = $_POST['password'] ?? '';

        $result = AuthService::attempt($identifier, $password);

        if ($result['success']) {
            $user = $result['user'];
            session_flash('success', "Welcome back, {$user['name']}!");
            redirect('/admin/dashboard');
        } else {
            session_flash('error', $result['message']);
            redirect('/admin/login');
        }
    }

    /**
     * Handle Admin Logout
     */
    public function logout(): void
    {
        AuthService::logout();
        session_flash('success', 'You have been logged out securely.');
        redirect('/admin/login');
    }
}
