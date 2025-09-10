<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id',
        'language_id',
        'created_by_id',
        'title',
        'description',
        'short_description',
        'price',
        'discount_rate',
        'thumbnail_url',
        'level',
    ];

    // Relasi ke topic
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    // Relasi ke language
    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    // Relasi ke user (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
