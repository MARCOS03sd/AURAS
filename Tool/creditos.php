<?php


date_default_timezone_set('America/Bogota');

if(cmd($message, "cred")){
    is_duro();
    $args = explode("|", substr($message, 6));
    $useid = $args[0];
    $crrditos = $args[1];
    $tiem = $args[2];
    if(stripos($tiem,'m')){
          $ddd = add_minutes(time(),$tiem);
        }
        elseif(stripos($tiem,'d')){
          $ddd = add_days(time(),$tiem);
        }
        
    if (empty($useid)){
        reply_to($chatId, $message_id,$keyboard,'<b>No esta ingresando un Id</b>');
        die();
    }
    if (empty($tiem)){
        $tiem = 'NULL';
        $ddd = null;
    }
    if (empty($crrditos)){
        reply_to($chatId, $message_id,$keyboard,'<b>No esta ingresando un la Cantidad de creditos</b>');
        die();
    }
    
    $timeCre = $ddd ? date('d-m-Y h:i:s', $ddd) : 'null';
    
    $conn = getDbConnection();
    $useid_escaped = pg_escape_string($conn, $useid);
    
    $check_sql = "SELECT creditos, tiempo FROM creditos WHERE userdid = '$useid_escaped'";
    $check_result = pg_query($conn, $check_sql);
    
    if ($check_result && pg_num_rows($check_result) > 0) {
        $xi = pg_fetch_assoc($check_result);
        $cred = $xi['creditos'];
        $ttl = $cred + $crrditos;
        
        if(empty($ddd)){
            $ddd = $xi['tiempo'];
            $timeCre = $ddd ? date('d-m-Y h:i:s', $ddd) : 'null';
        }
        
        $ddd_val = $ddd ? "'$ddd'" : "NULL";
        $update_sql = "UPDATE creditos SET creditos = '$ttl', tiempo = $ddd_val WHERE userdid = '$useid_escaped'";
        pg_query($conn, $update_sql);
        
        bot('sendMessage', [
            'chat_id' =>$chatId,
            'reply_to_message_id'=>$message_id,
            'parse_mode'=>'HTML',
            'text' =>"<b>Your credits are updated
－－－－－－－－－－－－－－－－
Tenia Creditos Diponible : <code>$cred + $crrditos = $ttl</code>
UserId : <code>$useid</code> 
Time : <code>$timeCre</code> </b>"
        ]);

        bot('sendMessage', [
            'chat_id' =>'-1001963171571',
            'parse_mode'=>'HTML',
            'text' =>"New Register
Creditos : $ttl
UserId : <code>$useid</code> 
Time : <code>$timeCre</code> 
<b>User:</b> @$username
<b>ID :</b><code>$userId</code>"
        ]);
        
        return;
    }

    if(empty($ddd)){
        $timeCre = 'null';
    }

    $crrditos_escaped = pg_escape_string($conn, $crrditos);
    $ddd_val = $ddd ? "'$ddd'" : "NULL";
    $sql = "INSERT INTO creditos (userdid, creditos, tiempo) VALUES ('$useid_escaped', '$crrditos_escaped', $ddd_val)";
    
    if(pg_query($conn, $sql)){
        bot('sendMessage', [
            'chat_id' =>$chatId,
            'reply_to_message_id'=>$message_id,
            'parse_mode'=>'HTML',
            'text' =>"<b>Your credits are updated
－－－－－－－－－－－－－－－－
Creditos : $crrditos
UserId : <code>$useid</code> 
Time : <code>$timeCre</code> </b>"
        ]);

        bot('sendMessage', [
            'chat_id' =>'-1001963171571',
            'parse_mode'=>'HTML',
            'text' =>"New Register
Creditos : $crrditos
UserId : <code>$useid</code> 
Time : <code>$timeCre</code> 
<b>user:</b> @$username
<b>Id:</b> [<code>$userId</code>]"
        ]);
        
    }else{
        bot('sendMessage', [
            'chat_id' =>$chatId,
            'reply_to_message_id'=>$message_id,
            'parse_mode'=>'HTML',
            'text' =>"<b>Error: Este usuario ya tiene creditos registrados.</b>"
        ]);
    }
}


if(cmd($message, "ucrd")){
    is_duro();
    $auth = substr($message, 6);
     if(empty($auth)){
        reply_to($chatId, $message_id,$keyboard,'<b>No esta ingresando un Id</b>');
        die();
    }
    $conn = getDbConnection();
    $auth_escaped = pg_escape_string($conn, $auth);
    $sql = "DELETE FROM creditos WHERE userdid = '$auth_escaped'";
        if(pg_query($conn, $sql)){
            bot('sendMessage', [
                'chat_id' =>$chatId,
    'reply_to_message_id'=>$message_id,
    'parse_mode'=>'HTML',
                'text' =>"<b>El USERID de la Id ingresada fue elimnado </b>",
                ]);
        }else{
            bot('sendMessage', [
                'chat_id' =>$chatId,
    'reply_to_message_id'=>$message_id,
    'parse_mode'=>'HTML',
                'text' =>"<b>No esxiste en Db</b>",
                ]);
            }
}
