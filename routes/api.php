<?php

use App\Models\BrgyModel;
use App\Models\CityMunModel;
use App\Models\PostalCodeModel;
use App\Models\ProvinceModel;
use App\Models\Region;
use App\Models\RegionModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/regions', function () {
    $regions = RegionModel::get();
    return response()->json($regions);
});

Route::get('/province/{code}', function ($code) {
    $provinces = ProvinceModel::where('regCode', $code)->get();
    return response()->json($provinces);
});

Route::get('/citymun/{code}', function ($code) {
    $citymuns = CityMunModel::where('provCode', $code)->get();
    return response()->json($citymuns);
});

Route::get('/brgy/{code}', function ($code) {
    $brgys = BrgyModel::where('citymunCode', $code)->get();
    return response()->json($brgys);
});

Route::get('/postal/{code}', function ($code) {
    $postal = PostalCodeModel::where('postal_citymunCode', $code)->first();
    return response()->json($postal);
});
