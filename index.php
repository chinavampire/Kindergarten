<?php

session_cache_limiter('private, must-revalidate');
session_start();

$currenturl="http://".$_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'];
$thisbasename=basename($currenturl);
$currenturl=str_replace($thisbasename,"",$currenturl);
if (substr($currenturl,-1)==="/")
{
$currenturl=substr($currenturl,0,-1);
}

$currentpath=__DIR__;
$include_generator_index_initialize_variable=$currentpath.'/generator/index_initialize_variable.php';
include($include_generator_index_initialize_variable);

if (isset($_POST['check_login']))
{
$account = isset($_POST['account']) ? $_POST['account'] : '';  
$password = isset($_POST['password']) ? $_POST['password'] : '';  
$get      = "select * from $accounttable where account=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$account);
$get=gotomysql($get,$params);  
$get = $get->fetch_array(MYSQLI_ASSOC);

if ($get && (password_verify($password, $get['password']) or $password === $get['password'])) {  
include($include_generator_index_verified);
}
else
{
$act="invalid";
}
}
else
{
if($get = remember_login()){
    include($include_generator_index_verified);
}
else
{
$account='';
$password='';
}

}

include($include_template_procedure);
include($include_template_header);
include($include_generator_index_select_main);
include($include_template_footer);

?>