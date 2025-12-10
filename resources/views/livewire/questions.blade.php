<div>
    
    <div class="card" style="padding: 10px;">
        <div class="card-body" style="paddin:5px;">

            @foreach($questions as $index => $question)
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-10">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for="question">Question: <span class="text-danger"> *</span></label>
                                    <textarea name="questions[{{$index}}][question]" wire:model="questions.{{$index}}.question" id="question" class="form-control" cols="30" rows="4"></textarea>
                                    <!-- <input type="text" name="questions[{{$index}}][question]" wire:model="questions.{{$index}}.question" id="question" class="form-control"> -->
                                </div>
                            </div>
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <label for="score">Question Score: <span class="text-danger"> *</span></label>
                                    <input type="number" name="questions[{{$index}}][score]" id="score" wire:model="questions.{{$index}}.score" class="form-control">

                                </div>
                                <div class="col-md-6">
                                    <label for="image">Question Image: <span class="text-danger"> *</span></label>
                                    <input type="file" name="questions[{{$index}}][image]" wire:model="questions.{{$index}}.image" id="image" class="form-control">
                                </div>
                                
                            </div>
                           
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-danger" wire:click.prevent="removeQuestion({{$index}})"><i class="fa fa-trash"></i></button>
                        </div>

                    </div>
                </div>
                
                <hr class="bg-black">
               
            @endforeach
            
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-10"></div>
                    <div class="col-md-2">
                        <button class="btn btn-black" wire:click.prevent="addQuestion"><i class="fa fa-plus"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>
