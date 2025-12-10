<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    use HasFactory;

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function lesson(){
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }
    public function homework_result(){
        return $this->hasMany(Homework_Result::class, 'homework_id');
    }
}
