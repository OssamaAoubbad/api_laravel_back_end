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
        Schema::create('feedback', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('etudiant_id');
            $table->unsignedBigInteger('event_id')->nullable();
            $table->unsignedBigInteger('appointment_id')->nullable();
            $table->unsignedBigInteger('ratings')->nullable();
            $table->longText('reviews')->nullable();
            $table->string('reviewed_by');
            $table->string('status');

            $table->foreign('etudiant_id')->references('id')->on('users')->onDelete('cascade');

            // Contrainte pour s'assurer qu'une seule clé étrangère est non nulle à la fois
            $table->foreign('event_id')->references('id')->on('events')
                ->onDelete('cascade')->nullable()->cascadeOnUpdate();

            $table->foreign('appointment_id')->references('id')->on('appointments')
                ->onDelete('cascade')->nullable()->cascadeOnUpdate();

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
        Schema::dropIfExists('feedback');
    }
};
