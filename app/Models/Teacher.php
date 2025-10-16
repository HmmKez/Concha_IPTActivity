<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = ['name','contact_info','course_id'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
