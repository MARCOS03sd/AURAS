<?php
/**
 * ProxyManager - Sistema centralizado de gestión de proxies
 * Incluye validación, rotación y fallback automático
 * Soporte para Bright Data Web Unlocker
 */

class ProxyManager {
    private static $proxyFile = 'proxies.txt';
    private static $socks5File = 'soip.txt';
    private static $rotateFile = 'rotate.txt';
    private static $validatedProxies = [];
    private static $lastValidation = 0;
    private static $validationCacheTime = 3600;
    private static $currentProxyIndex = 0;
    
    /**
     * Obtiene proxy de Bright Data si está configurado
     */
    public static function getBrightDataProxy() {
        $customerId = getenv('BRIGHTDATA_CUSTOMER_ID') ?: '';
        $zoneName = getenv('BRIGHTDATA_ZONE_NAME') ?: '';
        $password = getenv('BRIGHTDATA_PASSWORD') ?: '';
        $host = getenv('BRIGHTDATA_PROXY_HOST') ?: 'brd.superproxy.io';
        $port = getenv('BRIGHTDATA_PROXY_PORT') ?: '33335';
        
        if (!empty($customerId) && !empty($zoneName) && !empty($password)) {
            return $host . ':' . $port;
        }
        return '';
    }
    
    /**
     * Obtiene credenciales de autenticación de Bright Data
     */
    public static function getBrightDataAuth() {
        $customerId = getenv('BRIGHTDATA_CUSTOMER_ID') ?: '';
        $zoneName = getenv('BRIGHTDATA_ZONE_NAME') ?: '';
        $password = getenv('BRIGHTDATA_PASSWORD') ?: '';
        
        if (!empty($customerId) && !empty($zoneName) && !empty($password)) {
            return "brd-customer-{$customerId}-zone-{$zoneName}:{$password}";
        }
        return '';
    }
    
    /**
     * Verifica si Bright Data está configurado
     */
    public static function isBrightDataConfigured() {
        $customerId = getenv('BRIGHTDATA_CUSTOMER_ID') ?: '';
        $zoneName = getenv('BRIGHTDATA_ZONE_NAME') ?: '';
        $password = getenv('BRIGHTDATA_PASSWORD') ?: '';
        return !empty($customerId) && !empty($zoneName) && !empty($password);
    }
    
    /**
     * Obtiene un proxy aleatorio del archivo de proxies
     * Prioriza Bright Data si está configurado
     */
    public static function getProxy() {
        if (self::isBrightDataConfigured()) {
            return self::getBrightDataProxy();
        }
        
        $proxies = self::loadProxies(self::$proxyFile);
        if (empty($proxies)) {
            return getenv('DEFAULT_PROXY') ?: '';
        }
        return self::formatProxy($proxies[array_rand($proxies)]);
    }
    
    /**
     * Obtiene configuración SOCKS5/HTTP proxy
     * Prioriza Bright Data si está configurado
     */
    public static function getSocks5() {
        if (self::isBrightDataConfigured()) {
            return self::getBrightDataProxy();
        }
        
        $socks5 = self::loadProxies(self::$socks5File);
        if (!empty($socks5)) {
            return self::formatProxy($socks5[array_rand($socks5)]);
        }
        $proxies = self::loadProxies(self::$proxyFile);
        if (!empty($proxies)) {
            return self::formatProxy($proxies[array_rand($proxies)]);
        }
        return getenv('DEFAULT_PROXY') ?: '';
    }
    
    /**
     * Obtiene el siguiente proxy en rotación (round-robin)
     */
    public static function getNextProxy() {
        $proxies = self::loadProxies(self::$proxyFile);
        if (empty($proxies)) {
            return '';
        }
        self::$currentProxyIndex = (self::$currentProxyIndex + 1) % count($proxies);
        return self::formatProxy($proxies[self::$currentProxyIndex]);
    }
    
    /**
     * Obtiene credenciales de rotación
     * Prioriza Bright Data si está configurado
     */
    public static function getRotate() {
        if (self::isBrightDataConfigured()) {
            return self::getBrightDataAuth();
        }
        
        $rotates = self::loadProxies(self::$rotateFile);
        if (empty($rotates)) {
            return getenv('PROXY_AUTH') ?: '';
        }
        return trim($rotates[array_rand($rotates)]);
    }
    
    /**
     * Valida un proxy con timeout rápido
     */
    public static function validateProxy($proxy, $timeout = 5) {
        if (empty($proxy)) {
            return false;
        }
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://httpbin.org/ip',
            CURLOPT_PROXY => $proxy,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => $timeout,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return ($httpCode == 200 && !empty($result));
    }
    
