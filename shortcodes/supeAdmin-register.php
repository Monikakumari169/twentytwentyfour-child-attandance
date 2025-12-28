<?php
if (!defined('ABSPATH')) exit;

add_shortcode('superadmin_register_user', function () {

    if (!current_user_can('administrator')) {
        return '<div class="notice error">Access Denied</div>';
    }

    ob_start(); ?>

    <div class="superadmin-wrapper">
        <div class="superadmin-card">

            <h2>Create New User</h2>
            <p class="subtitle">Add Admin or Employee</p>

            <form id="ajaxSuperAdminRegisterForm">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter username" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Create password" required>
                </div>

                <div class="form-group">
                    <label>User Role</label>
                    <select name="role" required>
                        <option value="">Select role</option>
                        <option value="admin_role">Admin</option>
                        <option value="employee">Employee</option>
                    </select>
                </div>

                <button type="submit" class="btn primary">
                    Create User
                </button>

                <p id="superRegisterMsg" class="message"></p>

            </form>

        </div>
    </div>

    <?php
    return ob_get_clean();
});
