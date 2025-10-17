<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subject_item_aspects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_item_id')->constrained('subject_items')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ubah tabel scores -> tambahkan subject_item_id (jika belum ada) dan subject_item_aspect_id
        Schema::table('scores', function (Blueprint $table) {
            if (! Schema::hasColumn('scores', 'subject_item_id')) {
                $table->foreignId('subject_item_id')->nullable()->constrained('subject_items')->nullOnDelete();
            } else {
                // make sure FK exists (optional)
            }

            if (! Schema::hasColumn('scores', 'subject_item_aspect_id')) {
                $table->foreignId('subject_item_aspect_id')->nullable()->constrained('subject_item_aspects')->nullOnDelete();
            }
            // optionally drop old 'aspect' column if present
            if (Schema::hasColumn('scores', 'aspect')) {
                $table->dropColumn('aspect');
            }
        });
    }

    public function down(): void
    {
        Schema::table('scores', function (Blueprint $table) {
            if (Schema::hasColumn('scores', 'subject_item_aspect_id')) {
                $table->dropConstrainedForeignId('subject_item_aspect_id');
            }
            // do not drop subject_item_id to be safe, or do if you want
            // $table->dropConstrainedForeignId('subject_item_id');
            if (! Schema::hasColumn('scores', 'aspect')) {
                $table->string('aspect')->nullable();
            }
        });

        Schema::dropIfExists('subject_item_aspects');
    }
};
