<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use Config\ProjectPortfolio;
use DomainException;
use JsonException;
use RuntimeException;
use Throwable;

final class ProjectCatalog
{
    private const DEFAULTS = [
        'title' => '',
        'subtitle' => '',
        'summary' => '',
        'company' => '',
        'role' => '',
        'detail' => '',
        'category' => 'Personal Project',
        'status' => '',
        'technology' => [],
        'children' => [],
        'thumbnail' => '',
        'image' => '',
        'icon' => 'window',
        'tone' => 'blue',
        'order' => 1000,
        'featured' => false,
        'published' => false,
    ];

    private const IMAGE_TYPES = [
        'image/jpeg' => ['jpg', IMAGETYPE_JPEG],
        'image/png' => ['png', IMAGETYPE_PNG],
        'image/webp' => ['webp', IMAGETYPE_WEBP],
    ];

    public function __construct(
        private readonly ProjectPortfolio $settings,
        private readonly string $directory = WRITEPATH . 'project-portfolio/',
    ) {
    }

    public function all(array $repositories): array
    {
        $entries = $this->read();
        $projects = [];
        foreach ($entries as $id => $entry) {
            if (! str_starts_with($id, 'gh-')) {
                $projects[$id] = $this->project($id, $entry, null);
            }
        }
        foreach ($repositories as $id => $repository) {
            $entry = $entries[$id] ?? [];
            if (! ($entry['removed'] ?? false)) {
                $projects[$id] = $this->project($id, $entry, $repository);
            }
        }

        uasort($projects, static function (array $a, array $b): int {
            return ($a['order'] <=> $b['order'])
                ?: strcmp($b['repository']['updated'] ?? '', $a['repository']['updated'] ?? '')
                ?: strcasecmp($a['title'], $b['title']);
        });

        return $projects;
    }

    public function sections(array $repositories): array
    {
        $projects = $this->all($repositories);
        $sections = ['featured' => [], 'other' => [], 'github' => []];
        $manualTitles = [];
        foreach ($projects as $project) {
            if ($project['published'] && $project['repository'] === null) {
                $manualTitles[$this->titleKey($project['title'])] = true;
            }
        }

        foreach ($projects as $project) {
            $fromGitHub = $project['repository'] !== null;
            if (! $project['published'] || ($fromGitHub && isset($manualTitles[$this->titleKey($project['title'])]))) {
                continue;
            }

            $section = $project['featured'] ? 'featured' : ($fromGitHub ? 'github' : 'other');
            $sections[$section][] = $project;
        }

        return $sections;
    }

    public function save(?string $id, array $fields, array $repositories, ?UploadedFile $image): string
    {
        $thumbnail = $image !== null && $image->getError() !== UPLOAD_ERR_NO_FILE ? $this->upload($image) : null;
        $original = '';
        try {
            $id = $this->mutate(function (array &$entries) use ($id, $fields, $repositories, $thumbnail, &$original): string {
                $projectId = $id ?? 'project-' . bin2hex(random_bytes(8));
                if ($id !== null) {
                    $this->requireProject($entries, $repositories, $id);
                }

                $before = $entries[$projectId] ?? [];
                $original = $before['thumbnail'] ?? '';
                $entry = array_replace($before, $fields);
                if ($thumbnail !== null) {
                    $entry['thumbnail'] = $thumbnail;
                }
                $entries[$projectId] = $entry;

                return $projectId;
            });
        } catch (Throwable $failure) {
            if ($thumbnail !== null) {
                $this->removeThumbnail($thumbnail);
            }

            throw $failure;
        }

        if ($thumbnail !== null) {
            $this->removeThumbnail($original);
        }

        return $id;
    }

    public function publish(string $id, bool $published, array $repositories): void
    {
        $this->mutate(function (array &$entries) use ($id, $published, $repositories): void {
            $this->requireProject($entries, $repositories, $id);
            $entries[$id]['published'] = $published;
        });
    }

    public function delete(string $id, array $repositories): void
    {
        $thumbnail = $this->mutate(function (array &$entries) use ($id, $repositories): string {
            $this->requireProject($entries, $repositories, $id);
            $thumbnail = $entries[$id]['thumbnail'] ?? '';
            if (isset($repositories[$id])) {
                $entries[$id] = ['removed' => true];
            } else {
                unset($entries[$id]);
            }

            return $thumbnail;
        });

        $this->removeThumbnail($thumbnail);
    }

    public function saveChild(string $id, ?string $childId, array $child, array $repositories): void
    {
        $this->mutate(function (array &$entries) use ($id, $childId, $child, $repositories): void {
            $this->requireProject($entries, $repositories, $id);
            if ($childId !== null && ! isset($entries[$id]['children'][$childId])) {
                throw new DomainException('Subproject was not found.');
            }

            $entries[$id]['children'][$childId ?? bin2hex(random_bytes(8))] = $child;
        });
    }

    public function deleteChild(string $id, string $childId, array $repositories): void
    {
        $this->mutate(function (array &$entries) use ($id, $childId, $repositories): void {
            $this->requireProject($entries, $repositories, $id);
            if (! isset($entries[$id]['children'][$childId])) {
                throw new DomainException('Subproject was not found.');
            }

            unset($entries[$id]['children'][$childId]);
        });
    }

