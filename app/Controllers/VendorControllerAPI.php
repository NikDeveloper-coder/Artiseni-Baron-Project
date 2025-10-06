<?php

namespace App\Controllers;
use App\Models\VendorModel;
use App\Models\PackageModel;

class VendorControllerAPI extends BaseController
{
    protected $vendorModel;
    protected $packageModel;

    public function __construct()
    {
        $this->vendorModel = new VendorModel();
        $this->packageModel = new PackageModel();
    }

    /**
     * Add package via JSON (Postman)
     * POST JSON example:
     * {
     *   "vendor_id": 1,
     *   "package_name": "Beach Tour",
     *   "package_description": "Full day beach package",
     *   "price_per_person": 120,
     *   "image_url": "https://picsum.photos/200"
     * }
     */
    public function addPackageJson()
    {
        $request = $this->request->getJSON(true);

        // Check vendor_id
        $vendorId = $request['vendor_id'] ?? null;
        if (!$vendorId) {
            return $this->response->setStatusCode(400)
                                  ->setJSON([
                                      'status' => 400,
                                      'error' => 400,
                                      'messages' => ['error' => 'vendor_id is required (session or POST)']
                                  ]);
        }

        // Validate required fields
        $required = ['package_name', 'package_description', 'price_per_person', 'image_url'];
        foreach ($required as $field) {
            if (empty($request[$field])) {
                return $this->response->setStatusCode(400)
                                      ->setJSON([
                                          'status' => 400,
                                          'error' => 400,
                                          'messages' => ['error' => "$field is required"]
                                      ]);
            }
        }

        // Save image from URL
        $imageUrl = $request['image_url'];
        $imageDir = WRITEPATH . 'uploads/packages/';
        if (!is_dir($imageDir)) {
            mkdir($imageDir, 0755, true);
        }
        $imageName = time() . '_' . basename($imageUrl);
        $imagePath = $imageDir . $imageName;

        try {
            file_put_contents($imagePath, file_get_contents($imageUrl));
        } catch (\Exception $e) {
            return $this->response->setStatusCode(400)
                                  ->setJSON([
                                      'status' => 400,
                                      'error' => 400,
                                      'messages' => ['error' => 'Failed to download image: ' . $e->getMessage()]
                                  ]);
        }

        // Insert package
        $packageId = $this->packageModel->insert([
            'vendor_id' => $vendorId,
            'package_name' => $request['package_name'],
            'description' => $request['package_description'],
            'price_per_person' => $request['price_per_person'],
            'image_url' => $imageName,
            'status' => 'pending_approval',
            'created_at' => date('Y-m-d H:i:s')
        ], true);

        return $this->response->setStatusCode(201)
                              ->setJSON([
                                  'status' => 201,
                                  'message' => 'Package added successfully',
                                  'package_id' => $packageId
                              ]);
    }
}
