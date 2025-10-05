<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DistrictController extends Controller
{
    public function getAllRegion()
    {
        $regions = DB::table('regions')->get();
        return $this->checkData($regions);
    }

    public function getShowRegion($id)
    {
        $region = DB::table('regions')
            ->where('regions.id', $id)->first();

        $region->districts = DB::table('districts')->where('region_id', $id)
            ->select('districts.id', 'districts.name as name')->get();


        return $this->checkData($region);
    }

    public function getAllDistrict()
    {
        $districts = DB::table('districts')
            ->leftJoin('regions', 'districts.region_id', '=', 'regions.id')
            ->select('districts.*', 'regions.name as reg_name')->get();
        return $this->checkData($districts);
    }

    public function getShowDistrict($id)
    {
        $district = DB::table('districts')
            ->leftJoin('regions', 'districts.region_id', '=', 'regions.id')
            ->where('districts.id', $id)
            ->select('districts.*', 'regions.name as reg_name')->first();


        return $this->checkData($district);
    }
}
