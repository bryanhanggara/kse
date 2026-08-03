<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['title', 'file_path', 'sort_order'];

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }
}
