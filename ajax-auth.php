<?php
if (!defined('ABSPATH')) exit;

/* =========================
 * USER LOGIN
 * ========================= */
add_action('wp_ajax_nopriv_ajax_user_login', 'ajax_user_login');

function ajax_user_login() {

    check_ajax_referer('auth_nonce', 'nonce');

    $creds = [
        'user_login'    => sanitize_text_field($_POST['username']),
        'user_password' => $_POST['password'],
        'remember'      => true
    ];

    $user = wp_signon($creds, false);

    if (is_wp_error($user)) {
        wp_send_json_error('Invalid login credentials');
    }

    global $wpdb;

    // Decide table based on role
    if (in_array('administrator', $user->roles)) {
        $table = $wpdb->prefix . 'attendance_superadmins';
    } elseif (in_array('admin_role', $user->roles)) {
        $table = $wpdb->prefix . 'attendance_admins';
    } else {
        $table = $wpdb->prefix . 'attendance_users';
    }

    // Insert login time
    $wpdb->insert($table, [
        'user_id'    => $user->ID,
        'login_time' => current_time('mysql'),
        'logout_time'=> null
    ]);

    wp_send_json_success('Login successful');
}


// Punch In

// add_action('wp_ajax_punch_in', 'ajax_punch_in');

// function ajax_punch_in() {

//     check_ajax_referer('auth_nonce', 'nonce');

//     if (!is_user_logged_in()) {
//         wp_send_json_error('Unauthorized');
//     }

//     global $wpdb;

//     $user_id = get_current_user_id();
//     $table   = $wpdb->prefix . 'attendance_punches';
//     $today   = current_time('Y-m-d');

//     // Check if there is already a punch today
//     $row_id = $wpdb->get_var(
//         $wpdb->prepare(
//             "SELECT id FROM $table 
//              WHERE user_id = %d AND punch_date = %s 
//              ORDER BY id DESC LIMIT 1",
//             $user_id,
//             $today
//         )
//     );

//     if ($row_id) {
//         // Update existing punch-in time
//         $wpdb->update(
//             $table,
//             ['punch_in_time' => current_time('mysql')],
//             ['id' => $row_id]
//         );
//         wp_send_json_success('Punch in time updated');
//     } else {
//         // Insert new punch-in
//         $wpdb->insert($table, [
//             'user_id'       => $user_id,
//             'punch_in_time' => current_time('mysql'),
//             'punch_date'    => $today
//         ]);
//         wp_send_json_success('Punch in recorded');
//     }
// }

add_action('wp_ajax_punch_in','ajax_punch_in');
function ajax_punch_in(){
    check_ajax_referer('auth_nonce','nonce');

    if(!is_user_logged_in()) wp_send_json_error('Unauthorized');

    global $wpdb;
    $user_id = get_current_user_id();
    $table   = $wpdb->prefix.'attendance_punches';
    $today   = current_time('Y-m-d');

    $latitude  = sanitize_text_field($_POST['latitude'] ?? '');
    $longitude = sanitize_text_field($_POST['longitude'] ?? '');

    $row_id = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM $table WHERE user_id=%d AND punch_date=%s ORDER BY id DESC LIMIT 1",
        $user_id, $today
    ));

    if($row_id){
        $wpdb->update($table, [
            'punch_in_time' => current_time('mysql'),
            'latitude'      => $latitude,
            'longitude'     => $longitude
        ], ['id'=>$row_id]);
        wp_send_json_success('Punch in updated with location');
    } else {
        $wpdb->insert($table, [
            'user_id'       => $user_id,
            'punch_date'    => $today,
            'punch_in_time' => current_time('mysql'),
            'latitude'      => $latitude,
            'longitude'     => $longitude
        ]);
        wp_send_json_success('Punch in recorded with location');
    }
}



// Punch Out

// add_action('wp_ajax_punch_out', 'ajax_punch_out');

// function ajax_punch_out() {

//     check_ajax_referer('auth_nonce', 'nonce');

//     if (!is_user_logged_in()) {
//         wp_send_json_error('Unauthorized');
//     }

//     global $wpdb;

//     $user_id = get_current_user_id();
//     $table   = $wpdb->prefix . 'attendance_punches';
//     $today   = current_time('Y-m-d');

//     $row_id = $wpdb->get_var(
//         $wpdb->prepare(
//             "SELECT id FROM $table 
//              WHERE user_id = %d AND punch_date = %s AND punch_out_time IS NULL 
//              ORDER BY id DESC LIMIT 1",
//             $user_id,
//             $today
//         )
//     );

//     if (!$row_id) {
//         wp_send_json_error('No active punch-in found');
//     }

//     $wpdb->update(
//         $table,
//         ['punch_out_time' => current_time('mysql')],
//         ['id' => $row_id]
//     );

//     wp_send_json_success('Punch out successful');
// }

