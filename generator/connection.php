<?php

ini_set('display_errors', 1);       

error_reporting(E_ALL);


$tablehead="kindergarten_";

$accounttable =$tablehead."account";
$infotable    =$tablehead."info";
$rectable     =$tablehead."rec";



$myhost = "localhost";  
$mydatabase_username = "";  
$mydatabase_password = "";  
$mydatabase_name = "";

$myconnection = new mysqli($myhost, $mydatabase_username, $mydatabase_password, $mydatabase_name);  


if ($myconnection->connect_error) {  
    die("Connect Error: " . $mysqli->connect_error);  
}

$myconnection->set_charset("utf8");  
header("Content-type: text/html; charset=utf-8");
?>