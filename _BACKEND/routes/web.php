<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/user', function () {
    $users = User::all();
    return response()->json($users);
});
Route::get('/user/read/{id}', function ($id) {
    $user = User::find($id);
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
    return response()->json($user);
});
Route::get('/user/create', function () {
    $users = User::create([
        'name' => 'Houng Eimery',
        'email' => 'eimeryhoung@gmail.com' . time(),
        'password' => bcrypt('password')
    ]);
    return response()->json($users);
});