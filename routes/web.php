<?php

use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[InvitationController::class,'index']);
Route::post("/guest-message",[InvitationController::class,'saveMessage']);