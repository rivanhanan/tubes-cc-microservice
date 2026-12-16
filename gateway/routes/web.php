<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

$normalizeUrl = fn (string $url): string => str_starts_with($url, 'http://') || str_starts_with($url, 'https://')
    ? rtrim($url, '/')
    : 'http://' . rtrim($url, '/');

$authUrl = $normalizeUrl(env('AUTH_SERVICE_URL', 'http://auth-service:8000'));
$projectUrl = $normalizeUrl(env('PROJECT_SERVICE_URL', 'http://project-service:8000'));

/*
|--------------------------------------------------------------------------
| FRONTEND PAGES
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome');
Route::view('/login-page', 'login');
Route::view('/register-page', 'register');
Route::view('/dashboard', 'dashboard');
Route::view('/dashboard-user', 'dashboard-user');
Route::view('/categories-page', 'categories');
Route::view('/menus-page', 'menus');
Route::view('/recipes-page', 'recipes');
Route::view('/orders-page', 'orders');

/*
|--------------------------------------------------------------------------
| AUTH SERVICE
|--------------------------------------------------------------------------
*/

Route::post('/login', function (Request $request) use ($authUrl) {
    return Http::acceptJson()
        ->post("$authUrl/api/login", $request->all())
        ->json();
});

Route::post('/register', function (Request $request) use ($authUrl) {
    return Http::acceptJson()
        ->post("$authUrl/api/register", $request->all())
        ->json();
});

/*
|--------------------------------------------------------------------------
| PROJECT SERVICE - CATEGORIES
|--------------------------------------------------------------------------
*/

Route::get('/project/categories', function () use ($projectUrl) {
    return Http::get("$projectUrl/api/categories")->json();
});

Route::post('/project/categories', function (Request $request) use ($projectUrl) {
    return Http::acceptJson()
        ->post("$projectUrl/api/categories", $request->all())
        ->json();
});

Route::put('/project/categories/{id}', function (Request $request, $id) use ($projectUrl) {
    return Http::acceptJson()
        ->put("$projectUrl/api/categories/$id", $request->all())
        ->json();
});

Route::delete('/project/categories/{id}', function ($id) use ($projectUrl) {
    return Http::delete("$projectUrl/api/categories/$id")->json();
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

/*
|--------------------------------------------------------------------------
| PROJECT SERVICE - ORDERS & REVIEWS
|--------------------------------------------------------------------------
*/

Route::get('/project/orders', function (Request $request) use ($projectUrl) {
    return Http::get("$projectUrl/api/orders", $request->query())->json();
});

Route::post('/project/orders', function (Request $request) use ($projectUrl) {
    $response = Http::acceptJson()->post("$projectUrl/api/orders", $request->all());
    return response()->json($response->json(), $response->status());
});

Route::put('/project/orders/{id}', function (Request $request, $id) use ($projectUrl) {
    $response = Http::acceptJson()->put("$projectUrl/api/orders/$id", $request->all());
    return response()->json($response->json(), $response->status());
});

Route::get('/project/reviews', function (Request $request) use ($projectUrl) {
    return Http::get("$projectUrl/api/reviews", $request->query())->json();
});

Route::post('/project/reviews', function (Request $request) use ($projectUrl) {
    $response = Http::acceptJson()->post("$projectUrl/api/reviews", $request->all());
    return response()->json($response->json(), $response->status());
});
