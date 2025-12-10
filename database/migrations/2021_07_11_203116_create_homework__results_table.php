<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomeworkResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('homework__results', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->foreign()->references('id')->on('users')->onDelete('cascade');
            $table->bigInteger('homework_id')->unsigned()->foreign()->references('id')->on('homeworks')->onDelete('cascade');
            $table->text('homework_text');
            $table->string('homework_file')->nullable();
            $table->integer('score')->unsigned()->nullable();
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
        Schema::dropIfExists('homework__results');
    }
}
