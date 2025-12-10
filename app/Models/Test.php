<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    use HasFactory;

    public function lesson(){
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }
    public function questions(){
        return $this->hasMany(Question::class);
    }
    public function test_result(){
        return $this->hasMany(TestResult::class);
    }
}
