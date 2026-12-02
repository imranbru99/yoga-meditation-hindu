<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('yoga_sits', function (Blueprint $table) {
            $table->id();
            $table->string('practice_name');
            $table->date('sat_on')->nullable();
            $table->string('teacher_name');
            $table->unsignedInteger('minutes')->default(0);
            $table->boolean('breath_even')->default(false);
            $table->string('style');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yoga_sits');
    }
};
