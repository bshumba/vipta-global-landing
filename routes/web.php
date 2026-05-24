<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/restricted-items', 'restricted')->name('restricted');
Route::view('/contact', 'contact')->name('contact');
Route::view('/faqs', 'faqs')->name('faqs');
Route::view('/testimonials', 'testimonials')->name('testimonials');
Route::view('/request-quote', 'request-quote')->name('request-quote');
Route::view('/submit-packing-list', 'submit-packing-list')->name('submit-packing-list');
Route::view('/success', 'thanks')->name('thanks');

Route::post('/request-quote', function () {
    return redirect()->route('thanks')->with('status', 'Your quote request has been received.');
})->name('request-quote.submit');

Route::post('/submit-packing-list', function () {
    return redirect()->route('thanks')->with('status', 'Your packing list has been received.');
})->name('submit-packing-list.submit');
