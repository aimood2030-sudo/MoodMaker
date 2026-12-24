<?php
require_once __DIR__ . '/legacy_guard.php';

$API_ = explode(":", $API_KEY);
$botID = $API_[0];

require "ArMoF.php";
date_default_timezone_set('Asia/Baghdad');

// الاتصال بقاعدة البيانات
$db = mysqli_connect($Host, $UserName, $PassWord, $DBName);
#$result = $db->mysqli_query($query);
#
// التحقق من نجاح اتصال قاعدة البيانات

#$query = "SHOW VARIABLES LIKE 'max_connections';";
$mysqli = $db;

$newMaxConnections = 3000;  // يمكنك تعديل هذه القيمة حسب احتياجاتك

// التحقق من الاتصال
if ($mysqli->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $mysqli->connect_error);
}

// تنفيذ استعلام SQL لتحديث حد الاتصالات
$query = "SET GLOBAL max_connections = " . intval($newMaxConnections) . ";";
if ($mysqli->query($query) === TRUE) {
    echo "تم تحديث حد الاتصالات بنجاح.";
} else {
    echo "حدثت مشكلة أثناء تحديث حد الاتصالات: " . $mysqli->error;
}

// إغلاق الاتصال بقاعدة البيانات


if ($db->connect_errno) {
    die("Failed to connect to MySQL: " . $db->connect_error);
}


// دالة لإنشاء جداول قاعدة البيانات إذا لم تكن موجودة
function createTablesIfNotExist($db) {
    $sql1 = "CREATE TABLE IF NOT EXISTS bot (
        userbot TEXT NOT NULL,
        info LONGTEXT
    )";
    $sql2 = "CREATE TABLE IF NOT EXISTS Users (
        userbot TEXT NOT NULL,
        info LONGTEXT
    )";
    $sql3 = "CREATE TABLE IF NOT EXISTS maker (
        userbot TEXT NOT NULL,
        info LONGTEXT
    )";
    if ($db->query($sql1) === TRUE && $db->query($sql2) === TRUE && $db->query($sql3) === TRUE) {
        echo "Tables created successfully";
    } else {
        echo "Error creating tables: " . $db->error;
    }
}

// الدوال للتعامل مع بيانات قاعدة البيانات
function mys($key, $type, $value = null) {
    global $db;
    if ($type == "Get") {
        $value = mysqli_fetch_assoc(mysqli_query($db, "SELECT info FROM bot WHERE userbot='$key'"));
        $value = $value['info'];
    } else {
        mysqli_query($db, "UPDATE bot SET info='$value' WHERE userbot='$key'");
        $value = true;
    }
    return $value;
}

function myUser($key, $type, $value = null) {
    global $db;
    if ($type == "Get") {
        $value = mysqli_fetch_assoc(mysqli_query($db, "SELECT info FROM Users WHERE userbot='$key'"));
        $value = $value['info'];
    } else {
        mysqli_query($db, "UPDATE Users SET info='$value' WHERE userbot='$key'");
        $value = true;
    }
    return $value;
}

function myssa($key, $type, $value = null) {
    global $db;
    if ($type == "Get") {
        $value = mysqli_fetch_assoc(mysqli_query($db, "SELECT info FROM maker WHERE userbot='$key'"));
        $value = $value['info'];
    } else {
        mysqli_query($db, "UPDATE maker SET info='$value' WHERE userbot='$key'");
        $value = true;
    }
    return $value;
}

// إعداد جداول قاعدة البيانات إذا لم تكن موجودة
#createTablesIfNotExist($db);


$sttingst = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM bot WHERE userbot ='$botID'"));
$sttings = json_decode(mys($botID, "Get"), true);
if (!isset($sttingst)) {
    mysqli_query($db, "INSERT INTO bot(userbot,info) VALUES ('$botID','')");
}

// إدخال بيانات لجدول المستخدمين إذا لم يكن موجودًا
$userchat = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM Users WHERE userbot ='$botID'"));
if (!isset($userchat)) {
    mysqli_query($db, "INSERT INTO Users(userbot,info) VALUES ('$botID','')");
}

// إدخال بيانات لجدول المُصنِّع إذا لم يكن موجودًا
$Botst = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM maker WHERE userbot ='$botIDD'"));
$Botset = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM maker WHERE userbot ='mybots'"));
$Botsall = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM maker WHERE userbot ='ARMOF'"));
if (!$Botst) {
    mysqli_query($db, "INSERT INTO maker(userbot,info) VALUES ('$botIDD','')");
}
if (!$Botset) {
    mysqli_query($db, "INSERT INTO maker(userbot,info) VALUES ('mybots','')");
}
if (!$Botsall) {
    mysqli_query($db, "INSERT INTO maker(userbot,info) VALUES ('ARMOF','')");
}

$sttingst = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM bot WHERE userbot ='$botID'"));
$sttings = json_decode(mys($botID,"Get"),true);
$makerin = json_decode(mys($sttings["makerid"],"Get"),true);
$hkok = json_decode(file_get_contents("Users/ArMoFF.json"),true);
if($sttings["makerid"] and $sttings["makerid"] !=null){
if($makerin["hoko"] == "✅"){
$makerin = json_decode(mys($sttings["makerid"],"Get"),true);
$amk1 = "[• اضغط هنا لصنع بوت خاص بك](https://t.me/".$makerin["mker2hoko"].")";
}else{
$amk1 = null;
}}
if($hkok["makerhok"] == "✅" and $sttings["free"] != "✅"){
 $amk = "[• اضغط هنا لصنع بوت خاص بك](https://t.me/".$hkok["usernamebot"].")";
 }else{
$amk = null;
}

$makertext = $amk."\n".$amk1;
?>
