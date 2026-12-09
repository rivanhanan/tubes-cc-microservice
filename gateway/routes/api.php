<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

$normalizeUrl = fn (string $url): string => str_starts_with($url, 'http://') || str_starts_with($url, 'https://')
    ? rtrim($url, '/')
    : 'http://' . rtrim($url, '/');

$projectUrl = $normalizeUrl(env('PROJECT_SERVICE_URL', 'http://project-service:8000'));

/*
|--------------------------------------------------------------------------
| PROJECT SERVICE - CATEGORIES
|--------------------------------------------------------------------------
*/

Route::get('/project/categories', function () use ($projectUrl) {
    return Http::get("$projectUrl/api/categories")->json();
});

/*
|--------------------------------------------------------------------------
| PROJECT SERVICE - MENUS
|--------------------------------------------------------------------------
*/

Route::get('/project/menus', function () use ($projectUrl) {
    return Http::get("$projectUrl/api/menus")->json();
});

Route::post('/project/menus', function (Request $request) use ($projectUrl) {
    return Http::acceptJson()
        ->post("$projectUrl/api/menus", $request->all())
        ->json();
});

Route::put('/project/menus/{id}', function (Request $request, $id) use ($projectUrl) {
    return Http::acceptJson()
        ->put("$projectUrl/api/menus/$id", $request->all())
        ->json();
});

Route::delete('/project/menus/{id}', function ($id) use ($projectUrl) {
    return Http::delete("$projectUrl/api/menus/$id")->json();
});

/*
|--------------------------------------------------------------------------
| PROJECT SERVICE - RECIPES
|--------------------------------------------------------------------------
*/

Route::get('/project/recipes', function () use ($projectUrl) {
    return Http::get("$projectUrl/api/recipes")->json();
});

Route::post('/project/recipes', function (Request $request) use ($projectUrl) {
    return Http::acceptJson()
        ->post("$projectUrl/api/recipes", $request->all())
        ->json();
});

Route::put('/project/recipes/{id}', function (Request $request, $id) use ($projectUrl) {
    return Http::acceptJson()
        ->put("$projectUrl/api/recipes/$id", $request->all())
        ->json();
});

Route::delete('/project/recipes/{id}', function ($id) use ($projectUrl) {
    return Http::delete("$projectUrl/api/recipes/$id")->json();
});
