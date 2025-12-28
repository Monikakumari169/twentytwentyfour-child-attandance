<?php
/*
Template Name: Front Page
*/

if (!defined('ABSPATH')) exit;
get_header();

$user = wp_get_current_user();
$is_logged_in = is_user_logged_in();
?>

<main class="portal-home">
 <?php    
     if (!is_user_logged_in()) { ?>

        <section class="hero">
            <h1>Attendance Management System</h1>
            <p>Role-based secure attendance portal</p>
        </section>

    <?php } ?>

    <section class="portal-cards">

        <?php if (!$is_logged_in): ?>

            <!-- NOT LOGGED IN -->
            <div class="card">
                <h3>Super Admin</h3>
                <p>System configuration & control</p>
                <a class="btn" href="<?php echo admin_url(); ?>">Login (WordPress)</a>
            </div>

            <div class="card">
                <h3>Admin</h3>
                <p>Manage users & attendance</p>
                <a class="btn" href="<?php echo site_url('/admin-login'); ?>">Admin Login</a>
            </div>

            <div class="card">
                <h3>Employee</h3>
                <p>Punch In / Punch Out</p>
                <a class="btn" href="<?php echo site_url('/login-page'); ?>">Employee Login</a>
            </div>

        <?php else: ?>

            <!-- LOGGED IN USERS -->

            <?php if (in_array('administrator', $user->roles)): ?>

                <!-- SUPER ADMIN -->
                <div class="card wide">
                    <h3>Welcome Super Admin</h3>
                    <p>Manage admins & employees</p>

                    <?php echo do_shortcode('[superadmin_register_user]'); ?>

                    <a class="btn outline" href="<?php echo admin_url(); ?>">Open Dashboard</a>
                </div>

            <?php elseif (in_array('admin_role', $user->roles)): ?>

                <!-- ADMIN -->
                <div class="card wide">
                    <h3>Welcome Admin</h3>
                    <p>User & attendance management</p>

                    <?php echo do_shortcode('[admin_user_register]'); ?>

                    <a class="btn outline" href="<?php echo site_url('/user-list'); ?>">Manage Employees</a>
                </div>

            <?php elseif (in_array('employee', $user->roles)): ?>

                <!-- EMPLOYEE -->
                <div class="card wide">
                    <h3>Welcome Employee</h3>
                    <p>Mark your attendance</p>

                    <?php echo do_shortcode('[attendance_portal]'); ?>
                </div>

            <?php endif; ?>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>
