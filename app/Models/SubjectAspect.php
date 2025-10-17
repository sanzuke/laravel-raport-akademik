<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectAspect extends Model
{
    protected $fillable = ['subject_id', 'name', 'description'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
