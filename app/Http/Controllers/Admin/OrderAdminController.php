<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\CancelOrder;
use App\Models\Day;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\RoomOrder;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function getAllOrders(){
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;
        $total = Order::count();
        $orders = Order::skip($offset)->take($perPage)->orderBy('id', 'DESC')->get();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $orders,
        ]);
    }

    public function getShowOrder(Order $order){
        $data = new OrderResource($order);
        $order->update(['adminShow' => 1]) ;
        return $this->checkData($data);
    }

    public function postUpdateOrder(Request $request, Order $order){
        $request->validate([
            'status' => 'required',
        ]);

        $data = $order->update(['status' => $request->status]) ;

        if($order->status == 'paid'){
            Invoice::where('order_id', $order->id)->update(['status' => 'success']);
        }

        return $this->checkData($data) ;
    }

    public function getCancelOrders(){
        $cancelOrders = CancelOrder::orderBy('id', 'DESC')->get() ;
        return $this->checkData($cancelOrders) ;
    }

    public function getShowCancelOrder(CancelOrder $cancelOrder){
        $cancelOrder->update(['adminShow' => 1]) ;
        return $this->checkData($cancelOrder) ;
    }

    public function postOrderCancel(Request $request, CancelOrder $cancelOrder){
        $request->validate([
            'status' => 'required'
        ]) ;
        $cancelOrder->update(['status' => $request->status]) ;

        if ($cancelOrder->status != 'reject')
        {
            $order = Order::where('id', $cancelOrder->id)->first() ;
            $order->update(['status' => 'canceled']) ;

            Day::where('order_id', $order->id)->delete() ;
            Invoice::where('order_id', $order->id)->delete() ;
            RoomOrder::where('order_id', $order->id)->delete() ;
        }
        return $this->checkData($cancelOrder) ;
    }
}
