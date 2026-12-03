<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('studentdatas', function (Blueprint $table) {
            $table->id();
            $table->string('surname');
            $table->string('fullname');
            $table->string('fathername');
            $table->string('mothername');
            $table->string('dob');
            $table->string('email');
            $table->string('mobile');
            $table->string('gender');
            $table->string('class');
            $table->string('address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('studentdatas');
    }
};
