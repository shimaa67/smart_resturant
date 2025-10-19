<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'image', 'category'];

protected $appends = ['average_rating'];



    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // دالة لحساب متوسط التقييمات
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?: 0;
    }

    // دالة لحساب عدد التقييمات
    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }
}
