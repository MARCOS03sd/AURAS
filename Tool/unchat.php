<?php
if(strpos($message,".cdelete") ===0){
    is_duro();
    $auth = substr($message, 8);
     if (empty($auth)){
        reply_to($chatId, $message_id,$keyboard,'<b>No esta ingresando un Id</b>');
        die();
    }
    $auth = pg_escape_string($roles, $auth);
    $sql = "DELETE FROM grupos WHERE groupid = '$auth'";
    if(@pg_query($roles, $sql)){
        bot('sendMessage', [
            'chat_id' =>$chatId,
            'reply_to_message_id'=>$message_id,
            'parse_mode'=>'HTML',
            'text' =>"<b>El Chat de la Id ingresada fue elimnado </b>",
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


if(strpos($message,".pdelete") ===0){
    is_duro();
    $auth = substr($message, 8);
    if (empty($auth)){
        reply_to($chatId, $message_id,$keyboard,'<b>No esta ingresando un Id</b>');
        die();
    }
    $auth = pg_escape_string($roles, $auth);
    $sql = "DELETE FROM prmiumtime WHERE userid = '$auth'";
    if(@pg_query($roles, $sql)){
        bot('sendMessage', [
            'chat_id' =>$chatId,
            'reply_to_message_id'=>$message_id,
            'parse_mode'=>'HTML',
            'text' =>"<b>The USERID > $auth ENTERED WAS CORRECTLY REMOVED FROM THE PREMIUM SECTION </b>",
        ]);
    }else{
        bot('sendMessage', [
            'chat_id' =>$chatId,
            'reply_to_message_id'=>$message_id,
            'parse_mode'=>'HTML',
            'text' =>"<b>THE USER > $auth WHO JUST REQUESTED DOES NOT EXIST IN OUR DB</b>",
        ]);
    }
}


