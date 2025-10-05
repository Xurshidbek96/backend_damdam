<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OwnerResource;
use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Owner::orderBy('id', 'desc')->get();

        return $this->checkData($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
        ]);

        $data = Owner::create($request->all());

        return $this->checkData($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(Owner $owner)
    {
        $data = new OwnerResource($owner);
        return $this->checkData($data) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Owner $owner)
    {
        $data = $owner->update($request->all());

        return $this->checkData($data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Owner $owner)
    {
        $data = $owner->delete() ;

        return $this->checkData($data) ;
    }
}
