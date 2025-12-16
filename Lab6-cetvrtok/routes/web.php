<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RecipeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//Route::get('/categories', [CategoryController::class, 'index']);
//Route::post('/categories', [CategoryController::class, 'store']);
//Route::get('/categories/{id}', [CategoryController::class, 'show']);
//Route::put('/categories/{id}', [CategoryController::class, 'update']);
//Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
//
//Route::get('/recipes', [RecipeController::class, 'index']);
//Route::post('/recipes', [RecipeController::class, 'store']);
//Route::get('/recipes/{id}', [RecipeController::class, 'show']);
//Route::put('/recipes/{id}', [RecipeController::class, 'update']);
//Route::delete('/recipes/{id}', [RecipeController::class, 'destroy']);
