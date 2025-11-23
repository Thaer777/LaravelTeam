<?php

use App\Http\Controllers\AmenitieController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\ProfileOfUserController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/user/register',[UserController::class,'registerNewUser']);//register a new user
Route::post('/user/login',[UserController::class,'logInUser']);//log in user
Route::middleware('auth:sanctum')->group(function () {
Route::post('/user/Profile',[ProfileOfUserController::class,'createProfileOfUser']);//create profile of user
Route::post('/user/logout',[UserController::class,'logOut']);//log out user
Route::get('/amenities',[AmenitieController::class,'showAllAmenities']);//show all amenities
Route::post('/apartment/create',[ApartmentController::class,'createNewApartment']);//create new apartment
Route::get('/apartments/allApartment',[ApartmentController::class,'showAllApartments']);//show all apartments
});
