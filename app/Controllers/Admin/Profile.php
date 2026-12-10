<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProfileModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Edits the single profile row, including the photo and CV uploads.
 */
class Profile extends BaseController
{
    private const UPLOAD_DIR = 'uploads';

    private const FILE_RULES = [
        'photo' => 'is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|ext_in[photo,jpg,jpeg,png,webp]|max_size[photo,2048]',
        'cv'    => 'mime_in[cv,application/pdf]|ext_in[cv,pdf]|max_size[cv,5120]',
    ];

    public function edit(): string
    {
        return view('admin/profile', ['profile' => model(ProfileModel::class)->current()]);
    }

    public function update(): RedirectResponse
    {
        $model   = model(ProfileModel::class);
        $profile = $model->current();
        $data    = [];

        foreach ($model->textFields() as $field) {
            $data[$field] = preg_replace('/\R/', "\n", trim((string) $this->request->getPost($field)));
        }

        // Validate any uploaded files before saving anything.
        $uploads = [];
        foreach (self::FILE_RULES as $field => $rules) {
            $file = $this->request->getFile($field);

            if ($file instanceof UploadedFile && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                if (! $file->isValid() || ! $this->validate([$field => $rules])) {
                    $error = $file->isValid() ? $this->validator->getError($field) : $file->getErrorString();

                    return redirect()->back()->withInput()->with('errors', [$field => $error]);
                }
                $uploads[$field] = $file;
            }
        }

        // Save text fields first so a validation failure doesn't leave orphan files.
        $saved = $profile === [] ? $model->insert($data) : $model->update($profile['id'], $data);
        if ($saved === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        $id = $profile['id'] ?? $model->getInsertID();
        foreach ($uploads as $field => $file) {
            $name = $file->getRandomName();
            $file->move(FCPATH . self::UPLOAD_DIR, $name);
            $model->skipValidation(true)->update($id, [$field => self::UPLOAD_DIR . '/' . $name]);
            delete_upload($profile[$field] ?? '');
        }

        return redirect()->to(site_url('admin/profile'))->with('success', 'Profile saved.');
    }
}
