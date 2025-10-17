<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CharacterAssessment extends Model
{
    //
    protected $fillable = ['student_id','character_id','description'];
    public function student() { return $this->belongsTo(Student::class); }
    public function character() { return $this->belongsTo(Character::class); }
}
