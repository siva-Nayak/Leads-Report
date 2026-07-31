<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $primaryKey = 'complaint_id';

    protected $fillable = [
        'order_id',
        'complaint_type',
        'complaint_description',
        'customer_name',
        'product_name',
        'rating',
        'complaint_reason',
        'review_text',
        'remarks',
        'upload_date',
        'status',
        'created_date',
    ];

    protected function casts(): array
    {
        return [
            'created_date' => 'date',
            'upload_date' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
}
