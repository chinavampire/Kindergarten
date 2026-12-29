<?php
$currentpath=dirname(__DIR__);
//get previous directory
$include_generator_index_initialize_variable=$currentpath.'/generator/index_initialize_variable.php';
include($include_generator_index_initialize_variable);
$account=$_POST['account'];
$password=$_POST['password'];

$result='Login failed!';

$get      = "select * from $accounttable where account=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$account);
$get=gotomysql($get,$params);  
$get = $get->fetch_array(MYSQLI_ASSOC);
if (password_verify($password, $get['password']) or $password === $get['password']) {  
$result="";
}
echo $result;
?>