<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\ProductResource;
use App\Models\Day;
use App\Models\Image;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function user(){
        $id = auth()->user()->id ;
        return User::find($id) ;
    }

    public function getInfo(){
        $data = $this->user() ;
        return $this->checkData($data) ;
    }

    public function postUpdate(ProfileUpdateRequest $request){
        $user =  $this->user() ;
        $requestData = $request->except('photo') ;

        if($request->hasFile('photo') and $request->photo != null){

            if (isset($user->photo) && file_exists(public_path('/images/users' . $user->photo))) {
                unlink(public_path('/images/users' . $user->photo));
            }

            $file = request()->file('photo');
            $fileName = time() . '-' . $file->getClientOriginalName();
            $file->move('images/users', $fileName);
            $requestData['photo'] = $fileName;
        }

        $data = $user->update($requestData) ;

        return $this->checkData($data) ;
    }

    public function postPasswordUpdate(Request $request){
        $user =  $this->user() ;

        $validated = $request->validateWithBag('updatePassword', [
            // 'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $data =  $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return $this->checkData($data) ;
    }

    public function getMyOrders(){
        // return $this->user()->id ;
        $id = auth()->user()->id ;
        $orders = Order::where('user_id', $id)->orderBy('id', 'DESC')->get();

        foreach ($orders as $order) {
            $order->product = Product::where('id', $order->product_id)->get();
            foreach($order->product as $product)
                $product->images = Image::where('product_id', $order->product_id)->get();
            $order->days = Day::where('order_id', $order->id)->get();
        }

        // $orders['activeOrders'] = $order->where('status', 0)->orderBy('id', 'DESC')->get() ;
        // $orders['ExpiredOrders'] = $order->where('status', 1)->orderBy('id', 'DESC')->get() ;
        // $orders = $order->get() ;
        return $this->checkData($orders) ;
    }

    public function getShowOrder(Order $order){
        $data = new OrderResource($order) ;
        return $this->checkData($data) ;
    }

    public function postCreateFavorite(Request $request){

        $id = auth()->user()->id ;
        $data = DB::table('favorites')->insert([
            'user_id' => $id,
            'product_id' => $request->product_id,
        ]);

        return $this->checkData($data) ;
    }

    public function getMyFavorites(){
        // return auth()->user()->id ;
        $products = DB::table('favorites')
        ->join('products', 'products.id', '=', 'favorites.product_id')
        ->join('users', 'users.id', '=', 'favorites.user_id')
        ->where('favorites.user_id', auth()->user()->id)
        ->select('products.*')->orderBy('id', 'DESC')->distinct()->get() ;

        foreach ($products as $product) {
            $product->images = Image::where('product_id', $product->id)->get();
        }
        return $this->checkData($products) ;
    }

    public function postDeleteMyFavorites($id){

        $user = $this->user()->id ;
        // return $sser ;
        $data =  DB::table('favorites')
                ->where('product_id', $id)->delete();

        return $this->checkData($data) ;
    }

    public function postReview(Request $request){
        // $requestData = $request->all();
        $request['user_id'] = $request->user()->id ;

        $data = Review::create($request->all()) ;
        return $this->checkData($data) ;
    }

    public function postDeleteAccount(){
        $data = User::find(auth()->user()->id)->delete();
        return $this->checkData($data) ;
    }

    public function getAllNotifications()
    {
        $data = auth()->user()->notifications()->get();
        return $this->checkData($data) ;
    }

    public function getShowNotification(DatabaseNotification $notification)
    {
        $notification->markAsRead();
        return $this->checkData($notification);
    }
}
