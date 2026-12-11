<?php
setcookie("account",$result['account'],time()+3600*24*30);
setcookie("password",$result['password'],time()+3600*24*30);
$privilege = $result['privilege'];
$verified=true;
$curdate=date("Y-m-d");
?>