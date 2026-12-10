<?php

namespace App\Controllers\Admin;

use App\Models\ExperienceModel;
use App\Models\ExperiencePhotoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Experiences extends CrudController
{
    /** Accepted photo types and the largest size per photo. */
    private const PHOTO_MIMES  = ['image/jpeg', 'image/png', 'image/webp'];
    private const PHOTO_MAX_KB = 4096;
    private const PHOTO_DIR    = 'uploads/experience';

    protected string $modelClass = ExperienceModel::class;
    protected string $slug       = 'experiences';
    protected string $title      = 'Experience';
    protected string $singular   = 'Experience';
    protected array $columns     = ['role' => 'Role', 'organization' => 'Organization', 'tag' => 'Tag'];
    protected array $fields      = [
        'role'         => ['label' => 'Role', 'type' => 'text'],
        'organization' => ['label' => 'Organization / Project', 'type' => 'text'],
        'tag'          => ['label' => 'Tag', 'type' => 'text', 'help' => 'Short label, e.g. Business, Capstone, Hackathon.'],
        'points'       => ['label' => 'Bullet points', 'type' => 'textarea', 'help' => 'One bullet point per line.'],
        'link'         => ['label' => 'Project link (optional)', 'type' => 'url', 'help' => 'A live demo or project page, starting with https://. Shown as a button on the card.'],
        'sort_order'   => ['label' => 'Sort order', 'type' => 'number', 'help' => 'Lower numbers show first.'],
    ];

    public function index(): string
    {
        $photos = model(ExperiencePhotoModel::class)->groupedByExperience();
        $rows   = array_map(static function (array $row) use ($photos): array {
            $row['photo_count'] = count($photos[$row['id']] ?? []);

            return $row;
        }, $this->model()->ordered());

        $this->columns['photo_count'] = 'Photos';

        return $this->render('admin/crud/index', ['rows' => $rows]);
    }

    /** The edit form, followed by the photo manager. */
    public function edit(int $id): string
    {
        $row = $this->findOrFail($id);

        return $this->render('admin/crud/form', [
            'row'   => $row,
            'after' => view('admin/experiences/photos', [
                'experience' => $row,
                'photos'     => model(ExperiencePhotoModel::class)->forExperience($id),
                'maxMb'      => self::PHOTO_MAX_KB / 1024,
            ]),
        ]);
    }

    /** Deleting an experience also removes its uploaded photo files. */
    public function delete(int $id): RedirectResponse
    {
        $this->findOrFail($id);

        foreach (model(ExperiencePhotoModel::class)->forExperience($id) as $photo) {
            delete_upload($photo['path']);
        }

        return parent::delete($id);
    }

    public function uploadPhotos(int $id): RedirectResponse
    {
        $this->findOrFail($id);
        $back  = site_url("admin/experiences/{$id}/edit") . '#photos';
        $files = $this->request->getFileMultiple('photos') ?? [];
        $files = array_filter($files, static fn ($f) => $f->getError() !== UPLOAD_ERR_NO_FILE);

        if ($files === []) {
            return redirect()->to($back)->with('errors', ['photos' => 'Choose at least one photo to upload.']);
        }

        // Check every file before saving any, so a bad file doesn't leave a half-done upload.
        $errors = [];
        foreach ($files as $file) {
            $name = $file->getClientName();

            if (! $file->isValid()) {
                $errors[] = "{$name}: {$file->getErrorString()}";
            } elseif (! in_array($file->getMimeType(), self::PHOTO_MIMES, true) || @getimagesize($file->getTempName()) === false) {
                $errors[] = "{$name}: must be a JPG, PNG or WebP image.";
            } elseif ($file->getSizeByUnit('kb') > self::PHOTO_MAX_KB) {
                $errors[] = "{$name}: is larger than " . (self::PHOTO_MAX_KB / 1024) . ' MB.';
            }
        }

        if ($errors !== []) {
            return redirect()->to($back)->with('errors', $errors);
        }

        $photos  = model(ExperiencePhotoModel::class);
        $caption = trim((string) $this->request->getPost('caption'));
        $order   = (int) ($photos->where('experience_id', $id)->selectMax('sort_order')->first()['sort_order'] ?? 0);

        foreach ($files as $file) {
            $stored = $file->getRandomName();
            $file->move(FCPATH . self::PHOTO_DIR, $stored);

            $photos->insert([
                'experience_id' => $id,
                'path'          => self::PHOTO_DIR . '/' . $stored,
                'caption'       => mb_substr($caption, 0, 200),
                'sort_order'    => $order += 10,
            ]);
        }

        $n = count($files);

        return redirect()->to($back)->with('success', $n === 1 ? 'Photo uploaded.' : "{$n} photos uploaded.");
    }

    public function updatePhoto(int $photoId): RedirectResponse
    {
        $photos = model(ExperiencePhotoModel::class);
        $photo  = $this->findPhotoOrFail($photoId);
        $back   = site_url("admin/experiences/{$photo['experience_id']}/edit") . '#photos';

        $saved = $photos->update($photoId, [
            'caption'    => trim((string) $this->request->getPost('caption')),
            'sort_order' => trim((string) $this->request->getPost('sort_order')) ?: 0,
        ]);

        if ($saved === false) {
            return redirect()->to($back)->with('errors', $photos->errors());
        }

        return redirect()->to($back)->with('success', 'Photo updated.');
    }

    public function deletePhoto(int $photoId): RedirectResponse
    {
        $photo = $this->findPhotoOrFail($photoId);

        model(ExperiencePhotoModel::class)->delete($photoId);
        delete_upload($photo['path']);

        return redirect()->to(site_url("admin/experiences/{$photo['experience_id']}/edit") . '#photos')
            ->with('success', 'Photo deleted.');
    }

    private function findPhotoOrFail(int $photoId): array
    {
        return model(ExperiencePhotoModel::class)->find($photoId)
            ?? throw PageNotFoundException::forPageNotFound("Photo #{$photoId} was not found.");
    }
}
