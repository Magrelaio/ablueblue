<?php
include_once './config.php';
$ArrUrl = explode('?', $_SERVER['REQUEST_URI'] );
$ArrUrl = explode('/', $ArrUrl[0] );
$page = (isset($ArrUrl[2])) ? $ArrUrl[2] : "home";
$page = ($page=='')?'home':$page;
$id = (isset($ArrUrl[3])) ? $ArrUrl[3] : ""; // print_r($idYt);exit();
$subActionPage = (isset($ArrUrl[4])) ? $ArrUrl[4] : "";
//print_r($ArrUrl);exit();
$key = file_get_contents('keywords.txt');
$keyArr = explode(',',$key);
//print_r($keyArr);exit;
$index = rand(0,(int)count($keyArr)-1);
$kw = $keyArr[$index];

$actionPage = (isset($ArrUrl[3])) ? $ArrUrl[3] : "";
$subActionPage = (isset($ArrUrl[4])) ? $ArrUrl[4] : "";
define("HOST_URI",'/'.$ArrUrl[1] );
define("SITE_HOST", PROTOCOL."://".$_SERVER['HTTP_HOST'].HOST_URI);
define("DOMAIN",str_replace("www.","",str_replace(PROTOCOL."://","",SITE_HOST)));
define("CONTACT","support@.".DOMAIN.".com");

if(isset($_GET['param'])){
    $search = urlencode($_GET['param']);
    $search = str_replace('+','-',$search);
    echo '<script> window.location = "'.SITE_HOST.'/archive/'.$search.'"</script>';
}