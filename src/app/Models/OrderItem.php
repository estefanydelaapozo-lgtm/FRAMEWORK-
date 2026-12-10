<?php
namespace App\Models;

class OrderItem extends \Illuminate\Database\Eloquent\Model {
    protected $guarded = [];
    public function product() { return $this->belongsTo(Product::class); }
}
