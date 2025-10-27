<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\MainStatusEnum;

class Product extends Model
{
    protected $fillable = ['name','qty','description','image','status','category_id'];

    protected $casts = [
        'status' => MainStatusEnum::class,
    ];

    protected $appends = ['human_image_url'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getHumanImageUrlAttribute()
    {
        if ($this->image) {
            return str_starts_with($this->image, 'http') ? $this->image : asset('storage/' . $this->image);
        }
        return asset('images/placeholder.png');
    }
}
