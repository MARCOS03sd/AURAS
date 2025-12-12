<?php
$message = $message ?? '';

$cmd = Command($message);

if (strtolower($cmd['command']) == "buy" || strtolower($cmd['command']) == "planes" || strtolower($cmd['command']) == "plans") {
    sendaction($chatId, 'typing');
    
    $buyMessage = "<b>
╔══════════════════════════════╗
║    💎 𝐏𝐋𝐀𝐍𝐄𝐒 𝐏𝐑𝐄𝐌𝐈𝐔𝐌 💎    
╠══════════════════════════════╣

📘 <b>PLAN STUDENT</b> – \$4 USD
━━━━━━━━━━━━━━━━━━
⏳ Duracion: 17 dias
🔧 Incluye:
├ Acceso al validador
├ Limite de uso diario
├ Respuestas rapidas estandar
└ Modo aprendizaje habilitado

🔒 Limitaciones:
├ Algunas funciones avanzadas bloqueadas
├ Sin estadisticas extendidas
└ Soporte basico

╠══════════════════════════════╣

👤 <b>PLAN PERSONAL</b> – \$7 USD
━━━━━━━━━━━━━━━━━━
⏳ Duracion: 30 dias
🔧 Incluye:
├ Acceso completo al validador
├ Limite ampliado de validaciones
├ Estadisticas basicas
└ Modo pruebas + simulacion avanzada

🔒 Limitaciones:
├ Estadisticas pro no incluidas
└ Generacion avanzada limitada

╠══════════════════════════════╣

💼 <b>PLAN BUSINESS</b> – \$8 USD
━━━━━━━━━━━━━━━━━━
⏳ Duracion: 34 dias
🔧 Incluye:
├ Acceso total al validador
├ Limites casi ilimitados
├ Estadisticas avanzadas
├ Prioridad en respuestas
└ Acceso a modulos experimentales

🔒 Limitaciones: Ninguna

╚══════════════════════════════╝</b>

<b>📩 Para comprar, contacta al owner!</b>";

    $buyKeyboard = json_encode([
        'inline_keyboard' => [
            [
                ['text' => '📘 Student - $4', 'callback_data' => 'plan_student'],
                ['text' => '👤 Personal - $7', 'callback_data' => 'plan_personal']
            ],
            [
                ['text' => '💼 Business - $8', 'callback_data' => 'plan_business']
            ],
            [
                ['text' => '📩 Contactar Owner', 'url' => getOwnerContactUrl()]
            ]
        ],
        'resize_keyboard' => true
    ]);

    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => $buyMessage,
        'reply_markup' => $buyKeyboard
    ]);
}

if (isset($callback_data)) {
    if ($callback_data == 'buyplan') {
        $buyMessage = "<b>
╔══════════════════════════════╗
║    💎 𝐏𝐋𝐀𝐍𝐄𝐒 𝐏𝐑𝐄𝐌𝐈𝐔𝐌 💎    
╠══════════════════════════════╣

📘 STUDENT - \$4 USD (17 dias)
👤 PERSONAL - \$7 USD (30 dias)
💼 BUSINESS - \$8 USD (34 dias)

╚══════════════════════════════╝</b>";

        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text' => "Planes Premium",
            'show_alert' => false
        ]);
        
        bot('sendMessage', [
            'chat_id' => $chatId,
            'parse_mode' => 'HTML',
            'text' => $buyMessage,
            'reply_markup' => json_encode([
                'inline_keyboard' => [
                    [
                        ['text' => '📘 Student - $4', 'callback_data' => 'plan_student'],
                        ['text' => '👤 Personal - $7', 'callback_data' => 'plan_personal']
                    ],
                    [
                        ['text' => '💼 Business - $8', 'callback_data' => 'plan_business']
                    ],
                    [
                        ['text' => '📩 Contactar Owner', 'url' => getOwnerContactUrl()]
                    ]
                ],
                'resize_keyboard' => true
            ])
        ]);
    }
    
    if ($callback_data == 'plan_student' || $callback_data == 'plan_personal' || $callback_data == 'plan_business') {
        $planInfo = [
            'plan_student' => ['name' => 'STUDENT', 'price' => '$4 USD', 'days' => '17 dias'],
            'plan_personal' => ['name' => 'PERSONAL', 'price' => '$7 USD', 'days' => '30 dias'],
            'plan_business' => ['name' => 'BUSINESS', 'price' => '$8 USD', 'days' => '34 dias']
        ];
        
        $plan = $planInfo[$callback_data];
        
        $infoText = "<b>📋 Plan: {$plan['name']}
💰 Precio: {$plan['price']}
⏳ Duracion: {$plan['days']}

Para adquirir este plan:
1. Contacta al owner
2. Realiza el pago
3. Envia tu ID de usuario: <code>$userId</code>
4. Espera la activacion

📩 Tu ID para enviar al owner: <code>$userId</code></b>";

        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text' => "Plan {$plan['name']} - {$plan['price']}",
            'show_alert' => false
        ]);
        
        bot('sendMessage', [
            'chat_id' => $chatId,
            'parse_mode' => 'HTML',
            'text' => $infoText,
            'reply_markup' => json_encode([
                'inline_keyboard' => [
                    [['text' => '📩 Contactar Owner', 'url' => getOwnerContactUrl()]]
                ],
                'resize_keyboard' => true
            ])
        ]);
    }
}

?>