    public function image(string $token, array $repositories, bool $admin): ?array
    {
        if (! preg_match('/\A[a-f0-9]{32}\z/', $token)) {
            return null;
        }
        $projects = $admin ? $this->all($repositories) : array_merge(...array_values($this->sections($repositories)));
        foreach ($projects as $project) {
            $filename = $project['thumbnail'];
            if ($project['thumbnailId'] === $token && preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $filename, $parts)) {
                $body = @file_get_contents($this->directory . 'thumbnails/' . $filename);
                if ($body === false) {
                    return null;
                }

                return ['mime' => 'image/' . ($parts[1] === 'jpg' ? 'jpeg' : $parts[1]), 'body' => $body];
            }
        }

        return null;
    }

    private function project(string $id, array $entry, ?array $repository): array
    {
        $project = $entry + self::DEFAULTS;
        $project['id'] = $id;
        $project['repository'] = $repository;
        $project['thumbnailId'] = pathinfo($project['thumbnail'], PATHINFO_FILENAME);
        if ($repository === null) {
            return $project;
        }

        $project['title'] = $repository['name'];
        $project['summary'] = $project['summary'] !== '' ? $project['summary'] : $repository['description'];
        $project['technology'] = $project['technology'] ?: array_values(array_filter([$repository['language']]));
        $project['published'] = $entry['published'] ?? true;
        $project['customSummary'] = $entry['summary'] ?? '';
        $project['customTechnology'] = $entry['technology'] ?? [];
        if (strcasecmp($repository['name'], 'PERSONAL_WEB') === 0) {
            $project['image'] = 'assets/img/personal-web-preview.webp';
            $project['order'] = $entry['order'] ?? 100;
        }

        return $project;
    }

    private function titleKey(string $title): string
    {
        return mb_strtolower(preg_replace('/[^\pL\pN]+/u', '', $title) ?? $title);
    }

    private function requireProject(array $entries, array $repositories, string $id): void
    {
        if ((! isset($entries[$id]) && ! isset($repositories[$id])) || ($entries[$id]['removed'] ?? false)
            || (str_starts_with($id, 'gh-') && ! isset($repositories[$id]))) {
            throw new DomainException('Project was not found.');
        }
    }

    private function read(): array
    {
        $path = $this->directory . 'catalog.json';
        if (! is_file($path)) {
            return array_map(
                static fn (array $project): array => $project + ['featured' => true, 'published' => true],
                $this->settings->featured,
            );
        }
        $source = @file_get_contents($path);
        if ($source === false) {
            throw new RuntimeException('Project catalog is unavailable.');
        }

        try {
            $entries = json_decode($source, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('Project catalog is unavailable.', previous: $exception);
        }
        if (! is_array($entries)) {
            throw new RuntimeException('Project catalog is unavailable.');
        }

        return $entries;
    }

    private function mutate(callable $operation): mixed
    {
        $this->ensureDirectory($this->directory);
        $lock = @fopen($this->directory . 'catalog.lock', 'c');
        if ($lock === false) {
            throw new RuntimeException('Project catalog is unavailable.');
        }

        $temporary = $this->directory . '.catalog-' . bin2hex(random_bytes(8));
        try {
            if (! flock($lock, LOCK_EX)) {
                throw new RuntimeException('Project catalog is unavailable.');
            }
            $entries = $this->read();
            $result = $operation($entries);

            $json = json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            if (@file_put_contents($temporary, $json) !== strlen($json)
                || ! @rename($temporary, $this->directory . 'catalog.json')) {
                throw new RuntimeException('Project catalog could not be saved.');
            }

            return $result;
        } finally {
            if (is_file($temporary)) {
                @unlink($temporary);
            }
            fclose($lock);
        }
    }

    private function upload(UploadedFile $file): string
    {
        if (! $file->isValid() || $file->getSize() > 2097152) {
            throw new DomainException('Choose a JPEG, PNG, or WebP image up to 2 MB.');
        }
        $format = self::IMAGE_TYPES[$file->getMimeType()] ?? null;
        $info = @getimagesize($file->getTempName());
        if ($format === null || $info === false || $info[2] !== $format[1] || $info[0] > 3000 || $info[1] > 3000) {
            throw new DomainException('Choose a valid JPEG, PNG, or WebP image up to 3000 pixels per side.');
        }

        $target = $this->directory . 'thumbnails/';
        $this->ensureDirectory($target);
        $filename = bin2hex(random_bytes(16)) . '.' . $format[0];
        $file->move($target, $filename);

        return $filename;
    }

    private function removeThumbnail(string $thumbnail): void
    {
        if (preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $thumbnail)) {
            @unlink($this->directory . 'thumbnails/' . $thumbnail);
        }
    }

    private function ensureDirectory(string $path): void
    {
        if (! is_dir($path) && ! @mkdir($path, 0750, true) && ! is_dir($path)) {
            throw new RuntimeException('Project storage is unavailable.');
        }
    }
}
