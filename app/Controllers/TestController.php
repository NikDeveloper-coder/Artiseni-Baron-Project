<?php

namespace App\Controllers;

class TestController extends BaseController
{
    public function index(): string
    {
        return view('admin/admin_new');
    }

}
