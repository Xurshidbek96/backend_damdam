<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{

    public function index()
    {
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;
        $total = Product::count();
        $products = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name_uz as category_uz', 'categories.name_ru as category_ru', 'categories.name_en as category_en')
            ->skip($offset)->take($perPage)
            ->orderBy('products.id', 'DESC')->get();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $products,
        ]);
    }

    public function store(ProductStoreRequest $request)
    {
        // return $request['files'] ;
        $request->validate([
            'name_uz' => 'required',
            'name_ru' => 'required',
            'name_en' => 'required',
        ]);

        // if ($request->hasFile('files')) {
        //     foreach($request->files as $file){
        //         $request->validate([
        //             'files[]' => 'nullable|mimes:jpg,png|max:1024',
        //         ]);
        //     }
        // }

        $requestData = $request->except(['files', 'offer_id', 'service_id', 'condition_id']);

        $data = Product::create($requestData);

        $data->offers()->attach($request->offer_id);
        $data->services()->attach($request->service_id);
        $data->conditions()->attach($request->condition_id);

        if ($request->hasFile('files')) {
            $files = $request->file('files');

            foreach ($files as $file) {
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->move(public_path('images/products'), $filename);

                $images[] = Image::create([
                    'product_id' => $data->id,
                    'filename' => $filename
                ]);
            }
        } else $images = null;

        $data['images'] = $images;
        $data['offers'] = $data->offers;
        $data['services'] = $data->services;
        $data['conditions'] = $data->conditions;

        return $this->checkData($data);
    }

    public function show(Product $product)
    {
        $data = new ProductResource($product);

        return $this->checkData($data);
    }


    public function update(Request $request, Product $product)
    {
        //
    }

    public function updateProduct(ProductUpdateRequest $request, Product $product)
    {
        $requestData = $request->except(['files', 'offer_id', 'service_id', 'condition_id']);

        // Product ma'lumotlarini yangilash
        $product->update($requestData);

        // Offerlarni yangilash (agar `offer_id` keldi bo'lsa)
        if ($request->has('offer_id')) {
            $product->offers()->sync($request->offer_id);
        }

        // Service larni yangilash (agar `offer_id` keldi bo'lsa)
        if ($request->has('service_id')) {
            $product->offers()->sync($request->service_id);
        }

        // Service larni yangilash (agar `offer_id` keldi bo'lsa)
        if ($request->has('condition_id')) {
            $product->offers()->sync($request->condition_id);
        }

        // Rasmlarni yangilash
        if ($request->hasFile('files')) {
            $files = $request->file('files');
            $images = [];

            // Eskilarni o'chirish va ma'lumotlar bazasidan o'chirish
            $product->images->each(function ($image) {
                $imagePath = public_path('images/products') . '/' . $image->filename;
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $image->delete();
            });

            // Yangi rasmlarni qo'shish
            foreach ($files as $file) {
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->move(public_path('images/products'), $filename);

                $images[] = Image::create([
                    'product_id' => $product->id,
                    'filename' => $filename
                ]);
            }
        }

        // Ma'lumotlarni yangilangan holatda o'qish
        $product->load('offers', 'services', 'conditions', 'images');

        return $this->checkData($product);
    }


    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            $imagePath = public_path('images/products') . '/' . $image->filename;
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $product->offers()->detach();
        $product->services()->detach();
        $product->conditions()->detach();
        $data = $product->delete();

        return $this->checkData($data);
    }

    // extra functions
    public function unlink_file(Image $image)
    {
        if (isset($image->filename) && file_exists(public_path('/images/products' . $image->filename))) {
            unlink(public_path('/images/products' . $image->filename));
        }
    }
}
