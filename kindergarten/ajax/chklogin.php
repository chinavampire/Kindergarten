<?php
$currentpath=dirname(__DIR__);
//get previous directory
$include_generator_index_initialize_variable=$currentpath.'/generator/index_initialize_variable.php';
include($include_generator_index_initialize_variable);
$account=$_POST['account'];
$password=$_POST['password'];

$result='Login failed!';

$sql      = "select * from $accounttable where account=? and password=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$account);
$params[] = array('type'=>'s','value'=>$password);
$got=gotomysql($sql,$params);  


if ($got->num_rows>0) 
{  
$result="";
}

echo $result;
?>