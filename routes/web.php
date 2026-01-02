<?php

use App\Http\Controllers\Web\HotelPageController;

Route::get('/', [HotelPageController::class, 'hotels']);
Route::get('/hotels/{id}/rooms', [HotelPageController::class, 'rooms']);
