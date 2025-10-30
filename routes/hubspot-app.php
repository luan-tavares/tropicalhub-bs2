<?php

use App\Http\Controllers\HubspotApp\InstallController;
use Illuminate\Support\Facades\Route;

Route::get('/install', InstallController::class)->name("install");
