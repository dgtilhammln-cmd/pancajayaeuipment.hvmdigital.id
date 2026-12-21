<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'query',
        'results_count',
        'detected_city',
        'created_at',
    ];

    protected $casts = [
        'results_count' => 'integer',
        'created_at'    => 'datetime',
    ];
}
