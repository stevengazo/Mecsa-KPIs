<?php

namespace App\Services;

use App\Config\SupabaseConfig;

class SupabaseClient
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct(SupabaseConfig $config, bool $useServiceRole = false)
    {
        $this->baseUrl = $config->getRestUrl();
        $this->apiKey = $useServiceRole
            ? $config->getServiceRole()
            : $config->getAnonKey();
    }

    private function consoleLog($label, $data)
    {
        // Convierte el array u objeto en JSON seguro para JS
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        echo "<script>console.log('$label:', $json);</script>";
    }

    private function request(string $method, string $endpoint, array $data = [])
    {
        $ch = curl_init();
        $url = $this->baseUrl . $endpoint;

        if ($method === 'GET' && !empty($data)) {
            $url .= '?' . http_build_query($data);
        }

        $headers = [
            "apikey: {$this->apiKey}",
            "Authorization: Bearer {$this->apiKey}",
            "Content-Type: application/json",
            "Prefer: return=representation",
            "Accept-Profile: KPIS",
            "Content-Profile: KPIS"
        ];

        if (in_array($method, ['POST', 'PATCH', 'PUT']) && !empty($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        // ==== DEBUG CONSOLA DEL NAVEGADOR ====
        $this->consoleLog('Supabase Request', [
            'method' => $method,
            'url' => $url,
            'headers' => $headers,
            'body' => $data
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        $this->consoleLog('Supabase Response', [
            'status' => $httpCode,
            'curl_error' => $curlError,
            'body' => json_decode($response, true)
        ]);

        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }

    public function select(string $table, array $filters = [])
    {
        return $this->request('GET', $table, $filters);
    }

    public function insert(string $table, array $data)
    {
        return $this->request('POST', $table, $data);
    }

    public function update(string $table, array $data, string $filter)
    {
        return $this->request('PATCH', "{$table}?{$filter}", $data);
    }

    public function delete(string $table, string $filter)
    {
        return $this->request('DELETE', "{$table}?{$filter}");
    }
}
