<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Website\WebsiteController;

// -------------------------
// WEBSITE ROUTES
// -------------------------
Route::controller(WebsiteController::class)->group(function () {

    // Home Page
    Route::get('/', 'home')->name('home');

    // About Us
    Route::get('/about', 'about')->name('about');

    // GST
    Route::get('/gst', 'gst')->name('gst');

    // Income Tax
    Route::get('/income-tax', 'incomeTax')->name('income-tax');

    // Allied Services
    Route::get('/allied-services', 'alliedServices')->name('allied-services');

    // Contact Page + Form Submission
    Route::get('/contact', 'contact')->name('contact.page');
    Route::post('/contact', 'submitContactForm')->name('contact.submit');

    // Registration Page
    Route::get('/registration', 'registration')->name('registration.page');
});
