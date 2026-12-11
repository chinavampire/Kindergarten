<?php
$password0=$_POST['n_password'];
$password1=$_POST['r_password'];
$getfocus="";
switch(true){
case ($password0<>$password1):
$getfocus="r_password";
break;

default:
$currentpath=dirname(__DIR__);
//get previous directory
$include_generator_index_initialize_variable=$currentpath.'/generator/index_initialize_variable.php';
include($include_generator_index_initialize_variable);
$account = $_POST['account'];

$sql      = "select * from $accounttable where account=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$account);
$got=gotomysql($sql,$params);  

if ($got->num_rows>0) 
{  
$getfocus="account";
}

}
echo $getfocus;
?>