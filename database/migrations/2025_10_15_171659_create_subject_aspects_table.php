<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subject_aspects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ubah tabel scores agar mengarah ke subject_aspects
        Schema::table('scores', function (Blueprint $table) {
            if (Schema::hasColumn('scores', 'aspect')) {
                $table->dropColumn('aspect');
            }
            $table->foreignId('subject_aspect_id')->nullable()->constrained('subject_aspects')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('scores', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subject_aspect_id');
            $table->string('aspect')->nullable();
        });

        Schema::dropIfExists('subject_aspects');
    }
};

