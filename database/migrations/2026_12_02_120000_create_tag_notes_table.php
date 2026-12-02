<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tag_notes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('tag_a');
            $table->string('tag_b');
            $table->text('body')->nullable();
            $table->boolean('favorite')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tag_notes');
    }
};
