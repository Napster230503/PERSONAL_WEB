<?php

namespace App\Libraries;

use Closure;
use CodeIgniter\Cache\CacheInterface;
use Config\ProjectPortfolio;
use JsonException;
use RuntimeException;

final class GitHubRepositories
{
    private const FRESH_TTL = 900;
    private const STALE_TTL = 604800;
    private const FAILURE_DELAY = 300;

    private string $username;
    private string $token;
    private string $cacheKey;
    private Closure $request;

    public function __construct(
        ProjectPortfolio $settings,
        private readonly CacheInterface $cache,
        ?Closure $request = null,
    ) {
        $name = trim($settings->githubUsername);
        $this->username = preg_match('/\A[a-z0-9](?:[a-z0-9-]{0,37}[a-z0-9])?\z/i', $name) ? $name : '';
        $this->token = trim($settings->githubToken);
        $this->cacheKey = 'portfolio_github_v1_' . strtolower($this->username);
        $this->request = $request ?? self::httpsGet(...);
    }

    public function profileUrl(): string
    {
        return 'https://github.com/' . $this->username;
    }

    /**
     * @return array{repositories: array, status: string, fetchedAt: int}
     */
    public function snapshot(bool $refresh = false): array
    {
        $stored = $this->cache->get($this->cacheKey) ?? [];
        if ($this->username === '' || $this->canUseCache($stored, $refresh)) {
            return $this->display($stored);
        }

        $lock = @fopen(WRITEPATH . 'cache/' . $this->cacheKey . '.lock', 'c');
        if ($lock === false) {
            return $this->display($stored);
        }

        try {
            if (! flock($lock, LOCK_EX | LOCK_NB)) {
                return $this->display($stored);
            }

            $stored = $this->cache->get($this->cacheKey) ?? [];
            if ($this->canUseCache($stored, $refresh)) {
                return $this->display($stored);
            }

            $retryAt = time() + self::FAILURE_DELAY;
            try {
                $repositories = $this->retrieve($retryAt);
                $stored = ['repositories' => $repositories, 'fetchedAt' => time(), 'retryAt' => 0];
            } catch (RuntimeException | JsonException) {
                $stored['retryAt'] = $retryAt;
            }

            $this->cache->save($this->cacheKey, $stored, self::STALE_TTL);

            return $this->display($stored);
        } finally {
            fclose($lock);
        }
    }

    public function cached(): array
    {
        return $this->display($this->cache->get($this->cacheKey) ?? [])['repositories'];
    }

    private function canUseCache(array $stored, bool $refresh): bool
    {
        return ($stored['retryAt'] ?? 0) > time()
            || (! $refresh && ($stored['fetchedAt'] ?? 0) + self::FRESH_TTL > time());
    }

    private function display(array $stored): array
    {
        $fetchedAt = $stored['fetchedAt'] ?? 0;
        $usable = $fetchedAt + self::STALE_TTL > time();

        return [
            'repositories' => $usable ? $stored['repositories'] : [],
            'status' => $usable ? (($stored['retryAt'] ?? 0) > time() || $fetchedAt + self::FRESH_TTL <= time() ? 'stale' : 'fresh') : 'unavailable',
            'fetchedAt' => $usable ? $fetchedAt : 0,
        ];
    }

    private function retrieve(int &$retryAt): array
    {
        $headers = [
            'Accept: application/vnd.github+json',
            'User-Agent: PERSONAL_WEB Portfolio',
            'X-GitHub-Api-Version: 2026-03-10',
        ];
        if ($this->token !== '' && preg_match('/\A[a-z0-9_]+\z/i', $this->token)) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }

