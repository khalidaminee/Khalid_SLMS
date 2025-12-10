<x-master-layout>
<div class="card">
    <div class="card-header">
        <div class="col-md-4">{{ \LaravelLocalization::transRoute('message.homework_submit_form') }}</div>
        <div class="col-md-4">
            {{ \LaravelLocalization::transRoute('message.end_date') }}:
            <strong>
                @if(date('Y/m/d', strtotime($homework->end_date)) >= date('Y/m/d', strtotime(now())))
                    <span class="text-primary">{{$homework->end_date}}</span>
                @else
                    <span class="text-danger">{{$homework->end_date}}</span>
                @endif

            </strong>
        </div>
        <div class="col-md-4">
            <a href="{{url('student/lessonHomeworks'.$homework->lesson_id)}}" class="btn btn-secondary pull-right">
            {{ \LaravelLocalization::transRoute('message.homeworks') }}
            </a>
        </div>
    </div>
    <form action="{{\LaravelLocalization::localizeURL('student/storeHomework'.$homework->id)}}" method="POST"  enctype="multipart/form-data">
         @csrf
        <div class="card-body" style="padding: 20px;">
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-12">
                        <label for="text">{{ \LaravelLocalization::transRoute('message.homework_text') }}: <span class="text-danger">*</span></label>
                        <textarea name="text" id="text" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-6">
                        <label for="homework_file">{{ \LaravelLocalization::transRoute('message.file') }}</label>
                        <input type="file" name="homework_file" id="homework_file" class="form-control">

                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div class="col-md-10"></div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success btn-block"><span class="fa fa-send"> </span>  {{ \LaravelLocalization::transRoute('message.submit') }}</button>
            </div>
        </div>
    </form>
</div>
</x-master-layout>