<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('etudiant_id')->unique();
            $table->longText('bio_data')->nullable();
            $table->string('status')->nullable();
            $table->string('phone_number')->nullable(); // Adding phone_number
            $table->date('date_of_birth')->nullable(); // Adding date_of_birth
            $table->string('gender')->nullable(); // Adding gender
            $table->foreign('etudiant_id')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('etudiants');
    }
};
