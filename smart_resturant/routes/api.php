<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\MenuController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\ReservationController;
use App\Http\Controllers\API\ReviewController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\CommentController;

use App\Http\Controllers\API\TeamController;
use App\Http\Controllers\API\SubscriberController;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/menu',[MenuController::class,'index']);
Route::get('/menu/{id}',[MenuController::class,'show']);

Route::post('/orders',[OrderController::class,'store']);
Route::post('/reservations',[ReservationController::class,'store']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/user/orders',[OrderController::class,'userOrders']);
    Route::get('/user/reservations',[ReservationController::class,'userReservations']);
});

Route::middleware(['auth:sanctum','admin'])->prefix('admin')->group(function(){
    Route::apiResource('meals',\App\Http\Controllers\API\Admin\MealController::class);
    Route::get('reservations',[\App\Http\Controllers\API\Admin\ReservationAdminController::class,'index']);
    Route::post('orders/{id}/status',[\App\Http\Controllers\API\Admin\OrderAdminController::class,'updateStatus']);
});

Route::get('/menus', [MenuController::class, 'index']);
Route::post('/menus', [MenuController::class, 'store']);
Route::put('/menus/{id}', [MenuController::class, 'update']);
Route::delete('/menus/{id}', [MenuController::class, 'destroy']);




// إضافة تقييم جديد
Route::post('/ratings', [ReviewController::class, 'store']);

// جلب جميع التقييمات لوجبة معينة
Route::get('/menus/{menu_id}/reviews', [ReviewController::class, 'index']);

Route::post('/contact', [ContactController::class, 'store']);

Route::get('/contacts', [ContactController::class, 'index']);



Route::apiResource('news', NewsController::class);



Route::apiResource('teams', TeamController::class);
Route::apiResource('subscribers', SubscriberController::class)->only(['index', 'store', 'destroy']);




Route::get('/comments', [CommentController::class, 'index']);
Route::post('/comments', [CommentController::class, 'store']);
