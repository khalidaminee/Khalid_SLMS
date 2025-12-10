<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homework_Result extends Model
{
    use HasFactory;
    

    public function homework(){
        return $this->belongsTo(Homework::class, 'homework_id');
    }
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
