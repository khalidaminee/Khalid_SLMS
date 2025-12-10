<?php

namespace App\Http\Livewire;
use Livewire\WithFileUploads;
use Request;
// use Session;

// use App\Models\Question;
// use App\Models\Test;

use Livewire\Component;

class Questions extends Component
{
    use WithFileUploads;
    
    public $questions = [];
    // public $questionOptions=[];
 
    
    
    // protected $listeners = [
    //     'questionOptions' => 'options',
    // ];
    
    // public function options($questionOptions){
    //     $this->questionOptions = $questionOptions;
        
    //     // dd($this->questions, $this->questionOptions);
    // }
   
    public function mount(){
        $this->questions = [
            ['question' => '', 'score' => '', 'image' => '' ],
        ];
    
         
        // $this->questionOptions;
       
       
        
    }

    public function addQuestion(){
        $this->questions[] = ['question' => '', 'score' => '', 'image' => '']; 
        
    }
    // public function addOption(){
    //     $this->questionOptions[] = ['option' => '', 'correct' => '']; 
    // }
    public function removeQuestion($index){
        unset($this->questions[$index]);
        array_values($this->questions);
    }


    public function render()
    {
       
        // info($this->both);
        return view('livewire.questions');
    }
    // public function questionOptions($questionOptions){
    //     $this->questionOptions = $questionOptions;
    // }

    // public function save($test_id){
      
    //     foreach($this->questions as $question){
           
    //         $q = new Question;
    //         $q->test_id = $test_id;
    //         $q->question = $question['question'];
    //         $q->score = $question['score'];
    //         $q->save();
    //         Session::flash('success', 'questions added successfully to test.');
    //         return redirect()->back();
    //     }
    // }

   
}
