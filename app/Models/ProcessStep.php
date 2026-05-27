<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcessStep extends Model
{
    protected $fillable = [
        'number',
        'title',
        'description',
        'duration_label',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
