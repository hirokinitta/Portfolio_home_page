<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('role')->nullable();           // e.g. "Backend Engineer"
            $table->json('tech_stack')->nullable();       // ["Laravel","Vue.js","MySQL"]
            $table->date('period_from')->nullable();
            $table->date('period_to')->nullable();
            $table->string('cover_image_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();

            $table->index(['status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};