add_action('wp_ajax_punch_out','ajax_punch_out');
function ajax_punch_out(){
    check_ajax_referer('auth_nonce','nonce');

    if(!is_user_logged_in()) wp_send_json_error('Unauthorized');

    global $wpdb;
    $user_id = get_current_user_id();
    $table   = $wpdb->prefix.'attendance_punches';
    $today   = current_time('Y-m-d');

    $latitude  = sanitize_text_field($_POST['latitude'] ?? '');
    $longitude = sanitize_text_field($_POST['longitude'] ?? '');

    $row_id = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM $table WHERE user_id=%d AND punch_date=%s AND punch_out_time IS NULL ORDER BY id DESC LIMIT 1",
        $user_id, $today
    ));

    if(!$row_id) wp_send_json_error('No active punch-in found');

    $wpdb->update($table, [
        'punch_out_time' => current_time('mysql'),
        'latitude'       => $latitude,
        'longitude'      => $longitude
    ], ['id'=>$row_id]);

    wp_send_json_success('Punch out successful with location');
}


// Logout 
add_action('wp_ajax_ajax_user_logout', 'ajax_user_logout');

function ajax_user_logout() {

    check_ajax_referer('auth_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error('Not logged in');
    }

    global $wpdb;

    $user = wp_get_current_user();
    $user_id = $user->ID;

    /* =========================
     * DECIDE ATTENDANCE TABLE
     * ========================= */
    if (in_array('administrator', $user->roles)) {
        $table = $wpdb->prefix . 'attendance_superadmins';
    } elseif (in_array('admin_role', $user->roles)) {
        $table = $wpdb->prefix . 'attendance_admins';
    } else {
        $table = $wpdb->prefix . 'attendance_users';
    }

    /* =========================
     * UPDATE LOGOUT TIME
     * ========================= */
    $wpdb->update(
        $table,
        ['logout_time' => current_time('mysql')],
        [
            'user_id'     => $user_id,
            'logout_time' => null
        ]
    );

    wp_logout();

    wp_send_json_success('Logged out successfully');
}



/* =========================
 * ADMIN USER REGISTER
 * ========================= */

 add_action('wp_ajax_ajax_user_register', 'ajax_user_register');

 function ajax_user_register() {
 
     if (!current_user_can('create_users')) {
         wp_send_json_error('Unauthorized');
     }
 
     check_ajax_referer('auth_nonce', 'nonce');
 
     $username = sanitize_user($_POST['username']);
     $email    = sanitize_email($_POST['email']);
     $password = $_POST['password'];
 
     // Check if username or email already exists
     if (username_exists($username) || email_exists($email)) {
         wp_send_json_error('User already exists');
     }
 
     // Create user
     $user_id = wp_create_user($username, $password, $email);
 
     if (is_wp_error($user_id)) {
         wp_send_json_error('User creation failed: ' . $user_id->get_error_message());
     }
 
     // Update role
     wp_update_user([
         'ID'   => $user_id,
         'role' => 'employee'
     ]);
 
     // Login URL
    $login_url = get_site_url() . '/login-page/';
 
     // Email content with username and password
     $subject = 'Your Login Credentials';
     $message = "Hello {$username},\n\n"
              . "Your account has been created successfully.\n\n"
              . "Login Details:\n"
              . "--------------------\n"
              . "Username: {$username}\n"
              . "Password: {$password}\n"
              . "Login URL: {$login_url}\n\n"
              . "Please change your password after first login.\n\n"
              . "Regards,\nAdmin Team";
 
     $headers = [
         'Content-Type: text/plain; charset=UTF-8',
         'From: Admin <admin@localhost>'
     ];
 
     $mail_sent = wp_mail($email, $subject, $message, $headers);
 
     // Response
     if ($mail_sent) {
         wp_send_json_success('User registered successfully. Credentials sent via email.');
     } else {
         // Localhost fallback
         wp_send_json_success([
             'message' => 'User registered successfully. Email not sent (localhost).',
             'credentials' => [
                 'username' => $username,
                 'password' => $password,
                 'login_url' => $login_url
             ]
         ]);
     }
 }
 

// SuperAdmin can create the admin and employee

add_action('wp_ajax_ajax_superadmin_register', function () {

    check_ajax_referer('auth_nonce', 'nonce');

    if (!current_user_can('administrator')) {
        wp_send_json_error('Unauthorized');
    }

    $username = sanitize_user($_POST['username']);
    $email    = sanitize_email($_POST['email']);
    $password = $_POST['password'];
    $role     = sanitize_text_field($_POST['role']);

    if (username_exists($username) || email_exists($email)) {
        wp_send_json_error('User already exists');
    }

    // Create user
    $user_id = wp_create_user($username, $password, $email);

    if (is_wp_error($user_id)) {
        wp_send_json_error($user_id->get_error_message());
    }

    // Set role
    wp_update_user([
        'ID'   => $user_id,
        'role' => $role
    ]);

    // Determine login URL based on role
    if ($role === 'employee') {
        // Replace with your custom login page URL
        $login_url = site_url('/login-page');
    }elseif ($role === 'admin_role') {
        // Replace with your custom login page URL
        $login_url = site_url('/admin-login');
    } else {
        $login_url = wp_login_url();
    }

    // Prepare email
    $subject = 'Your Account Details';
    $message = "Hello $username,\n\n"
             . "Your account has been created successfully.\n\n"
             . "Role: " . ucfirst($role) . "\n"
             . "Username: $username\n"
             . "Password: $password\n"
             . "Login URL: $login_url\n\n"
             . "Please change your password after first login.\n\n"
             . "Regards,\nAdmin Team";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'From: Admin <admin@yourdomain.com>'
    ];

    wp_mail($email, $subject, $message, $headers);

    wp_send_json_success('User created successfully. Credentials sent via email.');
});




