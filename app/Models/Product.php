<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'product_id';
    protected $perPage = 5;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'type',
        'price',
        'image',
        'is_available',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'product_id';
    }

    public static function dishTypes(): array
    {
        return [
            'pork' => 'Pork',
            'chicken' => 'Chicken',
            'fish' => 'Fish',
            'beef' => 'Beef',
            'seafood' => 'Seafood',
            'vegetable' => 'Vegetable',
            'dessert' => 'Desserts',
            'beverage' => 'Drinks',
            'rice' => 'Rice',
            'other' => 'Other',
        ];
    }

    /**
     * Get the full URL for the product image.
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        // We use a custom route to bypass public/storage symlink issues on Windows
        return route('image.serve', ['path' => $this->image]);
    }
}
