<?php

use AppLogger\Logger\Models\Log;

Route::get('/logs/all', function () {
    return Log::all();
});

Route::get('/logs/name/{name}', function ($name) {
    return Log::where('name', $name)->get();
});

Route::post('/logs/create', function () {
    $log = new Log();
    $log->fill(post());
    $log->save();
    return $log;
});
