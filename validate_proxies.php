<?php
/**
 * Script para validar proxies
 * Uso: php validate_proxies.php [archivo_entrada] [archivo_salida]
 */

require_once __DIR__ . '/ProxyManager.php';

$inputFile = $argv[1] ?? 'attached_assets/proxies_1765495467547.txt';
$outputFile = $argv[2] ?? 'proxies.txt';

echo "============================================\n";
echo "   VALIDADOR DE PROXIES\n";
echo "============================================\n\n";

if (!file_exists($inputFile)) {
    echo "[ERROR] Archivo no encontrado: $inputFile\n";
    exit(1);
}

$proxies = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$total = count($proxies);

echo "[INFO] Proxies a validar: $total\n";
echo "[INFO] Iniciando validación...\n\n";

$working = [];
$failed = [];
$count = 0;

foreach ($proxies as $proxy) {
    $proxy = trim($proxy);
    if (empty($proxy)) continue;
    
    $count++;
    $formatted = preg_replace('#^https?://#', '', $proxy);
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => 'https://httpbin.org/ip',
        CURLOPT_PROXY => $formatted,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
    ]);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200 && !empty($result)) {
        $working[] = $formatted;
        echo "[$count/$total] ✓ WORKING: $formatted\n";
    } else {
        $failed[] = $formatted;
        echo "[$count/$total] ✗ FAILED: $formatted\n";
    }
}

echo "\n============================================\n";
echo "   RESUMEN\n";
echo "============================================\n";
echo "Total: $total\n";
echo "Funcionando: " . count($working) . "\n";
echo "Fallidos: " . count($failed) . "\n";
echo "============================================\n";

if (!empty($working)) {
    file_put_contents($outputFile, implode("\n", $working));
    file_put_contents('soip.txt', implode("\n", $working));
    echo "\n[OK] Proxies válidos guardados en: $outputFile y soip.txt\n";
} else {
    echo "\n[WARN] No se encontraron proxies funcionales\n";
    echo "[INFO] Creando archivo vacío para evitar errores...\n";
    file_put_contents($outputFile, "");
    file_put_contents('soip.txt', "");
}

echo "\n[DONE] Validación completada\n";
