<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;
use App\Models\User;
use App\Models\Post;


class QuickAccessController extends Controller
{
    public function index(){
        $schools = School::all();
        $users = User::all();
        $posts = Post::all();

        return view('home.quickAccess.index', compact('schools', 'users', 'posts'));
    }
    public function schools(){
        $schools = School::all();
        $colors = ['danger', 'success', 'primary', 'warning'];
        return view('home.quickAccess.schools', compact('schools', 'colors'));
    }
    public function supperAdmins(){
        $supperAdmins = User::where('utype', 'LIKE', "admin")->where('school_id', '=', null)->get();
        
        return view('home.quickAccess.supperAdmins', compact('supperAdmins'));
    }
    public function schoolAdmins(){
        $schoolAdmins = User::where('utype', 'LIKE', "admin")->where('school_id', '!=', null)->get();
        
        return view('home.quickAccess.schoolAdmins', compact('schoolAdmins'));
    }
    public function teachers(){
        $teachers = User::where('utype', 'LIKE', "teacher")->get();
        
        return view('home.quickAccess.teachers', compact('teachers'));
    }
    public function students(){
        $students = User::where('utype', 'LIKE', "student")->get();
        
        return view('home.quickAccess.students', compact('students'));
    }
}
