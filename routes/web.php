<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserRegisterController;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\SLMS_ToturialsController;
use App\Http\Controllers\BaseClassController;
use App\Http\Controllers\SubClassController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\VillageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuestionOptionController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\HomeworkController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\QuickAccessController;
use App\Http\Livewire\LoadTutorials;
use App\Http\Livewire\TestingLivewire;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']

    ], function()
{
	/** ADD ALL LOCALIZED ROUTES INSIDE THIS GROUP **/

	// Route::get('/new', [UserController::class, 'create']);
	Route::post('login', [UserLoginController::class, 'login'])->name('login');
	Route::post('userRegister', [UserRegisterController::class, 'register'])->name('reqister');

    // Route::get('slms_tutorial', function () {
    //     return view('slms_tutorial.index');
    // });

    
    // SLMS Tutorisals for quests
    Route::get('/', [SLMS_ToturialsController::class, 'index'])->name('/');


    Route::middleware(['auth','auth:sanctum', 'verified'])->get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    
    Route::middleware(['auth', 'verified'])->group(function () {
        //Post Part
        Route::get('/posts', [PostController::class, 'index'])->name('posts');
        Route::get('/home', [PostController::class, 'index'])->name('home');
        Route::get('get_PostBaseClassName', [PostController::class, 'get_PostBaseClassName']);
        Route::get('get_PostSubClassName', [PostController::class, 'get_PostSubClassName']);
        Route::post('post/store', [PostController::class, 'store']);
        Route::get('post/edit{post_id}', [PostController::class, 'edit']);
        Route::get('post/get_PostBaseClassName', [PostController::class, 'get_PostBaseClassName']);
        Route::get('post/get_PostSubClassName', [PostController::class, 'get_PostSubClassName']);
        Route::post('post/update{post_id}', [PostController::class, 'update']);
        Route::get('post/delete{post_id}', [PostController::class, 'destroy']);
        //Post Files
        Route::get('post/files{post_id}', [PostController::class, 'files']);
        Route::post('post/addFiles{post_id}', [PostController::class, 'addPostFiles']);
        Route::get('post/fileDownload{file}', [PostController::class, 'postFileDownload']);
        Route::get('delete/postFile{file_id}', [PostController::class, 'deletePostFile']);
        Route::get('post/viewPostFile{post_id}/{file_id}', [PostController::class, 'viewPostFile']);
        //Post Comments
        Route::get('post/comments{post_id}', [CommentController::class, 'index']);
        Route::post('comment/store{post_id}', [CommentController::class, 'store']);
        Route::post('comment/update{comment_id}', [CommentController::class, 'update']);
        Route::get('comment/delete{comment_id}', [CommentController::class, 'destroy']);
        
      
        // User Profile Part
        Route::get('userProfile{user_id}', [ProfileController::class, 'index']);
        Route::post('userProfile/profileImage{user_id}', [ProfileController::class, 'profileImage']);
        Route::get('userProfile/deleteImage{user_id}', [ProfileController::class, 'deleteImage']);
        Route::get('get_userProfile_district', [ProfileController::class, 'get_userProfile_district']);
        Route::get('get_userProfile_village', [ProfileController::class, 'get_userProfile_village']);
        Route::get('get_userProfile_current_district', [ProfileController::class, 'get_userProfile_district']);
        Route::get('get_userProfile_current_village', [ProfileController::class, 'get_userProfile_village']);
        Route::post('userProfile/update{user_id}', [ProfileController::class, 'update']);
        Route::post('userProfile/email{user_id}', [ProfileController::class, 'updateEmail']);
        Route::post('userProfile/password{user_id}', [ProfileController::class, 'updatePassword']);
        //User Sitting
        //vendor/laravel/jetstream/routes/livewire.php
        // Route::get('/user/profile', [ProfileController::class, 'user_sitting'])
        //             ->name('profile.show');

        // downlaod subject text book
        Route::get('download_context_book/{file_name}', [SubjectController::class, 'download_context_book']);
    
       
        //Admin Part
        Route::group([
            'middleware' => ['admin']
        
            ], function()
        {
            //SLMS Tutorials
            Route::get('tutorials', [SLMS_ToturialsController::class, 'tutorials'])->name('tutorials');

            //Quick Access
            Route::get('quickAccess', [QuickAccessController::class, 'index'])->name('quickAccess');
            Route::get('quickAccess/allSchools', [QuickAccessController::class, 'schools']);
            Route::get('quickAccess/supperAdmins', [QuickAccessController::class, 'supperAdmins']);
            Route::get('quickAccess/schoolAdmins', [QuickAccessController::class, 'schoolAdmins']);
            Route::get('quickAccess/teachers', [QuickAccessController::class, 'teachers']);
            Route::get('quickAccess/students', [QuickAccessController::class, 'students']);
            //School
            Route::get('schools', [SchoolController::class, 'index'])->name('schools');
            Route::post('school/store', [SchoolController::class, 'store']);
            Route::get('school/edit{school_id}', [SchoolController::class, 'edit']);
            Route::post('school/update{school_id}', [SchoolController::class, 'update']);
            Route::get('school/delete{school_id}', [SchoolController::class, 'destroy']);

            // province
            Route::get('provinces', [ProvinceController::class, 'index'])->name('provinces');
            Route::post('province/store', [ProvinceController::class, 'store']);
            // Route::get('province/edit{proince_id}',[ProvinceController::class, 'edit']);
            Route::post('province/update{province_id}',[ProvinceController::class, 'update']);
            Route::get('province/delete{province_id}',[ProvinceController::class, 'destroy']);
            // District
            Route::get('districts', [DistrictController::class, 'index'])->name('districts');
            Route::post('district/store', [DistrictController::class, 'store']);
            // Route::get('district/edit{district_id}',[DistrictController::class, 'edit']);
            Route::post('district/update{district_id}',[DistrictController::class, 'update']);
            Route::get('district/delete{district_id}',[DistrictController::class, 'destroy']);
            // Village
            Route::get('villages', [VillageController::class, 'index'])->name('villages');
            Route::post('village/store', [VillageController::class, 'store']);
            // Route::get('village/edit{village_id}',[VillageController::class, 'edit']);
            Route::post('village/update{village_id}',[VillageController::class, 'update']);
            Route::get('village/delete{village_id}',[VillageController::class, 'destroy']);
            Route::get('get_district', [VillageController::class, 'get_district']);
            Route::get('get_editdistrict', [VillageController::class, 'get_district']);

        });

         // School Admin and Supper Admin Part
         Route::group([
            'middleware' => ['schoolAdmin']
        
            ], function()
        {
            // Base Class
            Route::get('base_classes', [BaseClassController::class, 'index'])->name('base_classes');
            Route::post('base_class/store', [BaseClassController::class, 'store']);
            Route::get('base_class/edit{id}',[BaseClassController::class, 'edit']);
            Route::post('base_class/update{id}',[BaseClassController::class, 'update']);
            Route::get('base_class/delete{id}',[BaseClassController::class, 'destroy']);
            Route::get('base_class/books{class_id}',[BaseClassController::class, 'books']);

            //Sub Class
            Route::get('sub_classes', [SubClassController::class, 'index'])->name('sub_classes');
            Route::post('sub_class/store', [SubClassController::class, 'store']);
            Route::get('sub_class/edit{sub_class_id}',[SubClassController::class, 'edit']);
            Route::post('sub_class/update{sub_class_id}',[SubClassController::class, 'update']);
            Route::get('sub_class/viewUsers{sub_class_id}',[SubClassController::class, 'sub_class_users']);
            Route::get('sub_class/delete{sub_class_id}',[SubClassController::class, 'destroy']);
            Route::get('get_createSubClass',[SubClassController::class, 'get_createSubClass']);
            Route::get('sub_class/get_createSubClass',[SubClassController::class, 'get_createSubClass']);
            Route::get('sub_class/removeStudent{user_id}',[SubClassController::class, 'deleteUserFromClass']);
            Route::get('sub_class/get_StudentsList',[SubClassController::class, 'get_StudentsList']);
            Route::post('sub_class/addStudent{class_id}',[SubClassController::class, 'sub_class_addStudent']);
            

            
            // User
            Route::get('users', [UserController::class, 'index'])->name('users');
            Route::get('user/create', [UserController::class, 'create']);
            Route::post('user/store', [UserController::class, 'store']);
            Route::get('user/edit{user_id}', [UserController::class, 'edit']);
            Route::get('user/show{user_id}', [UserController::class, 'show']);
            Route::post('user/update{user_id}', [UserController::class, 'update']);
            Route::get('user/delete{user_id}', [UserController::class, 'destroy']);
            Route::get('user/get_user_class', [UserController::class, 'get_user_class']);
            //get base class for user filter
            Route::get('get_user_class', [UserController::class, 'get_user_class']);
            //get sub class for user filter
            Route::get('get_user_subClass', [UserController::class, 'get_user_subClass']);
            
            Route::get('user/get_user_subClass', [UserController::class, 'get_user_subClass']);
            Route::get('user/get_user_district', [UserController::class, 'get_user_district']);
            Route::get('user/get_user_village', [UserController::class, 'get_user_village']);
            Route::get('user/get_user_current_district', [UserController::class, 'get_user_district']);
            Route::get('user/get_user_current_village', [UserController::class, 'get_user_village']);
            Route::post('user/changePassword{user_id}', [UserController::class, 'changePassword']);
            Route::post('user/changeEmail{user_id}', [UserController::class, 'changeEmail']);

            //Subjects
            Route::get('subjects', [SubjectController::class, 'index'])->name('subjects');
            Route::get('get_subjectBaseClass', [SubjectController::class, 'get_subjectBaseClass']);
            Route::get('get_BaseClass', [SubjectController::class, 'get_subjectBaseClass']);
            Route::post('subject/store', [SubjectController::class, 'store']);
            Route::get('subject/edit{subject_id}', [SubjectController::class, 'edit']);
            Route::get('subject/delete{subject_id}', [SubjectController::class, 'destroy']);
            Route::post('subject/update{subject_id}', [SubjectController::class, 'update']);
            Route::get('subject/get_subjectBaseClass', [SubjectController::class, 'get_subjectBaseClass']);
            Route::get('subject/teachers{subject_id}', [SubjectController::class, 'Subject_Teachers']);
            Route::get('subject/deleteTeacher/{teacher_id}/{subject_id}', [SubjectController::class, 'deleteTeacher']);
            Route::get('subject/get_subjectTeacher', [SubjectController::class, 'get_subjectTeacher']);
            Route::post('subject/storeTeacher/{subject_id}', [SubjectController::class, 'storeTeacher']);

        });

        // Teacher Part with supper admin as well
        Route::group([
            'middleware' => ['teacher'],
            
        ], function()
        {
            //subjects
            Route::get('teacher/subjects{user_id}', [TeacherController::class, 'courses']);
            Route::get('teacher/lessons{subject_id}', [TeacherController::class, 'lessons']);
            Route::get('teacher/lessonDetails{lesson_id}', [TeacherController::class, 'lessonDetails']);
            Route::get('teacher/lessonTests{lesson_id}', [TeacherController::class, 'lessonTests']);
            Route::get('teacher/testResults{test_id}', [TeacherController::class, 'testResults']);
            Route::get('teacher/showTestResult/{test_id}/{testResult_id}/{user_id}', [TeacherController::class, 'showTestResult']);
            Route::get('teacher/lessonHomeworks{lesson_id}', [TeacherController::class, 'lessonHomeworks']);
            Route::get('teacher/downloadHomeworkFile{file}', [TeacherController::class, 'downloadHomeworkFile']);
            Route::get('teacher/homeworkResults{homework_id}', [TeacherController::class, 'homeworkResults']);
            Route::get('teacher/downloadStudentHomeworkFile{file}', [TeacherController::class, 'downloadStudentHomeworkFile']);
            Route::post('teacher/storeStudentHomeworkScore{homework_result_id}', [TeacherController::class, 'storeStudentHomeworkScore']);

            
            //Lessons
            Route::get('lessons', [LessonController::class, 'index'])->name('lessons');
            Route::get('get_LessonBaseClass', [LessonController::class, 'get_LessonBaseClass']);
            Route::get('get_LessonSubject', [LessonController::class, 'get_LessonSubject']);
            Route::get('get_lessonFilterBaseClass', [LessonController::class, 'get_LessonBaseClass']);
            Route::get('get_LessonFilterSubject', [LessonController::class, 'get_LessonSubject']);
            Route::post('lesson/store', [LessonController::class, 'store']);
            Route::get('lesson/show{lesson_id}', [LessonController::class, 'show']);
            Route::get('lesson/edit{lesson_id}', [LessonController::class, 'edit']);
            Route::get('lesson/get_LessonBaseClass', [LessonController::class, 'get_LessonBaseClass']);
            Route::get('lesson/get_LessonSubject', [LessonController::class, 'get_LessonSubject']);
            Route::post('lesson/update{lesson_id}', [LessonController::class, 'update']);
            Route::get('lesson/delete{lesson_id}', [LessonController::class, 'destroy']);
            Route::get('lesson/files{lesson_id}', [LessonController::class, 'files']);
            Route::post('lesson/addFiles{lesson_id}', [LessonController::class, 'addFiles']);
            Route::get('lesson/removeFile{file_id}', [LessonController::class, 'deleteFile']);
            Route::get('lesson/fileDownload{file}', [LessonController::class, 'downloadFile']);
            Route::get('lesson/viewLessonFile/{file_id}', [LessonController::class, 'viewLessonFile']);

            // Tests
            Route::get('tests', [TestController::class, 'index'])->name('tests');
            Route::post('test/store', [TestController::class, 'store']);

            Route::get('get_TestBaseClass', [TestController::class, 'get_TestBaseClass']);
            Route::get('get_TestSubject', [TestController::class, 'get_TestSubject']);
            Route::get('get_TestLesson', [TestController::class, 'get_TestLesson']);

            Route::get('test/show{test_id}', [TestController::class, 'show']);
            Route::get('test/edit{test_id}', [TestController::class, 'edit']);
            Route::get('test/delete{test_id}', [TestController::class, 'destroy']);

            Route::get('test/get_TestBaseClass', [TestController::class, 'get_TestBaseClass']);
            Route::get('test/get_TestSubject', [TestController::class, 'get_TestSubject']);
            Route::get('test/get_TestLesson', [TestController::class, 'get_TestLesson']);

            Route::post('test/update{test_id}', [TestController::class, 'update']);
            Route::get('test/questions{test_id}', [TestController::class, 'questions']);
            Route::post('storeQuestions{test_id}', [TestController::class, 'storeQuestions']);


            // Questions 
            Route::get('questions', [QuestionController::class, 'index'])->name('questions');
            Route::get('get_Test', [TestController::class, 'get_Test']);
            Route::post('question/store', [QuestionController::class, 'store']);
            Route::get('question/show{question_id}', [QuestionController::class, 'show']);
            Route::get('question/edit{question_id}', [QuestionController::class, 'edit']);

            Route::get('question/get_TestBaseClass', [TestController::class, 'get_TestBaseClass']);
            Route::get('question/get_TestSubject', [TestController::class, 'get_TestSubject']);
            Route::get('question/get_TestLesson', [TestController::class, 'get_TestLesson']);
            Route::get('question/get_Test', [TestController::class, 'get_Test']);

            Route::post('question/update{question_id}', [QuestionController::class, 'update']);
            Route::get('question/delete{question_id}', [QuestionController::class, 'destroy']);
                    // add options to question directly from question
            Route::get('question/options{question_id}', [QuestionController::class, 'question_options']);
            Route::post('question/storeOptions{question_id}', [QuestionController::class, 'store_options']);
            Route::post('question/addOptions{question_id}', [QuestionController::class, 'addOptions']);

            // Question Options
            Route::get('options', [QuestionOptionController::class, 'index'])->name('options');
            Route::get('get_Question', [TestController::class, 'get_Question']);
            Route::post('option/store', [QuestionOptionController::class, 'store']);
            Route::get('option/show{option_id}', [QuestionOptionController::class, 'show']);
            Route::get('option/edit{option_id}', [QuestionOptionController::class, 'edit']);

            Route::get('option/get_TestBaseClass', [TestController::class, 'get_TestBaseClass']);
            Route::get('option/get_TestSubject', [TestController::class, 'get_TestSubject']);
            Route::get('option/get_TestLesson', [TestController::class, 'get_TestLesson']);
            Route::get('option/get_Test', [TestController::class, 'get_Test']);
            Route::get('option/get_Question', [TestController::class, 'get_Question']);

            Route::post('option/update{option_id}', [QuestionOptionController::class, 'update']);
            Route::get('option/delete{option_id}', [QuestionOptionController::class, 'destroy']);

            // Homework 
            Route::get('homeworks', [HomeworkController::class, 'index'])->name('homeworks');
            Route::post('homework/store', [HomeworkController::class, 'store']);
            Route::get('homework/edit{homework_id}', [HomeworkController::class, 'edit']);
            Route::post('homework/update{homework_id}', [HomeworkController::class, 'update']);
            Route::get('homework/get_TestBaseClass', [TestController::class, 'get_TestBaseClass']);
            Route::get('homework/get_TestSubject', [TestController::class, 'get_TestSubject']);
            Route::get('homework/get_TestLesson', [TestController::class, 'get_TestLesson']);
            Route::get('homework/downloadFile{file}', [HomeworkController::class, 'homework_downloadFile']);
            Route::get('homework/delete{file_id}', [HomeworkController::class, 'destroy']);
        });
        //End of Teacher Part

        // Student Part
        Route::group([
            'middleware' => ['student']
        
            ], function()
        {
            Route::get('studentCourses', [StudentController::class, 'index'])->name('studentCourses');
            Route::get('student/lessons{subject_id}', [StudentController::class, 'student_lessons']);
            Route::get('student/lessonDetails{lesson_id}', [StudentController::class, 'lesson_details']);
            Route::get('student/fileDownload{file}', [StudentController::class, 'lesson_fileDownload']);
            Route::get('student/lessonTests{lesson_id}', [StudentController::class, 'lessonTests']);
            Route::get('test/start{test_id}', [StudentController::class, 'startTest']);
            Route::post('student/storeTest{test_id}', [StudentController::class, 'storeTest']);
            Route::get('student/showResult/{test_id}/{test_result}', [StudentController::class, 'student_showResult']);
            Route::get('student/lessonHomeworks{lesson_id}', [StudentController::class, 'lesson_homework']);
            Route::get('student/downloadHomeworkFile{file}', [StudentController::class, 'download_homeworkFile']);
            Route::get('student/submitHomework{homework_id}', [StudentController::class, 'submit_homework']);
            Route::post('student/storeHomework{homework_id}', [StudentController::class, 'store_homework']);
            Route::get('student/showHomeworkResult/{test_id}/{test_result}', [StudentController::class, 'student_showHomeworkResult']);
            Route::get('student/pdfLesson{lesson_ie}', [StudentController::class, 'pdfLesson']);
            Route::get('student/viewLessonFile/{file_id}', [StudentController::class, 'viewLessonFile']);
        });   
        
    });


});


