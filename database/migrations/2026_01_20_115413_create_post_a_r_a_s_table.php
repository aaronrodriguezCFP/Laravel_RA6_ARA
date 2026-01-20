<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_aras', function (Blueprint $table) {
            $table->id();
            // Clave foránea relacionando con la tabla user_aras
            $table->foreignId('user_id')->constrained('user_aras')->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->string('excerpt')->nullable();
            $table->integer('views')->default(0);
            $table->string('category');
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_aras');
    }
};
