<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('forms', function (Blueprint $table) {
            $table->increments('id');
            $table->string('onamae', 20)->nullable();
            $table->string('mail_address', 20)->nullable();
            $table->string('sex', 20)->nullable();
            $table->string('cates', 20)->nullable();
            $table->string('area', 20)->nullable();
            $table->text('message')->nullable();
            $table->string('image', 20)->nullable();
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
        Schema::dropIfExists('forms');
    }
}
