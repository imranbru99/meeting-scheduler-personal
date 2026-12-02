<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_meets', function (Blueprint $table) {
            $table->id();
            $table->string('person');
            $table->dateTime('when_at')->nullable();
            $table->string('where');
            $table->text('need')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_meets');
    }
};
