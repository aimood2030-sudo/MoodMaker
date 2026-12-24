<?php
require_once __DIR__ . '/legacy_guard.php';


header("Content-Type: application/json; charset=UTF-8");
flush();
ob_start();
error_reporting(-1); 
date_default_timezone_set("Asia/BAGHDAD");
$restok = $_GET["tok"];
$extok = explode("__",$restok);
$admi = $extok[1];
$user_id = $extok[1];
$API_KEY = $extok[0];
$x = $_GET["x"];
$url_info = file_get_contents("https://api.telegram.org/bot".$extok[0]."/getMe");
$json_info = json_decode($url_info);
$userbot = $json_info->result->username;
$bot_id = $json_info->result->id;
define("API_KEY",$API_KEY);
$Token = $API_KEY;
function bot($method, $datas=[]){
$Saied_Botate = "https://api.telegram.org/bot".API_KEY."/".$method;
$saied_botate = null;
if(!empty($datas)){
$boundary = uniqid();
$saied_botate = buildMultipartData($datas,$boundary);
$Saied = ["http"=>[
"header"=>"Content-Type: multipart/form-data; boundary=$boundary\r\n",
"method"=>"POST",
"content"=>$saied_botate,
],];
}
if($saied_botate !== null){
$saied = stream_context_create($Saied);
$saied_result = file_get_contents($Saied_Botate, false, $saied);
}else{
$saied_result = file_get_contents($Saied_Botate);
}
if($saied_result === false){
return "Error: ".error_get_last()["message"];
}else{
return json_decode($saied_result);
}
}

function buildMultipartData($data,$boundary){
$SaiedData = "";
foreach($data as $key => $value){
if($value instanceof CURLFile){
$fileContents = file_get_contents($value->getFilename());
$fileName = basename($value->getFilename());
$fileMimeType = $value->getMimeType();
$SaiedData .= "--" . $boundary . "\r\n";
$SaiedData .= 'Content-Disposition: form-data; name="' . $key . '"; filename="' . $fileName . '"' . "\r\n";
$SaiedData .= 'Content-Type: ' . $fileMimeType . "\r\n\r\n";
$SaiedData .= $fileContents . "\r\n";
}else{
$SaiedData .= "--" . $boundary . "\r\n";
$SaiedData .= 'Content-Disposition: form-data; name="' . $key . '"' . "\r\n\r\n";
$SaiedData .= $value . "\r\n";
}
}
$SaiedData .= "--" . $boundary . "--\r\n";
return $SaiedData;
}
$API_ = explode(":",$API_KEY);
