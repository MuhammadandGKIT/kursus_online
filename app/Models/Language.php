<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // Relasi: language punya banyak course
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
