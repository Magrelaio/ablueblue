<?php


if (isset($_SERVER['HTTPS']) &&
    ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1) ||
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
  $protocol = 'https';
}
else {
  $protocol = 'http';
}

define("ENKRIPSI",True);
define("LOCALE","en_US");
define("COUNTRY","us");
define("CURRENCY","USD");
define("WEB_NAME",$_SERVER['SERVER_NAME']);
define("SITE_TITLE",$_SERVER['SERVER_NAME']);
define("DESCRYPTION",$_SERVER['SERVER_NAME']);
define("PROTOCOL",$protocol);
/*END Seting*/