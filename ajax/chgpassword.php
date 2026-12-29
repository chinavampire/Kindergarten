<?php
$currentpath=dirname(__DIR__);
//get previous directory
$include_generator_index_initialize_variable=$currentpath.'/generator/index_initialize_variable.php';
include($include_generator_index_initialize_variable);
$account  = $_POST['account'];
$password = $_POST['original'];
$newpass  = $_POST['newpass'];
$repass   = $_POST['repass'];
$result='Wrong password!';
$hashedPassword = password_hash($newpass, PASSWORD_BCRYPT);

$get      = "select * from $accounttable where account=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$account);
$get=gotomysql($get,$params);  
$get = $get->fetch_array(MYSQLI_ASSOC);
$result=$account.'Wrong password!'.$password;

if (password_verify($password, $get['password']) or $password === $get['password']) {  
$result='ok';
$sql      = "update `$accounttable` set password=? where account=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$hashedPassword);
$params[] = array('type'=>'s','value'=>$account);
gotomysql($sql,$params);  
}

echo $result;
?>