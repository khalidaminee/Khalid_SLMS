<script>
    function get_LessonBaseClass(){
        var school_id = $('#school').val();
        $.ajax({
            url: "get_LessonBaseClass",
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
    function get_LessonSubject(){
        var base_class_id = $('#base_class').val();
        $.ajax({
            url: "get_LessonSubject",
            method: "get",
            data: {'id': base_class_id},
            dataType: 'html',
            success: function(data){
                $('#subject').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    
    function get_lessonFilterBaseClass(){
        var school_id = $('#filter_school').val();
        $.ajax({
            url: "get_lessonFilterBaseClass",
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
    function get_LessonFilterSubject(){
        var baseClass_id = $('#baseClass').val();
        $.ajax({
            url: "get_LessonFilterSubject",
            method: "get",
            data: {'id': baseClass_id},
            dataType: 'html',
            success: function(data){
                $('#filter_subject').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    
</script>