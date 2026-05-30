<?php

namespace Norynth\Logistics;

use Psr\Http\Client\ClientInterface;

class Client
{
    private string $apiKey;
    private string $baseUrl;
    private ?ClientInterface $httpClient;

    public function __construct(array $config = [])
    {
        $this->apiKey = $config['api_key'] ?? $_ENV['NORYNTH_API_KEY'] ?? '';
        $this->baseUrl = $config['base_url'] ?? 'https://api.logistics.norynth.com/v1';
        $this->httpClient = $config['http_client'] ?? null;
    }

    public function request(string $method, string $path, array $options = []): array
    {
        // HTTP request logic with retries, auth headers, rate limiting
        return [];
    }

    public function __get(string $name): mixed
    {
        $services = ['fleet', 'routes', 'tracking', 'carrier', 'analytics'];
        $class = 'Norynth\\Logistics\\' . ucfirst($name);
        if (in_array($name, $services) && class_exists($class)) {
            return new $class($this);
        }
        return null;
    }
}
