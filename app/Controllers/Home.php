<?php

namespace App\Controllers;
use App\Models\PackageModel;
use App\Models\CardDetailsModel;
use App\Models\CardSettingModel;
use App\Models\SocialMediaModel;
use App\Models\CarouselImageModel;
use App\Models\DescriptionModel;
use App\Models\NavbarHeaderModel;
use App\Models\NavbarItemModel;

class Home extends BaseController
{
    public function index(): string
    {
        $carouselModel = new CarouselImageModel();
        $socialMediaModel = new SocialMediaModel();
        $card_details_model = new CardDetailsModel();
        $card_settings_model = new CardSettingModel();
        $headerModel = new NavbarHeaderModel();
        $itemModel   = new NavbarItemModel();
        $descriptionModel = new DescriptionModel();

        $cards = $card_details_model->where('is_active', 1)->findAll();
        $settings = $card_settings_model->find(1);

        $social_media = $socialMediaModel->findAll();
        $social_media['social_media'] = $social_media;


        $header = $headerModel->find(1);
        if (!$header) {
            $header = [
                'brand_title' => 'Cuti Cuti Baron',
                'logo_url'    => null,
                'video_url'   => null,
            ];
        }

        $navItems = $itemModel
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $carouselItems = $carouselModel
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $description = $descriptionModel->where('id', 1)->first();

        return view('main', ['cards' => $cards, 'settings' => $settings, 'social_media' => $social_media, 'carouselItems' => $carouselItems, 'header' => $header, 'navItems' => $navItems, 'description' => $description]);

    }

    public function packageBooking(): string
    {
        $packageModel = new PackageModel();
        $data['packages'] = $packageModel->where('status', 'Approved')->findAll();
        return view('Discovery/packageBooking', $data);

    }
}
