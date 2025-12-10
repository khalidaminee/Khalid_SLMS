<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SLMSTutorial;
use Livewire\WithFileUploads;
use Session;
use Image;



class TutorialForm extends Component
{
    use WithFileUploads;

    public $title;
    public $user_type;
    public $file = "";
    public $description;
    public $extension;
    
    public $fileName;
   

    public $modalId;
    
    protected $listeners = [
        'getModalId',
        'close',
        'clearVaraibles'
       
    ];
    public function getModalId($tutorial_id)    
    {
        $this->modalId = $tutorial_id;

        $tutorial = SLMSTutorial::find($this->modalId);
        $this->title = $tutorial->title;
        $this->user_type = $tutorial->utype;
        $this->fileName = $tutorial->file;
        $this->extension = $tutorial->file_extension;
        $this->description = $tutorial->description;
        
    }
    public function clearVaraibles(){
        $this->cleanVars();
        $this->resetErrorBag();
        $this->resetValidation();
    }

   

    public function save(){
        
        $validationData = [
            'title' => 'required|min:3|max:60',
            'user_type' => 'required',
            'description' => 'required',
          
    
            // 'file' => 'file, size:30000, mimes:jpg,jpeg,png, gif, svg, avi, mp4, m4v, mpg, mpeg, wmv, mov, rm, ram, swf, flv, ogg, webm',
        ];
       
        
        
       $data = [
           'title' => $this->title,
           'user_type' => $this->user_type,
           'description' => $this->description,
       
       ];
       
       if(!empty($this->file)){
            $file = $this->file->hashName();
            
            $extension = $this->file->getClientOriginalExtension();
          
            if($extension == 'avi' || $extension == 'mp4'|| 
                $extension == 'm4v' || $extension =="mpg" || $extension == "mpeg" 
                || $extension == "wmv"  || $extension == "mov" || $extension == "rm" || $extension == "ram"
                || $extension == "swf" || $extension == "flv" || $extension == "ogg" || $extension == "webm"
                || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'gif' || $extension == 'png'|| $extension == 'svg')
            {
                $this->checkFile = true;
                $data = array_merge($data, [
                    'file' => $file,
                    'extension' =>$extension
                ]);
                //move to folder
                $this->file->storePublicly('public/toturialfiles');
          
            }else{
              
               
                $this->emit('refreshParent');
                $this->dispatchBrowserEvent('closeModal');
                $this->cleanVars();
                return $this->emit('flashMessage', 'error','Invalide Type File.');
                
            }
        }
            // validate data
         $this->validate($validationData);

        if($this->modalId){
            $tutorial = SLMSTutorial::find($this->modalId);
            $tutorial->title = $data['title'];
            $tutorial->utype = $data['user_type'];
            $tutorial->description = $data['description'];
            if(!empty($this->file)){
             
                    if($tutorial->file != ""){
                        unlink("storage/toturialfiles/".$tutorial->file);
                    }
                    $tutorial->file = $data['file'];
                    $tutorial->file_extension = $data['extension'];
               
            }
            $tutorial->save();
            $this->emit('flashMessage',  'success','Tutorial updated successfully.');

            // session()->flash('success', 'Tutorial updated successfully.');
            
        }
        else{

          // create data
          $tutorial = new SLMSTutorial;
          $tutorial->title = $data['title'];
          $tutorial->utype = $data['user_type'];
          $tutorial->description = $data['description'];
          if(!empty($this->file)){
           
                    $tutorial->file = $data['file'];
                    $tutorial->file_extension = $data['extension'];
              
          }
         
          $tutorial->save();
          $this->emit('flashMessage', 'success', 'Tutorial created successfully.');
      
         
        }

        $this->emit('refreshParent');
        $this->dispatchBrowserEvent('closeModal');
        $this->cleanVars();
        // return redirect()->to('/tutorials');
    }
    
    /**
     * this method will clean the variable values.
     *
     * @return void
     */
    private function cleanVars(){
        $this->modalId = null;
        $this->title = null;
        $this->user_type = null;
        $this->file = null;
        $this->description = null;
        $this->extension = null;
        $this->fileName = null;
    }
    
    /**
     * Will call this method while closing modal.
     *
     * @return void
     */
    public function close(){
        $this->cleanVars();
        $this->resetErrorBag();
        $this->resetValidation();
        $this->dispatchBrowserEvent('closeModal');
    }
  
    
    public function render()
    {
        return view('livewire.tutorial-form');
    }
}
