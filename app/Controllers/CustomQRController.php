<?php namespace App\Controllers;

use App\Controllers\BaseController;
use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Common\EccLevel;

class CustomQRController extends BaseController
{
    public function custom_qr($data_to_encode = 'alexandria-scenario-fast-lighter.trycloudflare.com/generate-physical-token?key=MySuperStrongSecret123')
    {
        // Define custom options
        $options = new QROptions([
            'eccLevel'      => EccLevel::H, // High error correction for logo
            'outputType'    => QRCode::OUTPUT_MARKUP_SVG,
            'imageBase64'   => true,
            'imageTransparent' => true,
            'bgColor'       => '#CCCCFF', // Light blue background
            'moduleColor1'  => '#111155', // Dark blue modules
            // Path to your logo file in the public directory
            'logoFromSource' => FCPATH . 'assets/png/Icon CCB Color.png',
            'logoHeight'    => 70,
            'logoWidth'     => 70,
            'scale'         => 5,
            'quietzone'     => 10,
        ]);

        $qrcode = new QRCode($options);
        $customImageDataUri = $qrcode->render($data_to_encode);

        return view('admin/qr_code', ['qrCodeDataUri' => $customImageDataUri]);
    }
}
