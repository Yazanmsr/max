<?php
$whitelist = array(
    '127.0.0.1',
    '::1'
);

if (in_array($_SERVER['REMOTE_ADDR'], $whitelist)) {
    define("DBSERVER", "localhost");
    define("DBUSER", "root");
    define("DBPASS", "Ayse@1994");
    define("DBNAME", "max");
    define("CHARSET", "array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8')");
} else {
    define("DBSERVER", "localhost");
    define("DBUSER", "maximump_user");
    define("DBPASS", "6pA2CH+raSDKDx@3");
    define("DBNAME", "maximump_data");
    define("CHARSET", "array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8')");
}
?>
