<?php

declare(strict_types=1);

namespace App\Services;

use App\Config\SupabaseConfig;
use Exception;

final class SupabaseClient
{
    private SupabaseConfig $config;

    public function __construct(SupabaseConfig $config)
    {
        $this->config = $config;
    }
    public function request(
        string $method,
        string $endpoint,
        array $data = [],
        bool $useServiceRole = false,
        string $schema = 'public'
    ): array {

        $url = rtrim($this->config->getUrl(), '/') . '/rest/v1/' . $endpoint;

        $key = $useServiceRole
            ? $this->config->getServiceRole()
            : $this->config->getAnonKey();

        $headers = [
            "Content-Type: application/json",
            "apikey: {$key}",
            "Authorization: Bearer {$key}",
            "Accept-Profile: {$schema}",
            "Content-Profile: {$schema}"
        ];

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        if (!empty($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);

        if ($response === false) {
            throw new Exception(curl_error($ch));
        }

        curl_close($ch);

        return json_decode($response, true) ?? [];
    }
}
