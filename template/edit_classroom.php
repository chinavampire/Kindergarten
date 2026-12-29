<?php
if ($verified and $privilege==='admin')
{

print <<<EOT

        <!-- shopping-cart-area start -->


        <section class="shopping-cart-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">








                            <div class="col-lg-6">

                                    <form action="" method="post" id="thisform" onSubmit="return checkexistance(this,'user');" >




                                                <div class="input-group btn-block">
                                                    <input type="text" name="account" placeholder="{$edit_classroom_placeholder_new_Classroom}" class="form-control" maxlength="30">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-success" title="" data-bs-toggle="tooltip" type="submit" name="submit_new_Classroom" data-original-title="Update">
                                                            <span>{$edit_classroom_Button_new_Classroom_submit}</span>
                                                        </button>
                                                    </span>
                                                </div>




                                    </form>

                            </div>












                        <form action="index.php" method="post" >
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr style="background-color:grey;">
                                            <td class="text-center" style="color:black;" >{$edit_classroom_thead_Classroom}</td>
                                            <td class="text-center" style="color:black;">{$edit_classroom_thead_kid}</td>
                                            <td class="text-center" style="color:black;"></td>
                                            <td class="text-center" style="color:black;"></td>
                                        </tr>
                                    </thead>
                                    <tbody>

EOT;
$currentDate = date("Y-m-d");  
$sql = "select * from $accounttable where privilege='classroom'".$sql_expression;
$params   = []; 
$params = array_merge($params, $additionalparams); 

$get=gotomysql($sql,$params);  




while($got = $get->fetch_array(MYSQLI_ASSOC)){
$thissn      =$got['sn'];
$thisaccount      =$got['account'];

$sql = "SELECT * FROM $accounttable where classroom=?";
$params   = []; 
$params[] = array('type'=>'s','value'=>$thisaccount);
$got=gotomysql($sql,$params);  

$gettotal = $got->num_rows;
$url_delete  ='index.php?action=edit_classroom&delclassroom='.$thissn;
$edit_classroom_showalert_delete=$showalert_delete."-".$thisaccount."?";
$url_signout ='index.php?action=edit_classroom&classroom_signout='.$thissn;
$edit_classroom_showalert_signout_this=$thisaccount.":  ".$edit_classroom_showalert_signout;
if ($gettotal>0)
{
$button_delete='';
$button_graduate=
'
<i class="fa fa-sign-out" title="Graduated" onclick="confirmurl(\''.$url_signout.'\',\''.$edit_classroom_showalert_signout_this.'\')" />
';
}
else
{
$button_delete=
'
<i class="fa fa-trash" title="Delete" onclick="confirmurl(\''.$url_delete.'\',\''.$edit_classroom_showalert_delete.'\')" />
';
$button_graduate='';
}
print <<<EOT

                                        <input type="hidden" name="sn[]" value="{$thissn}" >
                                        <tr {$thiscolored}>
                                            <td class="text-center">
                                                <a href="index.php?action=edit_kid&classroom_search={$thissn}">{$thisaccount}</a>
                                            </td>
                                            <td class="text-center">
                                                    {$gettotal}
                                            </td>
                                            <td class="text-center">
											        {$button_delete}
                                            </td>
                                            <td class="text-center">
											        {$button_graduate}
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
