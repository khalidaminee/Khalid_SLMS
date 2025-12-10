<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
       // count all users
       $user_count = User::count('id');
       //check if there is no user available in the database 
       //then create a new user as admin of this
       if($user_count == 0){
           $user = new User;
           $user->name = "Khalid";
           $user->father = "MKarim";
           $user->gender = "Male";
           $user->email = "khalid@slms.af";
           $user->password = Hash::make("admin");
           $user->utype = "admin";
           $user->save();
       }
       
       //$this->call('UserSeeder');
        
    }
}
