<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectItem extends Model {
    protected $fillable = ['subject_id','title','description'];
    public function subject(){ return $this->belongsTo(Subject::class); }
    public function scores(){ return $this->hasMany(Score::class); }

    public function aspects() {
        return $this->hasMany(SubjectItemAspect::class, 'subject_item_id');
    }
}
