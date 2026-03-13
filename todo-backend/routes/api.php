<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Models\User;
use App\Models\Task;

/*

*/
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    
    // Logout (Needs token)
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
});

/*

*/
Route::middleware('auth:sanctum')->prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);           // GET /api/tasks
    Route::post('/', [TaskController::class, 'store']);         // POST /api/tasks
    Route::put('/{task}', [TaskController::class, 'update']);    // PUT /api/tasks/{id}
    Route::delete('/{task}', [TaskController::class, 'destroy']); // DELETE /api/tasks/{id}
    Route::delete('/history/clear', [TaskController::class, 'clearHistory']);
});

/*

*/
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // Get All Users
    Route::get('/users', function () {
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'Forbidden: Admins only'], 403);
        }
        return User::all();
    });

    // Get All Tasks
    Route::get('/tasks', function () {
        if (!auth()->user()->is_admin) {
            return response()->json(['message' => 'Forbidden: Admins only'], 403);
        }
        return Task::all();
    });

});