jQuery(document).ready(function($){

    function fetchUsers(){
        $.post(authAjax.ajaxurl,{
            action:'fetch_users',
            nonce:authAjax.nonce
        },function(res){
            if(!res.success) return;

            let html='';
            res.data.forEach(u=>{
                html+=`
                <tr>
                    <td>${u.ID}</td>
                    <td>${u.username}</td>
                    <td>${u.email}</td>
                    <td>${u.login_time}</td>
                    <td>${u.logout_time}</td>
                    <td>${u.punch_in}</td>
                    <td>${u.punch_out}</td>
                    <td>${u.latitude_in}</td>
                    <td>${u.longitude_in}</td>
                    <td>
                        <button class="editUser" data-id="${u.ID}" data-username="${u.username}" data-email="${u.email}">Edit</button>
                        <button class="deleteUser" data-id="${u.ID}">Delete</button>
                    </td>
                </tr>`;
            });
            $('#usersTableBody').html(html);
        });
    }

    fetchUsers();

    $('#addNewUserBtn').click(()=>{
        $('#ajaxAdminUserForm')[0].reset();
        $('input[name=user_id]').val('');
        $('#userFormContainer').show();
    });

    $('#cancelUserBtn').click(()=>$('#userFormContainer').hide());

    $('#ajaxAdminUserForm').submit(function(e){
        e.preventDefault();
        $.post(authAjax.ajaxurl,$(this).serialize()+'&action=admin_save_user&nonce='+authAjax.nonce,function(res){
            $('#userFormMsg').text(res.data);
            if(res.success){
                fetchUsers();
                $('#userFormContainer').hide();
            }
        });
    });

    $(document).on('click','.editUser',function(){
        $('input[name=user_id]').val($(this).data('id'));
        $('input[name=username]').val($(this).data('username'));
        $('input[name=email]').val($(this).data('email'));
        $('#userFormContainer').show();
    });

    $(document).on('click','.deleteUser',function(){
        if(!confirm('Delete this employee?')) return;
        $.post(authAjax.ajaxurl,{
            action:'admin_delete_user',
            nonce:authAjax.nonce,
            user_id:$(this).data('id')
        },function(res){
            alert(res.data);
            if(res.success) fetchUsers();
        });
    });

});
