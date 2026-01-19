<?php

namespace App\Controllers;
use App\Models\PackageModel;
use App\Models\CardDetailsModel;
use App\Models\CardSettingModel;
use App\Models\SocialMediaModel;

class Home extends BaseController
{
    public function index(): string
    {
        $socialMediaModel = new SocialMediaModel();
        $card_details_model = new CardDetailsModel();
        $card_settings_model = new CardSettingModel();

        $cards = $card_details_model->where('is_active', 1)->findAll();
        $settings = $card_settings_model->find(1);

        $social_media = $socialMediaModel->findAll();
        $social_media['social_media'] = $social_media;

        return view('main', ['cards' => $cards, 'settings' => $settings, 'social_media' => $social_media]);

    }

    public function packageBooking(): string
    {
        $packageModel = new PackageModel();
        $data['packages'] = $packageModel->where('status', 'Approved')->findAll();
        return view('Discovery/packageBooking', $data);

    }
}
