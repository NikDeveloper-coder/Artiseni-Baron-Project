<?php

namespace App\Controllers;
use App\Models\PageModel;

class Builder extends BaseController
{
    public function editor()
    {
        return view('builder/editor');
    }

    public function save()
    {
        $model = new PageModel();

        $title = $this->request->getPost('title');
        $layout = $this->request->getPost('layout');

        // Update or insert (for demo we just insert)
        $model->insert([
            'title' => $title,
            'layout_json' => $layout
        ]);

        return redirect()->to('/builder/editor');
    }

    public function view()
    {
        $model = new PageModel();

        return view('page');
    }
}
