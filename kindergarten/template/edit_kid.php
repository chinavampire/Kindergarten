<?php
if ($verified)
{

switch(true){
case (isset($_GET['classroom_search'])):
$thissn = $_GET['classroom_search'];

$sql      = "select * from $accounttable where sn=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thissn);
$get0=gotomysql($sql,$params);  


$get0 = $get0->fetch_array(MYSQLI_ASSOC);
$get0 = $get0['account'];
$sql_expression.=" and classroom='$get0'";

break;

default:
}


print <<<EOT

        <!-- shopping-cart-area start -->
        <section class="shopping-cart-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">



                            <div class="col-lg-4">

                                <div class="subscribe-form">
                                    <form action="" method="post" >
                                        <input type="text" name="Keyword" placeholder="{$edit_kid_search_placeholder_Keyword}">
                                        <button type="submit" name="submitSearch" >
                                            <span>{$edit_kid_search_Button_submit}</span>
                                        </button>
                                    </form>
                                </div>

                            </div>



                        <form action="index.php" method="post" >
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr style="background-color:grey;">
                                            <td class="text-center" style="color:black;" >{$edit_kid_thead_Name}</td>
                                            <td class="text-center" style="color:black;">{$edit_kid_thead_Classroom}</td>
                                            <td class="text-center" style="color:black;"></td>
                                         </tr>
                                    </thead>
                                    <tbody>

EOT;



$sql = "select * from $accounttable where privilege='kid'".$sql_expression." ORDER BY classroom";
$params   = []; 
$params = array_merge($params, $additionalparams); 
$get=gotomysql($sql,$params);  


while($got = $get->fetch_array(MYSQLI_ASSOC)){
$thissn      =$got['sn'];
$thisaccount      =$got['account'];
$thisclassroom      =$got['classroom'];
$deleteurl='index.php?action=edit_kid&delkid='.$thissn;
$edit_kid_showalert_delete=$showalert_delete.'-'.$thisaccount.'?';



$options='';

$sql = "select * from $accounttable where privilege='classroom'";
$params   = []; 
$get0 =gotomysql($sql,$params);  





while($fetched = $get0->fetch_array(MYSQLI_ASSOC)){
$option_Classroom=$fetched['account'];
if ($option_Classroom===$thisclassroom)
{
$selected='selected="selected"';
}
else
{
$selected="";
}


$options.=
'
<option '.$selected.' value="index.php?action=edit_kid&kid='.$thissn.'&transferto='.$option_Classroom.'">'.$option_Classroom.'</option>
';

}








print <<<EOT

                                        <input type="hidden" name="sn[]" value="{$thissn}" >
                                        <tr {$thiscolored}>
                                            <td class="text-center">
                                                {$thisaccount}
                                            </td>
                                            <td class="text-center">
						<select onchange="window.location=this.value;">
                                                $options
						</select>
                                            </td>
                                            <td class="text-center">
                                                <i class="fa fa-trash" onclick="confirmurl('{$deleteurl}','{$edit_kid_showalert_delete}')" />
                                            </td>
                                        </tr>

EOT;





}












print <<<EOT
                                    </tbody>
                                </table>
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
