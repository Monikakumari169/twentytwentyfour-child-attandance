jQuery(document).ready(function ($) {

    /* LOGIN */
   
    /* LOGIN */
    $('#ajaxLoginForm').on('submit', function (e) {
        e.preventDefault();
        $('#loginMsg').text('Processing...');

        $.post(authAjax.ajaxurl, {
            action: 'ajax_user_login',
            nonce: authAjax.nonce,
            username: $('input[name="username"]').val(),
            password: $('input[name="password"]').val()
        }, function (res) {
            if (res.success) {
                $('#loginMsg').text(res.data);
                // Optionally: hide login form and show attendance buttons
                $('#ajaxLoginForm').hide();
                $('#attendanceMsg').text('');
                location.reload();
            } else {
                $('#loginMsg').text(res.data);
            }
        });
    });

    /* PUNCH IN */
    $(document).on('click', '#punchInBtn', function () {
        $('#attendanceMsg').text('Processing...');
        $.post(authAjax.ajaxurl, {
            action: 'punch_in',
            nonce: authAjax.nonce
        }, function (res) {
            if (res.success) {
                $('#attendanceMsg').text(res.data);
                location.reload();
                // Optionally show Punch Out button if needed
                $('#punchOutBtn').show();
            } else {
                $('#attendanceMsg').text(res.data);
            }
        });
    });

    /* PUNCH OUT */
    $(document).on('click', '#punchOutBtn', function () {
        $('#attendanceMsg').text('Processing...');
        $.post(authAjax.ajaxurl, {
            action: 'punch_out',
            nonce: authAjax.nonce
        }, function (res) {
            if (res.success) {
                $('#attendanceMsg').text(res.data);
                // Optionally hide Punch Out button after punching out
                $('#punchOutBtn').hide();
            } else {
                $('#attendanceMsg').text(res.data);
            }
        });
    });

    /* LOGOUT */
    $('#ajaxLogoutBtn').on('click', function () {
        $('#attendanceMsg').text('Logging out...');
        $.post(authAjax.ajaxurl, {
            action: 'ajax_user_logout',
            nonce: authAjax.nonce
        }, function (res) {
            if (res.success) {
                $('#attendanceMsg').text(res.data);
                // Optionally hide attendance buttons
                location.reload();
                $('#punchInBtn, #punchOutBtn, #ajaxLogoutBtn').hide();
                // Show login form again
                $('#ajaxLoginForm').show();
            } else {
                $('#attendanceMsg').text(res.data);
            }
        });
    });

    /* REGISTER (ADMIN) */
    $('#ajaxRegisterForm').on('submit', function (e) {
        e.preventDefault();
        $('#registerMsg').text('Processing...');

        $.post(authAjax.ajaxurl, {
            action: 'ajax_user_register',
            nonce: authAjax.nonce,
            username: $('input[name="username"]').val(),
            email: $('input[name="email"]').val(),
            password: $('input[name="password"]').val()
        }, function (res) {
            $('#registerMsg').text(res.data);
        });
    });


    /* ==========================
       Superadmin: Create User
    ========================== */
    $('#ajaxSuperAdminRegisterForm').on('submit', function (e) {
        e.preventDefault();

        $('#superRegisterMsg').text('Processing...');

        // Collect form data
        var formData = {
            action: 'ajax_superadmin_register',
            nonce: authAjax.nonce,
            username: $('input[name="username"]').val(),
            email: $('input[name="email"]').val(),
            password: $('input[name="password"]').val(),
            role: $('select[name="role"]').val()
        };

        $.post(authAjax.ajaxurl, formData, function (res) {
            if (res.success) {
                $('#superRegisterMsg').text(res.data);
                // Optionally clear the form
                $('#ajaxSuperAdminRegisterForm')[0].reset();
            } else {
                $('#superRegisterMsg').text(res.data);
            }
        });
    });


    // Admin Login
    $('#ajaxAdminLoginForm').on('submit', function(e) {
        e.preventDefault();

        var username = $('input[name="username"]').val();
        var password = $('input[name="password"]').val();

        $.post(authAjax.ajaxurl, {
            action: 'ajax_admin_login',
            nonce: authAjax.nonce,
            username: username,
            password: password
        }, function(res) {
            $('#adminLoginMsg').text(res.data);
            if(res.success){
                $('#adminLoginMsg').css('color', 'green');
                window.location.href = '/Test-wordpress/user-list/'; // redirect after login
            } else {
                $('#adminLoginMsg').css('color', 'red');
            }
        });
    });

    // Admin Logout
    $('#ajaxAdminLogoutBtn').on('click', function(e){
        e.preventDefault();

        $.post(authAjax.ajaxurl, {
            action: 'ajax_admin_logout',
            nonce: authAjax.nonce
        }, function(res){
            alert(res.data);
            if(res.success){
                window.location.reload();
            }
        });
    });


jQuery(document).on('click', '#ajaxLogoutBtn', function(e) {
    e.preventDefault();

    jQuery.post(authAjax.ajaxurl, {
        action: 'ajax_user_logout',
        nonce: authAjax.nonce
    }, function(response) {
        if (response.success) {
            // Redirect to correct WP homepage
            window.location.href = authAjax.site_url; // Pass this from wp_localize_script
        } else {
            alert(response.data || 'Logout failed.');
        }
    });
});



});



