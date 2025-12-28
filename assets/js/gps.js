jQuery(document).ready(function($){

    function handlePunch(action) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(pos){
                // DEBUG: show coordinates in console
                console.log('Latitude:', pos.coords.latitude);
                console.log('Longitude:', pos.coords.longitude);

                var data = {
                    action: action,
                    nonce: authAjax.nonce,
                    latitude: pos.coords.latitude,
                    longitude: pos.coords.longitude
                };

                $.post(authAjax.ajaxurl, data, function(res){
                    $('#attendanceMsg').text(res.data);
                    if(res.success){
                        location.reload(); // refresh to update status
                    }
                });
            }, function(err){
                alert('Unable to get your location. Please allow location access.');
                console.error(err);
            });
        } else {
            alert('Geolocation not supported by your browser.');
        }
    }

    // Punch In
    $(document).on('click','#punchInBtn', function(e){
        e.preventDefault();
        handlePunch('punch_in');
    });

    // Punch Out
    $(document).on('click','#punchOutBtn', function(e){
        e.preventDefault();
        handlePunch('punch_out');
    });



});
