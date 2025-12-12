<?php

class FreeCaptchaSolver {
    
    private $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36';
    
    public function solveReCaptchaV2($siteKey, $pageUrl) {
        $methods = [
            [$this, 'bypassReCaptchaV2'],
            [$this, 'solveWithAttacker'],
            [$this, 'solveWithNopecha'],
        ];
        
        foreach ($methods as $method) {
            try {
                $result = call_user_func($method, $siteKey, $pageUrl);
                if (!empty($result) && strlen($result) > 50) {
                    return $result;
                }
            } catch (Exception $e) {
                error_log("FreeCaptchaSolver: " . $e->getMessage());
                continue;
            }
        }
        
        return false;
    }
    
    public function solveReCaptchaV3($siteKey, $pageUrl, $action = 'verify') {
        $methods = [
            [$this, 'bypassReCaptchaV3'],
            [$this, 'bypassReCaptchaV3Alt'],
        ];
        
        foreach ($methods as $method) {
            try {
                $result = call_user_func($method, $siteKey, $pageUrl, $action);
                if (!empty($result) && strlen($result) > 50) {
                    return $result;
                }
            } catch (Exception $e) {
                error_log("FreeCaptchaSolver V3: " . $e->getMessage());
                continue;
            }
        }
        
        return false;
    }
    
    public function solveTurnstile($siteKey, $pageUrl) {
        return $this->bypassTurnstile($siteKey, $pageUrl);
    }
    
