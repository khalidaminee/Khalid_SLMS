<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    use HasFactory;

    public function test(){
        return $this->belongsTo(Test::class, 'test_id');
    }
    public function user(){
        return $this->belongsto(User::class, 'user_id');
    }
}
