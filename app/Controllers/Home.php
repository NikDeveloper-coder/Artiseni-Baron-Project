<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('main');
    }

    public function packageBooking(): string
    {

        return view('Discovery/packageBooking');

    }
}
