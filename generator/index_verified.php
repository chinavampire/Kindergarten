<?php
$header_menu_label_Login=$header_menu_label_Logout;
$privilege = $get['privilege'];
$account   = $get['account'];
$verified=true;
$curdate=date("Y-m-d");
$token = bin2hex(random_bytes(32));          
$hash  = hash('sha256', $token);             
$opts = [
    'expires'  => time() + 3600 * 24 * 30,
    'path' => dirname($_SERVER['SCRIPT_NAME']),
    'httponly' => true,                       
    'secure'   => !empty($_SERVER['HTTPS']),  
    'samesite' => 'Lax',
];

if (isset($_POST['check_login']))
{
$sql      = "update `$accounttable` set remember_token=? where account=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$hash);
$params[] = array('type'=>'s','value'=>$account);
gotomysql($sql,$params); 
setcookie('account', $account, $opts);
setcookie('password', $token, $opts);
$_COOKIE['account'] = $account;
$_COOKIE['password'] = $token;
}   
?>