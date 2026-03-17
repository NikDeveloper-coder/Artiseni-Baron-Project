<?php

namespace App\Controllers;

use FontLib\Table\Type\name;

use App\Controllers\BaseController;
use App\Models\NavbarHeaderModel;
use App\Models\NavbarItemModel;

class NavBarController extends BaseController
{
    public function index()
    {
        $headerModel = new NavbarHeaderModel();
        $itemModel   = new NavbarItemModel();

        $header = $headerModel->find(1);
        if (!$header) {
            $headerModel->insert([
                'id' => 1,
                'brand_title' => 'Cuti Cuti Baron',
                'logo_url' => null,
                'video_url' => null,
            ]);
            $header = $headerModel->find(1);
        }

        $navItems = $itemModel->orderBy('sort_order', 'ASC')->findAll();

        return view('admin/content/header_edit', [
            'header'   => $header,
            'navItems' => $navItems,
        ]);
    }

    // -----------------------------
    // Save Header: brand title + logo (optional)
    // -----------------------------
    public function saveHeader()
    {
        $headerModel = new NavbarHeaderModel();

        $title = trim((string) $this->request->getPost('brand_title'));
        if ($title === '') {
            return redirect()->back()->with('error', 'Brand title is required.');
        }

        $data = ['brand_title' => $title];

        $logo = $this->request->getFile('logo');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {

            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($logo->getMimeType(), $allowed, true)) {
                return redirect()->back()->with('error', 'Logo must be JPG, PNG, or WebP.');
            }

            if ($logo->getSize() > 10 * 1024 * 1024) {
                return redirect()->back()->with('error', 'Logo max size is 10MB.');
            }

            $newName = $logo->getRandomName();

            // put in /public/uploads/navbar/
            $logo->move(FCPATH . 'uploads/navbar', $newName);

            $data['logo_url'] = base_url('uploads/navbar/' . $newName);
        }

        $headerModel->update(1, $data);

        return redirect()->to(base_url('admin/navbar'))
            ->with('success', 'Header saved.');
    }

    // -----------------------------
    // Save Video (mp4 only)
    // -----------------------------
    public function saveVideo()
    {
        $headerModel = new NavbarHeaderModel();

        $video = $this->request->getFile('video');
        if (!$video || !$video->isValid() || $video->hasMoved()) {
            log_message('debug', 'FILES: ' . print_r($_FILES, true));
            return redirect()->back()->with('error', 'No valid video uploaded.');
        }

        if ($video->getMimeType() !== 'video/mp4') {
            return redirect()->back()->with('error', 'Video must be MP4.');
        }

        if ($video->getSize() > 50 * 1024 * 1024) {
            return redirect()->back()->with('error', 'Video max size is 50MB.');
        }

        $newName = $video->getRandomName();
        $video->move(FCPATH . 'uploads/navbar', $newName);

        $headerModel->update(1, [
            'video_url' => base_url('uploads/navbar/' . $newName),
        ]);

        return redirect()->to(base_url('admin/navbar'))
            ->with('success', 'Video uploaded.');
    }

    // -----------------------------
    // Create nav item
    // -----------------------------
    public function createNav()
    {
        $itemModel = new NavbarItemModel();

        $text = trim((string) $this->request->getPost('text'));
        $link = trim((string) $this->request->getPost('link'));

        if ($text === '' || $link === '') {
            return redirect()->back()->with('error', 'Nav text & link are required.');
        }

        $max = $itemModel->selectMax('sort_order')->first();
        $nextOrder = (int)($max['sort_order'] ?? 0) + 1;

        $itemModel->insert([
            'text' => $text,
            'link' => $link,
            'sort_order' => $nextOrder,
        ]);

        return redirect()->to(base_url('admin/navbar'))
            ->with('success', 'Nav link added.');
    }

    // -----------------------------
    // Update nav item
    // -----------------------------
    public function updateNav($id = null)
    {
        $itemModel = new NavbarItemModel();

        $id = (int) $id;
        $item = $itemModel->find($id);
        if (!$item) {
            return redirect()->back()->with('error', 'Nav item not found.');
        }

        $text = trim((string) $this->request->getPost('text'));
        $link = trim((string) $this->request->getPost('link'));

        if ($text === '' || $link === '') {
            return redirect()->back()->with('error', 'Nav text & link are required.');
        }

        $itemModel->update($id, [
            'text' => $text,
            'link' => $link,
        ]);

        return redirect()->to(base_url('admin/navbar'))
            ->with('success', 'Nav link updated.');
    }

    // -----------------------------
    // Delete nav item
    // -----------------------------
    public function deleteNav($id = null)
    {
        $itemModel = new NavbarItemModel();
        $id = (int) $id;

        $item = $itemModel->find($id);
        if (!$item) {
            return redirect()->back()->with('error', 'Nav item not found.');
        }

        $itemModel->delete($id);

        return redirect()->to(base_url('admin/navbar'))
            ->with('success', 'Nav link deleted.');
    }

    // -----------------------------
    // Reorder nav items
    // -----------------------------
    public function reorderNav()
    {
        $itemModel = new NavbarItemModel();

        $json = (string) $this->request->getPost('order_json');
        if ($json === '') {
            return redirect()->back()->with('error', 'Invalid order data.');
        }

        $order = json_decode($json, true);
        if (!is_array($order)) {
            return redirect()->back()->with('error', 'Invalid order JSON.');
        }

        $db = db_connect();
        $db->transStart();

        foreach ($order as $idx => $id) {
            $itemModel->update((int)$id, ['sort_order' => (int)$idx]);
        }

        $db->transComplete();

        return redirect()->to(base_url('admin/navbar'))
            ->with('success', 'Order updated.');
    }
}