    /**
     * Valida todos los proxies del archivo y retorna los funcionales
     */
    public static function validateAllProxies($inputFile = null, $outputFile = 'validated_proxies.txt') {
        $file = $inputFile ?: self::$proxyFile;
        $proxies = self::loadProxies($file);
        $working = [];
        $failed = [];
        
        foreach ($proxies as $proxy) {
            $proxy = trim($proxy);
            if (empty($proxy)) continue;
            
            if (self::validateProxy($proxy, 3)) {
                $working[] = $proxy;
            } else {
                $failed[] = $proxy;
            }
        }
        
        if (!empty($working)) {
            file_put_contents($outputFile, implode("\n", $working));
        }
        
        return [
            'working' => count($working),
            'failed' => count($failed),
            'total' => count($proxies),
            'working_list' => $working,
            'failed_list' => $failed
        ];
    }
    
    /**
     * Carga proxies desde archivo
     * Filtra líneas vacías y comentarios (líneas que empiezan con #)
     */
    private static function loadProxies($file) {
        $basePath = defined('BOT_ROOT') ? BOT_ROOT . '/' : __DIR__ . '/';
        $fullPath = $basePath . $file;
        
        if (!file_exists($fullPath)) {
            if (!file_exists($file)) {
                return [];
            }
            $fullPath = $file;
        }
        
        $content = @file_get_contents($fullPath);
        if (empty($content)) {
            return [];
        }
        
        $proxies = explode("\n", $content);
        return array_values(array_filter($proxies, function($p) {
            $p = trim($p);
            return !empty($p) && $p[0] !== '#';
        }));
    }
    
    /**
     * Formatea proxy a formato correcto (sin http://)
     */
    private static function formatProxy($proxy) {
        $proxy = trim($proxy);
        if (empty($proxy)) {
            return '';
        }
        if (strpos($proxy, 'http://') === 0 || strpos($proxy, 'https://') === 0) {
            $proxy = preg_replace('#^https?://#', '', $proxy);
        }
        return $proxy;
    }
    
    /**
     * Proxy por defecto desde variable de entorno
     */
    private static function getDefaultProxy() {
        return getenv('DEFAULT_PROXY') ?: '';
    }
    
    /**
     * Ejecuta request con reintentos usando diferentes proxies
     */
    public static function requestWithRetry($url, $options = [], $maxRetries = 3) {
        $retry = 0;
        $lastError = '';
        
        while ($retry < $maxRetries) {
            $proxy = self::getNextProxy();
            $rotate = self::getRotate();
            
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
            ]);
            
            if (!empty($proxy)) {
                curl_setopt($ch, CURLOPT_PROXY, $proxy);
            }
            if (!empty($rotate)) {
                curl_setopt($ch, CURLOPT_PROXYUSERPWD, $rotate);
            }
            
            foreach ($options as $key => $value) {
                curl_setopt($ch, $key, $value);
            }
            
            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($result !== false && $httpCode >= 200 && $httpCode < 400) {
                return [
                    'success' => true,
                    'body' => $result,
                    'code' => $httpCode,
                    'proxy' => $proxy
                ];
            }
            
            $lastError = $error ?: "HTTP $httpCode";
            $retry++;
            usleep(100000);
        }
        
        return [
            'success' => false,
            'body' => '',
            'code' => 0,
            'error' => $lastError
        ];
    }
    
    /**
     * Obtiene estadísticas de proxies
     */
    public static function getStats() {
        $proxies = self::loadProxies(self::$proxyFile);
        $socks5 = self::loadProxies(self::$socks5File);
        $rotates = self::loadProxies(self::$rotateFile);
        
        return [
            'http_proxies' => count($proxies),
            'socks5_proxies' => count($socks5),
            'rotate_credentials' => count($rotates),
            'total' => count($proxies) + count($socks5)
        ];
    }
}

if (!function_exists('socks5')) {
    function socks5() {
        return ProxyManager::getSocks5();
    }
}

if (!function_exists('rotate')) {
    function rotate() {
        return ProxyManager::getRotate();
    }
}

if (!function_exists('getRandomProxy')) {
    function getRandomProxy() {
        return ProxyManager::getProxy();
    }
}

if (!function_exists('setupCurlProxy')) {
    function setupCurlProxy($ch, $proxy = null, $auth = null) {
        if ($proxy === null) {
            $proxy = ProxyManager::getSocks5();
        }
        if ($auth === null) {
            $auth = ProxyManager::getRotate();
        }
        
        if (!empty($proxy)) {
            curl_setopt($ch, CURLOPT_PROXY, $proxy);
            if (!empty($auth)) {
                curl_setopt($ch, CURLOPT_PROXYUSERPWD, $auth);
            }
        }
        return $ch;
    }
}

if (!function_exists('Rotate_V2')) {
    function Rotate_V2() {
        return ProxyManager::getRotate();
    }
}

if (!function_exists('BotProxyUser')) {
    function BotProxyUser() {
        return ProxyManager::getRotate();
    }
}

if (!function_exists('BotProxyUrl')) {
    function BotProxyUrl() {
        return ProxyManager::getSocks5();
    }
}
