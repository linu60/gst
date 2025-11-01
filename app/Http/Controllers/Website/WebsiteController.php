<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class WebsiteController extends Controller
{
    /* ---------------- HOME ---------------- */
    public function home()
    {
        return view('website.home.home')->with(['title' => 'Home']);
    }

    /* ---------------- ABOUT US ---------------- */
    public function about()
    {
        return view('website.about-us')->with(['title' => 'About Us']);
    }

    /* ---------------- SERVICES ---------------- */
    public function gst()
    {
        return view('website.gst')->with(['title' => 'GST']);
    }

    public function incomeTax()
    {
        // ⚠️ You must create this file:
        // resources/views/website/income-tax.blade.php
        return view('website.income-tax')->with(['title' => 'Income Tax']);
    }

    public function alliedServices()
    {
        return view('website.allied-services')->with(['title' => 'Allied Services']);
    }

    /* ---------------- CONTACT ---------------- */
    public function contact()
    {
        return view('website.contact-us')->with(['title' => 'Contact Us']);
    }
    /* ---------------- REGISTRATION ---------------- */
    public function registration()
    {
        return view('website.registration')->with(['title' => 'Registration']);
    }

    /* ---------------- DOCUMENTS ---------------- */

}
