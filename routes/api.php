<?php

use App\Http\Controllers\Api\V1\DepartmentController;
use App\Http\Controllers\Api\V1\LecturerController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\V1\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->name('v1.')->middleware('throttle:60,1')->group(function (): void {
    // Auth
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/register', [AuthController::class, 'register']);

    // Departments
    Route::apiResource('departments', DepartmentController::class)->whereNumber('department');

    // Lecturers
    Route::apiResource('lecturers', LecturerController::class)->whereNumber('lecturer');


    // Students
    Route::apiResource('students', StudentController::class)->whereNumber('student');
    Route::patch('/students/{student}/department', [StudentController::class, 'assignDepartment'])
        ->whereNumber('student')
        ->name('students.assign-department');
});
