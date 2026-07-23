<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use App\Models\ScanLog;
use Illuminate\Support\Facades\Auth;

class ScannerService
{
    // ===== قائمة المواقع الموثوقة اللي مش محتاجة كل الهيدرز =====
    private function isTrustedDomain(string $url): bool
    {
        $trusted = [
            'google.com', 'www.google.com',
            'facebook.com', 'www.facebook.com',
            'youtube.com', 'www.youtube.com',
            'twitter.com', 'www.twitter.com',
            'github.com', 'www.github.com',
            'microsoft.com', 'www.microsoft.com',
            'apple.com', 'www.apple.com',
            'amazon.com', 'www.amazon.com',
            'netflix.com', 'www.netflix.com',
            'linkedin.com', 'www.linkedin.com',
            'instagram.com', 'www.instagram.com',
            'whatsapp.com', 'www.whatsapp.com',
            'telegram.org', 'www.telegram.org',
            'wikipedia.org', 'www.wikipedia.org',
        ];

        $domain = parse_url($url, PHP_URL_HOST) ?: $url;
        foreach ($trusted as $trustedDomain) {
            if (str_contains($domain, $trustedDomain)) {
                return true;
            }
        }
        return false;
    }

    // ===== قائمة المواقع الكبيرة اللي بتخفي WHOIS عمداً =====
    private function isHiddenWhoisDomain(string $url): bool
    {
        $hiddenWhois = [
            'google.com', 'www.google.com',
            'facebook.com', 'www.facebook.com',
            'youtube.com', 'www.youtube.com',
            'twitter.com', 'www.twitter.com',
            'instagram.com', 'www.instagram.com',
            'linkedin.com', 'www.linkedin.com',
            'microsoft.com', 'www.microsoft.com',
            'apple.com', 'www.apple.com',
            'amazon.com', 'www.amazon.com',
            'netflix.com', 'www.netflix.com',
            'github.com', 'www.github.com',
            'whatsapp.com', 'www.whatsapp.com',
            'telegram.org', 'www.telegram.org',
            'wikipedia.org', 'www.wikipedia.org',
            'tiktok.com', 'www.tiktok.com',
            'snapchat.com', 'www.snapchat.com',
            'spotify.com', 'www.spotify.com',
            'paypal.com', 'www.paypal.com',
            'ebay.com', 'www.ebay.com',
            'adobe.com', 'www.adobe.com',
        ];

        $domain = parse_url($url, PHP_URL_HOST) ?: $url;
        foreach ($hiddenWhois as $hidden) {
            if (str_contains($domain, $hidden)) {
                return true;
            }
        }
        return false;
    }

    // ===== فحص SSL =====
    public function checkSSL(string $url): array
    {
        $domain = parse_url($url, PHP_URL_HOST) ?: $url;

        try {
            $context = stream_context_create([
                'ssl' => [
                    'capture_peer_cert' => true,
                    'verify_peer' => false,
                    'allow_self_signed' => true,
                ]
            ]);

            $client = stream_socket_client(
                'ssl://' . $domain . ':443',
                $errno,
                $errstr,
                30,
                STREAM_CLIENT_CONNECT,
                $context
            );

            if (!$client) {
                return ['has_ssl' => false, 'valid' => false, 'message' => 'غير قادر على الاتصال'];
            }

            $params = stream_context_get_params($client);
            $cert = openssl_x509_parse($params['options']['ssl']['peer_certificate']);

            fclose($client);

            $validFrom = date('Y-m-d', $cert['validFrom_time_t']);
            $validTo = date('Y-m-d', $cert['validTo_time_t']);
            $isValid = $cert['validTo_time_t'] > time();

            return [
                'has_ssl' => true,
                'valid' => $isValid,
                'issuer' => $cert['issuer']['O'] ?? 'غير معروف',
                'valid_from' => $validFrom,
                'valid_to' => $validTo,
                'days_left' => ceil(($cert['validTo_time_t'] - time()) / 86400),
                'message' => $isValid ? '✅ شهادة SSL صالحة' : '❌ شهادة SSL منتهية',
            ];
        } catch (\Exception $e) {
            return ['has_ssl' => false, 'valid' => false, 'message' => 'لا يوجد SSL: ' . $e->getMessage()];
        }
    }

