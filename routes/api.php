<?php

use App\Http\Controllers\api\contact\ContactController;
use App\Http\Controllers\api\plan\PlanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/add-contact-data',[ContactController::class,'addContact']);
Route::post('/add-plan-data',[PlanController::class,'addPlan']);