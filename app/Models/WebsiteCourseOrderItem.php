<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteCourseOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_course_order_id',
        'website_course_id',
        'course_name',
        'unit_price',
        'quantity',
        'subtotal',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'website_course_id');
    }
}
