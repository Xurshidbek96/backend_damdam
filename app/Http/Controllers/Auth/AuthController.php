<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Auth\BaseController as BaseController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use App\Models\UserActivation;
use Carbon\Carbon;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends BaseController
{

    public function googleCheckUser(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        // dd($googleUser) ;

        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'google_id' => $request->google_id,
            ]);
            $user->assignRole([3]);

            return response()->json([
                'success' => true,
                'message' => 'User Login successfully',
                'token' => $user->createToken('LaravelSanctumAuth')->plainTextToken,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        } else {
            Auth::login($user);

            return response()->json([
                'success' => true,
                'message' => 'User Login successfully',
                'token' => $user->createToken('LaravelSanctumAuth')->plainTextToken,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required|unique:users',
            'email' => 'required|unique:users',
            'password' => 'required',
        ]);

        $existUser = User::where('email', $request->email)->first();
        // return $existUser ;

        if ($existUser) {
            if ($existUser->status != 'active') {

                $user = $existUser;
                $phone_code = substr($request->phone, 0, 3);

                $code = rand(1000, 9999);
                if($user->phone == '998991112233')
                    $code = 0000 ;
                if ($phone_code == '998') {
                    $token = $this->getSmsToken();
                    if ($token) {
                        $smsMessage = 'Confirmation code ' . $code;
                        //Send SMS
                        $this->sendSMS($token, $user->phone, $smsMessage);
                    }
                }
                $time = Carbon::now();
                $userActivation = new UserActivation();
                $userActivation->user_id = $user->id;
                $userActivation->code = $code;
                $userActivation->type = 'phone';
                $userActivation->phone = $user->phone;
                $userActivation->exp_at = $time->addMinutes(60);
                $userActivation->save();

                return response()->json(['success' => true, 'message' => 'Confirmation sent to your phone']);
            }
        }

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $input['status'] = 'noactive';
        $phone_code = substr($input['phone'], 0, 3);
        $user = User::create($input);
        $user->assignRole([3]);

        $code = rand(1000, 9999);
        if($user->phone == '998991112233')
            $code = 0000 ;
        if ($phone_code == '998') {
            $token = $this->getSmsToken();
            if ($token) {
                $smsMessage = 'Confirmation code ' . $code;
                //Send SMS
                $this->sendSMS($token, $user->phone, $smsMessage);
            }
        }
        $time = Carbon::now();
        $userActivation = new UserActivation();
        $userActivation->user_id = $user->id;
        $userActivation->code = $code;
        $userActivation->type = 'phone';
        $userActivation->phone = $user->phone;
        $userActivation->exp_at = $time->addMinutes(60);
        $userActivation->save();

        return response()->json(['success' => true, 'message' => 'Confirmation sent to your phone']);
    }

    public function getSmsToken()
    {
        try {
            $username = \Illuminate\Support\Facades\Config::get('app.sms_username'); //env('SMS_USERNAME');
            $password = \Illuminate\Support\Facades\Config::get('app.sms_password'); //env('SMS_PASSWORD');
            $client = new \GuzzleHttp\Client();
            $resp = $client->post(
                'notify.eskiz.uz/api/auth/login',
                array(
                    'form_params' => array(
                        'email' => $username,
                        'password' => $password
                    )
                )
            );

            $data = $resp->getBody()->getContents();
            $data = json_decode($data, true);
            $token = $data['data']['token'];
            return $token;
        } catch (\Exception $e) {
            \Log::info('SMS: ' . $e->getMessage());
            return false;
        }
    }

    public function sendSMS($token, $phone, $smsMessage): bool
    {
        try {
            $client = new \GuzzleHttp\Client;
            $resp = $client->post(
                'notify.eskiz.uz/api/message/sms/send',
                [
                    'form_params' => array(
                        'mobile_phone' => $phone,
                        'message' => $smsMessage
                    ),
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token
                    ]
                ]
            );
            $smsResult = json_decode($resp->getBody()->getContents());

            return true;
        } catch (\Exception $e) {
            // echo $e;
            return false;
        }
    }

    public function resendSMS($token, $phone, $smsMessage)
    {
    }

    public function activateUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'string|required|min:12|max:12',
            'code' => 'string|required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => true, $validator->messages()]);
        }
        $inputs = $request->all();
        $userActivation = UserActivation::where([
            'phone' => $inputs['phone'],
            'status' => 'active'
        ])->orderBy('id', 'DESC')->first();
        if ($userActivation) {
            if ($userActivation->code == $inputs['code']) {
                $userActivation->status = 'complete';
                $userActivation->save();
                //activate user
                $user = $userActivation->user;
                $user->status = 'active';
                $user->save();

                //create user in readium
                //$request->merge([
                //    'email' => $user->email,
                //    'name' => $user->name,
                //    'password' => $user->password,
                //]);
                //$readium = new ReadiumService();
                //$readium->usersUpload($request);

                //Send notification to admin
                // $admins = User::whereIn('role_id', [1])->get();
                // $not = Notification::create([
                //     'title' => 'Registration',
                //     'role_id' => 1,
                //     'body' => 'New user registered successfully',
                // ]);
                // foreach ($admins as $admin) {
                //     $not_item = NotificationItem::create([
                //         'parent_id' => $not->id,
                //         'user_id' => $admin->id,
                //         'title' => 'Registration',
                //         'body' => 'New user registered successfully',
                //         'status' => 'not_read',
                //     ]);
                // }
                // $user_data = [
                //     'name' => $user->name,
                //     'email' => $user->email,
                //     'type' => $user->type,
                //     'gender' => $user->gender,
                //     'birthday' => $user->birthday,
                //     'phone' => $user->phone,
                //     'photo' => $user->photo,
                //     'address' => $user->address,
                //     'full_path' => $user->full_path,
                //     'role' => ['name' => $user->role ? $user->role->name : '']
                // ];

                return response()->json([
                    'success' => true,
                    'message' => 'User activated successfully',
                    'token' => $user->createToken('LaravelSanctumAuth')->plainTextToken,
                    'token_type' => 'Bearer',
                    'user' => $user
                ]);
            } else {
                return response()->json(['error' => true, 'message' => 'Wrong code...']);
            }
        }
        return response()->json(['error' => true, 'message' => 'Not found']);
    }

    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $attemp = Auth::attempt(['email' => $request->email, 'password' => $request->password]);
        if ($attemp) {
            $user = User::where('email', $request->email)->first();
            if ($user->status != 'active')
                return response()->json(['error' => true, 'message' => 'This user NoActive']);

            $user = Auth::user();
            $user['role'] = $user->roles[0]['name'] ;

            return response()->json([
                'success' => true,
                'message' => 'User Login successfully',
                'token' => $user->createToken('LaravelSanctumAuth')->plainTextToken,
                'token_type' => 'Bearer',
                'user' => $user
            ]);
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised', 'request' => $attemp]);
        }
    }

    public function loginWithSms(Request $request)
    {
        $attemp = Auth::attempt(['phone' => $request->email, 'password' => $request->password]);
        if ($attemp) {
            $user = User::where('phone', $request->phone)->first();
            $user->update(['status' => 'active']);

            $user = Auth::user();

            $success['token'] =  $user->createToken('MyApp')->plainTextToken;
            $success['name'] =  $user->name;
            $success['email'] =  $user->email;
            $success['role'] = $user->roles[0]['name'];

            return $this->sendResponse($success, 'User login successfully.');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised', 'request' => $attemp]);
        }
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('updatePassword', [
            // 'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user =  $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        if (!$user)
            return response()->json(['status' => false, 'data' => null]);

        return response()->json(['status' => true, 'data' => $user]);
    }


    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'numeric|nullable|digits:12|regex:/(998)[0-9]{9}/',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => true, $validator->messages()]);
        }

        $inputs = $request->only('phone');
        if (empty($inputs['phone'])) {
            return response()->json(['error' => true, 'message' => 'Phone or Email field is required']);
        }

        if (!empty($inputs['phone'])) {
            $user = User::where(['phone' => $inputs['phone']])->first();
        }
        if ($user) {
            $data = [
                'name' => $user->name,
                'password' => \Str::random(12),
            ];

            if (!empty($inputs['phone'])) {
                $token = $this->getSmsToken();
                if ($token) {
                    $smsMessage = 'Your password to password DamDam ' . $data['password'];
                    //Send SMS
                    $sended = $this->sendSMS($token, $user->phone, $smsMessage);
                    if ($sended) {
                        $user->password = \Illuminate\Support\Facades\Hash::make($data['password']);
                        $user->save();
                    }
                }
            }
            return response()->json(['success' => true, 'message' => 'Password changed and sent your phone. Check it out.']);
        }
        return response()->json(['error' => true, 'message' => 'Not found']);
    }

    // public function rememberPassword(Request $request)
    // {

    //     $user = User::where('phone', $request->phone)->first();

    //     if (!$user)
    //         return response()->json(['status' => false, 'data' => null]);

    //     $user['token'] =  $user->createToken('MyApp')->plainTextToken;
    //     return response()->json(['status' => true, 'data' => $user]);
    // }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}
