<?php

// Copyright (c) 2015, Fujana Solutions - Moritz Maleck. All rights reserved.
// For licensing, see LICENSE.md

session_start();
$_SESSION['username']="David";
if(!isset($_SESSION['username'])) {
    exit;
}

// checking lang value
if(isset($_COOKIE['sy_lang'])) {
    $load_lang_code = $_COOKIE['sy_lang'];
} else {
    $load_lang_code = "en";
}

// including lang files
switch ($load_lang_code) {
    case "en":
        require(__DIR__ . '/lang/en.php');
        break;
    case "pl":
        require(__DIR__ . '/lang/pl.php');
        break;
}

// Including the plugin config file, don't delete the following row!
require(__DIR__ . '/pluginconfig.php');

$info = pathinfo($_FILES["upload"]["name"]);
$ext = $info['extension'];
$target_dir = $useruploadpath;
$ckpath = "ckeditor/plugins/imageuploader/$useruploadpath";
$randomLetters = $rand = substr(md5(microtime()),rand(0,26),6);
$imgnumber = count(scandir($target_dir));
$filename = "$imgnumber$randomLetters.$ext";
$target_file = $target_dir . $filename;
//$ckfile = $ckpath . $filename;
//$ckfile = $_SERVER["HTTP_REFERER"] . $filename;
//$ckfile = $_SERVER["SCRIPT_FILENAME"] . $filename;
$dirHost = $_SERVER["REQUEST_SCHEME"]."://".$_SERVER["HTTP_HOST"];
$dirApp = $_SERVER["PHP_SELF"];
$fileExec=strpos($dirApp, '.php');
$ndir=substr($dirApp, 0, $fileExec);
$fileExec3=strrpos($ndir, '/');
//$baseUrl=substr($dirApp, 0, $fileExec3+1);
$baseUrl=substr($dirApp, 0, $fileExec3+1);
//print_r($baseUrl); exit();
$baseUrl = str_replace("/backend/web/", "/admin/", $baseUrl);
//$serverUrl=$dirHost.$baseUrl."uploads/"; //funciona 
$serverUrl=$baseUrl."uploads/"; //funciona 
//$serverUrl=dirname(__FILE__)."/uploads/";
$ckfile = $serverUrl . $filename;
//$ckfile = __DIR__ ."/". $filename;
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
// Check if image file is a actual image or fake image
$check = getimagesize($_FILES["upload"]["tmp_name"]);
if($check !== false) {
    $uploadOk = 1;
} else if($check == false || $imageFileType=="doc" || $imageFileType=="docx" || $imageFileType=="xls" || $imageFileType=="xlsx" || $imageFileType=="pdf") {
    $uploadOk = 1;
} else {
    echo "<script>alert('File is not an image or docs.');</script>";
    $uploadOk = 0;
}
// Check if file already exists
if (file_exists($target_file)) {
    echo "<script>alert('".$uploadimgerrors2."');</script>";
    $uploadOk = 0;
}
// Check file size
if ($_FILES["upload"]["size"] > 1024000) {
    echo "<script>alert('".$uploadimgerrors3."');</script>";
    $uploadOk = 0;
}
// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "ico" && $imageFileType!="doc" && $imageFileType!="docx" && $imageFileType!="pdf" && $imageFileType!="xls" && $imageFileType!="xlsx") {
    echo "<script>alert('".$uploadimgerrors4."');</script>";
    $uploadOk = 0;
}
// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    echo "<script>alert('".$uploadimgerrors5."');</script>";
// if everything is ok, try to upload file
} else {
    if (move_uploaded_file($_FILES["upload"]["tmp_name"], $target_file)) {
        if(isset($_GET['CKEditorFuncNum'])){
            $CKEditorFuncNum = $_GET['CKEditorFuncNum'];
            echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$ckfile', '');</script>";
        }
    } else {
        echo "<script>alert('".$uploadimgerrors6." ".$target_file." ".$uploadimgerrors7."');</script>";
    }
}
//Back to previous site
if(!isset($_GET['CKEditorFuncNum'])){
    echo '<script>history.back();</script>';
}