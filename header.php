<?php
if (!defined('ABSPATH')) exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="portal-header">
    <div class="container">
        <h1 class="logo">Attendance Portal</h1>

        <nav>
            <a href="<?php echo site_url('/'); ?>">Home</a>

            <?php if (!is_user_logged_in()) : ?>
                <a href="<?php echo site_url('/admin-login'); ?>">Admin Login</a>
                <a href="<?php echo site_url('/login-page'); ?>">Employee Login</a>

            <?php else :
                $user = wp_get_current_user();
                if (in_array('administrator', $user->roles)) : ?>
                    <a href="<?php echo admin_url(); ?>">Dashboard</a>

                <?php elseif (in_array('admin_role', $user->roles)) : ?>
                    <a href="<?php echo site_url('/user-list'); ?>">User Management</a>

                <?php elseif (in_array('employee', $user->roles)) : ?>
                    <a href="<?php echo site_url('/attendance'); ?>">Attendance</a>
                <?php endif; ?>

                <a href="#" id="ajaxLogoutBtn">Logout</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
