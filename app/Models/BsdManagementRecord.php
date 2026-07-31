<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BsdManagementRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'complaint_type',
        'incident_aging',
        'repeat_count',
        'bsd_vendor',
        'brand',
        'bsd_vendor_id',
        'case_id',
        'client_order_id',
        'product',
        'purchase_date',
        'first_name',
        'state',
        'city',
        'mobile_phone',
        'mobile_number',
        'service_promise_date',
        'partner_acknowledged_on',
        'ageing',
        'owner',
        'dependency',
        'call_status',
        'closure_date',
        'issue_details',
        'replacement_status',
        'brand_comments',
        'bucket',
        'five_sc',
        'contact',
        'uploaded_file',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'purchase_date' => 'date',
            'service_promise_date' => 'date',
            'partner_acknowledged_on' => 'datetime',
            'closure_date' => 'date',
            'uploaded_at' => 'datetime',
        ];
    }
}
