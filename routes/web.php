<?php

use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('chat');
});

Route::post('/send', function (Request $request) {
    event(new MessageSent($request->message));
    return response()->json(['status' => 'ok']);
});
