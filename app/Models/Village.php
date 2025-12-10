<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    use HasFactory;


    public function district(){
        return $this->belongsTo(District::class, 'district_id');
    }
    public function user(){
        return $this->hasMany(User::class);
    }
    // public function current_village(){
    //     return $this->hasMany(Current_Village::class);
    // }
   
    public function currentAddress(){
        return $this->hasMany(CurrentAddress::class);
    }
    
}
