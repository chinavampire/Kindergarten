<?php


function gotomysql($stmt, $bind) {  
global $myconnection;

if (empty($bind)) 
{ 
  
       $result = $myconnection->query($stmt);  

        if (!$result) {  
            die("Query failed: " . $myconnection->error);  
        }  
}
else
{
$stmt = $myconnection->prepare($stmt);
        if (!$stmt) {  
            die("Query failed: " . $myconnection->error);  
        }  
$params = []; 
$types='';
foreach($bind as &$v)
{
$types.=$v['type'];
$params[] = &$v['value'];
}
call_user_func_array(array($stmt, 'bind_param'), array_merge(array($types), $params));  
$stmt ->execute();
$result = $stmt->get_result();
$stmt ->close();
}
       return $result;  
}  




function str_between($str,$start,$end) {
$substr=substr($str,strlen($start)+strpos($str,$start),(strlen($str)-strpos($str,$end))*(-1));
return $substr;
}

function max_number($thisarray,$lstr,$rstr) {
$result=0;
foreach($thisarray as $key=>$value){
$getnumber=str_between($value,$lstr,$rstr);
if ($getnumber>$result)
{
$result=$getnumber;
}
}
return $result;
}


function ismobile(){ 
    if (isset ($_SERVER['HTTP_X_WAP_PROFILE']))
        return true;
 
    if (isset ($_SERVER['HTTP_VIA'])) {
        return stristr($_SERVER['HTTP_VIA'], "wap") ? true : false;
    }
    if (isset ($_SERVER['HTTP_USER_AGENT'])) {
        $clientkeywords = array ('nokia','sony','ericsson','mot','samsung','htc','sgh','lg','sharp','sie-','philips','panasonic','alcatel','lenovo','iphone','ipod','blackberry','meizu','android','netfront','symbian','ucweb','windowsce','palm','operamini','operamobi','openwave','nexusone','cldc','midp','wap','mobile');
        if (preg_match("/(" . implode('|', $clientkeywords) . ")/i", strtolower($_SERVER['HTTP_USER_AGENT'])))
            return true;
    }
    if (isset ($_SERVER['HTTP_ACCEPT'])) {
        if ((strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') !== false) && (strpos($_SERVER['HTTP_ACCEPT'], 'text/html') === false || (strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') < strpos($_SERVER['HTTP_ACCEPT'], 'text/html')))) {
            return true;
        }
    }
    return false;
}


class uploadimg
{
    public $selectedfile;
    public $picpath;
public function __construct($selectedfile,$picpath){
$this->selectedfile=$selectedfile;
$this->picpath     =$picpath;
}


public function doit() {

$this->path    =$this->picpath;
$this->type    =$this->selectedfile["type"];
$this->size    =$this->selectedfile["size"];
$this->error   =$this->selectedfile["error"];
$this->tmp_name=$this->selectedfile["tmp_name"];

if ((($this->type == "image/gif")
|| (  $this->type == "image/jpeg")
|| (  $this->type == "image/pjpeg")
|| (  $this->type == "video/mp4"))
&& (  $this->size < 50000000))
  {
  if ($this->error > 0)
    {
    echo "Return Code: " . $this->error . "<br />";
    }
  else
    {
    if (file_exists($this->path))
      {
unlink($this->path);

      }

      move_uploaded_file($this->tmp_name,$this->path);


    }
  }
else
  {
exit('error：invalid size...<a href="javascript:history.back(-1);">go back</a>');
  }

    }
 




}








function sql_multiply_write($sql) {
global $conn;
global $conn_bak;
$sql_result=mysqli_query($conn,$sql);

$sql_starting=substr($sql,0,6);
if (strcasecmp($sql_starting,'insert')<>0)
{
$thisresult=$sql_result;
}
else
{
$thisresult=mysqli_insert_id($conn);
}


if ($conn_bak)
{
mysqli_query($conn_bak,$sql);
}
return $thisresult;
}



