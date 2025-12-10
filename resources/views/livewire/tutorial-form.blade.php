<div>
    <form wire:submit.prevent="save" >
  
        <div class="modal-body">
        
            
            <div class="row">
                <div class="col-md-12">
                    <label for="name">Title:  <span class="text-danger">*</span></label>
                    <input type="text" wire:model="title" class="form-control">
                    @if($errors->has('title'))
                        <p class="text-danger">{{ $errors->first('title')}}</p>
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label for="name">User Type: {{ $user_type}} <span class="text-danger">*</span></label>
                    <select wire:model="user_type" class="form-control">
                        <option value="">Choose User Type</option>
                        <option value="{{\LaravelLocalization::transRoute('message.supper_admin')}}">{{\LaravelLocalization::transRoute('message.supper_admin')}}</option>
                        <option value="{{\LaravelLocalization::transRoute('message.school_admin')}}">{{\LaravelLocalization::transRoute('message.school_admin')}}</option>
                        <option value="{{\LaravelLocalization::transRoute('message.teacher')}}">{{\LaravelLocalization::transRoute('message.teacher')}}</option>
                        <option value="{{\LaravelLocalization::transRoute('message.student')}}">{{\LaravelLocalization::transRoute('message.student')}}</option>
                    </select>
                    @if($errors->has('user_type'))
                    <p class="text-danger">{{ $errors->first('user_type')}}</p>
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label for="name">Tutorial Image/Video:  </label>
                    <input type="file"  wire:model="file" class="form-control">
                    <div wire:loading wire:target="file" class="text-center text-success"><h3><span class="fa fa-spin fa-spinner "></span></h3></div>
                    @if($errors->has('file'))
                        <p class="text-danger">{{ $errors->first('file')}}</p>
                    @endif
                
                    
                    @if($fileName)
                        <br>
                        @if($extension == 'jpg' || $extension == 'jpeg' || $extension == 'png' || $extension == 'gif')
                            <img src="{{ asset('storage/toturialfiles/'.$fileName) }}" width="100px;" ><br>
                            <label for="">{{ $fileName }}</label>
                        @endif
                      
                    @endif
                    
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <label for="name">Tutorial Description: <span class="text-danger">*</span></label>
                   
                    <div class="body-content" wire:ignore>
                        <trix-editor  x-ref="trix" wire:key="trix-content-unique-key" wire:model.debounce.100ms="description"></trix-editor>

                    </div>
                    
                    <!-- <textarea  wire:model.debounce.800ms="description" name="" id="ckeditor" cols="30" rows="10"  class="form-control"></textarea> -->
                    @if($errors->has('description'))
                    <p class="text-danger">{{ $errors->first('description')}}</p>
                    @endif
                </div>
            </div>
            
            
        </div>
        <div class="modal-footer">
            <button type="button"  wire:click="close"  class="btn btn-danger" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save</button>
        </div>
    </form>
    
</div>
