<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;

        $users = User::role(['SuperAdmin', 'admin'])->skip($offset)->take($perPage)->latest()->get();

        $total = User::role(['SuperAdmin', 'admin'])->count();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $users,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            // 'roles' => 'required',
            'email' => 'email',
            'phone' => 'required',
            'gender' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();

        $input['password'] = Hash::make('admin12345');
        $input['photo'] = 'user.png' ;
        $input['status'] = 'active' ;
        // return $input ;
        $user = User::create($input);
        $user->assignRole([2]);

        return $this->checkData($user);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return $this->checkData($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            // 'roles' => 'required',
            'email' => 'email',
            'phone' => 'required',
        ]);


        $input = $request->all();

        $user->update($input);
        // $admin->assignRole([2]);

        return $this->checkData($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $data = $user->delete();

        return $this->checkData($data);
    }
}
