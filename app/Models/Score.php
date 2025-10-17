<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model {
    protected $fillable = ['student_id','subject_item_id','subject_item_aspect_id','value','note'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function item()
    {
        return $this->belongsTo(SubjectItem::class, 'subject_item_id');
    }

    public function aspect()
    {
        return $this->belongsTo(SubjectItemAspect::class, 'subject_item_aspect_id');
    }


}

