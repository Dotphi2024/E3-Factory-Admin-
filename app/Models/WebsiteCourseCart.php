<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteCourseCart extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_token',
        'website_course_id',
        'quantity',
        'unit_price',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'website_course_id');
    }
}
