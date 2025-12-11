<?php
/**
 * WebSocket Server para Telegram Bot IRUMA
 * Puerto por defecto: 8080
 * 
 * Uso: php websocket_server.php
 */

error_reporting(E_ALL);
set_time_limit(0);
ob_implicit_flush();

$host = '0.0.0.0';
$port = getenv('WEBSOCKET_PORT') ?: 8080;
$clients = [];
$botToken = getenv('TELEGRAM_BOT_TOKEN');

function unmask($payload) {
    $length = ord($payload[1]) & 127;
    if ($length == 126) {
        $masks = substr($payload, 4, 4);
        $data = substr($payload, 8);
    } elseif ($length == 127) {
        $masks = substr($payload, 10, 4);
        $data = substr($payload, 14);
    } else {
        $masks = substr($payload, 2, 4);
        $data = substr($payload, 6);
    }
    $text = '';
    for ($i = 0; $i < strlen($data); ++$i) {
        $text .= $data[$i] ^ $masks[$i % 4];
    }
    return $text;
}

function mask($text) {
    $b1 = 0x80 | (0x1 & 0x0f);
    $length = strlen($text);
    if ($length <= 125) {
        $header = pack('CC', $b1, $length);
    } elseif ($length > 125 && $length < 65536) {
        $header = pack('CCn', $b1, 126, $length);
    } else {
        $header = pack('CCNN', $b1, 127, 0, $length);
    }
    return $header . $text;
}

function handshake($client, $headers) {
    if (preg_match("/Sec-WebSocket-Key: (.*)\r\n/", $headers, $match)) {
        $key = base64_encode(sha1($match[1] . '258EAFA5-E914-47DA-95CA-C5AB0DC85B11', true));
        $response = "HTTP/1.1 101 Switching Protocols\r\n";
        $response .= "Upgrade: websocket\r\n";
        $response .= "Connection: Upgrade\r\n";
        $response .= "Sec-WebSocket-Accept: $key\r\n\r\n";
        socket_write($client, $response, strlen($response));
        return true;
    }
    return false;
}

function broadcast($message, $clients) {
    $msg = mask(json_encode($message));
    foreach ($clients as $client) {
        @socket_write($client, $msg, strlen($msg));
    }
}

function sendToTelegram($chatId, $text, $botToken) {
    $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
    $data = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

function logMessage($msg) {
    echo "[" . date('Y-m-d H:i:s') . "] $msg\n";
}

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if (!$socket) {
    die("Error creando socket: " . socket_strerror(socket_last_error()) . "\n");
}

socket_set_option($socket, SOL_SOCKET, SO_REUSEADDR, 1);

if (!socket_bind($socket, $host, $port)) {
    die("Error en bind: " . socket_strerror(socket_last_error($socket)) . "\n");
}

if (!socket_listen($socket)) {
    die("Error en listen: " . socket_strerror(socket_last_error($socket)) . "\n");
}

echo "==========================================\n";
echo "   WEBSOCKET SERVER - TELEGRAM BOT IRUMA\n";
echo "==========================================\n";
echo "Host: $host\n";
echo "Puerto: $port\n";
echo "URL Local: ws://localhost:$port\n";
echo "==========================================\n";
echo "Esperando conexiones...\n\n";

while (true) {
    $read = array_merge([$socket], $clients);
    $write = $except = null;
    
    if (socket_select($read, $write, $except, 0, 10000) < 1) {
        continue;
    }
    
    if (in_array($socket, $read)) {
        $newClient = socket_accept($socket);
        $header = socket_read($newClient, 1024);
        
        if (handshake($newClient, $header)) {
            $clients[] = $newClient;
            $clientId = array_search($newClient, $clients);
            logMessage("Cliente conectado: #$clientId");
            
            $welcome = [
                'type' => 'connection',
                'status' => 'connected',
                'client_id' => $clientId,
                'timestamp' => time()
            ];
            $welcomeMsg = mask(json_encode($welcome));
            socket_write($newClient, $welcomeMsg, strlen($welcomeMsg));
        }
        
        $key = array_search($socket, $read);
        unset($read[$key]);
    }
    
    foreach ($clients as $key => $client) {
        if (in_array($client, $read)) {
            $data = @socket_read($client, 5000);
            
            if ($data === false || $data === '') {
                logMessage("Cliente desconectado: #$key");
                unset($clients[$key]);
                socket_close($client);
                continue;
            }
            
            $message = unmask($data);
            $decoded = json_decode($message, true);
            
            if ($decoded) {
                logMessage("Mensaje de #$key: " . json_encode($decoded));
                
                switch ($decoded['type'] ?? '') {
                    case 'ping':
                        $response = ['type' => 'pong', 'timestamp' => time()];
                        $msg = mask(json_encode($response));
                        socket_write($client, $msg, strlen($msg));
                        break;
                        
                    case 'telegram':
                        if (!empty($decoded['chat_id']) && !empty($decoded['text'])) {
                            $result = sendToTelegram($decoded['chat_id'], $decoded['text'], $botToken);
                            $response = [
                                'type' => 'telegram_result',
                                'success' => $result['ok'] ?? false,
                                'message_id' => $result['result']['message_id'] ?? null
                            ];
                            $msg = mask(json_encode($response));
                            socket_write($client, $msg, strlen($msg));
                            logMessage("Mensaje enviado a Telegram: " . ($result['ok'] ? 'OK' : 'ERROR'));
                        }
                        break;
                        
                    case 'broadcast':
                        $broadcastMsg = [
                            'type' => 'broadcast',
                            'from' => $key,
                            'data' => $decoded['data'] ?? '',
                            'timestamp' => time()
                        ];
                        broadcast($broadcastMsg, $clients);
                        logMessage("Broadcast enviado a " . count($clients) . " clientes");
                        break;
                        
                    case 'status':
                        $response = [
                            'type' => 'status',
                            'clients_connected' => count($clients),
                            'uptime' => time(),
                            'server_port' => $port
                        ];
                        $msg = mask(json_encode($response));
                        socket_write($client, $msg, strlen($msg));
                        break;
                        
                    case 'check':
                        $response = [
                            'type' => 'check_received',
                            'card' => $decoded['card'] ?? '',
                            'status' => 'queued',
                            'timestamp' => time()
                        ];
                        $msg = mask(json_encode($response));
                        socket_write($client, $msg, strlen($msg));
                        break;
                        
                    default:
                        $response = [
                            'type' => 'error',
                            'message' => 'Tipo de mensaje no reconocido',
                            'received_type' => $decoded['type'] ?? 'null'
                        ];
                        $msg = mask(json_encode($response));
                        socket_write($client, $msg, strlen($msg));
                }
            }
        }
    }
}

socket_close($socket);
