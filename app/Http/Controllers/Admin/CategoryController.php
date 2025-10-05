<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderBy('id', 'DESC')->get() ;

        return $this->checkData($categories) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_uz' => 'required',
            'name_ru' => 'required',
            'name_en' => 'required',
            'icon' => 'nullable|image|max:1024',
        ]);

        $requestData = $request->all() ;

        if($request->hasFile('icon')){

            $requestData['icon'] = $this->upload_file('icon') ;
        }


        $data = Category::create($requestData);

        return $this->checkData($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $data = new CategoryResource($category) ;
        return $this->checkData($data) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {

    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name_uz' => 'required',
            'name_ru' => 'required',
            'name_en' => 'required',
        ]);

        $requestData = $request->all() ;

        if($request->hasFile('icon')){
            $request->validate([
                'icon' => 'nullable|image|max:2048',
            ]);
            $this->unlink_file($category) ;
            $requestData['icon'] = $this->upload_file('icon') ;
        }

        $data = $category->update($requestData);

        return $this->checkData($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->unlink_file($category) ;
        $data = $category->delete() ;

        return $this->checkData($data) ;
    }

    public function upload_file($file_name)
    {
        $file = request()->file($file_name);
        $fileName = time() . '-' . $file->getClientOriginalName();
        $file->move('images/categories', $fileName);
        return $fileName;
    }

    public function unlink_file(Category $category)
    {
        if (isset($category->icon) && file_exists(public_path('/images/categories' . $category->icon)) && $category->icon != 'test-icon.png') {
            unlink(public_path('/images/categories' . $category->icon));
        }
    }
}
