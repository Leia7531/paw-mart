<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ShippingAddress;
use App\Models\OrderItem;
use App\Models\Admin;
use App\Models\User;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'shipping_address_id',
        'total_price',
        'status',
    ];

    protected $table = 'orders';

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function shippingAddress()
    {
        return $this->belongsTo(ShippingAddress::class);
    }

    // public function Admin() 
    // {
    //     return $this->belongsTo(Admin::class);
    // }



    // public function scopeFilter($query, array $filters)
    // {
    //     if ($filters['status'] ?? false) {
    //         $query->where('status', $filters['status']);
    //     }
    // }
    // public function scopeSort($query, array $sort)
    // {
    //     if ($sort['sort'] ?? false) {
    //         $query->orderBy('created_at', $sort['sort']);
    //     }
    // }
    // public function calculateTotalPrice()
    // {
    //     $totalPrice = 0;
    //     foreach ($this->orderItems as $item) {
    //         $totalPrice += $item->unit_price * $item->quantity;
    //     }
    //     return $totalPrice;
    //     $this->save();
    // }

}
