<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'product_name',
        'description',
        'price',
        'stock',
        'img_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function getOtherProducts($user_id)
    {
        return $this->where('user_id', '!=', $user_id)
            ->with('company')
            ->orderBy('id', 'asc')
            ->get();
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function likedBy(User $user)
    {
        return $this->likes()
            ->where('user_id', $user->id)
            ->exists();
    }
}
