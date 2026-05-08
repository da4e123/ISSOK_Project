<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WorkLogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Route::middleware('auth:sanctum')->group(function () {
//
//    Route::get('/work-logs', [WorkLogController::class, 'index']);
//    Route::post('/work-logs', [WorkLogController::class, 'store']);
//    Route::get('/work-logs/{workLog}', [WorkLogController::class, 'show']);
//    Route::put('/work-logs/{workLog}', [WorkLogController::class, 'update']);
//    Route::delete('/work-logs/{workLog}', [WorkLogController::class, 'destroy']);
//
//    Route::post('/work-logs/{workLog}/approve', [WorkLogController::class, 'approve']);
//    Route::post('/work-logs/{workLog}/reject', [WorkLogController::class, 'reject']);
//});
Route::prefix('work-log')->group(function () {
    Route::get('/', [WorkLogController::class, 'index']);
    Route::post('/', [WorkLogController::class, 'store']);
    Route::get('/{workLog}', [WorkLogController::class, 'show']);
    Route::put('/{workLog}', [WorkLogController::class, 'update']);
    Route::delete('/{workLog}', [WorkLogController::class, 'destroy']);

    Route::post('/{workLog}/approve', [WorkLogController::class, 'approve']);
    Route::post('/{workLog}/reject', [WorkLogController::class, 'reject']);
});

Route::prefix('reports')->group(function () {

    Route::get('/hours-per-user', [ReportController::class, 'hoursPerUser']);
    Route::get('/hours-per-project', [ReportController::class, 'hoursPerProject']);
    Route::get('/monthly', [ReportController::class, 'monthlyReport']);
    Route::get('/status', [ReportController::class, 'statusDistribution']);

});

Route::prefix('projects')->group(function () {
    Route::get('stats', [ProjectController::class, 'stats']);
    Route::get('{project}/summary', [ProjectController::class, 'summary']);
    Route::post('{project}/users', [ProjectController::class, 'addUserToProject']);
    Route::delete('{project}/users/{user}', [ProjectController::class, 'removeUserFromProject']);
    Route::get('/', [ProjectController::class, 'index']);
    Route::get('/{project}', [ProjectController::class, 'show']);
    Route::post('/', [ProjectController::class, 'store']);
    Route::put('/{project}', [ProjectController::class, 'update']);
    Route::delete('/{project}', [ProjectController::class, 'destroy']);

});

Route::prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'summary']);
    Route::get('/users', [DashboardController::class, 'topUsers']);
    Route::get('/projects', [DashboardController::class, 'topProjects']);
});

//
//
//Route::prefix('auth')->group(function () {
//
//    Route::post('/register', [AuthController::class, 'register']);
//    Route::post('/login', [AuthController::class, 'login']);
//
//    Route::middleware('auth:sanctum')->group(function () {
////        Route::get('/me', [AuthController::class, 'me']);
//        Route::post('/logout', [AuthController::class, 'logout']);
//    });
//
//});
//
//Route::middleware('auth:sanctum')->group(function () {
//
//    Route::apiResource('work-logs', WorkLogController::class);
//
//    Route::post('work-logs/{workLog}/approve', [WorkLogController::class, 'approve']);
//    Route::post('work-logs/{workLog}/reject', [WorkLogController::class, 'reject']);
//
//    Route::prefix('reports')->group(function () {
//        Route::get('/monthly', [ReportController::class, 'monthlyReport']);
//    });
//
//});
