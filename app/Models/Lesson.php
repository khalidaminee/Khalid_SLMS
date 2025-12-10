<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    public function subject(){
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    public function users(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function tests(){
        return $this->hasMany(Test::class);
    }
    public function homework(){
        return $this->hasMany(Homework::class);
    }
    public function files(){
        return $this->hasMany(LessonFile::class);
    }
    
   
}
