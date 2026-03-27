<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\ProducteurController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/

Route::post('/auth/signup', [AuthController::class, 'inscription']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('login', [AuthController::class, 'get_login'])->name('login');


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/categorire/index', [OrganisationController::class, 'index']);
    Route::get('/organisation/list_for-form', [OrganisationController::class, 'list_for_form']);
    Route::post('/categorire/store', [OrganisationController::class, 'store']);
    Route::post('/categorire/update/{id}', [OrganisationController::class, 'update']);
    Route::get('/categorire/delete/{id}', [OrganisationController::class, 'destroy']);


    /*--------------  PRODUIT -------------*/
    Route::get('/produit/index', [ProduitController::class, 'index']);

    Route::post('/produit/store', [ProduitController::class, 'store']);
    Route::get('/produit/edit/{id}', [ProduitController::class, 'edit']);
    Route::post('/produit/update/{id}', [ProduitController::class, 'update']);
    Route::get('/produit/delete/{id}', [ProduitController::class, 'destroy']);

    /*--------------  PRODUCTEUR -------------*/
    Route::get('/producteur/index', [ProducteurController::class, 'index']);

    Route::post('/producteur/store', [ProducteurController::class, 'store']);
    Route::get('/producteur/edit/{id}', [ProducteurController::class, 'edit']);
    Route::post('/producteur/update/{id}', [ProducteurController::class, 'update']);
    Route::get('/producteur/desable/{id}', [ProducteurController::class, 'desable']);

    /*--------------  ORGANISATION -------------*/
    Route::get('/organisation/index', [OrganisationController::class, 'index']);
    Route::post('/organisation/store', [OrganisationController::class, 'store']);
    Route::get('/organisation/edit/{id}', [OrganisationController::class, 'edit']);
    Route::post('/organisation/update/{id}', [OrganisationController::class, 'update']);
    Route::get('/organisation/delete/{id}', [OrganisationController::class, 'destroy']);

    /*--------------  CLIENT -------------*/
    Route::apiResource('customer', CustomerController::class);

    /*--------------  ORDER -------------*/
    Route::apiResource('order', OrderController::class);
    Route::get('/order/detail/{id}', [OrderController::class, 'detail_vente']);

    Route::get('get-reports', [ReportController::class, 'index']);
    Route::get('/generate-pdf', [ReportController::class, 'generatePDF']);

    /* -------------- LOGOUT --------------*/
    Route::post('auth-logout', [AuthController::class, 'logout']);



});

