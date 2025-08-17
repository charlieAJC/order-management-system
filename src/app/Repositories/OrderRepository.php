<?php
namespace App\Repositories;

use App\Http\Requests\OrderFilterRequest;
use App\Models\Order;

class OrderRepository
{
    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function getOrders(OrderFilterRequest $request, bool $paging = true, bool $returnQuery = false)
    {
        $query = $this->order->with(['channel', 'shipments.items']);

        if ($request->filled('channel_id')) {
            $query->where('channel_id', (int) $request->input('channel_id'));
        }
        if ($request->filled('order_date_from')) {
            $query->whereDate('order_date', '>=', $request->input('order_date_from'));
        }
        if ($request->filled('order_date_to')) {
            $query->whereDate('order_date', '<=', $request->input('order_date_to'));
        }
        if ($request->filled('status')) {
            $query->whereHas('shipments', function ($q) use ($request) {
                $q->where('status', $request->input('status'));
            });
        }
        if ($request->filled('recipient_name')) {
            $query->where('recipient_name', 'like', $request->input('recipient_name') . '%');
        }

        if ($returnQuery) {
            return $query;
        }

        if ($paging) {
            return $query->latest()->paginate(2);
        }
        return $query->latest()->get();
    }

    public function getOrderByid(int $id)
    {
        return $this->order->with(['channel', 'shipments.items'])->findOrFail($id);
    }

    public function deleteOrderByid(int $id)
    {
        $order = $this->order->findOrFail($id);
        $order->delete();
    }
}
