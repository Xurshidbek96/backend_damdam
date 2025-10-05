<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{

    public function index()
    {
        $offers = OfferResource::collection(Offer::orderBy('id', 'DESC')->get()) ;

        return $this->checkData($offers) ;
    }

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


        $data = Offer::create($requestData);

        return $this->checkData($data);
    }

    public function show(Offer $offer)
    {
        return $this->checkData($offer) ;
    }

    public function updateOffer(Request $request, Offer $offer)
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
            $this->unlink_file($offer) ;
            $requestData['icon'] = $this->upload_file('icon') ;
        }

        $data = $offer->update($requestData);

        return $this->checkData($data);
    }

    public function destroy(Offer $offer)
    {
        $this->unlink_file($offer) ;
        $data = $offer->delete() ;

        return $this->checkData($data) ;
    }

    // extra functions
    public function upload_file($file_name)
    {
        $file = request()->file($file_name);
        $fileName = time() . '-' . $file->getClientOriginalName();
        $file->move('images/offers', $fileName);
        return $fileName;
    }

    public function unlink_file(Offer $offer)
    {
        if (isset($offer->icon) && file_exists(public_path('/images/offers' . $offer->icon)) && $offer->icon != 'test-icon.png') {
            unlink(public_path('/images/offers' . $offer->icon));
        }
    }

}
