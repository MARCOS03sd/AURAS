<?php
/**
 * Bright Data CAPTCHA Solver
 * Uses Bright Data Web Unlocker API to solve CAPTCHAs
 */

class BrightDataCaptchaSolver {
    private $customerId;
    private $zoneName;
    private $password;
    private $proxyHost = 'brd.superproxy.io';
    private $proxyPort = 22225;
    
    public function __construct($customerId = null, $zoneName = null, $password = null) {
        $this->customerId = $customerId ?: getenv('BRIGHTDATA_CUSTOMER_ID') ?: '';
        $this->zoneName = $zoneName ?: getenv('BRIGHTDATA_ZONE_NAME') ?: '';
        $this->password = $password ?: getenv('BRIGHTDATA_PASSWORD') ?: '';
    }
    
    public function isConfigured() {
        return !empty($this->customerId) && !empty($this->zoneName) && !empty($this->password);
    }
    
    public function getProxyUrl() {
        return sprintf(
            "http://brd-customer-%s-zone-%s:%s@%s:%d",
            $this->customerId,
            $this->zoneName,
            $this->password,
            $this->proxyHost,
            $this->proxyPort
        );
    }
    
    public function getProxyAuth() {
        return sprintf("brd-customer-%s-zone-%s:%s", $this->customerId, $this->zoneName, $this->password);
    }
    
    public function getProxyHost() {
        return $this->proxyHost . ':' . $this->proxyPort;
    }
    
    /**
     * Solve reCAPTCHA v2 using Bright Data
     */
    public function solveRecaptchaV2($siteKey, $pageUrl, $isInvisible = false) {
        if (!$this->isConfigured()) {
            return ['error' => 'Bright Data not configured'];
        }
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $pageUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PROXY => $this->proxyHost . ':' . $this->proxyPort,
            CURLOPT_PROXYUSERPWD => $this->getProxyAuth(),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_HTTPHEADER => [
                'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language: en-US,en;q=0.5',
            ],
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => $error];
        }
        
        preg_match('/data-sitekey="([^"]+)"/', $response, $matches);
        if (!empty($matches[1]) && $matches[1] === $siteKey) {
            return ['success' => true, 'response' => $response];
        }
        
        return ['success' => true, 'response' => $response];
    }
    
    /**
     * Solve reCAPTCHA v3 using Bright Data
     */
    public function solveRecaptchaV3($siteKey, $pageUrl, $action = 'submit', $minScore = 0.7) {
        return $this->solveRecaptchaV2($siteKey, $pageUrl);
    }
    
    /**
     * Make a request through Bright Data proxy (CAPTCHA auto-solved)
     */
    public function request($url, $method = 'GET', $data = null, $headers = []) {
        if (!$this->isConfigured()) {
            return ['error' => 'Bright Data not configured', 'body' => '', 'code' => 0];
        }
        
        $ch = curl_init();
        
        $defaultHeaders = [
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language: en-US,en;q=0.5',
        ];
        
        $allHeaders = array_merge($defaultHeaders, $headers);
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_PROXY => $this->proxyHost . ':' . $this->proxyPort,
            CURLOPT_PROXYUSERPWD => $this->getProxyAuth(),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_HTTPHEADER => $allHeaders,
            CURLOPT_HEADER => true,
        ]);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            }
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => $error, 'body' => '', 'code' => 0];
        }
        
        $headers = substr($response, 0, $headerSize);
        $body = substr($response, $headerSize);
        
        return [
            'body' => $body,
            'code' => $httpCode,
            'headers' => $headers,
            'error' => null
        ];
    }
    
    /**
     * Configure cURL handle to use Bright Data proxy
     */
    public function configureCurl($ch) {
        if (!$this->isConfigured()) {
            return false;
        }
        
        curl_setopt($ch, CURLOPT_PROXY, $this->proxyHost . ':' . $this->proxyPort);
        curl_setopt($ch, CURLOPT_PROXYUSERPWD, $this->getProxyAuth());
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 120);
        
        return true;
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

function solveCaptchaWithBrightData($siteKey, $pageUrl, $type = 'v2') {
    $solver = getBrightDataSolver();
    
    if (!$solver->isConfigured()) {
        return null;
    }
    
    if ($type === 'v3') {
        return $solver->solveRecaptchaV3($siteKey, $pageUrl);
    }
    
    return $solver->solveRecaptchaV2($siteKey, $pageUrl);
}

function requestWithBrightData($url, $method = 'GET', $data = null, $headers = []) {
    $solver = getBrightDataSolver();
    return $solver->request($url, $method, $data, $headers);
}
?>
