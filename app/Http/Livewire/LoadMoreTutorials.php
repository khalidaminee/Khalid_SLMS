<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\SLMSTutorial;

class LoadMoreTutorials extends Component
{
    public $page;
    public $perPage;
    public $isLoadMore = false;
    
    /**
     * Mount Method
     *
     * @param  mixed $page
     * @param  mixed $perPage
     * @return void
     */
    public function mount($page = null, $perPage = null)
    {
        $this->page = $page ?? 1;
        $this->perPage = $perPage ?? 3;
    }

    public function loadMore()
    {
        $this->isLoadMore = true;
        $this->page++;
    }
    
    public function render()
    {
        if($this->isLoadMore){
            $tutorials = SLMSTutorial::paginate($this->perPage, ['*'], null, $this->page);
            return view('livewire.load-tutorials', [
                'tutorials' => $tutorials
            ]);
        }
        return view('livewire.load-more-tutorials');
    }
}
