<?php
if ($verified)
{
print <<<EOT

        <!-- shopping-cart-area start -->
        <section class="shopping-cart-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">



                            <div class="col-lg-4">

                                <div class="subscribe-form">
                                    <form action="" method="post" >
                                        <input type="text" name="Keyword" placeholder="{$classroom_search_placeholder_Keyword}">
                                        <button type="submit" name="submitSearch" >
                                            <span>{$classroom_search_Button_submit}</span>
                                        </button>
                                    </form>
                                </div>

                            </div>



                        <form action="index.php" method="post" >
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr style="background-color:grey;">
                                            <td class="text-center" style="color:black;" >{$classroom_thead_Name}</td>
                                            <td class="text-center" style="color:black;">{$classroom_thead_Nap}</td>
                                            <td class="text-center" style="color:black;">{$classroom_thead_Poop}</td>
                                            <td class="text-center" style="color:black;">{$classroom_thead_Note}</td>
                                        </tr>
                                    </thead>
                                    <tbody>

EOT;
$currentDate = date("Y-m-d");  
$newday=0;





$sql      = "select * from $infotable where date=? and classroom=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$currentDate);
$params[] = array('type'=>'s','value'=>$account);
$got=gotomysql($sql,$params);  




if ($got->num_rows<=0) 
{  
$newday=1;
$sql      = "select * from $accounttable where 1<2 and classroom=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$account);
$got=gotomysql($sql,$params);  

while($inserttoinfo = $got->fetch_array(MYSQLI_ASSOC)){
$thisaccount   =$inserttoinfo['account'];
$thisclassroom =$inserttoinfo['classroom'];

$sql      = "INSERT INTO $infotable(account,classroom,date)VALUES(?,?,NOW())";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thisaccount);
$params[] = array('type'=>'s','value'=>$thisclassroom);
gotomysql($sql,$params);  

}


$sql      = "select * from $infotable where date=? and classroom=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$currentDate);
$params[] = array('type'=>'s','value'=>$account);
$got=gotomysql($sql,$params);  

}


while($row = $got->fetch_array(MYSQLI_ASSOC)){
$thissn      =$row['sn'];
$thisaccount =$row['account'];
$thisnote    =$row['note'];

if ($row['nap'] or $newday)
{
$thisnap='checked';
}
else
{
$thisnap='';
}



if ($row['poop'])
{
$thispoop='checked';
}
else
{
$thispoop='';
}



$keyword = $thisKeyword ?? '';
if ($keyword && strstr(strtolower($thisaccount), strtolower($keyword))) {
    $thiscolored = ' style="background-color:yellow;"';
} else {
    $thiscolored = '';
}

print <<<EOT

                                        <input type="hidden" name="sn[]" value="{$thissn}" >
                                        <tr {$thiscolored}>
                                            <td class="text-center">
                                                {$thisaccount}
                                            </td>
                                            <td class="text-center">
                                                    <input type="checkbox" name="nap[]" value="{$thissn}" {$thisnap} >
                                            </td>
                                            <td class="text-center">
                                                    <input type="checkbox" name="poop[]" value="{$thissn}" {$thispoop} >
                                            </td>
                                            <td class="text-center">
                                                    <input type="text" name="note[]" value="{$thisnote}" maxlength="1000">
                                            </td>
                                        </tr>

EOT;





}












print <<<EOT
                                    </tbody>
                                </table>
                            </div>




                        <br>

                        <div class="buttons">
                            <div class="pull-right">
                                <button type="submit" class="btn btn-primary" name="submit_classroom_daily">{$classroom_Button_submit}</button>
                            </div>
                        </div>



                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- shopping-cart-area end -->

EOT;


}
?>
