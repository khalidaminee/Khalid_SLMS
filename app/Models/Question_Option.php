<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question_Option extends Model
{
    use HasFactory;

    public function question(){
        return $this->belongsTo(Question::class, 'question_id');
    }
    public function test_result_options(){
        return $this->hasMany(TestResult_Option::class);
    }
}
