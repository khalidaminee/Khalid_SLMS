<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    public function users(){
        return $this->belongsToMany(User::class, 'course_user');
    }
    
    public function base_class(){
        return $this->belongsTo(BaseClass::class, 'base_class_id');
    }
    public function lessons(){
        return $this->hasMany(Lesson::class);
    }
}
