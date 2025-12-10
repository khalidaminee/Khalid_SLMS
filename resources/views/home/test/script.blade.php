<script>
    function get_TestFilterBaseClass(){
        var filter_school_id = $('#filter_school').val();
        console.log(filter_school_id);
        $.ajax({
            url: "get_TestBaseClass",
            method: "get",
            data: {'id': filter_school_id},
            dataType: 'html',
            success: function(data){
                $('#baseClass').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_TestFilterSubject(){
        var baseClass_id = $('#baseClass').val();
        $.ajax({
            url: "get_TestSubject",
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
    function get_TestFilterLessonName(){
        var subject_id = $('#filter_subject').val();
        console.log(subject_id);
        $.ajax({
            url: "get_TestLesson",
            method: "get",
            data: {'id': subject_id},
            dataType: 'html',
            success: function(data){
                $('#filter_lesson').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_QuestionFilterTestName(){
        var lesson_id = $('#filter_lesson').val();
        console.log(lesson_id);
        $.ajax({
            url: "get_Test",
            method: "get",
            data: {'id': lesson_id},
            dataType: 'html',
            success: function(data){
                $('#filter_test').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }

    function get_OptionFilterQuestionName(){
        var test_id = $('#filter_test').val();
        $.ajax({
            url: "get_Question",
            method: "get",
            data: {'id': test_id},
            dataType: 'html',
            success: function(data){
                $('#filter_question').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }


    function get_TestBaseClass(){
        var school_id = $('#school').val();
        $.ajax({
            url: "get_TestBaseClass",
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
    function get_TestSubject(){
        var base_class_id = $('#base_class').val();
        $.ajax({
            url: "get_TestSubject",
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
    function get_TestLesson(){
        var subject_id = $('#subject').val();
        $.ajax({
            url: "get_TestLesson",
            method: "get",
            data: {'id': subject_id},
            dataType: 'html',
            success: function(data){
                $('#lesson').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_Test(){
        var lesson_id = $('#lesson').val();
        $.ajax({
            url: "get_Test",
            method: "get",
            data: {'id': lesson_id},
            dataType: 'html',
            success: function(data){
                $('#test').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_Question(){
        var test_id = $('#test').val();
        $.ajax({
            url: "get_Question",
            method: "get",
            data: {'id': test_id},
            dataType: 'html',
            success: function(data){
                $('#question').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    
    
</script>