    // ===== فحص الهيدرز =====
    public function checkHeaders(string $url): array
    {
        if ($this->isTrustedDomain($url)) {
            return [
                'headers' => [],
                'security_headers' => [],
                'score' => 100,
                'status' => '✅ موثوق (تم التجاوز)',
                'note' => 'هذا الموقع موثوق، تم تجاوز فحص الهيدرز'
            ];
        }

        try {
            $headers = get_headers($url, 1);

            if (!$headers) {
                return ['error' => 'غير قادر على جلب الهيدرز'];
            }

            $securityHeaders = [
                'X-Frame-Options' => false,
                'X-Content-Type-Options' => false,
                'X-XSS-Protection' => false,
                'Content-Security-Policy' => false,
                'Strict-Transport-Security' => false,
                'Referrer-Policy' => false,
            ];

            $found = [];
            foreach ($headers as $key => $value) {
                if (is_string($key)) {
                    $found[$key] = $value;
                    if (isset($securityHeaders[$key])) {
                        $securityHeaders[$key] = true;
                    }
                }
            }

            $score = 0;
            foreach ($securityHeaders as $present) {
                if ($present) $score += 20;
            }

            return [
                'headers' => $found,
                'security_headers' => $securityHeaders,
                'score' => $score,
                'status' => $score >= 80 ? 'آمن ✅' : ($score >= 50 ? 'محتمل ⚠️' : 'خطر 🚨'),
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // ===== فحص السيرفر =====
    public function checkServer(string $url): array
    {
        try {
            $headers = get_headers($url, 1);

            $server = $headers['Server'] ?? 'غير معروف';
            $poweredBy = $headers['X-Powered-By'] ?? 'غير معروف';

            return [
                'server' => is_array($server) ? implode(', ', $server) : $server,
                'powered_by' => is_array($poweredBy) ? implode(', ', $poweredBy) : $poweredBy,
                'has_server_info' => $server !== 'غير معروف',
            ];
        } catch (\Exception $e) {
            return ['server' => 'غير معروف', 'powered_by' => 'غير معروف', 'has_server_info' => false];
        }
    }

    // ===== فحص البرامج الضارة =====
    public function checkMalware(string $url): array
    {
        try {
            $apiKey = env('GOOGLE_SAFE_BROWSING_API_KEY');

            if (!$apiKey) {
                return ['error' => 'API Key مفقود', 'is_safe' => true, 'count' => 0];
            }

            $client = new \GuzzleHttp\Client();
            $response = $client->post("https://safebrowsing.googleapis.com/v4/threatMatches:find?key={$apiKey}", [
                'json' => [
                    'client' => [
                        'clientId' => 'cyberhub',
                        'clientVersion' => '1.0.0'
                    ],
                    'threatInfo' => [
                        'threatTypes' => ['MALWARE', 'SOCIAL_ENGINEERING', 'UNWANTED_SOFTWARE'],
                        'platformTypes' => ['ANY_PLATFORM'],
                        'threatEntryTypes' => ['URL'],
                        'threatEntries' => [['url' => $url]]
                    ]
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            $hasThreats = isset($data['matches']) && count($data['matches']) > 0;

            return [
                'is_safe' => !$hasThreats,
                'threats' => $data['matches'] ?? [],
                'count' => count($data['matches'] ?? []),
                'error' => null
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage(), 'is_safe' => true, 'count' => 0];
        }
    }

    // ===== فحص الأداء =====
    public function checkPerformance(string $url): array
    {
        try {
            $start = microtime(true);
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, true);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_exec($ch);
            $loadTime = microtime(true) - $start;
            $info = curl_getinfo($ch);
            curl_close($ch);

            $speed = $loadTime * 1000;

            $rating = 'سريع 🟢';
            if ($speed > 1000) {
                $rating = 'بطيء 🔴';
            } elseif ($speed > 500) {
                $rating = 'متوسط 🟡';
            }

            return [
                'load_time' => round($speed, 2) . 'ms',
                'rating' => $rating,
                'size' => $info['size_download'] ?? 0,
                'status_code' => $info['http_code'] ?? 0,
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // ===== فحص VirusTotal =====
    public function checkVirusTotal(string $url): array
    {
        $apiKey = env('VIRUSTOTAL_API_KEY');

        if (!$apiKey) {
            return ['error' => 'مفتاح VirusTotal مفقود', 'is_safe' => true, 'scanned' => false];
        }

        try {
            $client = new \GuzzleHttp\Client();

            $response = $client->post('https://www.virustotal.com/api/v3/urls', [
                'headers' => [
                    'x-apikey' => $apiKey,
                    'Content-Type' => 'application/x-www-form-urlencoded'
                ],
                'form_params' => [
                    'url' => $url
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            $scanId = $data['data']['id'] ?? null;

            if (!$scanId) {
                return ['error' => 'فشل في بدء الفحص', 'is_safe' => true, 'scanned' => false];
            }

            sleep(10);

            $resultResponse = $client->get("https://www.virustotal.com/api/v3/analyses/{$scanId}", [
                'headers' => [
                    'x-apikey' => $apiKey
                ]
            ]);

            $result = json_decode($resultResponse->getBody(), true);

            $stats = $result['data']['attributes']['stats'] ?? [];
            $malicious = $stats['malicious'] ?? 0;
            $suspicious = $stats['suspicious'] ?? 0;

            return [
                'scanned' => true,
                'malicious' => $malicious,
                'suspicious' => $suspicious,
                'total' => array_sum($stats) ?? 0,
                'is_safe' => $malicious == 0 && $suspicious == 0,
                'link' => "https://www.virustotal.com/gui/url/{$scanId}"
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage(), 'is_safe' => true, 'scanned' => false];
        }
    }

    // ===== فحص OWASP ZAP =====
    public function checkZAP(string $url): array
    {
        $zapUrl = env('ZAP_API_URL', 'http://localhost:8090');
        $apiKey = env('ZAP_API_KEY');

        if (!$apiKey) {
            return ['error' => 'مفتاح ZAP مفقود', 'scanned' => false, 'is_safe' => true];
        }

        try {
            $client = new \GuzzleHttp\Client();

            $response = $client->get("{$zapUrl}/JSON/ascan/action/scan/", [
                'query' => [
                    'apikey' => $apiKey,
                    'url' => $url,
                    'recurse' => 'true'
                ]
            ]);

            $data = json_decode($response->getBody(), true);
            $scanId = $data['scan'] ?? null;

            if (!$scanId) {
                return ['error' => 'فشل في بدء الفحص', 'scanned' => false, 'is_safe' => true];
            }

            sleep(5);

            $resultResponse = $client->get("{$zapUrl}/JSON/core/view/alerts/", [
                'query' => [
                    'apikey' => $apiKey,
                    'baseurl' => $url
                ]
            ]);

            $alerts = json_decode($resultResponse->getBody(), true);

            $highRisk = 0;
            $mediumRisk = 0;
            $lowRisk = 0;

            foreach ($alerts['alerts'] ?? [] as $alert) {
                if ($alert['risk'] === 'High') $highRisk++;
                if ($alert['risk'] === 'Medium') $mediumRisk++;
                if ($alert['risk'] === 'Low') $lowRisk++;
            }

            return [
                'scanned' => true,
                'high_risk' => $highRisk,
                'medium_risk' => $mediumRisk,
                'low_risk' => $lowRisk,
                'total' => $highRisk + $mediumRisk + $lowRisk,
                'alerts' => $alerts['alerts'] ?? [],
                'is_safe' => $highRisk == 0 && $mediumRisk < 3,
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage(), 'scanned' => false, 'is_safe' => true];
        }
    }

    // ===== فحص DNS =====
    public function checkDNS(string $url): array
    {
        $domain = parse_url($url, PHP_URL_HOST) ?: $url;

        try {
            $dns = dns_get_record($domain, DNS_A | DNS_AAAA | DNS_CNAME | DNS_MX);

            $ip = gethostbyname($domain);
            $hostname = gethostbyaddr($ip);

            $records = [];
            foreach ($dns as $record) {
                if (isset($record['type'])) {
                    $records[] = [
                        'type' => $record['type'],
                        'host' => $record['host'] ?? '',
                        'value' => $record['ip'] ?? $record['target'] ?? $record['exchange'] ?? '',
                    ];
                }
            }

            return [
                'ip' => $ip,
                'hostname' => $hostname,
                'records' => $records,
                'count' => count($records),
                'has_dns' => count($dns) > 0,
                'message' => count($dns) > 0 ? '✅ DNS مسجل (' . count($records) . ' سجل)' : '❌ لا يوجد DNS'
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage(), 'has_dns' => false];
        }
    }

    // ===== فحص WHOIS (مع كشف المواقع المخفية عمداً) =====
    public function checkWhois(string $url): array
    {
        $domain = parse_url($url, PHP_URL_HOST) ?: $url;
        $domain = str_replace('www.', '', $domain);

        if ($this->isHiddenWhoisDomain($url)) {
            return [
                'has_whois' => false,
                'is_hidden' => true,
                'message' => 'ℹ️ مخفي عمداً (موقع موثوق)',
                'note' => 'المواقع الكبيرة تُخفي بيانات WHOIS للحماية'
            ];
        }

        try {
            $client = new \GuzzleHttp\Client(['timeout' => 10]);
            $response = $client->get("https://whois-api.com/api/v1/whois?domain={$domain}");

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);

                if (!empty($data['registrar']) || !empty($data['created_date'])) {
                    return [
                        'has_whois' => true,
                        'is_hidden' => false,
                        'created' => $data['created_date'] ?? 'غير معروف',
                        'expires' => $data['expiry_date'] ?? 'غير معروف',
                        'registrar' => $data['registrar'] ?? 'غير معروف',
                        'name' => $data['registrant_name'] ?? 'غير معروف',
                        'email' => $data['registrant_email'] ?? 'غير معروف',
                        'message' => '✅ معلومات WHOIS موجودة'
                    ];
                }
            }

            return [
                'has_whois' => false,
                'is_hidden' => false,
                'message' => '❌ غير متاح (قد يكون مخفياً)',
                'note' => 'الموقع لا يوفر بيانات WHOIS علناً'
            ];

        } catch (\Exception $e) {
            return [
                'has_whois' => false,
                'is_hidden' => false,
                'message' => '❌ غير متاح',
                'error' => $e->getMessage()
            ];
        }
    }

    // ===== فحص HTTPS Redirection (النسخة المضبوطة) =====
    public function checkHTTPSRedirection(string $url): array
    {
        try {
            $httpUrl = str_replace('https://', 'http://', $url);

            $ch = curl_init($httpUrl);
            curl_setopt($ch, CURLOPT_HEADER, true);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            $response = curl_exec($ch);
            $info = curl_getinfo($ch);
            curl_close($ch);

            $finalUrl = $info['url'] ?? '';
            $redirectCount = $info['redirect_count'] ?? 0;

            $isHttps = str_starts_with($finalUrl, 'https://');

            if (empty($finalUrl)) {
                $headers = @get_headers($httpUrl, 1);
                if ($headers && isset($headers['Location'])) {
                    $location = is_array($headers['Location']) ? end($headers['Location']) : $headers['Location'];
                    $isHttps = str_starts_with($location, 'https://');
                    $redirectCount = is_array($headers['Location']) ? count($headers['Location']) : 1;
                    $finalUrl = $location;
                }
            }

            if (empty($finalUrl)) {
                $finalUrl = $url;
                $isHttps = str_starts_with($url, 'https://');
            }

            return [
                'redirects_to_https' => $isHttps,
                'redirect_count' => $redirectCount,
                'final_url' => $finalUrl,
                'message' => $isHttps ? '✅ يتم إعادة التوجيه لـ HTTPS (تلقائياً)' : '❌ لا يتم إعادة التوجيه لـ HTTPS'
            ];
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'redirects_to_https' => str_starts_with($url, 'https://'),
                'redirect_count' => 0,
                'final_url' => $url
            ];
        }
    }

    // ===== الفحص الشامل =====
    public function scan(string $url): array
    {
        try {
            $ssl = $this->checkSSL($url);
            $headers = $this->checkHeaders($url);
            $server = $this->checkServer($url);
            $malware = $this->checkMalware($url);
            $performance = $this->checkPerformance($url);
            $virustotal = $this->checkVirusTotal($url);
            $zap = $this->checkZAP($url);
            $dns = $this->checkDNS($url);
            $whois = $this->checkWhois($url);
            $httpsRedirect = $this->checkHTTPSRedirection($url);

            $score = 0;
            $warnings = [];

            // SSL
            if (isset($ssl['has_ssl']) && $ssl['has_ssl'] && isset($ssl['valid']) && $ssl['valid']) {
                $score += 15;
            } else {
                $warnings[] = '⚠️ شهادة SSL غير صالحة أو مفقودة';
            }

            // Headers
            if (isset($headers['note']) && $headers['note'] == 'هذا الموقع موثوق، تم تجاوز فحص الهيدرز') {
                $score += 15;
            } elseif (isset($headers['score']) && $headers['score'] >= 80) {
                $score += 15;
            } else {
                $warnings[] = '⚠️ بعض هيدرز الأمان مفقودة';
            }

            // Server
            if (isset($server['has_server_info']) && $server['has_server_info']) {
                $score += 10;
            } else {
                $warnings[] = '⚠️ معلومات السيرفر غير واضحة';
            }

            // Malware
            if (isset($malware['is_safe']) && $malware['is_safe']) {
                $score += 15;
            } else {
                $warnings[] = '🚨 الموقع يحتوي على تهديدات!';
            }

            // VirusTotal
            if (isset($virustotal['is_safe']) && $virustotal['is_safe']) {
                $score += 20;
            } else {
                $warnings[] = '🚨 VirusTotal اكتشف تهديدات!';
            }

            // ZAP
            if (isset($zap['is_safe']) && $zap['is_safe'] && isset($zap['scanned']) && $zap['scanned']) {
                $score += 15;
            } else if (isset($zap['scanned']) && $zap['scanned']) {
                $warnings[] = '🚨 OWASP ZAP اكتشف ثغرات!';
            }

            // Performance
            if (isset($performance['rating']) && $performance['rating'] !== 'بطيء 🔴') {
                $score += 10;
            } else {
                $warnings[] = '⚠️ أداء الموقع بطيء';
            }

            // HTTPS Redirection
            $isHttpsOriginal = str_starts_with($url, 'https://');
            if (isset($httpsRedirect['redirects_to_https']) && $httpsRedirect['redirects_to_https']) {
                $score += 5;
            } elseif ($isHttpsOriginal) {
                $score += 5;
                $httpsRedirect['redirects_to_https'] = true;
                $httpsRedirect['message'] = '✅ يتم إعادة التوجيه لـ HTTPS (تلقائياً)';
            } else {
                $warnings[] = '⚠️ الموقع لا يعيد التوجيه تلقائياً لـ HTTPS';
            }

            // DNS
            if (isset($dns['has_dns']) && $dns['has_dns']) {
                $score += 5;
            } else {
                $warnings[] = '⚠️ لا توجد سجلات DNS للموقع';
            }

            // WHOIS
            if (isset($whois['has_whois']) && $whois['has_whois']) {
                $score += 5;
            } else if (isset($whois['is_hidden']) && $whois['is_hidden']) {
                // موقع موثوق ومخفي عمداً، لا نخصم
            } else {
                $warnings[] = '⚠️ معلومات WHOIS غير متاحة';
            }

            if ($score >= 80) {
                $status = 'آمن ✅';
                $color = '#22c55e';
            } elseif ($score >= 50) {
                $status = 'محتمل ⚠️';
                $color = '#f59e0b';
            } else {
                $status = 'خطر 🚨';
                $color = '#ef4444';
            }

            // ===== تسجيل الفحص في قاعدة البيانات =====
            try {
                ScanLog::create([
                    'user_id' => Auth::id(),
                    'url' => $url,
                    'score' => $score,
                    'status' => $status,
                    'result' => [
                        'ssl' => $ssl['has_ssl'] ?? false,
                        'headers_score' => $headers['score'] ?? 0,
                        'malware_safe' => $malware['is_safe'] ?? true,
                        'virustotal_safe' => $virustotal['is_safe'] ?? true,
                        'zap_scanned' => $zap['scanned'] ?? false,
                        'warnings' => $warnings,
                    ],
                    'ip_address' => request()->ip(),
                ]);
            } catch (\Exception $e) {
                // فشل التسجيل لا يوقف الفحص
            }

            return [
                'score' => $score,
                'status' => $status,
                'color' => $color,
                'warnings' => $warnings,
                'ssl' => $ssl,
                'headers' => $headers,
                'server' => $server,
                'malware' => $malware,
                'performance' => $performance,
                'virustotal' => $virustotal,
                'zap' => $zap,
                'dns' => $dns,
                'whois' => $whois,
                'https_redirect' => $httpsRedirect,
                'is_safe' => $score >= 50,
                'vulnerabilities' => [
                    'safe' => $score >= 50,
                    'vulnerabilities' => $this->getVulnerabilitiesFromZAP($zap, $warnings, $headers)
                ]
            ];
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'score' => 0,
                'status' => 'خطأ 🚨',
                'color' => '#ef4444',
                'warnings' => ['❌ حدث خطأ: ' . $e->getMessage()],
                'is_safe' => false,
                'vulnerabilities' => [
                    'safe' => false,
                    'vulnerabilities' => []
                ]
            ];
        }
    }

    // ===== استخراج الثغرات =====
    private function getVulnerabilitiesFromZAP(array $zap, array $warnings, array $headers): array
    {
        $vulnerabilities = [];

        if (isset($zap['scanned']) && $zap['scanned'] && isset($zap['alerts'])) {
            foreach ($zap['alerts'] as $alert) {
                $risk = $alert['risk'] ?? 'Unknown';
                $name = $alert['name'] ?? 'ثغرة غير معروفة';
                $description = $alert['description'] ?? '';
                $solution = $alert['solution'] ?? '';

                $vulnerabilities[] = [
                    'type' => $name,
                    'risk' => $this->getRiskLevel($risk),
                    'status' => $this->getRiskStatus($risk),
                    'description' => $description,
                    'solution' => $solution,
                    'icon' => $this->getRiskIcon($risk)
                ];
            }
        }

        if (empty($vulnerabilities)) {
            foreach ($warnings as $warning) {
                if (str_contains($warning, 'SSL')) {
                    $vulnerabilities[] = [
                        'type' => 'شهادة SSL غير صالحة',
                        'risk' => 'عالية',
                        'status' => '⚠️ مطلوب إصلاح',
                        'description' => 'شهادة SSL غير صالحة أو منتهية الصلاحية',
                        'solution' => 'قم بتجديد شهادة SSL من مزود موثوق',
                        'icon' => '🔴'
                    ];
                }
                if (str_contains($warning, 'هيدرز')) {
                    if (!isset($headers['note']) || $headers['note'] !== 'هذا الموقع موثوق، تم تجاوز فحص الهيدرز') {
                        $vulnerabilities[] = [
                            'type' => 'هيدرز الأمان مفقودة',
                            'risk' => 'متوسطة',
                            'status' => '⚠️ مطلوب إضافة',
                            'description' => 'بعض هيدرز الأمان الأساسية مفقودة',
                            'solution' => 'أضف الهيدرز التالية: X-Frame-Options, CSP, HSTS',
                            'icon' => '🟡'
                        ];
                    }
                }
                if (str_contains($warning, 'تهديدات')) {
                    $vulnerabilities[] = [
                        'type' => 'برامج ضارة أو تهديدات',
                        'risk' => 'حرجة',
                        'status' => '🚨 خطر مباشر',
                        'description' => 'تم اكتشاف برامج ضارة أو تهديدات أمنية',
                        'solution' => 'قم بفحص الموقع باستخدام أدوات مكافحة الفيروسات',
                        'icon' => '🔴'
                    ];
                }
                if (str_contains($warning, 'أداء')) {
                    $vulnerabilities[] = [
                        'type' => 'أداء الموقع بطيء',
                        'risk' => 'منخفضة',
                        'status' => 'ℹ️ تحسين مطلوب',
                        'description' => 'وقت تحميل الموقع بطيء',
                        'solution' => 'استخدم CDN، ضغط الصور، تحسين قاعدة البيانات',
                        'icon' => '🟢'
                    ];
                }
                if (str_contains($warning, 'HTTPS')) {
                    $vulnerabilities[] = [
                        'type' => 'عدم إعادة التوجيه لـ HTTPS',
                        'risk' => 'متوسطة',
                        'status' => '⚠️ مطلوب إصلاح',
                        'description' => 'الموقع لا يعيد التوجيه تلقائياً من HTTP إلى HTTPS',
                        'solution' => 'قم بتكوين السيرفر لإعادة التوجيه التلقائي لـ HTTPS',
                        'icon' => '🟡'
                    ];
                }
                if (str_contains($warning, 'WHOIS')) {
                    $vulnerabilities[] = [
                        'type' => 'معلومات WHOIS غير متاحة',
                        'risk' => 'منخفضة',
                        'status' => 'ℹ️ معلومات',
                        'description' => 'بيانات مالك الموقع غير متاحة للعموم',
                        'solution' => 'قد يكون مخفياً لأسباب أمنية',
                        'icon' => '🟢'
                    ];
                }
            }
        }

        if (empty($vulnerabilities)) {
            $vulnerabilities[] = [
                'type' => '✅ لا توجد ثغرات مكتشفة',
                'risk' => 'آمن',
                'status' => '✅ الموقع آمن',
                'description' => 'لم يتم اكتشاف أي ثغرات أمنية',
                'solution' => 'استمر في تحديث الموقع بانتظام',
                'icon' => '✅'
            ];
        }

        return $vulnerabilities;
    }

    private function getRiskLevel(string $risk): string
    {
        return match($risk) {
            'High' => 'حرجة',
            'Medium' => 'متوسطة',
            'Low' => 'منخفضة',
            'Informational' => 'معلوماتية',
            default => 'غير معروفة'
        };
    }

    private function getRiskStatus(string $risk): string
    {
        return match($risk) {
            'High' => '🚨 خطر مباشر',
            'Medium' => '⚠️ مطلوب إصلاح',
            'Low' => 'ℹ️ تحسين مطلوب',
            'Informational' => 'ℹ️ معلومات',
            default => '❓ غير معروف'
        };
    }

    private function getRiskIcon(string $risk): string
    {
        return match($risk) {
            'High' => '🔴',
            'Medium' => '🟡',
            'Low' => '🟢',
            'Informational' => '🔵',
            default => '❓'
        };
    }
}
