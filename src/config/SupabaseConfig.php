<?php

namespace App\Config;

class SupabaseConfig
{
    private string $url;
    private string $anonKey;
    private string $serviceRole;

    public function __construct()
    {
        $this->url = rtrim(getenv('SUPABASE_URL'), '/');
        $this->anonKey = getenv('SUPABASE_ANON_KEY');
        $this->serviceRole = getenv('SUPABASE_SERVICE_ROLE');
    }

    public function getRestUrl(): string
    {
        return $this->url . '/rest/v1/';
    }

    public function getAnonKey(): string
    {
        return $this->anonKey;
    }

    public function getServiceRole(): string
    {
        return $this->serviceRole;
    }
}