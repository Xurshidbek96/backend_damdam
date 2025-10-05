<?php

namespace App\Services\Api ;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Image;
use App\Models\Notification;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InfoMobileService extends Controller
{
    public function allProducts()
    {
        $total = Product::count();
        $categories = Category::all();

        foreach ($categories as $category) {
            $category->products = ProductResource::collection(Product::where('category_id', $category->id)
            ->orderBy('id', 'DESC')->get());
        }

        return response()->json([
            'total' => $total,
            'data' => $categories,
        ]);
    }

    public function allNotifications()
    {
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;
        $total = Notification::count();

        $notifications = Notification::skip($offset)->take($perPage)->orderBy('id', 'DESC')->get();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $notifications,
        ]);
    }

    public function searchProducts()
    {

        $search = $_GET['search'];

        $perPage = request()->query('per_page', 10);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;

        $product = Product::where('name_uz', 'like', '%' . $search . '%')
            ->orWhere('name_ru', 'like', '%' . $search . '%')
            ->orWhere('name_en', 'like', '%' . $search . '%')
            ->skip($offset)->take($perPage)->orderBy('id', 'DESC')->get();

        $products = ProductResource::collection($product);

        $total = $product->count();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $products,
        ]);
    }

    public function productFilter($request)
    {
        $arrivalDay = $request->arrivalDay ?? null;
        $departureDay = $request->departureDay ?? null;
        $region_id = $request->region_id ?? null;
        $district_ids = $request->district_id ?? null;
        $minPrice =  $request->minPrice ?? null;
        $minPrice = $request->minPrice ?? null;
        $maxPrice = $request->maxPrice ?? null;
        $offers = $request->offers ?? null;
        $search = $request->search ?? null;


        $products = DB::table('products')
            ->join('offer_product', 'products.id', '=', 'offer_product.product_id')
            ->join('offers', 'offer_product.offer_id', '=', 'offers.id')
            ->leftJoin('days', 'products.id', '=', 'days.product_id')
            ->select('products.*');

        if (!empty($offers)) {
            $products->whereIn('offers.id', $offers);
        }

        if($search != null) $products = $products->where('products.name_uz', 'like', '%' . $search . '%') ;
        if($minPrice != null) $products = $products->where('c_price', '>=', $minPrice) ;
        if($maxPrice != null) $products = $products->where('c_price', '<=', $maxPrice) ;
        if($region_id != null) $products = $products->where('region_id', '=', $region_id) ;
        if ($district_ids != null && count($district_ids) > 0) {
            $products = $products->where(function ($query) use ($district_ids) {
                foreach ($district_ids as $district_id) {
                    $query->orWhere('district_id', $district_id);
                }
            });
        }
        if($arrivalDay != null and $departureDay != null)
        {
            $products = $products->where(function ($query) use ($arrivalDay, $departureDay) {
                $query->whereNull('days.date')
                    ->orWhere(function ($innerQuery) use ($arrivalDay, $departureDay) {
                        $innerQuery->where('days.date', '<', $arrivalDay)
                            ->orWhere('days.date', '>', $departureDay);
                    });
            }) ;

        }

        $products = $products->orderBy('id', 'DESC')->distinct()->get();

        $result = $products->count() ;

        foreach ($products as $product) {
            $product->images = Image::where('product_id', $product->id)->get();
        }

        $data['resultFilter'] = $result ;
        $data['products'] = $products;

        return $this->checkData($data);
    }

    public function question()
    {
        $category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;
        $type_with_who = isset($_GET['type_with_who']) ? $_GET['type_with_who'] : null;
        $minMoney = isset($_GET['minMoney']) ? $_GET['minMoney'] : null;
        $maxMoney = isset($_GET['maxMoney']) ? $_GET['maxMoney'] : null;
        $address = isset($_GET['address']) ? $_GET['address'] : null;

        $data = DB::table('products');
        if ($category_id != null) $data = $data->where('category_id', $category_id);
        if ($type_with_who != null) $data = $data->where('type_with_who', $type_with_who);
        if ($minMoney != null) $data = $data->where('c_price', '>=', $minMoney);
        if ($maxMoney != null) $data = $data->where('c_price', '<=', $maxMoney);
        if ($address != null) $data = $data->where('address', 'like', '%' . $address . '%');

        $data = $data->get();
        $result = $data->count();

        $products = ProductResource::collection($data);

        return response()->json(['result' => $result, 'data' => $products]);
    }
}
