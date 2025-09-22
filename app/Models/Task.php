<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'opportunity_id',
        'sales_person_name',
        'order_value',
        'buying_plan',
        'decision_maker_name',
        'mobile',
        'email',
        'lead_status',
        'file_path',
    ];

    public function opportunity()
    {
        return $this->belongsTo(Opportunity::class);
    }
}
