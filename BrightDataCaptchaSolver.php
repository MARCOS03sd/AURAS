<?php
/**
 * Bright Data CAPTCHA Solver
 * Uses Bright Data Web Unlocker API (Direct API method)
 * Token configurado en secrets como BRIGHTDATA_API_TOKEN
 */

class BrightDataCaptchaSolver {
    private $apiToken;
    private $zoneName;
    private $apiUrl = 'https://api.brightdata.com/request';
    
    private static $defaultZone = 'web_unlocker2';
    
    public function __construct($apiToken = null, $zoneName = null) {
        $this->apiToken = $apiToken ?: (defined('BRIGHTDATA_API_TOKEN') ? BRIGHTDATA_API_TOKEN : getenv('BRIGHTDATA_API_TOKEN')) ?: '';
        $this->zoneName = $zoneName ?: (defined('BRIGHTDATA_ZONE') ? BRIGHTDATA_ZONE : getenv('BRIGHTDATA_ZONE')) ?: self::$defaultZone;
        $this->apiToken = trim($this->apiToken);
    }
    
    public function isConfigured() {
        return !empty($this->apiToken);
    }
    
    public function getZone() {
        return $this->zoneName;
    }
    
    /**
     * Make a request through Bright Data Web Unlocker API
     * Automatically handles CAPTCHAs, JavaScript rendering, etc.
     */
    public function request($url, $options = []) {
        if (!$this->isConfigured()) {
            return ['error' => 'Bright Data API Token not configured', 'body' => '', 'code' => 0];
        }
        
        $requestData = [
            'zone' => $this->zoneName,
            'url' => $url,
            'format' => $options['format'] ?? 'raw'
        ];
        
        if (isset($options['method'])) {
            $requestData['method'] = $options['method'];
        }
        
        if (isset($options['headers'])) {
            $requestData['headers'] = $options['headers'];
        }
        
        if (isset($options['body'])) {
            $requestData['body'] = $options['body'];
        }
        
        if (isset($options['country'])) {
            $requestData['country'] = $options['country'];
        }
        
        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($requestData),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiToken
            ],
            CURLOPT_TIMEOUT => 120,
            CURLOPT_SSL_VERIFYPEER => true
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
    
    /**
     * Request a URL that may have CAPTCHA protection
     * Bright Data Web Unlocker handles CAPTCHA automatically
     */
    public function requestWithCaptchaBypass($url, $method = 'GET', $data = null, $headers = []) {
        $options = [
            'method' => $method,
            'format' => 'raw'
        ];
        
        if (!empty($headers)) {
            $options['headers'] = $headers;
        }
        
        if ($data !== null) {
            $options['body'] = is_array($data) ? json_encode($data) : $data;
        }
        
        return $this->request($url, $options);
    }
    
    /**
     * Solve reCAPTCHA by loading the page through Web Unlocker
     * The service handles CAPTCHA automatically
     */
    public function solveRecaptchaV2($siteKey, $pageUrl, $isInvisible = false) {
        $result = $this->request($pageUrl, ['format' => 'raw']);
        
        if (isset($result['error'])) {
            return ['error' => $result['error']];
        }
        
        if ($result['success']) {
            return [
                'success' => true,
                'token' => 'BRIGHTDATA_BYPASS',
                'response' => $result['body'],
                'method' => 'web_unlocker'
            ];
        }
        
        return ['error' => 'Failed to bypass CAPTCHA: HTTP ' . $result['code']];
    }
    
    /**
     * Solve reCAPTCHA v3 by loading through Web Unlocker
     */
    public function solveRecaptchaV3($siteKey, $pageUrl, $action = 'submit', $minScore = 0.7) {
        return $this->solveRecaptchaV2($siteKey, $pageUrl);
    }
    
    /**
     * Solve Turnstile by loading through Web Unlocker
     */
    public function solveTurnstile($siteKey, $pageUrl) {
        return $this->solveRecaptchaV2($siteKey, $pageUrl);
    }
    
    /**
     * Test connection to Bright Data API
     */
    public function testConnection() {
        $testUrl = 'https://geo.brdtest.com/welcome.txt?product=unlocker&method=api';
        $result = $this->request($testUrl);
        
        return [
            'configured' => $this->isConfigured(),
            'test_success' => $result['success'] ?? false,
            'test_response' => $result['body'] ?? '',
            'http_code' => $result['code'] ?? 0,
            'error' => $result['error'] ?? null
        ];
    }
    
    /**
     * Get status info
     */
    public function getStatus() {
        return [
            'configured' => $this->isConfigured(),
            'zone' => $this->zoneName,
            'api_url' => $this->apiUrl,
            'method' => 'Direct API (Bearer Token)'
        ];
    }
}

function getBrightDataSolver() {
    static $solver = null;
    if ($solver === null) {
        $solver = new BrightDataCaptchaSolver();
    }
    return $solver;
}

function isBrightDataConfigured() {
    $solver = getBrightDataSolver();
    return $solver->isConfigured();
}

function isCaptchaSolverConfigured() {
    return isBrightDataConfigured();
}

function solveCaptchaWithBrightData($siteKey, $pageUrl, $type = 'v2', $action = 'submit', $minScore = 0.7) {
    $solver = getBrightDataSolver();
    
    if (!$solver->isConfigured()) {
        return null;
    }
    
    if ($type === 'v3') {
        return $solver->solveRecaptchaV3($siteKey, $pageUrl, $action, $minScore);
    }
    
    if ($type === 'turnstile') {
        return $solver->solveTurnstile($siteKey, $pageUrl);
    }
    
    return $solver->solveRecaptchaV2($siteKey, $pageUrl);
}

function solveRecaptchaV2($siteKey, $pageUrl, $isInvisible = false) {
    $solver = getBrightDataSolver();
    return $solver->solveRecaptchaV2($siteKey, $pageUrl, $isInvisible);
}

function solveRecaptchaV3($siteKey, $pageUrl, $action = 'submit', $minScore = 0.7) {
    $solver = getBrightDataSolver();
    return $solver->solveRecaptchaV3($siteKey, $pageUrl, $action, $minScore);
}

function solveTurnstile($siteKey, $pageUrl) {
    $solver = getBrightDataSolver();
    return $solver->solveTurnstile($siteKey, $pageUrl);
}

function requestWithBrightData($url, $method = 'GET', $data = null, $headers = []) {
    $solver = getBrightDataSolver();
    return $solver->requestWithCaptchaBypass($url, $method, $data, $headers);
}

function getCaptchaSolverStatus() {
    $solver = getBrightDataSolver();
    return $solver->getStatus();
}

function testBrightDataConnection() {
    $solver = getBrightDataSolver();
    return $solver->testConnection();
}
?>
