<?php

namespace App\Controllers;
use App\Models\ContentModel;

class ContentController extends BaseController
{
    public function index()
    {

        return view('admin/cms');
    }

    public function media(){

        return view('admin/media');

    }

}



