<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentCard;
use Illuminate\Http\Request;

class PaymentCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cards = PaymentCard::all() ;

        return $this->checkData($cards) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PaymentCard $paymentCard)
    {
        return $this->checkData($paymentCard) ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PaymentCard $paymentCard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PaymentCard $paymentCard)
    {
        //
    }
}