        $url = 'https://api.github.com/users/' . rawurlencode($this->username) . '/repos?type=owner&sort=full_name&per_page=100&page=';
        $page = 1;
        $repositories = [];
        $names = [];
        do {
            $response = ($this->request)($url . $page, $headers);
            if ($response['status'] !== 200) {
                if (in_array($response['status'], [403, 429], true)) {
                    $delay = $response['headers']['retry-after'] ?? '';
                    $retryAfter = ctype_digit($delay) ? time() + (int) $delay : strtotime($delay);
                    $retryAt = max($retryAt, $retryAfter ?: 0, (int) ($response['headers']['x-ratelimit-reset'] ?? 0));
                }

                throw new RuntimeException('GitHub could not be reached.');
            }

            $items = json_decode($response['body'], true, 512, JSON_THROW_ON_ERROR);
            if (! is_array($items) || ! array_is_list($items)) {
                throw new RuntimeException('Unexpected GitHub response.');
            }

            foreach ($items as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $repository = $this->repository($item);
                if ($repository === null) {
                    continue;
                }
                $name = strtolower($repository['name']);
                if (! isset($repositories[$repository['id']]) && ! isset($names[$name])) {
                    $repositories[$repository['id']] = $repository;
                    $names[$name] = true;
                }
            }

            $page = $this->nextPage($response['headers']['link'] ?? '', $page);
        } while ($page !== null);

        return $repositories;
    }

    private function nextPage(string $link, int $page): ?int
    {
        if (! preg_match('/<([^>]+)>\s*;\s*rel="next"/i', $link, $parts)) {
            return null;
        }
        $url = parse_url($parts[1]);
        parse_str($url['query'] ?? '', $query);
        $next = filter_var($query['page'] ?? null, FILTER_VALIDATE_INT);

        if (($url['scheme'] ?? '') !== 'https' || ($url['host'] ?? '') !== 'api.github.com' || $next !== $page + 1) {
            throw new RuntimeException('Unexpected GitHub pagination link.');
        }

        // Rebuild the request from the original endpoint. Links can contain a numeric user path.
        return $next;
    }

    private function repository(array $item): ?array
    {
        $owner = $item['owner']['login'] ?? '';
        $name = $item['name'] ?? '';
        $id = $item['id'] ?? 0;
        if (($item['private'] ?? null) !== false || ($item['visibility'] ?? 'public') !== 'public'
            || ! is_string($owner) || strcasecmp($owner, $this->username) !== 0
            || ! is_string($name) || ! preg_match('/\A[a-z0-9_.-]{1,100}\z/i', $name)
            || in_array($name, ['.', '..'], true) || ! is_int($id) || $id < 1
            || preg_replace('/[^a-z0-9]/', '', strtolower($name)) === 'jarvis') {
            return null;
        }

        $date = $item['updated_at'] ?? '';
        $date = is_string($date) && preg_match('/\A(\d{4})-(\d{2})-(\d{2})T/', $date, $parts)
            && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]) ? substr($date, 0, 10) : '';
        $topics = is_array($item['topics'] ?? null) ? $item['topics'] : [];

        return [
            'id' => 'gh-' . strtolower($this->username) . '-' . $id,
            'url' => $this->profileUrl() . '/' . rawurlencode($name),
            'name' => $name,
            'description' => is_string($item['description'] ?? null) ? trim($item['description']) : '',
            'language' => is_string($item['language'] ?? null) ? trim($item['language']) : '',
            'topics' => array_values(array_unique(array_filter($topics, static fn ($topic): bool =>
                is_string($topic) && preg_match('/\A[a-z0-9-]{1,50}\z/i', $topic)
            ))),
            'updated' => $date,
            'fork' => ($item['fork'] ?? false) === true,
            'state' => ($item['disabled'] ?? false) === true ? 'Disabled' : (($item['archived'] ?? false) === true ? 'Archived' : ''),
        ];
    }

    private static function httpsGet(string $url, array $headers): array
    {
        $context = stream_context_create([
            'http' => ['header' => implode("\r\n", $headers), 'timeout' => 5, 'ignore_errors' => true, 'follow_location' => 0],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);
        $body = @file_get_contents($url, false, $context, 0, 8388608);
        $responseHeaders = [];
        $status = 0;

        foreach ($http_response_header ?? [] as $line) {
            if (preg_match('/\AHTTP\/\S+ (\d{3})\b/', $line, $parts)) {
                $status = (int) $parts[1];
                continue;
            }
            $pair = explode(':', $line, 2);
            if (count($pair) === 2) {
                $responseHeaders[strtolower($pair[0])] = trim($pair[1]);
            }
        }

        return ['status' => $body === false ? 0 : $status, 'headers' => $responseHeaders, 'body' => $body ?: ''];
    }
}
