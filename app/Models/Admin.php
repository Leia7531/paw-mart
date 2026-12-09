<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Notifications\Notifiable;
// use Illuminate\Support\Facades\Hash;
// use Laravel\Sanctum\HasApiTokens;
// use App\Models\Product;
// use App\Models\Order;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable {
    protected $table = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verification_code',
        'phone_nb',
    ];

    // protected $hidden = [
    //     'password',
    //     'remember_token',
    // ];

    // protected $casts = [
    //     'email_verified_at' => 'datetime',
    // ];
    public function canAccessFilament(): bool
    {
        return true; // or any condition to check if the user can access Filament
    }
public function getFilamentName(): string
{
    return $this->name ?? 'Admin'; // or any other attribute you want to display
}
//  public function products(){
//         return $this->hasMany(Product::class);
//     }

//     public function orders(){
//         return $this->hasMany(Order::class);
//     }
    // public function getFilamentAvatarUrl(): ?string
    // {
    //     return null; // or any other attribute you want to use as avatar
    // }

    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    //     'email_verification_code',
    //     'phone_nb',
    // ];

    // /**
    //  * The attributes that should be hidden for serialization.
    //  *
    //  * @var array<int, string>
    //  */
    // protected $hidden = [
    //     'password',
    //     'remember_token',
    // ];

    // /**
    //  * The attributes that should be cast.
    //  *
    //  * @var array<string, string>
    //  */
    // protected $casts = [
    //     'email_verified_at' => 'datetime',
    // ];
     
    // public function products(){
    //     return $this->hasMany(Product::class);
    // }

    // public function orders(){
    //     return $this->hasMany(Order::class);
    // }


    // public function setPasswordAttribute($value){
    //     $this->attributes['password']= Hash::make($value);
    // }
}
    // use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $table = 'admin';
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    //     'email_verification_code',
    //     'phone_nb',
    // ];

    // /**
    //  * The attributes that should be hidden for serialization.
    //  *
    //  * @var array<int, string>
    //  */
    // protected $hidden = [
    //     'password',
    //     'remember_token',
    // ];

    // /**
    //  * The attributes that should be cast.
    //  *
    //  * @var array<string, string>
    //  */
    // protected $casts = [
    //     'email_verified_at' => 'datetime',
    // ];
     
    // public function products(){
    //     return $this->hasMany(Product::class);
    // }

    // public function orders(){
    //     return $this->hasMany(Order::class);
    // }


    // public function setPasswordAttribute($value){
    //     $this->attributes['password']= Hash::make($value);
    // }

    // public function addProduct($product){
    //     return products::create([
    //         'category_id' => $product['category_id'],
    //         'name' => $product['name'],
    //         'description' => $product['description'],
    //         'price' => $product['price'],
    //         'quantity' => $product['quantity'],
    //         'image' => $product['image'],
    //         'admin_id' => $this->id,
    //     ]);
    // }

    // // Admin edits a product
    // public function editProduct($productId, $data)
    // {
    //     $product = products::find($productId);
        
    //     if ($product && $product->admin_id == $this->id) {  // Ensure admin owns the product
    //         $product->update([
    //             'name' => $data['name'] ?? $product->name,
    //             'description' => $data['description'] ?? $product->description,
    //             'price' => $data['price'] ?? $product->price,
    //             'quantity' => $data['quantity'] ?? $product->quantity,
    //             'image' => $data['image'] ?? $product->image,
    //             'category_id' => $data['category_id'] ?? $product->category_id,
    //         ]);
    //         return $product;
    //     }
    //     return null; // Product not found or admin does not own it
    // }
    // // Admin deletes a product

    // public function deleteProduct($productId)
    // {
    //     $product = products::find($productId);
        
    //     if ($product && $product->admin_id == $this->id) {  // Ensure admin owns the product
    //         $product->delete();
    //         return true;
    //     }
    //     return false; // Product not found or admin does not own it
    // }
    // public function getProducts()
    // {
    //     return $this->products()->get();
    // }
    // public function getOrders()
    // {
    //     return $this->orders()->get();
    // }
    // // Admin changes the order status
    // public function changeOrderStatus($orderId, $status)
    // {
    //     $order = orders::find($orderId);

    //     if ($order && $order->admin_id == $this->id) {  // Ensure admin owns the order
    //         $order->update(['status' => $status]);
    //         return $order;
    //     }
 
    //     return null; // Order not found or doesn't belong to this admin
    // }
