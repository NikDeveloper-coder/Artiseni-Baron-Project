<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CardSettingModel;
use App\Models\CardDetailsModel;

class CardController extends BaseController
{
    public function index()
    {
        $settingsModel = new CardSettingModel();
        $cardModel     = new CardDetailsModel();

        // Ensure settings row exists (id = 1)
        $settings = $settingsModel->find(1);
        if (!$settings) {
            $settingsModel->insert([
                'id' => 1,
                'section_id' => 'about',
                'title' => 'Why Choose Us',
                'title_color' => '#1f2937',
                'section_bg_type' => 'color',
                'section_bg' => '#ffffff',
            ]);
            $settings = $settingsModel->find(1);
        }

        $cards = $cardModel->orderBy('sort_order', 'ASC')->findAll();

        return view('admin/content/card_edit', [
            'settings' => $settings,
            'cards'    => $cards,
        ]);
    }

    public function saveSettings()
    {
        $settingsModel = new CardSettingModel();

        $data = [
            'section_id'      => trim((string) $this->request->getPost('section_id')),
            'title'           => trim((string) $this->request->getPost('title')),
            'title_color'     => trim((string) $this->request->getPost('title_color')),
            'section_bg_type' => trim((string) $this->request->getPost('section_bg_type')),
            'section_bg'      => trim((string) $this->request->getPost('section_bg')),
        ];

        // defaults
        if ($data['section_id'] === '') $data['section_id'] = 'about';
        if ($data['title'] === '') $data['title'] = 'Why Choose Us';
        if ($data['title_color'] === '') $data['title_color'] = '#1f2937';
        if ($data['section_bg_type'] !== 'image') $data['section_bg_type'] = 'color';
        if ($data['section_bg'] === '') $data['section_bg'] = '#ffffff';

        $settingsModel->update(1, $data);

        return redirect()->back()->with('success', 'Section settings saved.');
    }

    public function saveCard()
    {
        $cardModel = new CardDetailsModel();

        $id     = (int) $this->request->getPost('id');
        $isEdit = $id > 0;

        // OPTIONAL file upload
        $file = $this->request->getFile('icon');

        if ($file && $file->isValid() && $file->getSize() > 0) {
            // CI4 validation for image
            $rules = [
                'icon' => [
                    'rules'  => 'is_image[icon]|max_size[icon,10240]|mime_in[icon,image/jpg,image/jpeg,image/png,image/webp]',
                    'errors' => [
                        'is_image' => 'Icon must be an image.',
                        'max_size' => 'Icon max size is 10MB.',
                        'mime_in'  => 'Icon must be JPG, PNG, or WebP.',
                    ],
                ],
            ];

            if (!$this->validate($rules)) {
                $msg = implode(' ', $this->validator->getErrors());
                return redirect()->back()->withInput()->with('reject', $msg);
            }
        }

        // Card data
        $data = [
            'sort_order'  => (int) $this->request->getPost('sort_order'),
            'heading'     => trim((string) $this->request->getPost('heading')),
            'description' => trim((string) $this->request->getPost('description')),

            'card_bg'     => trim((string) $this->request->getPost('card_bg')),
            'text_color'  => trim((string) $this->request->getPost('text_color')),
            'hover_bg'    => trim((string) $this->request->getPost('hover_bg')),
            'hover_text'  => trim((string) $this->request->getPost('hover_text')),

            'aos'       => trim((string) $this->request->getPost('aos')),
            'aos_delay' => (int) $this->request->getPost('aos_delay'),

            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        // defaults
        if ($data['heading'] === '') $data['heading'] = 'Card Title';
        if ($data['description'] === '') $data['description'] = 'Card description...';
        if ($data['card_bg'] === '') $data['card_bg'] = '#023e8a';
        if ($data['text_color'] === '') $data['text_color'] = '#ffffff';
        if ($data['hover_bg'] === '') $data['hover_bg'] = '#93c5fd';
        if ($data['hover_text'] === '') $data['hover_text'] = '#d1d5db';
        if ($data['aos'] === '') $data['aos'] = 'zoom-in';

        // Upload file if exists
        if ($file && $file->isValid() && $file->getSize() > 0) {
            $dir = FCPATH . 'uploads/whychoose/';
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }

            $newName = $file->getRandomName();
            $file->move($dir, $newName);

            // delete old icon if edit
            if ($isEdit) {
                $old = $cardModel->find($id);
                if ($old && !empty($old['icon'])) {
                    $oldPath = FCPATH . ltrim($old['icon'], '/');
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
            }

            $data['icon'] = '/uploads/whychoose/' . $newName;
        }

        if ($isEdit) {
            $cardModel->update($id, $data);
            return redirect()->back()->with('success', 'Card updated.');
        }

        $cardModel->insert($data);
        return redirect()->back()->with('success', 'Card added.');
    }

    public function deleteCard($id)
    {
        $cardModel = new CardDetailsModel();

        $row = $cardModel->find((int) $id);
        if ($row) {
            // delete file too
            if (!empty($row['icon'])) {
                $path = FCPATH . ltrim($row['icon'], '/');
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            $cardModel->delete((int) $id);
        }

        return redirect()->back()->with('delete', 'Card deleted.');
    }
}
