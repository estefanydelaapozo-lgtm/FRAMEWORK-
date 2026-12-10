<?php
namespace App\Models;

class Order extends \Illuminate\Database\Eloquent\Model {
    protected $guarded = [];
    protected $casts = ["status" => \App\Enums\OrderStatus::class];
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
}
