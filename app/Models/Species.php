<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Species extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'image'
    ];
    protected $table = 'species';
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
