<?php

use App\Http\Controllers\CraftController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\RecipeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/recipes');

Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');
Route::post('/craft', [CraftController::class, 'store'])->name('craft.store');
Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::post('/player', function (Request $request) {
    session(['player_id' => (int) $request->input('player_id')]);
    return back();
})->name('player.switch');
