<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('violation_keywords');

        Schema::create('violation_keywords', function (Blueprint $table) {
            $table->id();
            $table->string('keyword', 150)->unique();
            $table->enum('severity', ['Ringan', 'Sedang', 'Berat'])->default('Ringan');
            $table->string('source', 50)->default('auto_learned');
            $table->unsignedInteger('occurrence_count')->default(1);
            $table->timestamps();

            $table->index(['severity', 'keyword']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violation_keywords');
    }
};
