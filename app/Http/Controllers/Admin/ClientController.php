<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function getIndex()
    {
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;

        $user =  User::role('client') ;
        $users = $user->skip($offset)->take($perPage)->latest()->get();

        $total = $user->count();

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $users,
        ]);
    }

    public function getShow(User $user)
    {
        $user->orders = OrderResource::collection(Order::where('user_id', $user->id)->get()) ;
        return $this->checkData($user);
    }

    public function getSearch(Request $request){
        $search = $request->search;

        $result = User::where('name', 'like', '%' . $search . '%')
            ->orWhere('phone', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%') ;
        $clients = $result->orderBy('id', 'DESC')->get();
        $total = $result->count() ;

        return response()->json([
                'total' => $total,
                'data' => $clients,
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
