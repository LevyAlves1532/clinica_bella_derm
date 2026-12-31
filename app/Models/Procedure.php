<?php

namespace App\Models;

use App\Enums\StatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('category_id', 'icon', 'name', 'short_description', 'status', 'is_emphasis', 'created_by')]
class Procedure extends Model
{
    protected function casts(): array
    {
        return [
            'status' => StatusEnum::class,
            'is_emphasis' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
