<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SLMSTutorial;
use Storage;

class LoadTutorials extends Component
{
    public $perPage = 10;
    public $search;
   

   
      
    protected $listeners = [
        'searchTutorial' => 'searchForTutorial',
       
    ];

        
    /**
     * Ge search value method from search component
     *
     * @param  mixed $search
     * @return void
     */
    public function searchForTutorial($search)
    {
        
        $this->perPage = 10;
        $this->search = $search;

        
        
    }

    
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
     * the render method
     *
     * @return void
     */
    
    public function render()
    {
       
        if($this->search){
            
            $tutorials = SLMSTutorial::where('title', 'LIKE',"%{$this->search}%")
                                    ->orWhere('utype', 'LIKE','%'.$this->search.'%')
                                    ->orderBy('id', 'desc')->paginate($this->perPage);
            return view('livewire.load-tutorials', compact('tutorials'))->layout('layouts.guest');
            
        }else{
            $tutorials = SLMSTutorial::orderBy('id', 'desc')->paginate($this->perPage);
            return view('livewire.load-tutorials', compact('tutorials'))->layout('layouts.guest');
        }
        // $tutorials = SLMSTutorial::paginate($this->perPage, ['*'], null, $this->page);
        
    }

    public function downloadFile($file)
    {
        // return Storage::disk('slms_tutorial_file')->download('storage/toturialfiles/'.$file);

        return response()->download('storage/toturialfiles/'.$file);
    }
}
