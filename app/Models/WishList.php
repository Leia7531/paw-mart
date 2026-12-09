<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;
use App\Models\WishListItem;

class WishList extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
    ];
    protected $table = 'wish_lists';
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function wishlistItems()
    {
        return $this->hasMany(WishListItem::class);
    }

}
