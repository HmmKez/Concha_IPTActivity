<?php

namespace App\Models;

use Illuminate\Database\Eloquent\factories\UserFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name','description'];

    public function merchandises() {
        return $this->hasMany(Merchandise::class);
    }
}
