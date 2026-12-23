<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteCourseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'participant_id',
        'cart_token',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_city',
        'notes',
        'total_amount',
        'currency',
        'payment_status',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(WebsiteCourseOrderItem::class, 'website_course_order_id');
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class, 'participant_id');
    }
}
