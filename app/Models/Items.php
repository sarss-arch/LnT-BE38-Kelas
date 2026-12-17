<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Items extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'stock',
        "category_id"
    ];

    public function detail(): HasOne
    {
        return $this->hasOne(ItemDetails::class, "item_id", "id");
    }

    public function category(): BelongsTo
    {
        return $this->BelongsTo(ItemCategories::class, "category_id", "id");
    }
}
