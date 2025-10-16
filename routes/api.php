<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ComproUserController,
    ComproRoleController,
    ComproModulController,
    ComproRolePermissionController,
    ComproUserPermissionController
};


Route::apiResource('compro-user', ComproUserController::class);
Route::apiResource('compro-role', ComproRoleController::class);
Route::apiResource('compro-moduls', ComproModulController::class);
Route::apiResource('compro-role-permissions', ComproRolePermissionController::class);
Route::apiResource('compro-user-permissions', ComproUserPermissionController::class);

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
