<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'opportunity_id',
        'date',
        'status',
        'reason',
    ];

    public function opportunity()
    {
        return $this->belongsTo(Opportunity::class);
    }
}
