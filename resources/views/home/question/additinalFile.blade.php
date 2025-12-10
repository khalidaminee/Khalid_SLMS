<div class="card">
        <div class="card-header">Add Options To Question</div>
        <form action="{{\LaravelLocalization::localizeURL('question/storeOptions'.$question->id)}}" method="POST">
            @csrf
            <div class="card-body" style="padding: 15px;">
                <div class="box" style="padding: 15px;">
                    {{$question->question}}
                </div>
                <div class="row alert-warning" style="padding: 10px">Check only one option as a correct option for a question. 
                For multiple correct options, if student checked one of them will calcute question's score. </div>
                <div class="row" style="padding: 5px;">
                    <div class="col-md-12">
                        @for($n = 1; $n <= 4; $n++)
                            <div class="col-md-3">
                                <label for="option_{{$n}}">Option  {{$n}}: <span class="text-danger">*</span></label>
                                <textarea name="option_{{$n}}" id="option_{{$n}}" cols="30" rows="4" class="form-control"></textarea>
                                <input type="hidden" name="correct_{{$n}}"  value="0">
                                <input type="checkbox" name="correct_{{$n}}"  value="1"> Correct
                            </div>
                        @endfor
                    
                    </div>
                </div>
                
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <a href="{{route('questions')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-success btn-block label-left" onclick="preventDefault();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
