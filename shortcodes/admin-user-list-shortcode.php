<?php
if (!defined('ABSPATH')) exit;

add_shortcode('admin_user_list', function () {

    if (!is_user_logged_in()) {
        return '<div class="ams-notice ams-error">Access Denied</div>';
    }

    $user = wp_get_current_user();
    if (!in_array('admin_role', $user->roles) && !in_array('administrator', $user->roles)) {
        return '<div class="ams-notice ams-error">Access Denied</div>';
    }

    ob_start(); ?>

    <div class="ams-dashboard">

        <div class="ams-header">
            <h2>Employee Management</h2>
              <!-- NEW REGISTER BUTTON -->
                <a href="<?php echo site_url('/admin-register/'); ?>"
                   class="ams-btn ams-secondary">
                    + Register User and Send Credentials
                </a>
            <button id="addNewUserBtn" class="ams-btn ams-primary">
                + Add Employee
            </button>
        </div>

        <div id="userFormContainer" class="ams-card" style="display:none;">
            <h3>Create / Edit Employee</h3>

            <form id="ajaxAdminUserForm" class="ams-form">
                <input type="hidden" name="user_id">

                <div class="ams-grid">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password (leave blank to keep)">
                </div>

                <div class="ams-actions">
                    <button type="submit" class="ams-btn ams-success">Save</button>
                    <button type="button" id="cancelUserBtn" class="ams-btn ams-secondary">
                        Cancel
                    </button>
                </div>
            </form>

            <p id="userFormMsg" class="ams-message"></p>
        </div>

        <div class="ams-card">
            <div class="ams-table-wrapper">
                <table class="ams-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Login</th>
                            <th>Logout</th>
                            <th>Punch In</th>
                            <th>Punch Out</th>
                             <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody"></tbody>
                </table>
            </div>
        </div>

    </div>

    <?php
    return ob_get_clean();
});
