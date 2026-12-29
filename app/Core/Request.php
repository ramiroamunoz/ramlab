<?php
declare(strict_types=1);

namespace RamLab\Core;

final class Request
{
    public array $params = [];
    private ?array $json = null;

    public function __construct(
        public readonly string $method,
        public readonly string $path,
        private readonly array $query,
        private readonly array $post,
        private readonly array $server,
        private readonly string $rawBody = ''
    ) {
    }

    public static function capture(string $basePath): self
    {
        $uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        if ($basePath !== '' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }
        $path = '/' . trim($uri, '/');
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $raw = (string) file_get_contents('php://input');
        return new self($method, $path, $_GET, $_POST, $_SERVER, $raw);
    }

    public function isJson(): bool
    {
        return str_contains($this->server['CONTENT_TYPE'] ?? '', 'application/json');
    }

    public function wantsJson(): bool
    {
        return str_starts_with($this->path, '/api/') || $this->isJson()
            || str_contains($this->server['HTTP_ACCEPT'] ?? '', 'application/json');
    }

    public function input(string $key, mixed $default = null): mixed
    {
        if ($this->isJson()) {
            $this->json ??= (array) (json_decode($this->rawBody, true) ?: []);
            return $this->json[$key] ?? $default;
        }
        return $this->post[$key] ?? $this->query[$key] ?? $default;
    }

    public function all(): array
    {
        if ($this->isJson()) {
            $this->json ??= (array) (json_decode($this->rawBody, true) ?: []);
            return $this->json;
        }
        return $this->post;
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function header(string $name): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return $this->server[$key] ?? null;
    }

    public function ip(): string
    {
        return (string) ($this->server['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public function userAgent(): string
    {
        return substr((string) ($this->server['HTTP_USER_AGENT'] ?? ''), 0, 255);
    }

    public function param(string $key): ?string
    {
        return $this->params[$key] ?? null;
    }
}
