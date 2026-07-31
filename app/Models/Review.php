<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $primaryKey = 'review_id';

    protected $fillable = [
        'complaint_id',
        'order_id',
        'rating',
        'review_comment',
        'review_text',
        'complaint_reason',
        'is_historical_resolved',
    ];

    protected function casts(): array
    {
        return [
            'is_historical_resolved' => 'boolean',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function complaint()
    {
        return $this->belongsTo(Complaint::class, 'complaint_id', 'complaint_id');
    }
}
