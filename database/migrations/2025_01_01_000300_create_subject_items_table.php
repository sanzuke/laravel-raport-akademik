<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectItemsTable extends Migration {
    public function up() {
        Schema::create('subject_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->string('title'); // e.g. "Sholat", "Q.S Al-Asr"
            $table->text('description')->nullable();
            $table->timestamps();
        });

    }
    public function down() { Schema::dropIfExists('subject_items'); }
}
