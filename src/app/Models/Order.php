<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'channel_id', 'order_number', 'order_date',
        'recipient_name', 'recipient_phone', 'recipient_address',
        'channel_data',
    ];

    protected $casts = [
        'order_date'   => 'datetime',
        'channel_data' => 'array',
    ];

    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
