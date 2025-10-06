<?php

namespace App\Controllers;
use App\Models\PackageModel;

class PackageController extends BaseController
{
    public function create()
    {
        return view('package/add');
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'vendor_id' => 'required|numeric',
            'package_name' => 'required',
            'description' => 'required',
            'price_per_person' => 'required|numeric',
        ]);

        if(!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $packageModel = new PackageModel();

        // Upload package image
        $packageImage = $this->request->getFile('image_url');
        $packageImageName = $packageImage->getRandomName();
        $packageImage->move('uploads/packages/', $packageImageName);

        $packageModel->insert([
            'vendor_id' => $this->request->getPost('vendor_id'),
            'package_name' => $this->request->getPost('package_name'),
            'description' => $this->request->getPost('description'),
            'price_per_person' => $this->request->getPost('price_per_person'),
            'image_url' => $packageImageName,
            'status' => 'pending_approval',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/package/create')->with('success', 'Package submitted for approval!');
    }
}
