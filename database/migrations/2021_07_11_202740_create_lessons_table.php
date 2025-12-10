<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLessonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->foreign()->references('id')->on('users')->onDelete('cascade');
            $table->bigInteger('subject_id')->unsigned()->foreign()->references('id')->on('subjects')->onDelete('cascade');
            $table->string('title');
            $table->text('full_text');
            $table->integer('page')->unsinged();
            $table->string('image')->nullable();
            $table->date('start_date')->nullable();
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
        Schema::dropIfExists('lessons');
    }
}
