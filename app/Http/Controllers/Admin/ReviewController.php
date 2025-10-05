<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function getIndex(){
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;
        $total = Review::count();
        $reviews = ReviewResource::collection(Review::skip($offset)->take($perPage)
            ->orderBy('id', 'DESC')->get());

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $reviews,
        ]);
    }

    public function getShow(Review $review){
        $data = new ReviewResource($review) ;

        return $this->checkData($data) ;
    }
}
