<div>
    
  
    @foreach($questionOptions as $Option_index => $option)
  
        <div class="row">
            <div class="col-md-12">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="option">Question Option: <span class="text-danger"> *</span></label>
                            <textarea name="questionOptions[{{$Option_index}}][option]" 
                            wire:model="questionOptions.{{$Option_index}}.option" id="option" 
                            class="form-control" cols="30" rows="1"></textarea>
                            <!-- <input type="text" name="questionOptions[{{$Option_index}}][option]" wire:model="questionOptions.{{$Option_index}}.option" id="option" class="form-control"> -->
                           
                        </div>
                    </div>
                    
                </div>
                <div class="col-md-2">
                    <label for="correct">Correct</label><br>
                    <input type="hidden"   name="questionOptions[{{$Option_index}}][correct]"  value="0">
                    <input type="checkbox"  name="questionOptions[{{$Option_index}}][correct]"   value="1" >
                </div>
                <div class="col-md-2">
                    <button class="btn btn-danger" wire:click.prevent="removeQuestionOption({{$Option_index}})"><i class="fa fa-trash"></i> </button>
                </div>

            </div>
        </div>
        <hr class="bg-secondary">
    @endforeach
    
    <!-- Option Increament button -->
    <div class="row">
        <div class="col-md-11"></div>
        <div class="col-md-1">
            <button class="btn btn-black" wire:click.prevent="addOption"><i class="fa fa-plus"></i></button>
        </div>
        
    </div>
</div>




