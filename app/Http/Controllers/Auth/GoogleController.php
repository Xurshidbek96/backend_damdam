<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function loginWithGoogle(Request $request){
        return Socialite::driver("google")->redirect();
    }

    public function callBackFromGoogle(){
        try{
            $googleUser = Socialite::driver("google")->user();
            $user = User::where('email', $googleUser->getEmail())->first();

            // dd($googleUser) ;

            if(!$user){
                $newUser = User::create([
                    'name'=> $googleUser->getName(),
                    'email'=> $googleUser->getEmail(),
                    'google_id'=> $googleUser->getId(),
                ]);
                $newUser->assignRole([3]);

                $success['token'] =  $newUser->createToken('MyApp')->plainTextToken;
                $success['name'] =  $newUser->name;
                $success['phone'] =  $newUser->phone;

                return response()->json(['success' => 'User register successfully.', 'data' => $success]);
            }
            else{
                Auth::login($user);
                $success['token'] =  $user->createToken('MyApp')->plainTextToken;
                $success['name'] =  $user->name;
                $success['phone'] =  $user->phone;
                $success['role'] = $user->roles[0]['name'];

                return response()->json(['success' => 'User login successfully.', 'data' => $success]);
            }
        }
        catch(\Throwable $th){
            dd('Error wrong !'. $th->getMessage()) ;
        }
    }
}
