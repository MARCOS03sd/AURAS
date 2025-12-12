<?php
/**
 * Bright Data CAPTCHA Solver
 * Uses Bright Data Web Unlocker API + Capsolver for CAPTCHA solving
 * Configuración en deploy.config o variables de entorno
 */

class BrightDataCaptchaSolver {
    private $customerId;hl_f5d63f0f
    private $zoneName;web_unlocker
    private $password;vr5zl17al16d
    private $proxyHost = 'brd.superproxy.io';
    private $proxyPort = 33335;
    private $capsolverApiKey;4a25af8c51c9bcfe45064052f41b4566ee9c923e0f4e90a6a828931df1cda59b
    
    public function __construct($customerId = null, $zoneName = null, $password = null) {
        $this->customerId = $customerId ?: (defined('BRIGHTDATA_CUSTOMER_ID') ? BRIGHTDATA_CUSTOMER_ID : getenv('BRIGHTDATA_CUSTOMER_ID')) ?: '';
        $this->zoneName = $zoneName ?: (defined('BRIGHTDATA_ZONE_NAME') ? BRIGHTDATA_ZONE_NAME : getenv('BRIGHTDATA_ZONE_NAME')) ?: '';
        $this->password = $password ?: (defined('BRIGHTDATA_PASSWORD') ? BRIGHTDATA_PASSWORD : getenv('BRIGHTDATA_PASSWORD')) ?: '';
        $this->capsolverApiKey = (defined('CAPSOLVER_API_KEY') ? CAPSOLVER_API_KEY : getenv('CAPSOLVER_API_KEY')) ?: '';
    }
    
    public function isConfigured() {
        return !empty($this->customerId) && !empty($this->zoneName) && !empty($this->password);
    }
    
    public function isCapsolverConfigured() {
        return !empty($this->capsolverApiKey);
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
     * Solve reCAPTCHA v2 using Capsolver API
     */
    public function solveRecaptchaV2($siteKey, $pageUrl, $isInvisible = false) {
        if ($this->isCapsolverConfigured()) {
            return $this->solveWithCapsolver($siteKey, $pageUrl, 'ReCaptchaV2TaskProxyLess', $isInvisible);
        }
        
        if (!$this->isConfigured()) {
            return ['error' => 'Neither Capsolver nor Bright Data configured'];
        }
        
        return $this->solveWithBrightDataProxy($siteKey, $pageUrl);
    }
    
    /**
     * Solve reCAPTCHA v3 using Capsolver API
     */
    public function solveRecaptchaV3($siteKey, $pageUrl, $action = 'submit', $minScore = 0.7) {
        if ($this->isCapsolverConfigured()) {
            return $this->solveV3WithCapsolver($siteKey, $pageUrl, $action, $minScore);
        }
        
        if (!$this->isConfigured()) {
            return ['error' => 'Neither Capsolver nor Bright Data configured'];
        }
        
        return $this->solveWithBrightDataProxy($siteKey, $pageUrl);
    }
    
    /**
     * Solve Turnstile CAPTCHA
     */
    public function solveTurnstile($siteKey, $pageUrl) {
        if ($this->isCapsolverConfigured()) {
            return $this->solveTurnstileWithCapsolver($siteKey, $pageUrl);
        }
        
        return ['error' => 'Capsolver required for Turnstile'];
    }
    
    /**
     * Solve using Capsolver API (reCAPTCHA v2)
     */
    private function solveWithCapsolver($siteKey, $pageUrl, $taskType = 'ReCaptchaV2TaskProxyLess', $isInvisible = false) {
        $taskData = [
            'clientKey' => $this->capsolverApiKey,
            'task' => [
                'type' => $taskType,
                'websiteURL' => $pageUrl,
                'websiteKey' => $siteKey
            ]
        ];
        
        if ($isInvisible) {
            $taskData['task']['isInvisible'] = true;
        }
        
        $ch = curl_init('https://api.capsolver.com/createTask');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($taskData),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 30
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => 'Capsolver connection error: ' . $error];
        }
        
        $result = json_decode($response, true);
        
        if (isset($result['errorId']) && $result['errorId'] > 0) {
            return ['error' => $result['errorDescription'] ?? 'Capsolver error'];
        }
        
        if (!isset($result['taskId'])) {
            return ['error' => 'No taskId returned from Capsolver'];
        }
        
        $taskId = $result['taskId'];
        
