<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    //
    protected $fillable = ['name'];
    public function assessments() { return $this->hasMany(CharacterAssessment::class); }
}
