<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResult_Option extends Model
{
    use HasFactory;
    
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function question(){
        return $this->belongsTo(Question::class, 'question_id');
    }
    public function question_option(){
        return $this->belongsTo(Question_Option::class, 'option_id');
    }
}
