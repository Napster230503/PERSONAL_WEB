<?php

use App\Libraries\GitHubRepositories;
use CodeIgniter\Cache\CacheInterface;
use CodeIgniter\Test\CIUnitTestCase;
use Config\ProjectPortfolio;

/** @internal */
final class GitHubRepositoriesTest extends CIUnitTestCase
{
    public function testReadsEveryPageDeduplicatesAndCachesOnlyPublicOwnedProjects(): void
    {
        $requests = [];
        $client = new GitHubRepositories($this->settings(), $this->cache(), function (string $url) use (&$requests): array {
            $requests[] = $url;
            if (count($requests) === 1) {
                return $this->response([
                    $this->repo(1, 'PERSONAL_WEB'),
                    array_replace($this->repo(2, 'ExampleFork'), ['fork' => true]),
                    $this->repo(3, 'J.A.R.V.I.S.'),
                    array_replace($this->repo(4, 'Hidden'), ['private' => true]),
                ], ['link' => '<https://api.github.com/user/123/repos?per_page=100&page=2>; rel="next"']);
            }

            return $this->response([
                $this->repo(1, 'PERSONAL_WEB'),
                $this->repo(5, 'examplefork'),
                array_replace($this->repo(6, 'Internal'), ['visibility' => 'internal']),
                array_replace($this->repo(7, 'Unowned'), ['owner' => ['login' => 'SomeoneElse']]),
                array_replace($this->repo(8, 'LaterPage'), ['archived' => true]),
            ]);
        });

        $result = $client->snapshot();
        $this->assertSame('fresh', $result['status']);
        $this->assertSame(['PERSONAL_WEB', 'ExampleFork', 'LaterPage'], array_column($result['repositories'], 'name'));
        $this->assertTrue($result['repositories']['gh-fixtureowner-2']['fork']);
        $this->assertSame('Archived', $result['repositories']['gh-fixtureowner-8']['state']);
        $this->assertStringContainsString('/users/FixtureOwner/repos?', $requests[1]);
        $this->assertStringEndsWith('&page=2', $requests[1]);
        $this->assertSame($result, $client->snapshot());
        $this->assertCount(2, $requests);
    }

    public function testRetainsTheLastCompleteSnapshotAndRespectsRateLimit(): void
    {
        $calls = 0;
        $client = new GitHubRepositories($this->settings(), $this->cache(), function () use (&$calls): array {
            $calls++;
            if ($calls === 1) {
                return $this->response([$this->repo(1, 'PERSONAL_WEB')]);
            }

            if ($calls === 2) {
                return $this->response([$this->repo(2, 'OnlyPartial')], [
                    'link' => '<https://api.github.com/user/123/repos?page=2>; rel="next"',
                ]);
            }

            return ['status' => 429, 'body' => '', 'headers' => ['retry-after' => '900']];
        });

        $initial = $client->snapshot();
        $stale = $client->snapshot(true);
        $this->assertSame('stale', $stale['status']);
        $this->assertSame($initial['repositories'], $stale['repositories']);
        $this->assertSame($stale, $client->snapshot(true));
        $this->assertCount(1, $client->cached());
        $this->assertSame(3, $calls);
    }

    public function testHandlesTimeoutWithoutMakingRepeatedRequests(): void
    {
        $calls = 0;
        $client = new GitHubRepositories($this->settings(), $this->cache(), static function () use (&$calls): array {
            $calls++;
            return ['status' => 0, 'body' => '', 'headers' => []];
        });

        $this->assertSame(['repositories' => [], 'status' => 'unavailable', 'fetchedAt' => 0], $client->snapshot());
        $client->snapshot();
        $this->assertSame(1, $calls);
    }

    private function settings(): ProjectPortfolio
    {
        $settings = new ProjectPortfolio();
        $settings->githubUsername = 'FixtureOwner';
        $settings->githubToken = '';

        return $settings;
    }

    private function cache(): CacheInterface
    {
        $cached = null;
        $cache = $this->createMock(CacheInterface::class);
        $cache->method('get')->willReturnCallback(static function () use (&$cached) {
            return $cached;
        });
        $cache->method('save')->willReturnCallback(static function ($key, $value) use (&$cached): bool {
            $cached = $value;
            return true;
        });

        return $cache;
    }

    private function repo(int $id, string $name): array
    {
        return [
            'id' => $id,
            'name' => $name,
            'owner' => ['login' => 'FixtureOwner'],
            'private' => false,
            'visibility' => 'public',
            'language' => 'PHP',
            'updated_at' => '2026-10-01T00:00:00Z',
        ];
    }

    private function response(array $items, array $headers = []): array
    {
        return ['status' => 200, 'body' => json_encode($items, JSON_THROW_ON_ERROR), 'headers' => $headers];
    }
}
