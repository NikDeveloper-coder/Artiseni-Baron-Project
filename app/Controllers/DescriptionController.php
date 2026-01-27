<?php

namespace App\Controllers;

use App\Models\DescriptionModel;

class DescriptionController extends BaseController
{
    public function index()
    {
        $descriptionModel = new DescriptionModel();

        $data = $descriptionModel->where('id', 1)->first();

        return view('admin/content/description_edit', ['data' => $data]);
    }

    public function save()
    {

        $descriptionModel = new DescriptionModel;

        $section_id = $this->request->getPost('section_id');
        $title = $this->request->getPost('title');
        $description = $this->request->getPost('description');
        $title_color = $this->request->getPost('title_color');
        $text_color = $this->request->getPost('text_color');
        $background_color = $this->request->getPost('section_bg');

        $data = [
            'title' => $title,
            'description' => $description,
            'title_color' => $title_color,
            'text_color' => $text_color,
            'background_color' => $background_color,
        ];


        $row = $descriptionModel
            ->where('section_id', $section_id)
            ->first();

        if (!$row) {
            return redirect()->back()->with('error', 'Section not found.');
        }

        $descriptionModel->update($row['id'], $data);

        return redirect()->to(base_url('admin/description'))
            ->with('success', 'Description settings saved.');
    }
}
