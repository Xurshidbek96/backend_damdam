<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Image;
use App\Models\Notification;
use App\Models\Offer;
use App\Models\Product;
use App\Services\Api\InfoMobileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InfoMobileController extends Controller
{
    public $infoMobileService ;

    public function __construct(InfoMobileService $infoMobileService)
    {
        $this->infoMobileService = $infoMobileService ;
    }
    public function getAllProducts()
    {
        return $this->infoMobileService->allProducts() ;
    }

    public function getCategoryProducts($id)
    {
        $category = Category::find($id);

        $category->products = ProductResource::collection(Product::where('category_id', $id)
            ->orderBy('id', 'DESC')->get());

        return $this->checkData($category);
    }

    public function getShowProduct(Product $product)
    {
        $categoryID = $product->category_id;

        $data['showProduct'] = new ProductResource($product);
        $data['similarProducts'] = ProductResource::collection(Product::where('category_id', $categoryID)->orderBy('id','DESC')->get());

        return $this->checkData($data);
    }

    public function getAllNotifications()
    {
        return $this->infoMobileService->allNotifications();
    }

    public function getShowNotification(Notification $notification)
    {
        return $this->checkData($notification);
    }

    public function getSearchProducts()
    {
        return $this->infoMobileService->searchProducts();
    }

    public function getProductFilter(Request $request)
    {
        return $this->infoMobileService->productFilter($request) ;
    }

    public function getQuestion()
    {
        return $this->infoMobileService->question();
    }

    public function getOffers(){
        $offers = OfferResource::collection(Offer::all());

        return $this->checkData($offers);
    }

}
