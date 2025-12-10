<x-master-layout>
    
    <!-- Question Options Part -->
    <div class="card">
        <div class="card-header">
            <h5>Add options to question</h5>
        </div>
        <div class="card-body">
           
            <table class="table responsive">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question Text</th>
                        <th>Score </th>
                        <th>Created Date </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$question->id}}</td>
                        <td>{{$question->question}}</td>
                        <td>{{$question->score}}</td>
                        <td>{{date('M j, Y h:ia', strtotime($question->created_at))}}</td>
                        
                    </tr>
                </tbody>
            </table>
            <div class="row">
                <div class="col-md-12">
                    <div class="card" style="padding: 5px;">
                        <div class="card-header">Add Question's Options</div>
                            <div class="row"  style="padding: 5px;">
                                <div class="col-md-12">
                                    <div class="col-md-12">
                                    <div class="row alert-warning text-black" style="padding: 10px">
                                        Check only one option as a correct option for a question. 
                                        If you checked more than one options as a correct options, it will calcute question's total score. 
                                    </div>
                                    </div>
                                </div>
                            </div>
                        <form action="{{\LaravelLocalization::localizeURL('question/addOptions'.$question->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body" style="padding: 5px;">
                                @livewire('question-options')
                            </div>
                            <div class="card-footer">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-8"></div>
                                        <div class="col-md-2">
                                            <a href="{{route('questions')}}" class="btn btn-secondary btn-block label-left"><span class="btn-label "><i class="fa fa-close"></i></span> Cancel</a>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-success btn-block label-left" onclick="preventDefault();"><span class="btn-label"><i class="fa fa-save"></i></span> Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>

    

</x-master-layout>