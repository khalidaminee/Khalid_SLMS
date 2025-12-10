<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomeworkTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('homework', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->foreign()->references('id')->on('users')->onDelete('cascade');
            $table->bigInteger('lesson_id')->unsigned()->foreign()->references('id')->on('lessons')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->integer('score')->unsigned()->nullable();
            $table->string('file')->nullable();
            $table->string('extension')->nullable();
            $table->date('end_date');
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
        Schema::dropIfExists('homework');
    }
}
