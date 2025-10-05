<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\UserResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\AdminProfileController ;

class OwnerProfileController extends Controller
{

    public $profile ;

    public function __construct(AdminProfileController $adminProfileController){
        $this->profile = $adminProfileController ;
    }

    public function getAllMyProducts(){
        $products = Product::where('user_id', auth()->user()->id)->orderBy('id', 'DESC')->get();

        return $this->checkData($products);
    }
    public function getShowProduct(Product $product){
        $product = new ProductResource($product);

        return $this->checkData($product) ;
    }

    public function getAllMyOrders(){
        $products = Product::where('user_id', auth()->user()->id)->orderBy('id', 'DESC')->get();

        foreach($products as $product){
            $orders[] = OrderResource::collection(Order::where('product_id', $product->id)->orderBy('id', 'DESC')->get() );
        }
        return $this->checkData($orders);
    }
    public function getShowMyOrder(Order $order){
        $order = new OrderResource($order);

        return $this->checkData($order) ;
    }

    public function postOrderUpdate(Request $request, Order $order){
        $orderUpdate = new \App\Http\Controllers\Admin\OrderAdminController ;
        return $orderUpdate->postUpdateOrder($request, $order);
    }

    public function postOwnerUpdatePassword(Request $request){
        return $this->profile->postUpdatePassword($request) ;
    }

    public function postOwnerUpdateInfo(Request $request){
        return $this->profile->postUpdateInfo($request) ;
    }

    public function postOwnerLogout(Request $request){
        return $this->profile->postLogout($request) ;
    }
}
