<?php

namespace App\Repositories;

use App\Models\Order;
use Auth;


class OrderRepository
{
    public function userPaginate($type, $page) 
    {
        $orders =  Order::select([
                'id', 'order_number', 'total_amount', 'isReview'
            ])
            ->with('order_details:id,order_number,title,quantity,amount')
            ->where('user_id', Auth::user()->id)
            ->where('status', $type)
            ->orderBy('created_at', 'desc')
            ->paginate(5, ['*'], 'page', $page);

        return $orders;
    }

    public function userFind($id) 
    {
        $order = Order::select([
                'id',
                'order_number', 
                'status', 
                'note', 
                'sub_total', 
                'name', 
                'phone', 
                'address', 
                'payment_method',
                'shipping_fee',
                'total_amount',
                'isReview',
                'user_id'
            ])
            ->with('order_details:id,slug,order_number,title,price,quantity,amount')
            ->where('user_id', Auth::user()->id)
            ->where('id', $id)
            ->first();

        return $order;
    }

    public function findByOrderNumber($orderNumber) 
    {
        return Order::firstWhere('order_number', $orderNumber);
    }

    public function create($order) 
    {
        $order = Order::create($order);

        return $order;
    }
}