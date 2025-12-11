<?php

function is_premium(){
    global $userId, $Mi_Id, $message_id, $chatId;
    if(isOwner($userId)) return;
    if(true != verifiPremium($userId) AND true != verifiAdmin($userId) AND true != veritimepremium($userId)){
      bot('sendMessage', [
                'chat_id' =>$chatId,
    'reply_to_message_id'=>$message_id,
    'parse_mode'=>'HTML',
                'text' =>"<b>Exclusive command for premium</b>",
                'reply_markup'=> json_encode(['inline_keyboard'=>[
                    [['text'=>"Buy",'url'=>getOwnerContactUrl()]]
                    ],'resize_keyboard'=>true])
                ]);       
    die();
            }
        }


#-----------------------------------------------------------------------------#
function is_credits(){
    global $userId, $Mi_Id, $message_id, $chatId;
    if(true != USERCRED($userId) AND $userId != $Mi_Id){
      bot('sendMessage', [
                'chat_id' =>$chatId,
    'reply_to_message_id'=>$message_id,
    'parse_mode'=>'HTML',
                'text' =>"<b>EXCLUSIVE GATE ONLY WITH CREDITS</b>",
                'reply_markup'=> json_encode(['inline_keyboard'=>[
                    [['text'=>"Buy",'url'=>getOwnerContactUrl()]]
                    ],'resize_keyboard'=>true])
                ]);       
    die();
            }
        }
#------------------------------------------------------------------------------#
function is_rscre(){
    global $userId, $gId;
    $roles = getDbConnection();
    if (!$roles) return;
    $ress = Cedis($userId);
    $cre = $ress['creditos'];
    $restacredi = $cre - 1;
    $gId_escaped = pg_escape_string($roles, $gId);
    $sql = "UPDATE creditos set creditos = '$restacredi' WHERE userdid = '$gId_escaped'";
    pg_query($roles, $sql);
}
