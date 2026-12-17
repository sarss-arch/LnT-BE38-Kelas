<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItemCategories extends Model
{
    use HasFactory;

    protected $fillable = [
        'category'
    ];
    public function items(): HasMany {
        return $this->HasMany(Items::class, "Category_id", "id");
    }

    }
