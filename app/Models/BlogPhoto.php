<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPhoto extends Model
{
    protected $fillable = ['blog_id', 'path', 'sort_order'];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
