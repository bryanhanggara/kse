<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProgramPhoto extends Model
{
    protected $fillable = ['program_id', 'path', 'sort_order'];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::url($this->path);
    }
}
