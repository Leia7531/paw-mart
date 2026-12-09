<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\WishList;
use App\Models\Product;

class WishListItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'wish_list_id',
        'product_id',
    ];
    protected $table = 'wish_list_items';
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function wishlist()
    {
        return $this->belongsTo(WishList::class);
    }
}
