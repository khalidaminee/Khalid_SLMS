<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;
use DB;

use App\Models\Post;
use App\Models\PostFile;
use App\Models\Comment;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Test;
use App\Models\Question;
use App\Models\Question_Option;
use App\Models\TestResult;
use App\Models\TestResult_Option;
use App\Models\Homework;
use App\Models\Homework_Result;



class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'father', 'email', 'password', 'gender', 'utype',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];

    public function school(){
        return $this->belongsTo(School::class, 'school_id');
    }
    public function class(){
        return $this->belongsTo(SubClass::class, 'class_id');
    }
    public function main_village(){
        return $this->belongsTo(Village::class, 'village_id');
    }
    
    public function current_village(){
        return $this->belongsTo(Village::class, 'current_village_id');
    }
    public function subjects(){
        return $this->belongsToMany(Subject::class, 'course_user');
    }
    public function lessons(){
        return $this->hasMany(Lesson::class);
    }
    public function test_result(){
        return $this->hasMany(User::class);
    }
    public function test_result_options(){
        return $this->hasMany(TestResult_Option::class);
    }

    public function posts(){
        return $this->hasMany(Post::class);
    }
    public function comments(){
        return $this->hasMany(Comment::class);
    }
    // public function currentAddress(){
    //     return $this->hasOne(CurrentAddress::class);
    // }
    public function homeworks(){
        return $this->hasMany(Homework::class);
    }
    public function homework_result(){
        return $this->hasMany(Homework_Result::class);
    }
    public function deleteUserWith($id){
        // delete all realted posts with comments and files
        $posts = Post::where('user_id', '=', $id)->get();
        if(count($posts) > 0){
            foreach($posts as $post){
                // post files
                $files = PostFile::where('post_id', '=', $post->id)->get();
                foreach($files as $file){
                    if($file->extension == 'jpg' || $file->extension == 'jpeg' ||
                    $file->extension == 'png' || $file->extension == 'gif' || $file->extension == 'jpg' || $file->extension == 'svg'){
                        unlink('PostFiles/thumbnils/'.$file->name);
                        
                    }
                   unlink('PostFiles/'.$file->name);
                   $file->delete();
                }
                //post comments
                $comments = Comment::where('post_id', '=',$id)->get();
                if(count($comments) > 0 ){
                    foreach($comments as $comment){
                        $comment->delete();
                    }
                }
                //delete post
                $post->delete();
            }
        }
        // delete all user's comments
        $user->comments->delete();
        // delete user created lessons with files, tests and homeworks
        $lessons = Lesson::where('user_id', '=', $id)->get();
        if(count($lessons) > 0){
            foreach($lessons as $lesson){
                // delete related tests
                $tests = Test::where('lesson_id', '=', $lesson_id)->get();
                if(count($tests) > 0){
                    foreach($tests as $test){
                        //delete related question
                        $questions = Question::where('test_id', '=', $test->id)->get();
                        foreach($questions as $question){
                            //delete related question's options
                            Question_Option::where('question_id', '=', $question->id)->delete();
                            //delete related test result option
                            TestResult_Option::where('question_id', '=', $question->id)->delete();

                            if($question->image != ''){
                            
                                //delete question image from directory
                                unlink('QuestionImages/thumbnils/'.$question->image);
                                unlink('QuestionImages/'.$question->image);
                                //delete question record from database
                                
                            }
                            $question->delete();
                        }
                        
                        // delete related test result
                        TestResult::where('test_id', '=', $test->id)->delete();
            
                        $test->delete();
                    }
                }
                //delete related homework
                $homeworks = Homework::where('lesson_id', '=',$lesson_id)->get();
                if(count($homeworks) > 0){
                    foreach($homeworks as $homework){
                        // delete homework result send by student.
                        $homework_result = Homework_Result::where('homework_id', '=', $homework->id)->get();
                        if(count($homework_result) > 0){
                            foreach($homework_result as $result){
                                // delete homework file sent by student
                                if($result->homework_file != ''){
                                    // delete it from directory
                                    unlink('StudentsHomeworkFiles/'.$result->homework_file);
                                    
                                }
                                // delete student homework record from database
                                $result->delete();
                            }

                        }
                        //delete homework file if exist.
                        if($homework->file != ''){
                            unlink('HomeworkFiles/'.$homework->file);
                        }
                        $homework->delete();
                    }

                }
                // delete lesson image from directory
                
                if($lesson->image != null){
                    unlink('LessonImages/thumbnils/'.$lesson->image);
                    unlink('LessonImages/'.$lesson->image);
                }
                $lesson->delete();
            }
        }
        // delete user created homework
        $homeworks = Homework::where('user_id', '=', $id)->get();
        if(count($homeworks) > 0 ){
            foreach($homeworks as $homework){
                if($homework->file != null){
                    if($homework->extension == 'jpg' || $homework->extension == 'jpeg' ||
                        $homework->extension == 'png' || $homework->extension == 'gif' || 
                        $homework->extension == 'jpg' || $homework->extension == 'svg'){
                            unlink('HomeworkFiles/thumbnils/'.$homework->file);
                        }
                        unlink('HomeworkFiles/'.$homework->file);
                       
                }
                $homework->delete();
            }
        }
        //delete user homework result
        $homework_results = Homework_Result::where('user_id', '=', $id)->get();
        if(count($homework_results) > 0){
            foreach($homework_results as $Hresult){
                if($Hresult->homework_file != null){
                   
                    unlink('StudentHomeworkFiles/'.$Hresult->file);
                   
                }
                $Hresult->delete();
            }
        }
        // delete user test result
        $test_results = TestResult::where('user_id', '=', $id)->get();
        if(count($test_results) > 0){
            foreach($test_results as $Tresult){
                $Tresult->delete();
            }
        }
        // delete test result option
        $test_result_options = TestResult_Option::where('user_id', '=', $id)->get();
        if(count($test_result_options) > 0 ){
            foreach($test_result_options as $TresultOption){
                $TresultOption->delete();
            }
        }
    }
}
