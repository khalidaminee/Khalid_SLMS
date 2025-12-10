<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('question__options', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('question_id')->unsigned()->foreign()->references('id')->on('questions')->onDelete('cascade');
            $table->text('question_option');
            $table->integer('correct')->unsigned();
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
        Schema::dropIfExists('question__options');
    }
}
