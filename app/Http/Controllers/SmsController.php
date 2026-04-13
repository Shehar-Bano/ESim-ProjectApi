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
  public function getNumbers(Request $request)
  {
    $query = Number::query();

    if ($request->filled('url')) {

        // https://receive-sms-number.com/number/ca
        $path = parse_url($request->url, PHP_URL_PATH);
        // /number/ca

        $segments = explode('/', trim($path, '/'));
        $countryCode = end($segments); // ca

        $query->where('country', 'LIKE', "%/{$countryCode}/%");
    }

    return response()->json([
        'success' => true,
        'data' => $query->get(),
    ]);
}



    //  public function getNumbers(){
    //     $numbers = Number::get();
    //     return response()->json([
    //         'success' => true,
    //         'data' => $numbers,
    //     ]);
    // }
}
