<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->get('/status', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});
