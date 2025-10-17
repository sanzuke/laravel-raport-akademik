<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScoresTable extends Migration {
    public function up() {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_item_id')->constrained()->cascadeOnDelete();
            $table->string('aspect')->nullable(); // e.g. "Tajwid", "Tahsin", "Penerapan"
            $table->integer('value')->nullable(); // numeric score
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('scores'); }
}
