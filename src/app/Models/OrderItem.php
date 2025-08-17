<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shipment_id', 'product_name', 'sku', 'quantity', 'unit_price',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
