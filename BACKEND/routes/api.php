<?php

use App\Models\TravelEntry;
use Illuminate\Support\Facades\Route;

Route::get('/entries', function () {
    $entries = TravelEntry::orderByDesc('date')->orderByDesc('id')->get([
        'id', 'title', 'location', 'date',
    ]);

    return response()->json($entries);
});
