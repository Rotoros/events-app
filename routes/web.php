<?php

use Illuminate\Support\Facades\Route;
use App\Models\Event;

Route::get('/', function () {

    $events = Event::all();

    return view('events', compact('events'));
});