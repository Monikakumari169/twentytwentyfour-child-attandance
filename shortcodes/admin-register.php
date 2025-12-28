<?php
if (!defined('ABSPATH')) exit;

add_shortcode('admin_user_register', function () {

    if (!current_user_can('create_users')) {
        return '<div class="ams-notice ams-error">Access Denied</div>';
    }

    ob_start(); ?>

    <div class="ams-register-wrapper">
        <div class="ams-register-card">

            <h2 class="ams-title">Register New Employee</h2>
            <p class="ams-subtitle">Create a new user account</p>

            <form id="ajaxRegisterForm" class="ams-form">

                <div class="ams-field">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter username" required>
                </div>

                <div class="ams-field">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter email" required>
                </div>

                <div class="ams-field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>

                <button type="submit" class="ams-btn ams-primary ams-full">
                    Create User
                </button>

                <p id="registerMsg" class="ams-message"></p>

            </form>
        </div>
    </div>

    <?php
    return ob_get_clean();
});
