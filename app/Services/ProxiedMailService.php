<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ProxiedMailService
{
    protected $apiToken;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiToken = env('PROXIEDMAIL_API_TOKEN');
        $this->baseUrl = 'https://proxiedmail.com/api/v1';
    }

    // ===== إنشاء بريد مؤقت =====
    public function createProxyEmail()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiToken,
            'Accept' => 'application/json',
        ])->post($this->baseUrl . '/proxy-emails', [
            'domain' => 'proxiedmail.com',
            'enabled' => true,
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    // ===== جلب الرسائل =====
    public function getMessages($proxyEmailId)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiToken,
            'Accept' => 'application/json',
        ])->get($this->baseUrl . '/proxy-emails/' . $proxyEmailId . '/received-emails');

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    // ===== جلب محتوى رسالة =====
    public function getMessageContent($messageId)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiToken,
            'Accept' => 'application/json',
        ])->get($this->baseUrl . '/received-emails/' . $messageId);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    // ===== حذف بريد مؤقت =====
    public function deleteProxyEmail($proxyEmailId)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiToken,
            'Accept' => 'application/json',
        ])->delete($this->baseUrl . '/proxy-emails/' . $proxyEmailId);

        return $response->successful();
    }
}