<?php

namespace App\Http\Livewire;

use Livewire\Component;

use App\Models\SLMSTutorial;
use App\Models\User;
use Auth;


class AuthTutorial extends Component
{
    public $perPage = 10;
 
      
    


    
    /**
     * loadMore method for loading another page while scrolling the browser window
     *
     * @return void
     */
    public function loadMore()
    {
        
        $this->perPage += 10;
    }    
    
    /**
     * This function laod all tutorials based on user type.
     *
     * @return void
     */
    public function loadData(){
        if(Auth::user()->utype == 'admin' && Auth::user()->school_id == ''){
         
                $tutorials = SLMSTutorial::where('utype','=','Supper Administrator')->orderBy('id', 'desc')->paginate($this->perPage);
    
           
        }elseif(Auth::user()->utype == 'admin' && Auth::user()->school_id != ''){
         
                $tutorials = SLMSTutorial::where('utype','=','School Administrator')->orderBy('id', 'desc')->paginate($this->perPage);
    
          
        }elseif(Auth::user()->utype == 'teacher'){
          
                $tutorials = SLMSTutorial::where('utype','=','Teacher')->orderBy('id', 'desc')->paginate($this->perPage);
    
         
        }elseif(Auth::user()->utype == 'student'){
         
                $tutorials = SLMSTutorial::where('utype','=','Student')->orderBy('id', 'desc')->paginate($this->perPage);
    
          
        }
        return $tutorials;
    }

    public function downloadFile($file)
    {
        return response()->download('storage/toturialfiles/'.$file);
    }
   

    public function render()
    {
        
        return view('livewire.auth-tutorial', [
            'tutorials' => $this->loadData()
        ]);
    }
}
