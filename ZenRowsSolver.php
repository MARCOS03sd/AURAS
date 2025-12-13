<?php

class ZenRowsSolver {
    private $apiKey;
    private $apiUrl = 'https://api.zenrows.com/v1/';
    
    public function __construct($apiKey = null) {
        $this->apiKey = $apiKey ?: (defined('ZENROWS_API_KEY') ? ZENROWS_API_KEY : getenv('ZENROWS_API_KEY')) ?: '';
    }
    
    public function isConfigured() {
        return !empty($this->apiKey) && strlen($this->apiKey) > 10;
    }
    
    public function request($url, $options = []) {
        if (!$this->isConfigured()) {
            return ['error' => 'ZenRows API Key not configured', 'body' => '', 'code' => 0];
        }
        
        $params = array_merge([
            'url' => $url,
            'apikey' => $this->apiKey,
            'js_render' => 'true',
            'premium_proxy' => 'true',
            'antibot' => 'true',
        ], $options);
        
        $zenrowsUrl = $this->apiUrl . '?' . http_build_query($params);
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $zenrowsUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 120,
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => $error, 'body' => '', 'code' => 0];
        }
        
        return [
            'body' => $response,
            'code' => $httpCode,
            'error' => null,
            'success' => $httpCode >= 200 && $httpCode < 300
        ];
    }
    
    public function requestWithCaptchaBypass($url, $method = 'GET', $postData = null, $customHeaders = []) {
        $options = [
            'js_render' => 'true',
            'premium_proxy' => 'true',
            'antibot' => 'true',
        ];
        
        if (!empty($customHeaders['proxy_country'])) {
            $options['proxy_country'] = $customHeaders['proxy_country'];
        }
        
        return $this->request($url, $options);
    }
    
    public function solveRecaptchaV2($siteKey, $pageUrl) {
        $result = $this->request($pageUrl, [
            'js_render' => 'true',
            'premium_proxy' => 'true',
            'antibot' => 'true',
        ]);
        
        if ($result['success']) {
            if (preg_match('/g-recaptcha-response["\s]*[>:]["\s]*([^"<]+)/', $result['body'], $matches)) {
                return [
                    'success' => true,
                    'token' => $matches[1],
                    'method' => 'zenrows_bypass'
                ];
            }
        }
        
        return [
            'success' => false,
            'error' => $result['error'] ?? 'Could not extract token',
            'method' => 'zenrows_bypass'
        ];
    }
    
    public function solveRecaptchaV3($siteKey, $pageUrl, $action = 'submit', $minScore = 0.7) {
        return $this->solveRecaptchaV2($siteKey, $pageUrl);
    }
    
    public function solveTurnstile($siteKey, $pageUrl) {
        return $this->solveRecaptchaV2($siteKey, $pageUrl);
    }
    
    public function getStatus() {
        return [
            'configured' => $this->isConfigured(),
            'api_url' => $this->apiUrl,
            'method' => 'ZenRows Web Scraping API'
        ];
    }
    
    public function testConnection() {
        $testUrl = 'https://httpbin.org/ip';
        $result = $this->request($testUrl, ['js_render' => 'false', 'premium_proxy' => 'false', 'antibot' => 'false']);
        
        return [
            'configured' => $this->isConfigured(),
            'test_success' => $result['success'] ?? false,
            'test_response' => $result['body'] ?? '',
            'http_code' => $result['code'] ?? 0,
            'error' => $result['error'] ?? null
        ];
    }
}

function getZenRowsSolver() {
    static $solver = null;
    if ($solver === null) {
        $solver = new ZenRowsSolver();
    }
    return $solver;
}

function isZenRowsConfigured() {
    $solver = getZenRowsSolver();
    return $solver->isConfigured();
}

function requestWithZenRows($url, $options = []) {
    $solver = getZenRowsSolver();
    return $solver->request($url, $options);
}

function solveWithZenRows($siteKey, $pageUrl, $type = 'v2') {
    $solver = getZenRowsSolver();
    
    if ($type === 'v3') {
        return $solver->solveRecaptchaV3($siteKey, $pageUrl);
    } elseif ($type === 'turnstile') {
        return $solver->solveTurnstile($siteKey, $pageUrl);
    }
    
    return $solver->solveRecaptchaV2($siteKey, $pageUrl);
}

function testZenRowsConnection() {
    $solver = getZenRowsSolver();
    return $solver->testConnection();
}
?>
