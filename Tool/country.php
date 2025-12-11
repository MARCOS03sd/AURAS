<?php
global $message, $chatId, $message_id, $keyboard;

list($cmd) = explode(" ", $message);
if($cmd == "/countrys" or $cmd == ".countrys" or $cmd == "!countrys" or $cmd == "/country" or $cmd == ".country" or $cmd == "!country"){
    is_duro();

bot('sendMessage', [
    'chat_id' =>$chatId,
'reply_to_message_id'=>$message_id,
'parse_mode'=>'HTML',
    'text' =>'<b>» ★  <a href="https://t.me/DEVAST503SV">𝐈𝐫𝐮𝐦𝐚 𝐂𝐡𝐤𝐁𝐨𝐭 </a> ☁️
⚊⚊⚊⚊⚊⚊✬✥✬⚊⚊⚊⚊⚊⚊
𝗟𝗶𝘀𝘁𝗮 𝗱𝗲 𝗽𝗮𝗶𝘀𝗲𝘀 𝗱𝗶𝘀𝗽𝗼𝗻𝗶𝗯𝗹𝗲𝘀 𝗽𝗮𝗿𝗮 /addr:
⚊⚊⚊⚊⚊⚊✬✥✬⚊⚊⚊⚊⚊⚊
Australia ● au 🇦🇺
Brazil ● br 🇧🇷
Canada ● ca 🇨🇦
Switzerland ● ch 🇨🇭
Germany ● de 🇩🇪
Denmark ● dk 🇩🇰
Spain ● es 🇪🇸
Finland ● fi 🇫🇮
France ● fr 🇫🇷
United Kingdom ● gb 🇬🇧
Ireland ● ie 🇮🇪
India ● in 🇮🇳
Iran ● ir 🇮🇷
Mexico ● mx 🇲🇽
Netherlands ● nl 🇳🇱
Norway ● no 🇳🇴
New Zealand ● nz 🇳🇿
Serbia ● rs 🇷🇸
Turkey ● tr 🇹🇷
Ukraine ● ua 🇺🇦
United States ● us 🇺🇸
⚊⚊⚊⚊⚊⚊✬✥✬⚊⚊⚊⚊⚊⚊
<b>Uso:</b> <code>/addr us</code></b>'
]);

}
