<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'user_id',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'products_orders');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
