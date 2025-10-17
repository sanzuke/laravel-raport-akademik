<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectItemAspect extends Model
{
    protected $fillable = ['subject_item_id','name','description'];

    public function item()
    {
        return $this->belongsTo(SubjectItem::class, 'subject_item_id');
    }

    public function scores()
    {
        return $this->hasMany(Score::class, 'subject_item_aspect_id');
    }

}
