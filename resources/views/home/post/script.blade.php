<script>
    function get_FilterPostBaseClassName(){
        var school_id = $('#filter_school').val();
        $.ajax({
            url: "get_PostBaseClassName",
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
    function get_FilterPostSubClassName(){
        var baseClass_id = $('#filter_baseClass').val();
        $.ajax({
            url: "get_PostSubClassName",
            method: "get",
            data: {'id': baseClass_id},
            dataType: 'html',
            success: function(data){
                $('#filter_subClass').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_PostBaseClassName(){
        var school_id = $('#school').val();
        $.ajax({
            url: "get_PostBaseClassName",
            method: "get",
            data: {'id': school_id},
            dataType: 'html',
            success: function(data){
                $('#baseClass').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_PostSubClassName(){
        var baseClass_id = $('#baseClass').val();
        $.ajax({
            url: "get_PostSubClassName",
            method: "get",
            data: {'id': baseClass_id},
            dataType: 'html',
            success: function(data){
                $('#subClass').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
</script>