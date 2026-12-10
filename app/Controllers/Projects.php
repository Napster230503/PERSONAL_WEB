<?php

namespace App\Controllers;

use App\Libraries\GitHubRepositories;
use App\Libraries\ProjectCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

class Projects extends BaseController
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
        try {
            $sections = $this->catalog->sections([]);
        } catch (RuntimeException) {
            log_message('error', 'Katalog proyek tidak dapat dibaca.');

            return $this->response->setStatusCode(503)->setBody(view('home_page/projects', [
                'featured' => [],
                'other' => [],
                'profileUrl' => $this->github->profileUrl(),
                'catalogUnavailable' => true,
            ]));
        }

        return view('home_page/projects', [
            'featured' => $sections['featured'],
            'other' => $sections['other'],
            'profileUrl' => $this->github->profileUrl(),
            'catalogUnavailable' => false,
        ]);
    }

    public function github()
    {
        $snapshot = $this->github->snapshot();
        try {
            $sections = $this->catalog->sections($snapshot['repositories']);
        } catch (RuntimeException) {
            log_message('error', 'Katalog proyek tidak dapat dibaca.');

            return $this->response->setStatusCode(503)->setJSON(['status' => 'unavailable']);
        }

        $hasGitHubFeatured = array_filter($sections['featured'], static fn (array $project): bool => $project['repository'] !== null) !== [];

        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
            'status' => $snapshot['status'],
            'featured' => $hasGitHubFeatured
                ? view('home_page/catalog_cards', ['entries' => $sections['featured'], 'compact' => false], ['saveData' => false])
                : null,
            'github' => view('home_page/catalog_cards', ['entries' => $sections['github'], 'compact' => true], ['saveData' => false]),
        ]);
    }

    public function thumbnail(string $token)
    {
        try {
            $image = $this->catalog->image($token, $this->github->cached(), false);
        } catch (RuntimeException) {
            $image = null;
        }

        if ($image === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response->setContentType($image['mime'], '')
            ->setHeader('Cache-Control', 'no-store')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($image['body']);
    }
}
