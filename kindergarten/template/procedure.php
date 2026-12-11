<?php

switch(true){

case (isset($_GET['classroom_signout']) and $verified and $privilege==='admin'):

$thissn = isset($_GET['classroom_signout']) ? mysqli_real_escape_string($myconnection, $_GET['classroom_signout']) : null;  


$stmt0 = $myconnection->prepare("SELECT account FROM $accounttable WHERE sn=?");  
$stmt0->bind_param("s", $thissn);  
$stmt0->execute();  
$result0 = $stmt0->get_result();  
$row0 = $result0->fetch_assoc();  
$get0 = is_array($row0) && isset($row0['account']) ? $row0['account'] : null;

$stmt = $myconnection->prepare("SELECT sn, account FROM $accounttable WHERE privilege='kid' AND classroom=?");  
$stmt->bind_param("s", $get0);  
$stmt->execute();  
$result = $stmt->get_result();  


$insertStmt = $myconnection->prepare("INSERT INTO $rectable (account, classroom, nap, poop, note, date) SELECT account, classroom, nap, poop, note, date FROM $infotable WHERE account=?");  
$deleteAccountStmt = $myconnection->prepare("DELETE FROM $accounttable WHERE sn=?");  
$deleteInfoStmt = $myconnection->prepare("DELETE FROM $infotable WHERE account=?");  

while ($row = $result->fetch_assoc()) {  
    $thissn = $row['sn'];  
    $thisaccount = $row['account'];  
    $insertStmt->bind_param("s", $thisaccount);  
    $insertStmt->execute();  
    $deleteAccountStmt->bind_param("s", $thissn);  
    $deleteAccountStmt->execute();  
    $deleteInfoStmt->bind_param("s", $thisaccount);  
    $deleteInfoStmt->execute();  

}  

$stmt0->close();  
$stmt->close();  
$insertStmt->close();  
$deleteAccountStmt->close();  
$deleteInfoStmt->close();

break;


case (isset($_POST['submitpassword'])):
$thisnewpass = $_POST['newpass'];
$thisaccount = $_POST['account'];
$sql      = "update `$accounttable` set password=? where account=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thisnewpass);
$params[] = array('type'=>'s','value'=>$thisaccount);
gotomysql($sql,$params);  
break;

case (isset($_POST['submitSearch'])):
$additionalparams=[];
$thisdate1 = isset($_POST['filter_date1']) ? $_POST['filter_date1'] : '';  
$thisdate2 = isset($_POST['filter_date2']) ? $_POST['filter_date2'] : '';  
$thisKeyword = isset($_POST['Keyword']) ? '%'.strtolower($_POST['Keyword']).'%' : '';  
$sql_expression=" and lower(account) LIKE ?";
$additionalparams[]=array('type'=>'s','value'=>$thisKeyword);
if($thisdate1<>'')
{
$date1=date("Y-m-d", strtotime($thisdate1));
$sql_expression.=" and date>=?";
$additionalparams[]=array('type'=>'s','value'=>$date1);
}
if($thisdate2<>'')
{
$date2=date("Y-m-d",strtotime($thisdate2));
$sql_expression.=" and date<=?";
$additionalparams[]=array('type'=>'s','value'=>$date2);
}
break;

case (isset($_POST['submit_classroom_daily'])):
$thissn_all = $_POST['sn'];  
$thisnote_all = $_POST['note'];  
$thisnap = (array) ($_POST['nap'] ?? []);
$thispoop = (array) ($_POST['poop'] ?? []);

    $stmt = $myconnection->prepare("UPDATE $infotable SET note = ?, nap = 0, poop = 0 WHERE classroom = ? AND sn = ?");  
foreach ($thissn_all as $k => $v) {  
    $thisnote = isset($thisnote_all[$k]) ? $thisnote_all[$k] : '';  
    $stmt ->bind_param('sss', $thisnote,$account,$v);
    $stmt ->execute();  
}  
    $stmt ->close();
  
    $stmt = $myconnection->prepare("UPDATE $infotable SET nap = 1 WHERE classroom = ? AND sn = ?");  
foreach ($thisnap as $v) {  
    $stmt ->bind_param('ss', $account,$v);
    $stmt ->execute();  
}  
    $stmt ->close();
  
    $stmt = $myconnection->prepare("UPDATE $infotable SET poop = 1 WHERE classroom = ? AND sn = ?");  
foreach ($thispoop as $v) {  
    $stmt ->bind_param('ss', $account,$v);
    $stmt->execute();  
}
    $stmt ->close();
break;

case (isset($_POST['submit_new_Classroom']) and $privilege==='admin'):
$thisaccount = $_POST['account'];
$sql      = "INSERT INTO $accounttable(account,privilege)VALUES(?,'classroom')";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thisaccount);
gotomysql($sql,$params);  
break;

case (isset($_GET['delclassroom']) and $privilege==='admin'):
$thissn=$_GET['delclassroom'];
$sql = "delete from $accounttable where sn=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thissn);
gotomysql($sql,$params);  
break;

case (isset($_GET['delkid']) and $privilege==='admin'):
$thissn=$_GET['delkid'];

$sql      = "select * from $accounttable where sn=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thissn);
$get0     = gotomysql($sql,$params);  

$get0 = $get0->fetch_assoc();  
$get0 = is_array($get0) && isset($get0['account']) ? $get0['account'] : null;

$sql = "INSERT INTO $rectable(account,classroom,nap,poop,note,date) SELECT account,classroom,nap,poop,note,date FROM $infotable where account=?;";
$params   = []; 
$params[] = array('type'=>'s','value'=>$get0);
gotomysql($sql,$params);  

$sql ="delete from $accounttable where sn=?;";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thissn);
gotomysql($sql,$params);  

$sql ="delete from $infotable where account=?;";
$params   = []; 
$params[] = array('type'=>'s','value'=>$get0);
gotomysql($sql,$params);  
break;

case (isset($_GET['transferto']) and $privilege==='admin'):
$thisclassroom=$_GET['transferto'];
$thissn=$_GET['kid'];
$sql = "update $accounttable set classroom=? where sn=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thisclassroom);
$params[] = array('type'=>'s','value'=>$thissn);
gotomysql($sql,$params);  
break;

case (isset($_POST['submitsignup'])):
$thisreferrer=$_POST['referrer'];
$thisaccount = $_POST['account'];
$thispassword = $_POST['n_password'];
$sql = "INSERT INTO $accounttable(account,password,classroom,privilege)VALUES(?,?,?,'kid')";
$sql = $myconnection->prepare($sql);  
$sql ->bind_param('sss', $thisaccount,$thispassword,$thisreferrer);
$sql->execute();  
$sql ->close();
break;



default:
$sql_expression="";
$thisKeyword='';
$additionalparams=[];
}


?>