<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Models\WishListItem;
use App\Models\Admin;
use App\Models\Species;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'species_id',
        'name',
        'description',
        'price',
        'image',
        'quantity',
    ];
    protected $table = 'products';
    protected $casts = [
        'price' => 'decimal:2',
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function wishListItems()
    {
        return $this->hasMany(WishListItem::class);
    }
    
    // public function Admin()
    // {
    //     return $this->belongsTo(Admin::class);
    // } 
    
    public function species()
    {
        return $this->belongsTo(Species::class);
    }

//     public function scopeFilter($query, array $filters)
//     {
//         if ($filters['search'] ?? false) {
//             $query->where('name', 'like', '%' . request('search') . '%');
//         }
//         if ($filters['category'] ?? false) {
//             $query->where('category_id', $filters['category']);
//         }
//     }
//     public function scopeSort($query, array $sort)
//     {
//         if ($sort['sort'] ?? false) {
//             $query->orderBy('price', $sort['sort']);
//         }
//     }

//     public function isAvailable()
//     {
//         return $this->quantity > 0;
//     }
//     public function isInStock()
//     {
//         return $this->quantity > 0;
//     }
//     public function isOutOfStock()
//     {
//         return $this->quantity <= 0;
//     }
//     public function decrementStock()
//     {
//         if ($this->isInStock()) {
//             $this->quantity--;
//             $this->save();
//         }
//     }
//     public function incrementStock()
//     {
//         $this->quantity++;
//         $this->save();
//     }
//     public function getImageUrlAttribute()
//     {
//         return asset('storage/' . $this->image);
//     }   
}
