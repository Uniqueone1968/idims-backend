<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'opportunity_id',
        'name',
        'make',
        'model',
        'quantity',
        'target_price',
    ];

    public function opportunity()
    {
        return $this->belongsTo(Opportunity::class);
    }
}
