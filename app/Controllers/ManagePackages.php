use App\Models\PackageModel;
use App\Models\VendorModel;

public function packageBooking($slug = null): string
{
    $packageModel = new PackageModel();

    // If no slug, show all approved packages (optional)
    if ($slug === null) {
        $data['packages'] = $packageModel->where('status', 'Approved')->findAll();
        return view('Discovery/packageBooking', $data);
    }

    // Find vendor by slug
    $vendorModel = new VendorModel();
    $vendor = $vendorModel->where('slug', $slug)->where('status', 'approved')->first();

    if (!$vendor) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // Get only packages for that vendor
    $data['vendor'] = $vendor;
    $data['packages'] = $packageModel
        ->where('status', 'Approved')
        ->where('vendor_id', $vendor['id'])
        ->findAll();

    return view('Discovery/packageBooking', $data);
}
