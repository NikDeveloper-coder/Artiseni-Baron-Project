<?php

namespace App\Controllers;
use App\Models\SocialMediaModel;

class SocialMediaController extends BaseController
{

    public function media_edit(): string
    {
        $socialMediaModel = new SocialMediaModel();
        $data['social'] = $socialMediaModel->find(6);
        return view('admin/content/social_media_edit');
    }

    public function save_media()
    {
        $socialMediaModel = new SocialMediaModel();

        $facebook = $this->request->getPost('facebook');
        $instagram = $this->request->getPost('instagram');
        $tiktok = $this->request->getPost('tiktok');
        $youtube = $this->request->getPost('youtube');
        $whatsapp = $this->request->getPost('whatsapp');
        $email = $this->request->getPost('email');

        $data = [
            'facebook' => $facebook,
            'instagram' => $instagram,
            'tiktok' => $tiktok,
            'youtube' => $youtube,
            'whatsapp' => $whatsapp,
            'email' => $email
        ];

        $socialMediaModel->update(6, $data);

        return redirect()->to('/admin/media')->with('success', 'Social media links saved successfully.');
    }

}
