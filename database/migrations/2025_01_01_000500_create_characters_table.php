<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCharactersTable extends Migration {
    public function up() {
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Berani"
            $table->timestamps();
        });

    }
    public function down() { Schema::dropIfExists('characters'); }
}
