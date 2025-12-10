<script>
    function get_createSubClass(){
        var school_id = $('#school').val();
        $.ajax({
            url: "get_createSubClass",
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
    function get_StudentsListToAdd(){
        var school_id = $('#school').val();
       console.log(school_id);
        $.ajax({
            url: "get_StudentsList",
            method: "get",
            data: {'id': school_id},
            dataType: 'html',
            success: function(data){
                console.log(data);
                $('#student').html(data);
            },
            error: function(error){
                console.log("Internal Error.");
            }
        });
    }
</script>