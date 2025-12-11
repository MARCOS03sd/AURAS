<?php
global $message, $chatId, $message_id, $keyboard, $r_msg_id, $userId, $Mi_Id, $roles;

if(strpos($message,"/mgs") === 0){
    is_duro();
    $lista = substr($message , 4);
    reply_to($chatId,$message_id,$keyboard,"Message enviado Exitosamente ala ID:$lista"); 

    bot('forwardMessage', [
        'chat_id' => trim($lista),
        'from_chat_id' => $chatId, 
        'message_id' => $r_msg_id,
    ]);
}

if(strpos($message,"/broadcast") === 0 || strpos($message,"!broadcast") === 0 || strpos($message,".broadcast") === 0){
    global $gId;
    $ownerIds = array($Mi_Id);
    
    if (!in_array($gId, $ownerIds) && $gId != $Mi_Id) {
        reply_to($chatId, $message_id, $keyboard, "<b>[STOP] Solo el Owner puede usar broadcast</b>");
        die();
    }
    
    if(empty($r_msg_id)){
        bot('sendMessage', [
            'chat_id' => $chatId,
            'reply_to_message_id' => $message_id,
            'parse_mode' => 'HTML',
            'text' => "<b>[BROADCAST] Responde a un mensaje para enviarlo a todos los usuarios</b>
            
<b>Uso:</b> Responde a cualquier mensaje con /broadcast"
        ]);
        die();
    }
    
    sendaction($chatId, 'typing');
    
    $conn = getDbConnection();
    if(!$conn){
        reply_to($chatId, $message_id, $keyboard, "<b>Error de conexion a la base de datos</b>");
        die();
    }
    
    $sent_count = 0;
    $failed_count = 0;
    
    $sql_premium = "SELECT userid FROM prmiumtime";
    $result_premium = @pg_query($conn, $sql_premium);
    if($result_premium && pg_num_rows($result_premium) > 0){
        while($row = pg_fetch_assoc($result_premium)){
            $user_id = $row['userid'];
            $response = bot('forwardMessage', [
                'chat_id' => $user_id,
                'from_chat_id' => $chatId, 
                'message_id' => $r_msg_id,
            ]);
            if($response){
                $sent_count++;
            } else {
                $failed_count++;
            }
        }
    }
    
    $sql_free = "SELECT iduser FROM userpublic";
    $result_free = @pg_query($conn, $sql_free);
    if($result_free && pg_num_rows($result_free) > 0){
        while($row = pg_fetch_assoc($result_free)){
            $user_id = $row['iduser'];
            $response = bot('forwardMessage', [
                'chat_id' => $user_id,
                'from_chat_id' => $chatId, 
                'message_id' => $r_msg_id,
            ]);
            if($response){
                $sent_count++;
            } else {
                $failed_count++;
            }
        }
    }
    
    bot('sendMessage', [
        'chat_id' => $chatId,
        'reply_to_message_id' => $message_id,
        'parse_mode' => 'HTML',
        'text' => "<b>[BROADCAST] Completado</b>
        
<b>Enviados:</b> <code>$sent_count</code>
<b>Fallidos:</b> <code>$failed_count</code>"
    ]);
}
