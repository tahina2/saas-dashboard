<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    /** @use HasFactory<\Database\Factories\SubscriptionFactory> */
    use HasFactory;
    protected $fillable = ['customer_id', 'plan_id', 'status', 'started_at', 'canceled_at'];

protected $casts = [
    'started_at' => 'datetime',
    'canceled_at' => 'datetime',
];

public function customer()
{
    return $this->belongsTo(Customer::class);
}

public function plan()
{
    return $this->belongsTo(Plan::class);
}

public function subscriptions()
{
    return $this->hasMany(Subscription::class);
}
}
