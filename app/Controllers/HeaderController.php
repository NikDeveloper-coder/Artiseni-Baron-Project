<?php

namespace App\Controllers;
use App\Models\HeaderModel;

Class HeaderController extends BaseController
{
    public function index()
    {
        $headerModel = new HeaderModel();
        $headers = $headerModel->findAll();

        return view('admin/content/header_edit', ['headers' => $headers]);
    }

}