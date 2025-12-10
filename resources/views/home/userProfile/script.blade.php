<script>
    function get_user_district(){
    var province_id = $('#province').val();
        $.ajax({
            url: "get_userProfile_district",
            method: "get",
            data: {'id': province_id},
            dataType: 'html',
            success: function(data){
                $('#district').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }

    function get_userProfile_village(){
        var district_id = $('#district').val();
        $.ajax({
            url: "get_userProfile_village",
            method: "get",
            data: {'id': district_id},
            dataType: 'html',
            success: function(data){
                $('#village').html(data);
            },
            error: function(){
                alert('Internal Eroor');
            }
        });
    }
    function get_userProfile_current_district(){
    var current_province_id = $('#current_province').val();
        $.ajax({
            url: "get_userProfile_current_district",
            method: "get",
            data: {'id': current_province_id},
            dataType: 'html',
            success: function(data){
                $('#current_district').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }

    function get_userProfile_current_village(){
        var current_district_id = $('#current_district').val();
        $.ajax({
            url: "get_userProfile_current_village",
            method: "get",
            data: {'id': current_district_id},
            dataType: 'html',
            success: function(data){
                $('#current_village').html(data);
            },
            error: function(){
                alert('Internal Eroor');
            }
        });
    }
</script>