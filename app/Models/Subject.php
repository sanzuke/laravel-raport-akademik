<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model {
    protected $fillable = ['name','group'];
    public function items(){ return $this->hasMany(SubjectItem::class); }
    
    public function aspects()
    {
        return $this->hasMany(SubjectAspect::class);
    }
}
