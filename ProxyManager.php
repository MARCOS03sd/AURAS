<?php
/**
 * ProxyManager - Sistema centralizado de gestión de proxies
 * Incluye validación, rotación y fallback automático
 */

class ProxyManager {
    private static $proxyFile = 'proxies.txt';
    private static $socks5File = 'soip.txt';
    private static $rotateFile = 'rotate.txt';
    private static $validatedProxies = [];
    private static $lastValidation = 0;
    private static $validationCacheTime = 3600; // 1 hora
    
    /**
     * Obtiene un proxy aleatorio del archivo de proxies
     * Retorna vacío para usar conexión directa (más estable)
     */
    public static function getProxy() {
        return ''; // Desactivado - usar conexión directa
    }
    
    /**
     * Obtiene configuración SOCKS5
     * Retorna vacío para usar conexión directa (más estable)
     */
    public static function getSocks5() {
        return ''; // Desactivado - usar conexión directa
    }
    
    /**
     * Obtiene credenciales de rotación
     */
    public static function getRotate() {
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
     */
    private static function loadProxies($file) {
        if (!file_exists($file)) {
            error_log("ProxyManager: File not found - $file");
            return [];
        }
        
        $content = file_get_contents($file);
        if (empty($content)) {
            return [];
        }
        
        $proxies = explode("\n", $content);
        return array_filter($proxies, function($p) {
            return !empty(trim($p));
        });
    }
    
    /**
     * Formatea proxy a formato correcto
     */
    private static function formatProxy($proxy) {
        $proxy = trim($proxy);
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
            $proxy = self::getSocks5();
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
            usleep(100000); // 100ms delay
        }
        
        return [
            'success' => false,
            'body' => '',
            'code' => 0,
            'error' => $lastError
        ];
    }
}

// Funciones globales de compatibilidad (solo si no existen)
if (!function_exists('socks5')) {
    function socks5() {
        return ''; // Conexión directa - sin proxy
    }
}

if (!function_exists('rotate')) {
    function rotate() {
        return ''; // Sin autenticación de proxy
    }
}

// Función helper para configurar cURL con o sin proxy
if (!function_exists('setupCurlProxy')) {
    function setupCurlProxy($ch, $proxy = '', $auth = '') {
        // Solo configurar proxy si no está vacío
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
