<script>

    //for user filteration
    function get_FilterUserBaseClass(){
        var school_id = $('#filter_school').val();
        $.ajax({
            url: "get_user_class",
            method: "get",
            data: {'id': school_id},
            dataType: 'html',
            success: function(data){
                $('#filter_baseClass').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_FilterUserSubClass(){
        var filter_baseClass_id = $('#filter_baseClass').val();
        $.ajax({
            url: "get_user_subClass",
            method: "get",
            data: {'id': filter_baseClass_id},
            dataType: 'html',
            success: function(data){
                $('#filter_subClass').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }

    function get_user_class(){
        var school_id = $('#school').val();
        $.ajax({
            url: "get_user_class",
            method: "get",
            data: {'id': school_id},
            dataType: 'html',
            success: function(data){
                $('#base_class').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
  
    function get_user_subClass(){
        var base_class_id = $('#base_class').val();
        $.ajax({
            url: "get_user_subClass",
            method: "get",
            data: {'id': base_class_id},
            dataType: 'html',
            success: function(data){
                $('#sub_class').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_user_district(){
        var province_id = $('#province').val();
        $.ajax({
            url: "get_user_district",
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
    function get_user_village(){
        var district_id = $('#district').val();
        $.ajax({
            url: "get_user_village",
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
    function get_user_current_district(){
        var current_province_id = $('#current_province').val();
        $.ajax({
            url: "get_user_current_district",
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
    function get_user_current_village(){
        var current_district_id = $('#current_district').val();
        $.ajax({
            url: "get_user_current_village",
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