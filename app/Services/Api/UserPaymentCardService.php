<?php

namespace App\Services\Api ;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\PaymentCard;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;

class UserPaymentCardService extends Controller
{
    private string $username;
    private string $password;
    private string $cashId;
    private string $uri;

    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->username = Config::get('app.apelsin_username');
        $this->password = Config::get('app.apelsin_password');
        $this->cashId = Config::get('app.apelsin_cash_id');
        $this->uri = 'https://api.apelsin.uz/api/v1/';
    }

    public function cardCreate($request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'number' => 'required|digits:16',
            'exp_date' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => true, 'message' => $validator->messages()]);
        }
        $user = $request->user();
        $result = [];
        $client = new \GuzzleHttp\Client();
        $response = $client->get($this->uri . 'merchant/card/token', [
            'auth' => [
                $this->username,
                $this->password
            ],
            'query' => [
                'pan' => $request->number,
                'expiry' => $request->exp_date
            ]
        ]);
        $data_resp = json_decode($response->getBody()->getContents(), true);
        // return $data_resp ;
        if ($data_resp['status'] == 'OK') {
            $data = [
                'number' => $data_resp['data']['maskedPan'],
                'token' => $data_resp['data']['token'],
                'name' => $request->name,
                'user_id' => $user->id,
            ];
            $the_card = PaymentCard::where(['token' => $data['token']])->first();
            if ($the_card) {
                $message = [
                    'message' => 'You already added this card',
                    'token' => $the_card->token,

                ];
                return response()->json(['error' => true, 'message' => $message]);
            }
            $card = PaymentCard::create([
                'user_id' => auth()->user()->id,
                'name' => encrypt($request->name),
                'token' => $data_resp['data']['token'],
                'number' => encrypt($request->number),
                'last_four_number' => encrypt(substr($request->number, -4)),
                'exp_date' => encrypt($request->exp_date),
            ]);
            return response()->json([
                'success' => true,
                'result' => $card,
            ]);
        }
        $message = [
            'error' => [
                $data_resp['errorMessage']
            ]
        ];
        return response()->json(['error' => true, 'message' => $message], 400);
    }

    public function deleteCard($id){

    }

    public function createTransaction($request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'nullable|string',
            'invoice_id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => true, 'message' => $validator->messages()], 400);
        }
        $user = $request->user();
        $inputs = $request->only('token', 'invoice_id');

        $invoice = Invoice::where(['id' => $inputs['invoice_id'], 'user_id' => $user->id])->first();
        if (!$invoice) {
            return response()->json([
                'error' => true,
                'message' => [
                    'error' => ['Invoice not found']
                ],
            ], 400);
        }
        // if ($invoice->total_amount != ($inputs['amount'])) {
        //     return response()->json([
        //         'error' => true,
        //         'message' => [
        //             'error' => ['Invoice amount error...']
        //         ],
        //     ], 400);
        // }
        $inputs['userData'] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ];
        $inputs['cashId'] = $this->cashId;
        $inputs['amount'] = $invoice->total_amount * 100;

        $query = json_encode($inputs);
        $client = new \GuzzleHttp\Client();
        $response = $client->post($this->uri . 'merchant/transaction/token/create', [
            'auth' => [
                $this->username,
                $this->password
            ],
            'headers' => ['Content-Type' => 'application/json', 'Accept' => 'application/json'],
            'body' => $query
        ]);
        $data_resp = json_decode($response->getBody()->getContents(), true);
        // dd($data_resp);
            if ($data_resp['status'] == 'OK') {

                $invoice->update([
                    'trans_id' => $data_resp['data']['id'],
                    'phone' => $data_resp['data']['maskedPhoneNumber'],
                    'sms' => null,
                ]);
                return response()->json([
                    'success' => true,
                    'message' => [
                        'success' => ['SMS sent to your phone ' . $data_resp['data']['maskedPhoneNumber']]
                    ],
                    'result' => $data_resp,
                    'invoice' => $invoice,
                ]);
            }
            if ($data_resp['status'] == 'BAD_REQUEST') {
                return response()->json([
                    'error' => true,
                    'query' => json_decode($query, true),
                    'message' => [
                        'error' => [
                            $data_resp['errorMessage']
                        ]
                    ]
                ], 400);
            }
            return response()->json([
                'error' => true,
                'message' => 'Something went wrong',
                'result' => $data_resp
            ], 400);

    }

    public function completeTransaction($request)
    {
        $validator = Validator::make($request->all(), [
            'sms' => 'required|integer',
            'invoice_id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => true, 'message' => $validator->messages()]);
        }
        $user = $request->user();
        $inputs = $request->only('sms', 'invoice_id');

        //Get invoice from DB
        $invoice = Invoice::where(['id' => $inputs['invoice_id'], 'user_id' => $user->id])
            ->where('status', '=', 'pending')
            ->first();
        if (!$invoice) {
            return response()->json([
                'error' => true,
                'message' => [
                    'error' => ['Invoice not found']
                ],
            ]);
        }

        $inputs['cashId'] = $this->cashId;
        $inputs['transactionId'] = $invoice->trans_id;
        $query = json_encode($inputs);
        $client = new \GuzzleHttp\Client();
        $response = $client->post($this->uri . 'merchant/transaction/token/pay', [
            'auth' => [
                $this->username,
                $this->password
            ],
            'headers' => ['Content-Type' => 'application/json', 'Accept' => 'application/json'],
            'body' => $query
        ]);
        $data_resp = json_decode($response->getBody()->getContents(), true);
        // TODO: remove after test
        //$data_resp['status'] = 'OK';

        if ($data_resp['status'] == 'OK') {

            // Complete transaction update invoice status
            $invoice->sms = $inputs['sms'];
            $invoice->status = 'success';
            $invoice->save();

            Order::where('id', $invoice->order_id)->update(['status' => 'active']) ;

            return response()->json([
                'success' => true,
                'message' => [
                    'success' => ['Payment Success']
                ],
                'result' => $data_resp,
            ]);
        }
        if ($data_resp['status'] == 'BAD_REQUEST') {
            return response()->json([
                'error' => true,
                'query' => json_decode($query, true),
                'message' => [
                    'error' => [
                        $data_resp['errorMessage']
                    ]
                ]
            ]);
        }
        return response()->json([
            'error' => true,
            'message' => 'Something went wrong',
            'result' => $data_resp
        ]);
    }
}
