<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderedModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Shared Create / Read / Update / Delete actions for one portfolio list.
 *
 * A child class sets the model, its URL slug, titles, the form fields
 * and the list columns; the views in app/Views/admin/crud do the rest.
 */
abstract class CrudController extends BaseController
{
    /** @var class-string<OrderedModel> */
    protected string $modelClass;

    protected string $slug;
    protected string $title;
    protected string $singular;

    /**
     * Form fields: name => [label, type (text|textarea|number|url|select), help?, options?].
     */
    protected array $fields = [];

    /** List columns: field name => heading. */
    protected array $columns = [];

    public function index(): string
    {
        return $this->render('admin/crud/index', ['rows' => $this->model()->ordered()]);
    }

    public function new(): string
    {
        return $this->render('admin/crud/form', ['row' => ['sort_order' => $this->nextSortOrder()]]);
    }

    public function create(): RedirectResponse
    {
        $model = $this->model();

        if ($model->insert($this->input()) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to(site_url("admin/{$this->slug}"))->with('success', "{$this->singular} added.");
    }

    public function edit(int $id): string
    {
        return $this->render('admin/crud/form', ['row' => $this->findOrFail($id)]);
    }

    public function update(int $id): RedirectResponse
    {
        $this->findOrFail($id);
        $model = $this->model();

        if ($model->update($id, $this->input()) === false) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->to(site_url("admin/{$this->slug}"))->with('success', "{$this->singular} updated.");
    }

    public function delete(int $id): RedirectResponse
    {
        $this->findOrFail($id);
        $this->model()->delete($id);

        return redirect()->to(site_url("admin/{$this->slug}"))->with('success', "{$this->singular} deleted.");
    }

    protected function model(): OrderedModel
    {
        return model($this->modelClass);
    }

    protected function findOrFail(int $id): array
    {
        return $this->model()->find($id)
            ?? throw PageNotFoundException::forPageNotFound("{$this->singular} #{$id} was not found.");
    }

    /** The posted values for this resource's fields, cleaned up. */
    protected function input(): array
    {
        $data = [];

        foreach ($this->fields as $name => $field) {
            $value = trim((string) $this->request->getPost($name));

            $data[$name] = match ($field['type']) {
                'number'   => $value === '' ? 0 : $value,
                'textarea' => preg_replace('/\R/', "\n", $value),
                default    => $value,
            };
        }

        return $data;
    }

    protected function nextSortOrder(): int
    {
        $max = $this->model()->selectMax('sort_order')->first()['sort_order'] ?? 0;

        return (int) $max + 10;
    }

    protected function render(string $view, array $data = []): string
    {
        return view($view, $data + [
            'slug'     => $this->slug,
            'title'    => $this->title,
            'singular' => $this->singular,
            'fields'   => $this->fields,
            'columns'  => $this->columns,
        ]);
    }
}
