<?php
if (!defined('ABSPATH')) exit;

add_shortcode('admin_login_page', function () {

    if (is_user_logged_in()) {
        $user = wp_get_current_user();
        if (in_array('admin_role', $user->roles) || in_array('administrator', $user->roles)) {
            return '<div class="admin-login-info">You are already logged in.</div>';
        }
        return '<div class="admin-login-error">Access Denied</div>';
    }

    ob_start(); ?>

    <div class="admin-login-wrapper">
        <div class="admin-login-card">
            <h2>Admin Portal</h2>
            <p class="admin-subtitle">Sign in to manage users & attendance</p>

            <form id="ajaxAdminLoginForm" autocomplete="off">
                <div class="admin-form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter username" required>
                </div>

                <div class="admin-form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>

                <button type="submit" class="admin-login-btn">
                    Login
                </button>

                <p id="adminLoginMsg" class="admin-login-msg"></p>
            </form>
        </div>
    </div>

    <?php
    return ob_get_clean();
});
