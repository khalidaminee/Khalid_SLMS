<?php

namespace App\Http\Livewire;

use Livewire\Component;

class QuestionOptions extends Component
{
   
    public $oIndex;
    public $index;
  
   
  
    
    public $questionOptions = [];
   
    public function mount(){
        
        $this->questionOptions = [
             ['option' => '', 'correct' => '']
        ];
        
        
        
       
    }

    public function addOption(){
        $this->questionOptions[] = ['option' => '', 'correct' => '']; 
    }
    

    public function removeQuestionOption($oIndex){
        unset($this->questionOptions[$oIndex]);
        array_values($this->questionOptions);
    }
    public function render()
    {
        // info($this->question);
        // $this->emit($this->questionOptions);
        // info($this->questionOptions);
        return view('livewire.question-options');
    }
    public function saveOption(){
        $this->emitUp('questionOptions', $this->questionOptions );
        
    }
}
