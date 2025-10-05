<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Laravel\Sanctum\PersonalAccessToken;

class AdminProfileController extends Controller
{
    public function postUpdatePassword(Request $request)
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

    public function postUpdateInfo(Request $request){

        // return $request ;
        $user =  Auth::user() ;
        $requestData = $request->all() ;

        $data = User::where('id', $user->id)->update($requestData) ;

        return $this->checkData($data) ;
    }

    public function postLogout(Request $request){
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    public function postOwnerCreate(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            // 'roles' => 'required',
            'email' => 'email',
            'phone' => 'required',
            'gender' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();

        $input['password'] = encrypt($request->password);
        $input['photo'] = 'user.png' ;
        $input['status'] = 'active' ;
        // return $input ;
        $user = User::create($input);
        $user->assignRole([4]);

        return $this->checkData($user);
    }

    public function getAllOwners(){
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;

        $owners = User::role(['owner'])->skip($offset)->take($perPage)->latest()->get();

        $total = User::role(['owner'])->count();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $owners,
        ]);
    }

    public function getShowOwner($id){
        $owner = new UserResource(User::role('owner')->where('id', $id)->first());

        return $this->checkData($owner) ;
    }
}
