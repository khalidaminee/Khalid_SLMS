<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    protected $fillable = [
        'test_id',
        'question',
        'score'
    ];

    public function test(){
        return $this->belongsTo(Test::class, 'test_id');
    }
    public function options(){
        return $this->hasMany(Question_Option::class);
    }
    public function test_result_option(){
        return $this->hasMany(TestResult_Option::class);
    }
}
