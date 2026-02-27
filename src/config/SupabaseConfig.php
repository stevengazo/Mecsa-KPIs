<?php

declare(strict_types=1);

namespace App\Config;

use RuntimeException;

final class SupabaseConfig
{
    private string $url;
    private string $anonKey;
    private string $serviceRole;
    private bool $isProduction;

    public function __construct()
    {
        $this->detectEnvironment();
        $this->loadEnvironmentVariables();
        $this->validate();
    }

    private function detectEnvironment(): void
    {
        $this->isProduction = false;

        if (isset($_SERVER['HTTP_HOST'])) {
            $this->isProduction = strpos($_SERVER['HTTP_HOST'], 'grupomecsa.net') !== false;
        }
    }

    private function loadEnvironmentVariables(): void
    {
        $this->url = getenv('SUPABASE_URL') ?: 'Demo...';
        $this->anonKey = getenv('SUPABASE_KEY') ?: 'demo...';
        $this->serviceRole = getenv('SUPABASE_SERVICE_ROLE') ?: 'demo...';

        // Override local si no es producción
        if (!$this->isProduction) {
            $localFile = dirname(__DIR__, 2) . '/local.supabase.php';

            if (file_exists($localFile)) {
                require $localFile;
            }
        }
    }

    private function validate(): void
    {
        if (empty($this->url) || empty($this->anonKey)) {
            throw new RuntimeException('Supabase configuration is incomplete.');
        }
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getAnonKey(): string
    {
        return $this->anonKey;
    }

    public function getServiceRole(): string
    {
        return $this->serviceRole;
    }

    public function isProduction(): bool
    {
        return $this->isProduction;
    }
}