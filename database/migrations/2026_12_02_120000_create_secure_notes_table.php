<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('secure_notes', function (Blueprint $table) {
            $table->id();
            $table->string('topic');
            $table->text('body')->nullable();
            $table->boolean('locked')->default(false);
            $table->date('opened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('secure_notes');
    }
};
