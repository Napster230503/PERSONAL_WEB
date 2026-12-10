<?php

namespace App\Controllers\admin_side;

use App\Controllers\BaseController;
use App\Libraries\GitHubRepositories;
use App\Libraries\ProjectCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\ProjectPortfolio;
use DomainException;
use RuntimeException;

class AdminProjects extends BaseController
{
    private GitHubRepositories $github;
    private ProjectCatalog $catalog;

    public function __construct()
    {
        $this->github = service('githubRepositories');
        $this->catalog = service('projectCatalog');
    }

    public function index()
    {
        $snapshot = $this->github->snapshot();
        try {
            $projects = $this->catalog->all($snapshot['repositories']);
        } catch (RuntimeException) {
            log_message('error', 'Katalog proyek tidak dapat dibaca.');

            return $this->response->setStatusCode(503)->setBody(view('admin_side/projects/index', [
                'projects' => [], 'githubStatus' => 'unavailable', 'catalogUnavailable' => true,
            ]));
        }

        return view('admin_side/projects/index', [
            'projects' => $projects, 'githubStatus' => $snapshot['status'], 'catalogUnavailable' => false,
        ]);
    }

    public function create()
    {
        return $this->editor(null);
    }

    public function edit(string $id)
    {
        $projects = $this->catalog->all($this->github->snapshot()['repositories']);
        if (! isset($projects[$id])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->editor($projects[$id]);
    }

    public function save()
    {
        return $this->store(null);
    }

    public function update(string $id)
    {
        return $this->store($id);
    }

    public function publish(string $id)
    {
        return $this->change(function () use ($id): string {
            $published = $this->text('published', 1);
            if (! in_array($published, ['0', '1'], true)) {
                throw new DomainException('Choose a valid publication state.');
            }
            $this->catalog->publish($id, $published === '1', $this->github->cached());

            return $published === '1' ? 'Project published.' : 'Project unpublished.';
        });
    }

    public function delete(string $id)
    {
        return $this->change(function () use ($id): string {
            $this->catalog->delete($id, $this->github->cached());

            return 'Project removed from the portfolio.';
        });
    }

    public function sync()
    {
        $snapshot = $this->github->snapshot(true);
        if ($snapshot['status'] !== 'fresh') {
            return redirect()->to(base_url('admin/projects'))->with('error', 'GitHub could not refresh right now. The latest available cache is retained.');
        }

        return redirect()->to(base_url('admin/projects'))->with('success', 'GitHub repositories synced.');
    }

    public function addChild(string $id)
    {
        return $this->storeChild($id, null);
    }

    public function updateChild(string $id, string $childId)
    {
        return $this->storeChild($id, $childId);
    }

    public function deleteChild(string $id, string $childId)
    {
        $editor = 'admin/projects/' . $id . '/edit';

        return $this->change(function () use ($id, $childId): string {
            $this->catalog->deleteChild($id, $childId, $this->github->cached());

            return 'Subproject removed.';
        }, $editor, successPath: $editor);
    }

    public function thumbnail(string $token)
    {
        $image = $this->catalog->image($token, $this->github->cached(), true);
        if ($image === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response->setContentType($image['mime'], '')
            ->setHeader('Cache-Control', 'no-store')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($image['body']);
    }

    private function editor(?array $project)
    {
        return view('admin_side/projects/editor', [
            'project' => $project,
            'categories' => config(ProjectPortfolio::class)->categories,
        ]);
    }

    private function store(?string $id)
    {
        $return = $id === null ? 'admin/projects/new' : 'admin/projects/' . $id . '/edit';

        return $this->change(function () use ($id): string {
            $repositories = $this->github->cached();
            $title = isset($repositories[$id]) ? $repositories[$id]['name'] : $this->text('title', 130);
            if ($title === '') {
                throw new DomainException('Project name is required.');
            }

            $category = $this->text('category', 40);
            $order = filter_var($this->request->getPost('order'), FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 99999],
            ]);
            if (! in_array($category, config(ProjectPortfolio::class)->categories, true) || $order === false) {
                throw new DomainException('Choose a category and enter a display order from 0 to 99999.');
            }

            $technology = array_values(array_unique(array_filter(array_map(
                'trim',
                explode(',', $this->text('technology', 400)),
            ), static fn (string $item): bool => $item !== '')));
            if (count($technology) > 20) {
                throw new DomainException('Enter up to 20 technologies separated by commas.');
            }

            $this->catalog->save($id, [
                'title' => $title,
                'subtitle' => $this->text('subtitle', 160),
                'summary' => $this->text('summary', 1500),
                'company' => $this->text('company', 130),
                'role' => $this->text('role', 100),
                'detail' => $this->text('detail', 2500),
                'category' => $category,
                'status' => $this->text('status', 60),
                'technology' => $technology,
                'order' => $order,
                'featured' => $this->request->getPost('featured') === '1',
            ], $repositories, $this->request->getFile('thumbnail'));

            return $id === null ? 'Draft project added.' : 'Project saved.';
        }, $return, true);
    }

    private function storeChild(string $id, ?string $childId)
    {
        $editor = 'admin/projects/' . $id . '/edit';

        return $this->change(function () use ($id, $childId): string {
            $title = $this->text('title', 130);
            if ($title === '') {
                throw new DomainException('Subproject name is required.');
            }

            $this->catalog->saveChild($id, $childId, [
                'title' => $title,
                'summary' => $this->text('summary', 1500),
            ], $this->github->cached());

            return 'Subproject saved.';
        }, $editor, successPath: $editor);
    }

    private function text(string $field, int $max): string
    {
        $value = $this->request->getPost($field) ?? '';
        if (! is_string($value) || ! mb_check_encoding($value, 'UTF-8') || mb_strlen($value) > $max) {
            throw new DomainException('A project field contains invalid text or exceeds its length limit.');
        }

        return trim($value);
    }

    private function change(callable $action, string $return = 'admin/projects', bool $rememberInput = false, string $successPath = 'admin/projects')
    {
        try {
            $message = $action();
        } catch (DomainException $failure) {
            $redirect = redirect()->to(base_url($return))->with('error', $failure->getMessage());

            return $rememberInput ? $redirect->withInput() : $redirect;
        } catch (RuntimeException) {
            log_message('error', 'Perubahan katalog proyek gagal disimpan.');
            $redirect = redirect()->to(base_url($return))->with('error', 'Your changes could not be saved. Please try again.');

            return $rememberInput ? $redirect->withInput() : $redirect;
        }

        return redirect()->to(base_url($successPath))->with('success', $message);
    }
}
