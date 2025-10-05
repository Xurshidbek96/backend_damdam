<?php

use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ConditionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqsController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\PaymentCardController;
use App\Http\Controllers\Admin\PaymentTypeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\InfoMobileController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UserPaymentCardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Owner\OwnerProfileController;
use App\Http\Controllers\PaymentController;
use App\Models\Order;
use Buki\AutoRoute\AutoRouteFacade as AutoRoute;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/loginWithSms', 'loginWithSms');
    Route::post('/googleCheckUser', 'googleCheckUser');
    Route::post('/getSmsToken', 'getSmsToken');
    Route::post('/sendSMS', 'sendSMS');
    Route::post('/activateUser', 'activateUser');
    Route::post('/forgotPassword', 'forgotPassword');
});

Route::get('login/google', [GoogleController::class,'loginWithGoogle']);
Route::get('login/google/callback',  [GoogleController::class,'callBackFromGoogle']);

Route::auto('/', DistrictController::class);


// Public Mobile Routes
Route::auto('mobile', InfoMobileController::class);

//Client Routes
Route::prefix('client')->middleware('auth:sanctum')->group(function () {
    Route::group(['middleware' => ['role:SuperAdmin|admin|client']], function () {
        AutoRoute::auto('order', OrderController::class);
        Route::auto('profile', ProfileController::class);
        Route::auto('payment', UserPaymentCardController::class);
        Route::post('logout', [AuthController::class, 'logout']);
    }) ;

});

// Owner Routes
Route::prefix('owner')->middleware(['auth:sanctum', 'role:owner'])->group(function(){
    Route::auto('profile', OwnerProfileController::class);
});


// Admin routes
Route::prefix('admin')->middleware('auth:sanctum')->group(function () {

    Route::group(['middleware' => ['role:SuperAdmin']], function () {
        Route::apiResources([
            // 'roles' => RoleController::class,
            // 'permissions' => PermissionController::class,
            'users' => UserController::class,
        ]);
    });
    Route::group(['middleware' => ['role:SuperAdmin|admin']], function () {
        Route::auto('profile', AdminProfileController::class);

        Route::apiResources([
            'faqs' => FaqsController::class,
            'categories' => CategoryController::class,
            'offers' => OfferController::class,
            'services' => ServiceController::class,
            'conditions' => ConditionController::class,
            'products' => ProductController::class,
            'notifications' => NotificationController::class,
            'owners' => OwnerController::class,
            'rooms' => RoomController::class,
            'paymentTypes' => PaymentTypeController::class,
            'paymentCards' => PaymentCardController::class,
        ]);

        Route::post('/updateProduct/{product}', [ProductController::class, 'updateProduct']);
        Route::post('/updateCategory/{category}', [CategoryController::class, 'updateCategory']);
        Route::post('/updateNotification/{notification}', [NotificationController::class, 'updateNotification']);
        Route::post('/updateOffer/{offer}', [OfferController::class, 'updateOffer']);
        Route::post('/updateService/{service}', [ServiceController::class, 'updateService']);
        Route::post('/updateCondition/{condition}', [ConditionController::class, 'updateCondition']);
        Route::post('/roomUpdate/{room}', [RoomController::class, 'roomUpdate']);

        Route::auto('order', OrderAdminController::class);
        Route::auto('dashboard', DashboardController::class);
        Route::auto('client', ClientController::class);
        Route::auto('invoice', InvoiceController::class);
        Route::auto('review', ReviewController::class);
    }) ;
});


// Route::post('/login/callback', [SocialiteController::class, 'handleProviderCallback']);

Route::get('updateOrderStatus', function(){
    Order::updateStatusForAllOrdersAtEndOfDay();
});

Route::get('/artisan/{name}', function ($name) {
    \Artisan::call($name);
    return 'OK';
});
