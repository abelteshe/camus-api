<?php

use App\Http\Controllers\DepartmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->name('v1.')->middleware('throttle:60,1')->group(function (): void {
    Route::apiResource('departments', DepartmentController::class)->whereNumber('department');
});
