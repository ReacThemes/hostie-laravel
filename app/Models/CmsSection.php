<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsSection extends Model
{
    protected $fillable = ['page', 'section', 'data'];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
