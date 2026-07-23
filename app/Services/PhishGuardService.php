<?php

namespace App\Services;

use Illuminate\Support\Str;

class PhishGuardService
{
    protected $trustedDomains = [
        'google.com', 'www.google.com',
        'facebook.com', 'www.facebook.com',
        'youtube.com', 'www.youtube.com',
        'twitter.com', 'www.twitter.com',
        'instagram.com', 'www.instagram.com',
        'linkedin.com', 'www.linkedin.com',
        'github.com', 'www.github.com',
        'microsoft.com', 'www.microsoft.com',
        'apple.com', 'www.apple.com',
        'amazon.com', 'www.amazon.com',
        'netflix.com', 'www.netflix.com',
        'spotify.com', 'www.spotify.com',
        'whatsapp.com', 'www.whatsapp.com',
        'telegram.org', 'www.telegram.org',
        'wikipedia.org', 'www.wikipedia.org',
        'laravel.com', 'www.laravel.com',
        'cyberhub.com', 'www.cyberhub.com'
    ];

    protected $shorteners = ['bit.ly', 'tinyurl.com', 'goo.gl', 'shorturl.at', 'ow.ly', 'is.gd'];

    public function analyze(string $url): array
    {
        $score = 0;
        $warnings = [];
        $isSafe = true;

        $expandedUrl = $this->expandShortUrl($url);
        $domain = parse_url($expandedUrl, PHP_URL_HOST);
        
        if (!$domain) {
            return [
                'score' => 0,
                'is_safe' => false,
                'warnings' => ['رابط غير صالح'],
                'domain' => 'غير معروف',
                'expanded_url' => $expandedUrl,
                'status' => 'خطر 🚨',
                'color' => 'red',
                'has_https' => false,
                'is_trusted' => false,
            ];
        }

        $isTrusted = false;
        foreach ($this->trustedDomains as $trusted) {
            if (Str::endsWith($domain, $trusted)) {
                $isTrusted = true;
                $score += 40;
                break;
            }
        }

        if (!$isTrusted) {
            $warnings[] = '⚠️ النطاق غير موثوق';
            $score -= 10;
        }

        if (parse_url($expandedUrl, PHP_URL_SCHEME) === 'https') {
            $score += 20;
        } else {
            $warnings[] = '⚠️ الرابط لا يستخدم HTTPS';
            $score -= 15;
        }

        if (strlen($expandedUrl) > 100) {
            $warnings[] = '⚠️ رابط طويل جداً';
            $score -= 10;
        }

        foreach ($this->shorteners as $shortener) {
            if (Str::contains($domain, $shortener)) {
                $warnings[] = '⚠️ رابط مختصر';
                $score -= 15;
                break;
            }
        }

        if (Str::contains($expandedUrl, '@')) {
            $warnings[] = '🚨 يحتوي على @ (تصيد)';
            $score -= 30;
            $isSafe = false;
        }

        if (preg_match('/\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}/', $domain)) {
            $warnings[] = '🚨 يستخدم IP بدلاً من النطاق';
            $score -= 20;
            $isSafe = false;
        }

        $score = max(0, min(100, $score));

        if ($score >= 80) {
            $status = 'آمن ✅';
            $color = 'green';
            $isSafe = true;
        } elseif ($score >= 50) {
            $status = 'محتمل ⚠️';
            $color = 'orange';
            $isSafe = true;
        } elseif ($score >= 30) {
            $status = 'مشبوه ⚠️';
            $color = 'orange';
            $isSafe = false;
        } else {
            $status = 'خطر 🚨';
            $color = 'red';
            $isSafe = false;
        }

        return [
            'url' => $url,
            'expanded_url' => $expandedUrl,
            'domain' => $domain,
            'score' => $score,
            'status' => $status,
            'color' => $color,
            'is_safe' => $isSafe,
            'warnings' => $warnings,
            'is_trusted' => $isTrusted,
            'has_https' => parse_url($expandedUrl, PHP_URL_SCHEME) === 'https',
        ];
    }

    public function expandShortUrl(string $url): string
    {
        try {
            $client = new \GuzzleHttp\Client([
                'timeout' => 10,
                'allow_redirects' => ['track_redirects' => true]
            ]);
            $response = $client->get($url);
            $redirects = $response->getHeader('X-Guzzle-Redirect-History');
            $lastUrl = end($redirects);
            return $lastUrl ?: $url;
        } catch (\Exception $e) {
            return $url;
        }
    }

    public function checkGoogleSafeBrowsing(string $url): array
    {
        $apiKey = env('GOOGLE_SAFE_BROWSING_API_KEY');
        
        if (!$apiKey) {
            return [
                'error' => 'API Key مفقود',
                'is_safe' => true,
                'matches' => []
            ];
        }

        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->post("https://safebrowsing.googleapis.com/v4/threatMatches:find?key={$apiKey}", [
                'json' => [
                    'client' => [
                        'clientId' => 'cyberhub',
                        'clientVersion' => '1.0.0'
                    ],
                    'threatInfo' => [
                        'threatTypes' => ['MALWARE', 'SOCIAL_ENGINEERING', 'UNWANTED_SOFTWARE', 'POTENTIALLY_HARMFUL_APPLICATION'],
                        'platformTypes' => ['ANY_PLATFORM'],
                        'threatEntryTypes' => ['URL'],
                        'threatEntries' => [
                            ['url' => $url]
                        ]
                    ]
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            $hasMatches = isset($data['matches']) && count($data['matches']) > 0;

            return [
                'is_safe' => !$hasMatches,
                'matches' => $data['matches'] ?? [],
                'count' => count($data['matches'] ?? []),
                'error' => null
            ];

        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'is_safe' => true,
                'matches' => []
            ];
        }
    }
}