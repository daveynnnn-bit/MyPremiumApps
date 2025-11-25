<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index()
    {
        return view('front/index');
    }

    public function contact()
    {
        return view('front/contact');
    }

    public function bayar()
    {
        return view('front/bayar');
    }

    public function shop()
    {
        return view('front/shop');
    }

    public function productDetails()
    {
        return view('front/product-details');
    }
}
