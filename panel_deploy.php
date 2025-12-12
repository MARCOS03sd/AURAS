<?php
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache');

$status = json_decode(file_get_contents('deploy_status.json'), true) ?? [];
$config = [];
if (file_exists('deploy.config')) {
    $configContent = file_get_contents('deploy.config');
    preg_match('/VPS_IP="([^"]*)"/', $configContent, $m);
    $config['vps_ip'] = $m[1] ?? '';
    preg_match('/VPS_DOMINIO="([^"]*)"/', $configContent, $m);
    $config['vps_domain'] = $m[1] ?? '';
    preg_match('/OWNER_ID="([^"]*)"/', $configContent, $m);
    $config['owner_id'] = $m[1] ?? '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Deploy - Bot Iruma</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            color: #fff;
            padding: 20px;
        }
        .container { max-width: 800px; margin: 0 auto; }
        .header {
            text-align: center;
            padding: 30px;
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .header h1 { font-size: 2em; margin-bottom: 10px; }
        .header .subtitle { color: #888; }
        .card {
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 15px;
        }
        .card h2 { font-size: 1.2em; margin-bottom: 15px; color: #00d4ff; }
        .status-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .status-row:last-child { border-bottom: none; }
        .status-label { color: #888; }
        .status-value { font-weight: 600; }
        .status-ok { color: #4ade80; }
        .status-pending { color: #fbbf24; }
        .status-error { color: #f87171; }
        .command-box {
            background: #0d1117;
            border-radius: 8px;
            padding: 15px;
            font-family: 'Monaco', 'Consolas', monospace;
            font-size: 14px;
            margin: 10px 0;
            overflow-x: auto;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #00d4ff, #0099ff);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 5px;
        }
        .btn:hover { opacity: 0.9; }
        .info-box {
            background: rgba(0, 212, 255, 0.1);
            border-left: 4px solid #00d4ff;
            padding: 15px;
            border-radius: 0 8px 8px 0;
            margin: 15px 0;
        }
        .warning-box {
            background: rgba(251, 191, 36, 0.1);
            border-left: 4px solid #fbbf24;
            padding: 15px;
            border-radius: 0 8px 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Panel de Deploy - Bot Iruma</h1>
            <p class="subtitle">Sistema de actualizaciones y deploy a VPS</p>
        </div>
        
        <div class="card">
            <h2>Estado del Deploy</h2>
            <div class="status-row">
                <span class="status-label">Estado:</span>
                <span class="status-value <?= ($status['status'] ?? '') === 'success' ? 'status-ok' : 'status-pending' ?>">
                    <?= htmlspecialchars($status['status'] ?? 'No desplegado') ?>
                </span>
            </div>
            <div class="status-row">
                <span class="status-label">Ultimo deploy:</span>
                <span class="status-value"><?= htmlspecialchars($status['last_deploy'] ?? 'Nunca') ?></span>
            </div>
            <div class="status-row">
                <span class="status-label">Paso actual:</span>
                <span class="status-value"><?= htmlspecialchars($status['current_step'] ?? '-') ?></span>
            </div>
            <div class="status-row">
                <span class="status-label">Mensaje:</span>
                <span class="status-value"><?= htmlspecialchars($status['message'] ?? '-') ?></span>
            </div>
        </div>
        
        <div class="card">
            <h2>Configuracion VPS</h2>
            <div class="status-row">
                <span class="status-label">IP:</span>
                <span class="status-value"><?= htmlspecialchars($config['vps_ip'] ?? '-') ?></span>
            </div>
            <div class="status-row">
                <span class="status-label">Dominio:</span>
                <span class="status-value"><?= htmlspecialchars($config['vps_domain'] ?? '-') ?></span>
            </div>
            <div class="status-row">
                <span class="status-label">Owner ID:</span>
                <span class="status-value"><?= htmlspecialchars($config['owner_id'] ?? '-') ?></span>
            </div>
        </div>
        
        <div class="card">
            <h2>Como hacer Deploy</h2>
            <div class="info-box">
                <strong>Paso 1:</strong> Abre la Shell de Replit
            </div>
            <div class="info-box">
                <strong>Paso 2:</strong> Ejecuta este comando:
            </div>
            <div class="command-box">bash DEPLOY_VPS.sh</div>
            <div class="info-box">
                <strong>Paso 3:</strong> Ingresa tu contraseña SSH cuando te la pida
            </div>
        </div>
        
        <div class="card">
            <h2>Acciones</h2>
            <?php if (!empty($config['vps_domain'])): ?>
            <a href="https://<?= htmlspecialchars($config['vps_domain']) ?>" target="_blank" class="btn">Ver Bot en VPS</a>
            <?php endif; ?>
            <a href="?refresh=1" class="btn">Actualizar Estado</a>
        </div>
        
        <div class="card">
            <div class="warning-box">
                <strong>Nota:</strong> Este panel es solo para control. El bot se ejecuta en tu VPS, no en Replit.
                Replit solo sirve para editar codigo y hacer deploy.
            </div>
        </div>
    </div>
    
    <script>
        setTimeout(() => location.reload(), 30000);
    </script>
</body>
</html>
