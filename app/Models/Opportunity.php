<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'opportunity_code',
        'product_name',
        'buying_plan',
        'order_value',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function activityReports()
    {
        return $this->hasMany(ActivityReport::class);
    }

    public function decisionMakers()
    {
        return $this->hasMany(DecisionMaker::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
