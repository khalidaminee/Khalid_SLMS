<?php

namespace App\Http\Livewire;

use Livewire\Component;

class TutorialSearch extends Component
{
    public $search;
   

    protected $queryString = [
        'search' => ['except' => ''],
    ];

   


    public function searchTutorial()
    {
        
        $this->emit('searchTutorial', $this->search);
    }

    public function mount()
    {
        $this->reset();
    }
    
    public function render()
    {
        return view('livewire.tutorial-search');
    }
}
