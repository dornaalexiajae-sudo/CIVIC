<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/map', function () {
    return view('map');
});
Route::get('/report', function () {
    return view('report');
});
Route::get('/portal', function () {
    return view('portal');
});
Route::get('/admin', function () {
    return view('admin');
});
Route::get('/tech', function () {
    return view('tech');
});
Route::get('/adminlogin', function () {
    return view('auth.adminlogin'); 
})->name('adminlogin');
Route::post('/adminlogin', function (Request $request) {

    return redirect('/admin'); 
});

Route::get('/techlogin', function () {
    return view('auth.techlogin'); 
})->name('techlogin');
Route::post('/techlogin', function (Request $request) {
    
    return redirect('/tech'); 
});
Route::get('/faq', function () {
    return view('faq');
});




