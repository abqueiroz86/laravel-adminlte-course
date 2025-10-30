<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ['breadcrumbs' => [
                                                ['label' => 'Home', 'route' => route('home')],
                                                ['label' => 'Dashboard', 'route' => ''],
                                            ]]);
})->name('home');
