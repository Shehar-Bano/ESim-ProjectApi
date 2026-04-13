<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\EuropeanNumber;
use App\Models\Number;
use App\Models\PhoneNumber;
use Illuminate\Http\Request;


class EuropeanNumberController extends Controller
{
    public function get()
    {
        $numbers = EuropeanNumber::all();

        return response()->json([
            'success' => true,
            'count' => $numbers->count(),
            'data' => $numbers,
        ]);
    }

    public function getNumber()
    {
        $numbers = PhoneNumber::all();

        return response()->json([
            'success' => true,
            'count' => $numbers->count(),
            'data' => $numbers,
        ]);
    }
    public function getCountries(){
        $countries = Country::get();
        return response()->json([
            'success' => true,
            'data' => $countries,
        ]);
    }
    public function getNumbers(Request $request){
        $numbers = Number::get();
        return response()->json([
            'success' => true,
            'data' => $numbers,
        ]);
    }
}
