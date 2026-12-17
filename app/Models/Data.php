<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('key', 'body')]
class Data extends Model
{
    protected $casts = [
        'body' => 'array',
    ];
}
