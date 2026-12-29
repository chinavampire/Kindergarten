<?php
if ($verified)
{

print <<<EOT

        <!-- shopping-cart-area start -->
        <section class="shopping-cart-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <form action="index.php" method="post" >
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr style="background-color:grey;">
                                            <td class="text-center" style="color:black;" >{$history_thead_Date}</td>
                                            <td class="text-center" style="color:black;">{$history_thead_Nap}</td>
                                            <td class="text-center" style="color:black;">{$history_thead_Poop}</td>
                                            <td class="text-center" style="color:black;">{$history_thead_Note}</td>
                                        </tr>
                                    </thead>
                                    <tbody>

EOT;

$sql = "select * from $infotable where account=? ORDER BY date DESC";
$params   = []; 
$params[] = array('type'=>'s','value'=>$account);
$get=gotomysql($sql,$params);  




while($got = $get->fetch_array(MYSQLI_ASSOC)){
$thissn      =$got['sn'];
$thisaccount      =$got['account'];
$thisnote      =$got['note'];
$thisdate      =$got['date'];

if ($got['nap'])
{
$thisnap='<b style="color:green">Yes</b>';
}
else
{
$thisnap='<b style="color:red">No</b>';
}



if ($got['poop'])
{
$thispoop='<b style="color:green">Yes</b>';
}
else
{
$thispoop='<b style="color:red">No</b>';
}





print <<<EOT

                                        <input type="hidden" name="sn[]" value="{$thissn}" >
                                        <tr>
                                            <td class="text-center">
                                                {$thisdate}
                                            </td>
                                            <td class="text-center">
                                                    {$thisnap}
                                            </td>
                                            <td class="text-center">
                                                    {$thispoop}
                                            </td>
                                            <td class="text-center">
                                                    {$thisnote}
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
