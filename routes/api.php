<?php

use App\Http\Controllers\EuropeanNumberController;
use App\Http\Controllers\SmsController;
use Illuminate\Support\Facades\Route;

Route::get('esimplus-numbers', [EuropeanNumberController::class, 'get']);
// routes/api.php
Route::get('esimplus-sms', [SmsController::class, 'matchSms']);

Route::get('receivesmss-numbers', [EuropeanNumberController::class, 'getNumber']);
Route::post('receivesmss-sms', [SmsController::class, 'getMessages']);

Route::get('receivesmsnumber-countries',[EuropeanNumberController::class, 'getCountries']);
Route::get('receivesmsnumber-numbers',[EuropeanNumberController::class, 'getNumbers']);
Route::get('receivesmsnumber-sms', [SmsController::class, 'fetch']);

//<?php

//use App\Http\Controllers\EuropeanNumberController;
//use App\Http\Controllers\SmsController;
//use Illuminate\Support\Facades\Route;

// Route::get('esimplus-numbers', [EuropeanNumberController::class, 'get']);
// routes/api.php
// Route::get('esimplus-match-sms', [SmsController::class, 'matchSms']);

// Route::get('receive_sms-phoneNumbers', [EuropeanNumberController::class, 'getNumber']);
// Route::post('receive-sms-messages', [SmsController::class, 'getMessages']);

// Route::get('receive_sms-countries',[EuropeanNumberController::class, 'getCountries']);
// Route::get('receive_sms-numbers',[EuropeanNumberController::class, 'getNumbers']);
// Route::get('receive-sms-number-sms', [SmsController::class, 'fetch']);



