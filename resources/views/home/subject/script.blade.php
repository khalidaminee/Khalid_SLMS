<script>
    function get_subjectBaseClass(){
        var school_id = $('#school').val();
        $.ajax({
            url: "get_subjectBaseClass",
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
    function get_subjectTeacher(){
        var school_id = $('#school').val();
        $.ajax({
            url: "get_subjectTeacher",
            method: "get",
            data: {'id': school_id},
            dataType: 'html',
            success: function(data){
                $('#teacher').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    

    function get_BaseClass(){
        var school_id = $('#filter_school').val();
        $.ajax({
            url: "get_BaseClass",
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
   
</script>