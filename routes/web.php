<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\All\ProfileController;

use App\Http\Controllers\Seller\PetController as SellerPetController;
use App\Http\Controllers\Buyer\PetController as BuyerPetController;

use App\Http\Controllers\Buyer\OrderController;
use App\Http\Controllers\Buyer\AdoptionController as BuyerAdoptionController;

use App\Models\Pet;

use App\Http\Controllers\Admin\{
    ActivityLogController,
    AdditionalPaymentController as AdminAdditionalPaymentController,
    AdminController,
    AdoptionController as AdminAdoptionController,
    BreedController,
    BuyerController,
    DashboardController,
    CategoryController,
    GeneralReportController,
    OrderController as AdminOrderController,
    PaymentMethodController,
    PetController,
    PrintController,
    SellerController as AdminSellerController,
    UserController
};

use App\Http\Controllers\Buyer\SellerController;
use App\Http\Controllers\Buyer\SellerAccountController;
use App\Http\Controllers\Buyer\RatingController;

use App\Http\Controllers\Buyer\SwitchAccountController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\MarkAsDeliveredController;
use App\Http\Controllers\Seller\AdoptionController;
use App\Http\Controllers\Seller\AdoptionController as SellerAdoptionController;

use App\Http\Controllers\Shared\MessageController;

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pets', function () {

    $pets = Pet::with('category','breed','media')
        ->where('status', 1)
        ->get();

    return view('pets', compact('pets'));
})->name('pets');

Route::view('/about', 'about')->name('about');
Route::view('/shop', 'shop')->name('shop');
Route::view('/services', 'services')->name('services');
Route::view('/blog', 'blog')->name('blog');
Route::view('/contact', 'contact')->name('contact');

/*
|--------------------------------------------------------------------------
| CONTACT FORM SUBMISSION
|--------------------------------------------------------------------------
*/

Route::post('/contact-submit', function () {
    return back()->with('success', 'Message sent successfully!');
})->name('contact.submit');

/*
|--------------------------------------------------------------------------
| OPTIONAL FEATURES
|--------------------------------------------------------------------------
*/

Route::view('/search', 'search')->name('search');
Route::view('/cart', 'cart')->name('cart');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| CACHE CLEAR
|--------------------------------------------------------------------------
*/

Route::get('/cache', function () {
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('cache:clear');

    return 'Cache cleared successfully!';
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::group([
    'as' => 'auth.',
    'controller' => AuthController::class
], function () {

    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'attemptLogin')->name('attemptLogin');

    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'attemptRegister')->name('attemptRegister');

    Route::post('/logout', 'logout')->name('logout');

    Route::get('/email/verify/{token}', 'emailVerification')
        ->name('email_verification');
});

/*
|--------------------------------------------------------------------------
| DISABLE DEFAULT AUTH
|--------------------------------------------------------------------------
*/

// ADMIN
Route::group([
    'middleware' => ['auth', 'admin'],
    'prefix' => 'admin',
    'as' => 'admin.'
], function () {

    Route::get('dashboard', DashboardController::class)
        ->name('dashboard.index');

    // User Management
    Route::resource('admins', AdminController::class);
    Route::resource('buyers', BuyerController::class);
    Route::resource('sellers', AdminSellerController::class);
    Route::resource('users', UserController::class);

    // Pet Management
    Route::resource('categories', CategoryController::class);
    Route::resource('breeds', BreedController::class);
    Route::resource('pets', PetController::class);
    Route::resource('adoptions', AdminAdoptionController::class);

    // Order Management
    Route::resource('orders', AdminOrderController::class);

    Route::put(
        'orders/{order}/additional_payment/{additional_payment}/update',
        AdminAdditionalPaymentController::class
    )->name('orders.additional_payments.update');

    Route::resource(
        'payment_methods',
        PaymentMethodController::class
    );

    Route::get(
        'activity_logs',
        ActivityLogController::class
    )->name('activity_logs.index');

    Route::get(
        'print',
        PrintController::class
    )->name('print.handle');

    Route::get(
        'general_report',
        GeneralReportController::class
    )->name('general_report.index');
});


// SELLER
Route::group([
    'middleware' => ['auth'],
    'prefix' => 'seller',
    'as' => 'seller.'
], function () {

    Route::put(
    'switch_account/{user}',
    SwitchAccountController::class
)->name('switch_account.update');

    Route::resource(
        'pets',
        SellerPetController::class
    );

    Route::resource(
        'adoptions',
        AdoptionController::class
    );

    Route::resource(
    'orders',
    SellerOrderController::class
)->only(['index', 'show']);

Route::put(
    'orders/{order}/mark_as_delivered',
    MarkAsDeliveredController::class
)->name('orders.mark_as_delivered');

});


// BUYER
Route::group([
    'middleware' => ['auth'],
    'prefix' => 'buyer',
    'as' => 'buyer.'
], function () {

    Route::put(
        'switch_account/{user}',
        SwitchAccountController::class
    )->name('switch_account.update');

    Route::resource(
        'pets',
        BuyerPetController::class
    );

    Route::get(
        'pets/{pet}/orders/create',
        [OrderController::class, 'create']
    )->name('pets.orders.create');

    Route::post(
        'pets/{pet}/orders',
        [OrderController::class, 'store']
    )->name('pets.orders.store');

    Route::resource(
        'adoptions',
        BuyerAdoptionController::class
    )->only(['index', 'show']);

    Route::resource(
        'orders',
        OrderController::class
    )->only(['index', 'show']);

    Route::post(
    'ratings',
    RatingController::class
)->name('ratings.store');

    Route::get(
        'sellers/{seller}',
        SellerController::class
    )->name('sellers.show');

    Route::resource(
        'seller_accounts',
        SellerAccountController::class
    )->except(['index']);

});

Route::group([
    'middleware' => ['auth']
], function () {

    Route::resource(
        'profile',
        ProfileController::class
    )->parameter('profile', 'user');

});

// SHARED ROUTES
Route::group([
    'middleware' => ['auth']
], function () {

    Route::resource(
        'messages',
        MessageController::class
    );

});

Auth::routes([
    'login' => false,
    'register' => false,
    'logout' => false,
]);