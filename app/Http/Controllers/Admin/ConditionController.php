<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ConditionResource;
use App\Models\Condition;
use Illuminate\Http\Request;

class ConditionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $conditions = ConditionResource::collection(Condition::orderBy('id', 'DESC')->get()) ;

        return $this->checkData($conditions) ;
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


        $data = Condition::create($requestData);

        return $this->checkData($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(Condition $condition)
    {
        return $this->checkData($condition) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateCondition(Request $request, Condition $condition)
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
            $this->unlink_file($condition) ;
            $requestData['icon'] = $this->upload_file('icon') ;
        }

        $data = $condition->update($requestData);

        return $this->checkData($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Condition $condition)
    {
        $this->unlink_file($condition) ;
        $data = $condition->delete() ;

        return $this->checkData($data) ;
    }

    // extra functions
    public function upload_file($file_name)
    {
        $file = request()->file($file_name);
        $fileName = time() . '-' . $file->getClientOriginalName();
        $file->move('images/conditions', $fileName);
        return $fileName;
    }

    public function unlink_file(Condition $condition)
    {
        if (isset($condition->icon) && file_exists(public_path('/images/conditions' . $condition->icon)) && $condition->icon != 'test-icon.png') {
            unlink(public_path('/images/conditions' . $condition->icon));
        }
    }
}
