<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComparisonReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'customer_name',
        'product_name',
        'old_file',
        'new_file',
        'old_rating',
        'new_rating',
        'difference',
        'generated_date',
    ];

    protected function casts(): array
    {
        return [
            'generated_date' => 'datetime',
        ];
    }

    public function resolvedLowRating()
    {
        return $this->hasOne(LowRating::class, 'order_id', 'order_id')
            ->where('status', 'Resolved');
    }
}
