<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\AuthController;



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
Route::get('companies', [CompanyController::class,'index']);
Route::get('companies/{company}', [CompanyController::class,'show']);
Route::get('employees/{employee}', [EmployeeController::class,'show']);
Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function ()  {
    Route::post('/logout', [AuthController::class,'logout']);
     Route::apiResource('companies', CompanyController::class)->except(['index','show']);
    Route::apiResource('employees', EmployeeController::class)->except(['index','show']);
    Route::apiResource('projects', ProjectController::class)->except(['index','show']);
});
