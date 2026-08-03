<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = ['title', 'content'];

    public function photos()
    {
        return $this->hasMany(ProgramPhoto::class)->orderBy('sort_order');
    }
}
