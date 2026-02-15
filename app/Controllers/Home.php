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
use App\Models\VendorModel;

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
        $vendorModel = new VendorModel();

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

        $vendor = $vendorModel->select('vendor_name')->where('status', 'verified')->findAll();

        return view('main', ['cards' => $cards, 'settings' => $settings, 'social_media' => $social_media, 'carouselItems' => $carouselItems, 'header' => $header, 'navItems' => $navItems, 'description' => $description, 'vendor' => $vendor]);
    }

    public function packageBooking($name_vendor): string
    {
        $packageModel = new PackageModel();
        $vendorModel  = new VendorModel();

        $vendor = $vendorModel
            ->select('vendor_id')         
            ->where('status', 'verified')
            ->where('vendor_name', $name_vendor)
            ->first();

        if (!$vendor) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Vendor not found');
        }

        $data['vendor'] = $vendor;

        $data['packages'] = $packageModel
            ->where('status', 'Approved')
            ->where('vendor_id', $vendor['vendor_id'])  
            ->findAll();

        return view('Discovery/packageBooking', $data);
    }



    public function detail(): string
    {

        $packageModel = new PackageModel();
        $carouselModel = new CarouselImageModel();
        $socialMediaModel = new SocialMediaModel();
        $card_details_model = new CardDetailsModel();
        $card_settings_model = new CardSettingModel();
        $headerModel = new NavbarHeaderModel();
        $itemModel   = new NavbarItemModel();
        $descriptionModel = new DescriptionModel();
        $vendorModel = new VendorModel();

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

        $vendor = $vendorModel->select('vendor_name')->where('status', 'verified')->first();

        $data['cards'] = $cards;
        $data['settings'] = $settings;
        $data['social_media'] = $social_media;
        $data['carouselItems'] = $carouselItems;
        $data['header'] = $header;
        $data['navItems'] = $navItems;
        $data['description'] = $description;
        $data['vendor'] = $vendor;
        $data['packages'] = $packageModel->where('status', 'Approved')->findAll();

        return view('Discovery/package_details', $data);
    }
}
