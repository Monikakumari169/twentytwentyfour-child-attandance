<?php


if (!defined('ABSPATH')) exit;


/**
 * Enqueue styles and scripts for the child theme using hooks.
 */


function enqueue_child_theme_assets() {
    // Enqueue parent theme style
    wp_enqueue_style(
        'twentytwentyfour-parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Enqueue child theme CSS
    wp_enqueue_style('twentytwentyfour-child-style',get_stylesheet_directory_uri() . '/assets/css/attendance.css');

    // Enqueue child theme JS
    wp_enqueue_script(
        'twentytwentyfour-child-script', get_stylesheet_directory_uri() . '/assets/js/admin-crud.js', array( 'jquery' ), true
    );

     wp_enqueue_script(
        'gps-js', get_stylesheet_directory_uri() . '/assets/js/gps.js', array( 'jquery' ), true
    );

    wp_enqueue_script(
        'auth-js', get_stylesheet_directory_uri() . '/assets/js/auth.js', array( 'jquery' ), true
    );

    wp_localize_script('auth-js', 'authAjax', [
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('auth_nonce'),
        'site_url'=> site_url('/') // <- this will give correct homepage URL

    ]);
}
// Hook into wp_enqueue_scripts
add_action( 'wp_enqueue_scripts', 'enqueue_child_theme_assets' );


// /* Include files */
require_once get_stylesheet_directory() . '/ajax-auth.php';
require_once get_stylesheet_directory() . '/shortcodes/login-form.php';
require_once get_stylesheet_directory() . '/shortcodes/admin-register.php';
require_once get_stylesheet_directory() . '/shortcodes/supeAdmin-register.php';
require_once get_stylesheet_directory() . '/shortcodes/ajaxAdmin-login.php';
require_once get_stylesheet_directory() . '/shortcodes/admin-user-list-shortcode.php';


add_action('init', 'attendance_portal_setup');

function attendance_portal_setup() {

    /* ============================
     * ROLES SETUP
     * ============================ */

    // Admin role (created by Super Admin)
    add_role('admin_role', 'Admin', [
        'read'          => true,
        'create_users'  => true,
        'edit_users'    => true,
        'delete_users'  => true,
        'list_users'    => true
    ]);

    // Employee / User role
    add_role('employee', 'User', [
        'read' => true
    ]);

    /* ============================
     * DATABASE TABLES
     * ============================ */

    global $wpdb;
    $charset = $wpdb->get_charset_collate();

    $tables = [
        'attendance_superadmins',
        'attendance_admins',
        'attendance_users'
    ];

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    foreach ($tables as $table_name) {

        $table = $wpdb->prefix . $table_name;

        $sql = "CREATE TABLE $table (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT UNSIGNED NOT NULL,
            login_time DATETIME NOT NULL,
            logout_time DATETIME DEFAULT NULL,
            PRIMARY KEY (id),
            KEY user_id (user_id)
        ) $charset;";

        dbDelta($sql);
    }

    update_option('attendance_portal_setup_done', 1);
}



function get_attendance_table_by_role($user) {
    global $wpdb;

    if (in_array('administrator', $user->roles)) {
        return $wpdb->prefix . 'attendance_superadmins';
    }

    if (in_array('admin_role', $user->roles)) {
        return $wpdb->prefix . 'attendance_admins';
    }

    return $wpdb->prefix . 'attendance_users';
}



// Superadmin Login Tracking
add_action('wp_login', function($user_login, $user) {
    if (in_array('administrator', $user->roles)) {
        global $wpdb;
        $table = $wpdb->prefix . 'attendance_superadmins';

        // Check if table exists
        if($wpdb->get_var("SHOW TABLES LIKE '$table'") === $table) {
            $wpdb->insert($table, [
                'user_id'     => $user->ID,
                'login_time'  => current_time('mysql'),
                'logout_time' => null
            ]);
        }
    }
}, 10, 2);

// Superadmin Logout Tracking
add_action('clear_auth_cookie', function() {
    $user_id = get_current_user_id();
    if (!$user_id) return;

    $user = get_userdata($user_id);

    if (in_array('administrator', $user->roles)) {
        global $wpdb;
        $table = $wpdb->prefix . 'attendance_superadmins';

        // Check table exists
        if($wpdb->get_var("SHOW TABLES LIKE '$table'") === $table) {
            $wpdb->update(
                $table,
                ['logout_time' => current_time('mysql')],
                [
                    'user_id'     => $user_id,
                    'logout_time' => null
                ]
            );
        }
    }
});



function add_gps_columns_if_not_exist() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'attendance_punches';

    // Check if latitude column exists
    $lat_exists = $wpdb->get_var( "SHOW COLUMNS FROM $table_name LIKE 'latitude'" );
    if ( ! $lat_exists ) {
        $wpdb->query( "ALTER TABLE $table_name ADD COLUMN latitude VARCHAR(20) DEFAULT NULL" );
    }

    // Check if longitude column exists
    $long_exists = $wpdb->get_var( "SHOW COLUMNS FROM $table_name LIKE 'longitude'" );
    if ( ! $long_exists ) {
        $wpdb->query( "ALTER TABLE $table_name ADD COLUMN longitude VARCHAR(20) DEFAULT NULL" );
    }
}
add_action( 'init', 'add_gps_columns_if_not_exist' );
