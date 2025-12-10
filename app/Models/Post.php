<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function school(){
        return $this->belongsTo(School::class, 'school_id');
    }
    public function class(){
        return $this->belongsTo(SubClass::class, 'class_id');
    }
    public function comments(){
        return $this->hasMany(Comment::class);
    }
    public function files(){
        return $this->hasMany(PostFile::class);
    }
    
}
