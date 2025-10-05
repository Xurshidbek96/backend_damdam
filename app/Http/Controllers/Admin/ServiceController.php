<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = ServiceResource::collection(Service::orderBy('id', 'DESC')->get()) ;

        return $this->checkData($services) ;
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


        $data = Service::create($requestData);
        return $this->checkData($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return $this->checkData($service) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateService(Request $request, Service $service)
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
            $this->unlink_file($service) ;
            $requestData['icon'] = $this->upload_file('icon') ;
        }

        $data = $service->update($requestData);

        return $this->checkData($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $this->unlink_file($service) ;
        $data = $service->delete() ;

        return $this->checkData($data) ;
    }

    // extra functions
    public function upload_file($file_name)
    {
        $file = request()->file($file_name);
        $fileName = time() . '-' . $file->getClientOriginalName();
        $file->move('images/services', $fileName);
        return $fileName;
    }

    public function unlink_file(Service $service)
    {
        if (isset($service->icon) && file_exists(public_path('/images/services' . $service->icon)) && $service->icon != 'test-icon.png') {
            unlink(public_path('/images/services' . $service->icon));
        }
    }
}