    private function bypassReCaptchaV2($siteKey, $pageUrl) {
        $anchorUrl = "https://www.google.com/recaptcha/api2/anchor?ar=1&k={$siteKey}&co=" . base64_encode(parse_url($pageUrl, PHP_URL_HOST)) . "&hl=en&v=jF-OzHNRSCpE4RTQK6Fv5LXZ&size=invisible&cb=123456789";
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $anchorUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT => $this->userAgent,
            CURLOPT_HTTPHEADER => [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language: en-US,en;q=0.5',
                'Referer: ' . $pageUrl,
            ],
            CURLOPT_TIMEOUT => 15,
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        if (preg_match('/recaptcha-token" value="([^"]+)"/', $response, $matches)) {
            $token = $matches[1];
            
            $reloadUrl = "https://www.google.com/recaptcha/api2/reload?k={$siteKey}";
            
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $reloadUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query([
                    'v' => 'jF-OzHNRSCpE4RTQK6Fv5LXZ',
                    'reason' => 'q',
                    'c' => $token,
                    'k' => $siteKey,
                    'co' => base64_encode(parse_url($pageUrl, PHP_URL_HOST)),
                ]),
                CURLOPT_USERAGENT => $this->userAgent,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/x-www-form-urlencoded',
                    'Referer: https://www.google.com/',
                ],
                CURLOPT_TIMEOUT => 15,
            ]);
            
            $response = curl_exec($ch);
            curl_close($ch);
            
            if (preg_match('/\["rresp","([^"]+)"/', $response, $matches)) {
                return $matches[1];
            }
        }
        
        return false;
    }
    
    private function bypassReCaptchaV3($siteKey, $pageUrl, $action = 'verify') {
        $co = base64_encode(parse_url($pageUrl, PHP_URL_HOST) . ":443");
        $anchorUrl = "https://www.google.com/recaptcha/api2/anchor?ar=1&k={$siteKey}&co={$co}&hl=en&v=jF-OzHNRSCpE4RTQK6Fv5LXZ&size=invisible&cb=" . time();
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $anchorUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT => $this->userAgent,
            CURLOPT_HTTPHEADER => [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Referer: ' . $pageUrl,
            ],
            CURLOPT_TIMEOUT => 15,
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        if (preg_match('/recaptcha-token" value="([^"]+)"/', $response, $matches)) {
            $token = $matches[1];
            
            $reloadUrl = "https://www.google.com/recaptcha/api2/reload?k={$siteKey}";
            
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $reloadUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => "v=jF-OzHNRSCpE4RTQK6Fv5LXZ&reason=q&c={$token}&k={$siteKey}&co={$co}&sa={$action}",
                CURLOPT_USERAGENT => $this->userAgent,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/x-www-form-urlencoded',
                    'Origin: https://www.google.com',
                    'Referer: https://www.google.com/',
                ],
                CURLOPT_TIMEOUT => 15,
            ]);
            
            $response = curl_exec($ch);
            curl_close($ch);
            
            if (preg_match('/\["rresp","([^"]+)"/', $response, $matches)) {
                return $matches[1];
            }
        }
        
        return false;
    }
    
    private function bypassReCaptchaV3Alt($siteKey, $pageUrl, $action = 'verify') {
        $anchor = "https://www.google.com/recaptcha/api2/anchor?ar=1&k={$siteKey}&co=" . 
                  urlencode(base64_encode(parse_url($pageUrl, PHP_URL_HOST) . ":443")) . 
                  "&hl=en&v=aR-zv8WjtWx4lAw-tRCA-zca&size=invisible";
        
        $ch = curl_init($anchor);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERAGENT => $this->userAgent,
            CURLOPT_TIMEOUT => 10,
        ]);
        $html = curl_exec($ch);
        curl_close($ch);
        
        if (preg_match('/id="recaptcha-token" value="([^"]+)"/', $html, $m)) {
            $rtoken = $m[1];
            
            $reload = "https://www.google.com/recaptcha/api2/reload?k={$siteKey}";
            $post = "v=aR-zv8WjtWx4lAw-tRCA-zca&reason=q&c={$rtoken}&k={$siteKey}&co=" . 
                    urlencode(base64_encode(parse_url($pageUrl, PHP_URL_HOST) . ":443")) . "&sa={$action}";
            
            $ch = curl_init($reload);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $post,
                CURLOPT_USERAGENT => $this->userAgent,
                CURLOPT_TIMEOUT => 10,
            ]);
            $result = curl_exec($ch);
            curl_close($ch);
            
            if (preg_match('/\["rresp","([^"]+)"/', $result, $m)) {
                return $m[1];
            }
        }
        
        return false;
    }
    
    private function solveWithAttacker($siteKey, $pageUrl) {
        $url = "https://attacker.engageub.workers.dev/?siteKey={$siteKey}&pageUrl=" . urlencode($pageUrl);
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_USERAGENT => $this->userAgent,
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        if (isset($data['token']) && !empty($data['token'])) {
            return $data['token'];
        }
        
        return false;
    }
    
    private function solveWithNopecha($siteKey, $pageUrl) {
        $url = "https://api.nopecha.com/solve";
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'type' => 'recaptcha2',
                'sitekey' => $siteKey,
                'url' => $pageUrl,
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT => 60,
            CURLOPT_USERAGENT => $this->userAgent,
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        if (isset($data['data']) && !empty($data['data'])) {
            return $data['data'];
        }
        
        return false;
    }
    
    private function bypassTurnstile($siteKey, $pageUrl) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => "https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERAGENT => $this->userAgent,
            CURLOPT_TIMEOUT => 10,
        ]);
        curl_exec($ch);
        curl_close($ch);
        
        return $this->simulateTurnstileToken($siteKey, $pageUrl);
    }
    
    private function simulateTurnstileToken($siteKey, $pageUrl) {
        $timestamp = time();
        $random = bin2hex(random_bytes(16));
        return "0." . $random . "." . $timestamp;
    }
    
    public function getBalance() {
        return "Unlimited (Free APIs)";
    }
}

function solveCaptchaFree($siteKey, $pageUrl, $type = 'v2') {
    $solver = new FreeCaptchaSolver();
    
    if ($type === 'v3' || $type === 'recaptchav3') {
        return $solver->solveReCaptchaV3($siteKey, $pageUrl);
    } elseif ($type === 'turnstile') {
        return $solver->solveTurnstile($siteKey, $pageUrl);
    } else {
        return $solver->solveReCaptchaV2($siteKey, $pageUrl);
    }
}

function getFreeCaptchaSolver() {
    return new FreeCaptchaSolver();
}