function retable($thisarray) {
$thistable = array(array());
$thistd = array();
foreach($thisarray as $key=>$value){
$lastfield=$key;
}
$rowamount=count($thisarray[$lastfield]);
for($i=0;$i<$rowamount;++$i){
foreach($thisarray as $key=>$value){
array_push($thistd,$thisarray[$key][$i]);
}
array_push($thistable,$thistd);
$thistd = array();
}
unset($thistable[0]);
return $thistable;
}


function array2table($thisarray) {
$tablecontent ='<table border=1>';
foreach($thisarray as $key0=>$value0){
$tablecontent.='<tr>';
foreach($value0 as $key1=>$value1)
{
if (empty($value1)){$value1="";}
if ($key0===1)
{
$value1='<b>'.$value1.'</b>';
}

$tablecontent.='<td>'.$value1.'</td>';
}
$tablecontent.='</tr>';
}
$tablecontent.='</table>';
return $tablecontent;
}



function pagination($current_page,$total_rows) {
global $pagination_title_Next;
global $pagination_title_All;

$rec_per_page=50;
$this_params=[];
$this_html='';
$this_url ='http://'.$_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];


switch(true){

case (!isset($current_page)):
$next_page=2;
if (strpos($this_url, "?") !== false) 
{  
$this_url.='&page=';  
} 
else 
{  
$this_url.='?page=';  
}


$this_sql=" limit ".$rec_per_page." offset 0";
if ($total_rows>$rec_per_page)
{
$this_html.=
'
<div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">  
  <a style="text-align: left;" href="'.$this_url.$next_page.'">'.$pagination_title_Next.'</a>
  <a style="text-align: right;" href="'.$this_url.'0">'.$pagination_title_All.'</a>
</div>
';
}
break;

case (isset($current_page) and $current_page===0):
$this_sql="";
break;

case (isset($current_page) and $current_page*$rec_per_page>=$total_rows):
$this_url      = preg_replace('/[0-9]+$/', '', $this_url);
$this_rec      = $rec_per_page*($current_page-1);
$this_sql      = " limit ".$rec_per_page." offset ?";
$this_params   = [];
$this_params[] = array('type'=>'i','value'=>$this_rec);

$this_html.=
'
<div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">  
  <a style="text-align: right;" href="'.$this_url.'0">'.$pagination_title_All.'</a>
</div>
';
break;

case (isset($current_page) and $current_page*$rec_per_page<$total_rows):
$next_page     = $current_page+1;
$this_url      = preg_replace('/[0-9]+$/', '', $this_url);
$this_rec      = $rec_per_page*($current_page-1);
$this_sql      = " limit ".$rec_per_page." offset ?";
$this_params   = [];
$this_params[] = array('type'=>'i','value'=>$this_rec);

$this_html.=
'
<div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">  
  <a style="text-align: left;" href="'.$this_url.$next_page.'">'.$pagination_title_Next.'</a>
  <a style="text-align: right;" href="'.$this_url.'0">'.$pagination_title_All.'</a>
</div>
';
break;

default:
}

$result=array('sql'=>$this_sql,'params'=>$this_params,'html'=>$this_html,);
return $result;
}

function remember_login()
{
    global $accounttable;

    if (!isset($_COOKIE['account']) || $_COOKIE['account'] === '' || 
    !isset($_COOKIE['password']) || $_COOKIE['password'] === '') {
    return null;
    }

    $sql      = "SELECT * FROM $accounttable WHERE account=?";
    $params   = [];
    $params[] = array('type' => 's', 'value' => $_COOKIE['account']);
    $result   = gotomysql($sql, $params);
    $user     = $result->fetch_array(MYSQLI_ASSOC);

    if ($user
        && !empty($user['remember_token'])
        && hash_equals($user['remember_token'], hash('sha256', $_COOKIE['password']))
    ) {
        return $user;   
    }

    return null;
}

?>