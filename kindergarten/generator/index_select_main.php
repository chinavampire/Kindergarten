<?php


switch(true){
case ($verified and $privilege==='admin' and !isset($act)):
$include_template_select=$currentpath.'/template/edit_classroom.php';
break;

case (isset($act) and $verified):
$include_template_select=$currentpath.'/template/'.$act.'.php';
break;

case ($verified):
$include_template_select=$currentpath.'/template/'.$privilege.'.php';
break;

default:
$include_template_select=$currentpath.'/template/login.php';
}


include($include_template_select);
?>