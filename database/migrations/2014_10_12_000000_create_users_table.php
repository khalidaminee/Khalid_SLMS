<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('school_id')->nullable()->unsigned()->foreign()->references('id')->on('schools')->onDelete('cascade');
            $table->bigInteger('class_id')->nullable()->unsigned()->foreign()->references('id')->on('sub_classes')->onDelete('cascade');
            $table->string('name');
            $table->string('lastName')->nullable();
            $table->string('father');
            $table->string('grandFather')->nullable();
            $table->string('gender');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('utype')->default('student')->comment('defualt is student, other values are admin and teacher.');
            $table->integer('phone')->nullable()->unsigned();
            $table->bigInteger('village_id')->nullable()->unsigned()->foreign()->references('id')->on('villages')->onDelete('cascade');
            $table->bigInteger('current_village_id')->nullable()->unsigned()->foreign()->references('id')->on('villages')->onDelete('cascade');
           
            $table->date('birth_date')->nullable();
            $table->rememberToken();
            $table->foreignId('current_team_id')->nullable();
            $table->string('profile_photo_path', 2048)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
