<?php

namespace App\Http\Livewire;


use Livewire\Component;
use App\Models\SLMSTutorial;
use Livewire\WithPagination;
use Session;

class Tutorial extends Component
{
    use WithPagination;
    public $selected;
    public $action;
    public $success;

    public $searchForTutorial = '';
    public $sortBy = 'id';
    public $sortAsc = true;

     //to show parameers in the url of browser
     protected $queryString = [
        'searchForTutorial' => ['except' => ''],
        'sortBy' => ['except' => 'id'],
        'sortAsc' => ['except' => true]

    ];
        
    public function updatingSearchForTutorial(){
        $this->resetPage();
    }
    public function sortBy($field){
        if($field == $this->sortBy){
            $this->sortAsc = !$this->sortAsc;
        }
        $this->sortBy = $field;
    }

    /**
     * show the modal of create function
     *
     * @return void
     */
    public function createShowModal(){
        // reset() is livewire builtin function
       
        // $this->modalFromVisible = true;
        $this->dispatchBrowserEvent('openCreateModal');
        $this->emit('clearVaraibles');
        
    }


    protected $listeners = [
        'refreshParent' => '$refresh',
     
        'flashMessage' => 'flashMessage',
       
    ];  
    
    public function flashMessage($key, $message){
        
            session()->flash($key, $message);
            $this->dispatchBrowserEvent('setTimeout');
        
    }
    
    /**
     * This function will show related modal based on selected tutorial.
     *
     * @param  mixed $tutorial_id
     * @param  mixed $action
     * @return void
     */
    public function selectedItem($tutorial_id, $action)
    {
        $this->selected = $tutorial_id;
        
        if($action == 'delete'){
            $this->dispatchBrowserEvent('openDeleteModal');
        }
        else{
            $this->emit('getModalId', $this->selected);
            $this->dispatchBrowserEvent('openCreateModal');
        }
    }

    public function deleteTutorial()
    {
        SLMSTutorial::destroy($this->selected);
        $this->dispatchBrowserEvent('closeDeleteModal');
        session()->flash('success', 'Tutorial deleted successfully');
       
    }
  
   
    public function render()
    {
        $tutorials =  SLMSTutorial::when($this->searchForTutorial, function($query){
            return $query->where(function($query){
                return $query->where('title', 'like', '%'.$this->searchForTutorial.'%')
                            ->orWhere('utype', 'like', '%'.$this->searchForTutorial.'%');
            });
        })
        ->orderBy( $this->sortBy, $this->sortAsc ? 'ASC': 'DESC');
        // $query = $items->toSql();
        $tutorials = $tutorials->paginate(5);

        
        

        
        return view('livewire.tutorial', compact('tutorials'));
    }

}
