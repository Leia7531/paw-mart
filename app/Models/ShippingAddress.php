<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Order;

class ShippingAddress extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'name',
        'city',
        'street',
        'apartment',
        'additional_info',
        'is_default',
    ];
    protected $table = 'shipping_addresses';
    protected $casts = [
        'is_default' => 'boolean',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function order()
    {
        return $this->hasMany(Order::class);
    }
    // public function setAsDefualt()
    // {
    //     $this->user->shippingAddresses()->where('id', $this->id)->update(['is_default' => true]);
    //     $this->user->shippingAddresses()->where('id', '!=', $this->id)->update(['is_default' => false]);
    //     $this->save();
    // }
    // public function unsetAsDefualt()
    // {
    //     $this->is_default = false;
    //     $this->save();
    // }
}
