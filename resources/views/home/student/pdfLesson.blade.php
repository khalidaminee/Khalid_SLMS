<html>
    <head>
        
        <!-- CK Editor -->
        <link rel="stylesheet" href="{{asset('ckeditor/contents.css')}}">
        <link rel="stylesheet" href="{{asset('ckeditor/skins/moono-lisa/editor.css')}}">
    </head>
    <body>
        
        <div style="padding: 10px; text-align: center;">
        <h3 style="text-success" alaign="center">School Learning Management System</h3>
        <h4>School Name: {{ $lesson->subject->base_class->school->name }}</h4>
        <h4>Class Name: {{ $lesson->subject->base_class->name }}</h4>

        </div>

        <table class=" table table-srtriped" style="padding: 10px;">
        <thead>
            <tr>
                <th>Subject Name</th>
                <th>Lesson Title</th>
                <th>Lesson Page</th>
                <th>Start Date</th>
                <th>Created Date</th>
                <th>Lesson Image</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    @if($lesson->subject_id != null)
                        {{$lesson->subject->name}}
                    @endif
                </td>
                <td>{{$lesson->title}}</td>
                <td>{{$lesson->page}}</td>
                
                <td>{{date('M j, Y h:ia', strtotime($lesson->start_date))}}</td>
                <td>{{date('M j, Y h:ia', strtotime($lesson->created_at))}}</td>
                <td>
                    <a href="{{asset('LessonImages/'.$lesson->image)}}">
                        <img src="{{asset('LessonImages/thumbnils/'.$lesson->image)}}" alt="{{$lesson->image}}">
                    </a>
                </td>

                
            </tr>
            <tr>
                <th>Lesson Text: </th>
                <th colspan="4"></th>
            </tr>
            <tr>
                <td colspan="5">{!! $lesson->full_text !!}</td>
            </tr>
            <tr>
                <th>Created By: </th>
                <th colspan="4"></th>
            </tr>
            <tr>
                <td colspan="5">
                    @if($lesson->user_id != null)
                        {{$lesson->users->name}}
                    @endif
                </td>
            </tr>
        </tbody>
        </table>

                
        <!-- CK Editor -->
        <script src="{{asset('ckeditor/ckeditor.js')}}"></script>
        <script src="{{asset('ckeditor/config.js')}}"></script>
        <script src="{{asset('ckeditor/build-config.js')}}"></script>
        <script src="{{asset('ckeditor/adapters/jquery.js')}}"></script>
        <script src="{{asset('ckeditor/styles.js')}}"></script>
        <script>
            $(document).ready(function(){

                    CKEDITOR.replace( 'ckeditor' );
            });
                
        </script>
    </body>
</html>