// Ajax Admin Login

add_action('wp_ajax_nopriv_ajax_admin_login', 'ajax_admin_login');

function ajax_admin_login() {
    check_ajax_referer('auth_nonce', 'nonce');

    $username = sanitize_text_field($_POST['username']);
    $password = $_POST['password'];

    $creds = [
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => true
    ];

    $user = wp_signon($creds, false);

    if (is_wp_error($user)) {
        wp_send_json_error('Invalid username or password.');
    }

    // Only allow admin_role or administrator
    if (!in_array('admin_role', $user->roles) && !in_array('administrator', $user->roles)) {
        wp_send_json_error('Access denied.');
    }

    // Track login time in attendance_admins table
    global $wpdb;
    $table = $wpdb->prefix . 'attendance_admins';

    $wpdb->insert($table, [
        'user_id'     => $user->ID,
        'login_time'  => current_time('mysql'),
        'logout_time' => null
    ]);

    wp_send_json_success('Login successful.');
}



// Admin Ajax Logout

add_action('wp_ajax_ajax_admin_logout', 'ajax_admin_logout');

function ajax_admin_logout() {
    check_ajax_referer('auth_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error('Not logged in');
    }

    $user = wp_get_current_user();
    $user_id = $user->ID;

    // Only admin_role or administrator
    if (!in_array('admin_role', $user->roles) && !in_array('administrator', $user->roles)) {
        wp_send_json_error('Access denied.');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'attendance_admins';

    // Update logout time for latest login
    $wpdb->update(
        $table,
        ['logout_time' => current_time('mysql')],
        [
            'user_id'     => $user_id,
            'logout_time' => null
        ]
    );

    wp_logout();
    wp_send_json_success('Logged out successfully.');
}

// Admin Crud

add_action('wp_ajax_fetch_users', function () {

    check_ajax_referer('auth_nonce', 'nonce');

    if (!current_user_can('admin_role') && !current_user_can('administrator')) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;

    $users = get_users([
        'role' => 'employee',
        'fields' => ['ID','user_login','user_email']
    ]);

    $data = [];

    foreach ($users as $u) {

        // Latest login/logout record
        $attendance = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT login_time, logout_time 
                 FROM {$wpdb->prefix}attendance_users 
                 WHERE user_id=%d 
                 ORDER BY id DESC LIMIT 1",
                $u->ID
            )
        );

        $today = current_time('Y-m-d');

        // Latest punch today including coordinates
        $punch = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT punch_in_time, punch_out_time, latitude AS lat_in, longitude AS long_in
                 FROM {$wpdb->prefix}attendance_punches
                 WHERE user_id=%d AND punch_date=%s
                 ORDER BY id DESC LIMIT 1",
                $u->ID, $today
            )
        );

        $data[] = [
            'ID' => $u->ID,
            'username' => $u->user_login,
            'email' => $u->user_email,
            'login_time' => $attendance->login_time ?? '-',
            'logout_time' => $attendance->logout_time ?? '-',
            'punch_in' => $punch->punch_in_time ?? '-',
            'punch_out' => $punch->punch_out_time ?? '-',
            'latitude_in' => $punch->lat_in ?? '-',
            'longitude_in' => $punch->long_in ?? '-',
        ];
    }

    wp_send_json_success($data);
});


add_action('wp_ajax_admin_save_user', function () {

    check_ajax_referer('auth_nonce', 'nonce');

    if (!current_user_can('admin_role') && !current_user_can('administrator')) {
        wp_send_json_error('Unauthorized');
    }

    $user_id  = intval($_POST['user_id']);
    $username = sanitize_user($_POST['username']);
    $email    = sanitize_email($_POST['email']);
    $password = $_POST['password'];

    if ($user_id) {
        // UPDATE
        wp_update_user([
            'ID' => $user_id,
            'user_email' => $email
        ]);

        if (!empty($password)) {
            wp_set_password($password, $user_id);
        }

        wp_send_json_success('Employee updated');

    } else {
        // CREATE
        if (username_exists($username) || email_exists($email)) {
            wp_send_json_error('User already exists');
        }

        $new_id = wp_create_user($username, $password, $email);
        wp_update_user(['ID'=>$new_id,'role'=>'employee']);

        wp_send_json_success('Employee created');
    }
});

add_action('wp_ajax_admin_delete_user', function () {

    check_ajax_referer('auth_nonce', 'nonce');

    if (!current_user_can('admin_role') && !current_user_can('administrator')) {
        wp_send_json_error('Unauthorized');
    }

    require_once ABSPATH.'wp-admin/includes/user.php';

    wp_delete_user(intval($_POST['user_id']));

    wp_send_json_success('Employee deleted');
});
