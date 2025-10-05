<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Api\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public $orderService ;
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService ;
    }
    public function postCreateOrder(Request $request)
    {
        return $this->orderService->createOrder($request) ;
    }

    public function postCancelOrder(Request $request){

        return $this->orderService->cancelOrder($request) ;
    }

}
