<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LowRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'order_id',
        'current_rating',
        'complaint_reason',
        'status',
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class, 'complaint_id', 'complaint_id');
    }
}
