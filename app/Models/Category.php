<?php

namespace App\Models;

use App\Enums\MainStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'status'];

    protected $casts = [
        'status' => MainStatusEnum::class,
    ];

    // 🩹 Normalize status before casting to Enum
    protected function castAttribute($key, $value)
    {
        if ($key === 'status' && is_string($value)) {
            $normalized = strtolower(trim($value));
            return MainStatusEnum::tryFrom($normalized) ?? MainStatusEnum::INACTIVE;
        }
        return parent::castAttribute($key, $value);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
