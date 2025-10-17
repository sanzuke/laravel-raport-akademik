<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable {
    protected $fillable = ['nis','name','kelas','semester','tahun_ajaran'];
    public function scores(){ return $this->hasMany(Score::class); }
    public function characterAssessments(){ return $this->hasMany(CharacterAssessment::class); }

    public function user()
    {
        return $this->hasOne(User::class);
    }

}

