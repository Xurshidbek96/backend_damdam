<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentCardResource;
use App\Models\PaymentCard;
use App\Services\Api\UserPaymentCardService;
use Illuminate\Http\Request;

class UserPaymentCardController extends Controller
{

    public $userPaymentCardService ;
    public function __construct(UserPaymentCardService $userPaymentCardService)
    {
        $this->userPaymentCardService = $userPaymentCardService ;
    }
    public function postCardCreate(Request $request)
    {
        return $this->userPaymentCardService->cardCreate($request) ;
    }

    public function getMyCards()
    {
        $data = PaymentCardResource::collection(auth()->user()->paymentCards);

        return $this->checkData($data);
    }

    public function getShowCard($id)
    {
        $card = new PaymentCardResource(PaymentCard::find($id));
        return $this->checkData($card);
    }

    public function postCreateTransaction(Request $request)
    {
        return $this->userPaymentCardService->createTransaction($request) ;
    }

    public function postCompleteTransaction(Request $request)
    {
        return $this->userPaymentCardService->completeTransaction($request) ;
    }
}
