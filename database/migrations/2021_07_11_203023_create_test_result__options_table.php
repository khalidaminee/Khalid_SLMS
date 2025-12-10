<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestResultOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('test_result__options', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->foreign()->references('id')->on('users')->onDelete('cascade');
            $table->bigInteger('question_id')->unsigned()->foreign()->references('id')->on('questions')->onDelete('cascade');
            $table->bigInteger('option_id')->unsigned()->foreign()->references('id')->on('options')->onDelete('cascade');
            $table->text('option_text');
            $table->integer('correct')->unsigned()->default(0);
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
        Schema::dropIfExists('test_result__options');
    }
}