        for ($i = 0; $i < 60; $i++) {
            sleep(3);
            
            $ch = curl_init('https://api.capsolver.com/getTaskResult');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode([
                    'clientKey' => $this->capsolverApiKey,
                    'taskId' => $taskId
                ]),
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_TIMEOUT => 30
            ]);
            
            $response = curl_exec($ch);
            curl_close($ch);
            
            $result = json_decode($response, true);
            
            if (isset($result['status']) && $result['status'] === 'ready') {
                if (isset($result['solution']['gRecaptchaResponse'])) {
                    return [
                        'success' => true,
                        'token' => $result['solution']['gRecaptchaResponse'],
                        'response' => $result['solution']['gRecaptchaResponse']
                    ];
                }
            }
            
            if (isset($result['errorId']) && $result['errorId'] > 0) {
                return ['error' => $result['errorDescription'] ?? 'Task failed'];
            }
        }
        
        return ['error' => 'Timeout waiting for captcha solution'];
    }
    
    /**
     * Solve reCAPTCHA v3 with Capsolver
     */
    private function solveV3WithCapsolver($siteKey, $pageUrl, $action = 'submit', $minScore = 0.7) {
        $taskData = [
            'clientKey' => $this->capsolverApiKey,
            'task' => [
                'type' => 'ReCaptchaV3TaskProxyLess',
                'websiteURL' => $pageUrl,
                'websiteKey' => $siteKey,
                'pageAction' => $action,
                'minScore' => $minScore
            ]
        ];
        
        $ch = curl_init('https://api.capsolver.com/createTask');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($taskData),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 30
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => 'Capsolver connection error: ' . $error];
        }
        
        $result = json_decode($response, true);
        
        if (isset($result['errorId']) && $result['errorId'] > 0) {
            return ['error' => $result['errorDescription'] ?? 'Capsolver error'];
        }
        
        if (!isset($result['taskId'])) {
            return ['error' => 'No taskId returned from Capsolver'];
        }
        
        $taskId = $result['taskId'];
        
        for ($i = 0; $i < 40; $i++) {
            sleep(3);
            
            $ch = curl_init('https://api.capsolver.com/getTaskResult');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode([
                    'clientKey' => $this->capsolverApiKey,
                    'taskId' => $taskId
                ]),
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_TIMEOUT => 30
            ]);
            
            $response = curl_exec($ch);
            curl_close($ch);
            
            $result = json_decode($response, true);
            
            if (isset($result['status']) && $result['status'] === 'ready') {
                if (isset($result['solution']['gRecaptchaResponse'])) {
                    return [
                        'success' => true,
                        'token' => $result['solution']['gRecaptchaResponse'],
                        'response' => $result['solution']['gRecaptchaResponse']
                    ];
                }
            }
            
            if (isset($result['errorId']) && $result['errorId'] > 0) {
                return ['error' => $result['errorDescription'] ?? 'Task failed'];
            }
        }
        
        return ['error' => 'Timeout waiting for captcha solution'];
    }
    
    /**
     * Solve Turnstile with Capsolver
     */
    private function solveTurnstileWithCapsolver($siteKey, $pageUrl) {
        $taskData = [
            'clientKey' => $this->capsolverApiKey,
            'task' => [
                'type' => 'AntiTurnstileTaskProxyLess',
                'websiteURL' => $pageUrl,
                'websiteKey' => $siteKey
            ]
        ];
        
        $ch = curl_init('https://api.capsolver.com/createTask');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($taskData),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 30
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => 'Capsolver connection error: ' . $error];
        }
        
        $result = json_decode($response, true);
        
        if (!isset($result['taskId'])) {
            return ['error' => $result['errorDescription'] ?? 'No taskId'];
        }
        
        $taskId = $result['taskId'];
        
        for ($i = 0; $i < 40; $i++) {
            sleep(3);
            
            $ch = curl_init('https://api.capsolver.com/getTaskResult');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode([
                    'clientKey' => $this->capsolverApiKey,
                    'taskId' => $taskId
                ]),
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_TIMEOUT => 30
            ]);
            
            $response = curl_exec($ch);
            curl_close($ch);
            
            $result = json_decode($response, true);
            
            if (isset($result['status']) && $result['status'] === 'ready') {
                if (isset($result['solution']['token'])) {
                    return [
                        'success' => true,
                        'token' => $result['solution']['token'],
                        'response' => $result['solution']['token']
                    ];
                }
            }
        }
        
        return ['error' => 'Timeout waiting for Turnstile solution'];
    }
    
    /**
     * Fallback: Use Bright Data proxy to bypass CAPTCHA pages
     */
    private function solveWithBrightDataProxy($siteKey, $pageUrl) {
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
        
        return ['success' => true, 'response' => $response, 'token' => 'BRIGHTDATA_BYPASS'];
    }
    
    /**
     * Make a request through Bright Data proxy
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
    
    /**
     * Get Capsolver balance
     */
    public function getCapsolverBalance() {
        if (!$this->isCapsolverConfigured()) {
            return ['error' => 'Capsolver not configured'];
        }
        
        $ch = curl_init('https://api.capsolver.com/getBalance');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode(['clientKey' => $this->capsolverApiKey]),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 10
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($response, true);
        return $result;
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

function isCapsolverConfigured() {
    $solver = getBrightDataSolver();
    return $solver->isCapsolverConfigured();
}

function isCaptchaSolverConfigured() {
    return isBrightDataConfigured() || isCapsolverConfigured();
}

function solveCaptchaWithBrightData($siteKey, $pageUrl, $type = 'v2', $action = 'submit', $minScore = 0.7) {
    $solver = getBrightDataSolver();
    
    if (!$solver->isConfigured() && !$solver->isCapsolverConfigured()) {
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
    return $solver->request($url, $method, $data, $headers);
}

function getCaptchaSolverStatus() {
    $solver = getBrightDataSolver();
    $status = [
        'brightdata_configured' => $solver->isConfigured(),
        'capsolver_configured' => $solver->isCapsolverConfigured(),
        'any_configured' => $solver->isConfigured() || $solver->isCapsolverConfigured()
    ];
    
    if ($solver->isCapsolverConfigured()) {
        $balance = $solver->getCapsolverBalance();
        $status['capsolver_balance'] = $balance['balance'] ?? 'unknown';
    }
    
    return $status;
}
?>
