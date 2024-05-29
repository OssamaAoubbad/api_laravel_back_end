<?php

// database/migrations/xxxx_xx_xx_create_conversations_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('conseiller_id');
            $table->unsignedBigInteger('etudiant_id');
            $table->timestamps();

            $table->foreign('conseiller_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('etudiant_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('conversations');
    }
};
