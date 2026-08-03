<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = ['title', 'content', 'activity_date'];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function photos()
    {
        return $this->hasMany(BlogPhoto::class)->orderBy('sort_order');
    }
}
