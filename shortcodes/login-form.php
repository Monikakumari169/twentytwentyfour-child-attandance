<?php
if (!defined('ABSPATH')) exit;

add_shortcode('attendance_portal', function () {

    global $wpdb;

    /* =========================
     * NOT LOGGED IN → LOGIN FORM
     * ========================= */
    if (!is_user_logged_in()) {

        ob_start(); ?>
        <div class="attendance-wrapper">
            <div class="attendance-card">
                <h2>Employee Login</h2>
                <p class="subtitle">Attendance Portal</p>

                <form id="ajaxLoginForm">
                    <div class="form-group">
                        <input type="text" name="username" placeholder="Username" required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    <button type="submit" class="btn primary">Login</button>
                    <p id="loginMsg" class="message"></p>
                </form>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /* =========================
     * LOGGED IN USER
     * ========================= */
    $user_id = get_current_user_id();
    $table   = $wpdb->prefix . 'attendance_punches';
    $today   = current_time('Y-m-d');

    $punch = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM $table 
             WHERE user_id = %d AND punch_date = %s 
             ORDER BY id DESC LIMIT 1",
            $user_id,
            $today
        )
    );

    ob_start(); ?>

    <div class="attendance-wrapper">
        <div class="attendance-card">

            <h2>Welcome 👋</h2>
            <p class="subtitle">Manage your attendance</p>

            <div class="attendance-actions">

                <?php if (!$punch): ?>
                    <p class="status info">You have not punched in today.</p>
                    <button id="punchInBtn" class="btn success">Punch In</button>

                <?php elseif (is_null($punch->punch_out_time)): ?>
                    <p class="status warning">You are currently punched in.</p>
                    <button id="punchOutBtn" class="btn danger">Punch Out</button>

                <?php else: ?>
                    <p class="status done">
                        Attendance completed for today.<br>
                        Punching in again will update the time.
                    </p>
                    <button id="punchInBtn" class="btn success">Punch In</button>
                    <button id="punchOutBtn" class="btn danger">Punch Out</button>
                <?php endif; ?>

                <button id="ajaxLogoutBtn" class="btn secondary">Logout</button>
            </div>

            <p id="attendanceMsg" class="message"></p>

        </div>
    </div>

    <?php
    return ob_get_clean();
});
