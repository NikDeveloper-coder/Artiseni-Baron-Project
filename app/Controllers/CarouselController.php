<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CarouselImageModel;

class CarouselController extends BaseController
{
    public function index()
    {
        $model = new CarouselImageModel();

        $items = $model->orderBy('sort_order', 'ASC')
                       ->orderBy('id', 'ASC')
                       ->findAll();

        return view('admin/content/carousel_editor', [
            'items' => $items
        ]);
    }


    public function upload()
    {
        $model = new CarouselImageModel();

        $file = $this->request->getFile('image');
        $alt  = trim((string) $this->request->getPost('alt_text'));
        $isActive = (int) ($this->request->getPost('is_active') ?? 1);

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Please choose a valid image file.');
        }

        // Validate MIME + size (2MB)
        $mime = $file->getMimeType();
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mime, $allowed, true)) {
            return redirect()->back()->with('error', 'Image must be JPG, PNG, or WebP.');
        }

        if ($file->getSizeByUnit('mb') > 10) {
            return redirect()->back()->with('error', 'Image max size is 10MB.');
        }

        // Ensure upload dir exists
        $uploadDir = FCPATH . 'uploads/carousel';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        // Create safe filename
        $ext = $file->getClientExtension();
        $newName = 'carousel_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;

        // Move file
        if (!$file->move($uploadDir, $newName)) {
            return redirect()->back()->with('error', 'Failed to upload image. Try again.');
        }

        $publicUrl = base_url('uploads/carousel/' . $newName);

        // Next sort order = max + 1
        $maxRow = $model->selectMax('sort_order', 'max_sort')->first();
        $nextSort = (int)($maxRow['max_sort'] ?? 0) + 1;

        $model->insert([
            'image_url'  => $publicUrl,
            'alt_text'   => $alt,
            'is_active'  => $isActive,
            'sort_order' => $nextSort,
        ]);

        return redirect()->to(base_url('admin/carousel'))
                         ->with('success', 'Carousel image uploaded.');
    }

    public function delete($id = null)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return redirect()->back()->with('error', 'Invalid item.');
        }

        $model = new CarouselImageModel();
        $row = $model->find($id);

        if (!$row) {
            return redirect()->back()->with('error', 'Item not found.');
        }

        $url = (string)($row['image_url'] ?? '');
        $path = parse_url($url, PHP_URL_PATH); 
        if ($path) {
            $full = FCPATH . ltrim($path, '/');
            $safeBase = realpath(FCPATH . 'uploads/carousel');
            $realFull = realpath($full);

            if ($safeBase && $realFull && str_starts_with($realFull, $safeBase) && is_file($realFull)) {
                @unlink($realFull);
            }
        }

        $model->delete($id);

        $this->repackSortOrder();

        return redirect()->to(base_url('admin/carousel'))
                         ->with('success', 'Carousel image deleted.');
    }


    public function reorder()
    {
        $model = new CarouselImageModel();

        $json = (string) $this->request->getPost('order_json');
        if ($json === '') {
            return redirect()->back()->with('error', 'Order data is missing.');
        }

        $order = json_decode($json, true);

        if (!is_array($order) || empty($order)) {
            return redirect()->back()->with('error', 'Invalid order format.');
        }

        // Update sort_order in a loop
        $pos = 1;
        foreach ($order as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $model->update($id, ['sort_order' => $pos]);
                $pos++;
            }
        }

        return redirect()->to(base_url('admin/carousel'))
                         ->with('success', 'Carousel order updated.');
    }


    private function repackSortOrder()
    {
        $model = new CarouselImageModel();
        $items = $model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();

        $i = 1;
        foreach ($items as $row) {
            $model->update((int)$row['id'], ['sort_order' => $i]);
            $i++;
        }
    }
}
