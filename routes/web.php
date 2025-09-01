<?php
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\ShapeController;


Route::get("kubus", [\App\Http\Controllers\MatematikaController::class, 'kubus']);
Route::post('store_kubus', [\App\Http\Controllers\MatematikaController::class, 'storeKubus'])->name('store_kubus');

Route::get("balok", [\App\Http\Controllers\MatematikaController::class, 'balok']);
Route::post('store_balok', [\App\Http\Controllers\MatematikaController::class, 'storeBalok'])->name('store_balok');

Route::get("tabung", [\App\Http\Controllers\MatematikaController::class, 'tabung']);
Route::post('store_tabung', [\App\Http\Controllers\MatematikaController::class, 'storeTabung'])->name('store_tabung');

Route::get("limas", [\App\Http\Controllers\MatematikaController::class, 'limas']);
Route::post('store_limas', [\App\Http\Controllers\MatematikaController::class, 'storeLimas'])->name('store_limas');

Route::get("bola", [\App\Http\Controllers\MatematikaController::class, 'bola']);
Route::post('store_bola', [\App\Http\Controllers\MatematikaController::class, 'storeBola'])->name('store_bola');