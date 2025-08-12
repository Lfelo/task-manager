<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Public Routes
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        $user = Auth::user();
        $token = $user->createToken('api-token')->plainTextToken;
        
        return response()->json([
            'token' => $token,
            'user' => $user->only('id', 'name', 'email'),
        ]);
    }

    return response()->json(['error' => 'Unauthorized'], 401);
})->middleware('throttle:5,1');

// Protected Routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Task API Routes
    Route::apiResource('tasks', TaskController::class)->only([
        'index', 'store', 'show', 'update', 'destroy'
    ]);

    // Logout
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    });
});