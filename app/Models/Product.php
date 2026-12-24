<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'vlt',
        'uvr',
        'irr',
        'tser',
        'short_desc',
        'item_desc',
        'price_desc',
        'price',
        'full_desc',
        'spec_desc',
        'maintenance_desc',
        'img1',
        'img2',
        'img3',
        'img4',
        'img5',
        'term_desc',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            if (blank($product->slug)) {
                $baseSlug = Str::slug($product->name) ?: 'product';
                $slug = $baseSlug;
                $suffix = 2;

                while (static::query()
                    ->where('slug', $slug)
                    ->when($product->exists, fn ($query) => $query->where('id', '!=', $product->id))
                    ->exists()) {
                    $slug = $baseSlug . '-' . $suffix++;
                }

                $product->slug = $slug;
            }
        });
    }

    /**
     * Relasi dengan ProductType (One to Many)
     */
    public function types()
    {
        return $this->hasMany(ProductType::class);
    }
}
