<?php


if ($verified and $privilege==='admin')
{

print <<<EOT

        <!-- shopping-cart-area start -->
        <section class="shopping-cart-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">



                            <div class="col-lg-4">

                                    <form action="" method="post" >

                                <div class="row">
                                    <div class="col-lg-6 col-6">
                                        <label for="account" class="form-label">{$title_filter_date_start}</label>
                                        <input type="date" class="form-control" name="filter_date1">
                                    </div>

                                    <div class="col-lg-6 col-6">
                                        <label for="name" class="form-label">{$title_filter_date_end}</label>
					<input type="date" class="form-control" name="filter_date2">
                                    </div>
                                </div>

                                <div class="subscribe-form">
                                        <input type="text" name="Keyword" placeholder="{$edit_kid_search_placeholder_Keyword}">
                                        <button type="submit" name="submitSearch" >
                                            <span>{$edit_kid_search_Button_submit}</span>
                                        </button>
                                </div>
                                    </form>

                            </div>



                        <form action="index.php" method="post" >
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr style="background-color:grey;">
                                            <td class="text-center" style="color:black;" >{$history_thead_Name}</td>
                                            <td class="text-center" style="color:black;">{$history_thead_Nap}</td>
                                            <td class="text-center" style="color:black;">{$history_thead_Poop}</td>
                                            <td class="text-center" style="color:black;">{$history_thead_Note}</td>
                                            <td class="text-center" style="color:black;">{$history_thead_Classroom}</td>
                                            <td class="text-center" style="color:black;">{$history_thead_Date}</td>
                                       </tr>
                                    </thead>
                                    <tbody>

EOT;



$sql = "select * from $rectable where 1<2 ".$sql_expression;
$params   = []; 
$params = array_merge($params, $additionalparams); 
$get=gotomysql($sql,$params);  
$total_rows=$get->num_rows;
$current_page = isset($_GET['page']) ? intval($_GET['page']) : NULL;  


if (!isset($_POST['submitSearch']))
{
$pagination_array=pagination($current_page,$total_rows);
$sql.=$pagination_array['sql'];
$params = array_merge($params, $pagination_array['params']); 
$showpagination=$pagination_array['html'];
$get=gotomysql($sql,$params);  
$total_rows=$get->num_rows;
}
else
{
$showpagination='';
}

while($got = $get->fetch_array(MYSQLI_ASSOC)){
$thissn      =$got['sn'];
$thisaccount      =$got['account'];
$thisnap      =$got['nap'];
$thispoop      =$got['poop'];
$thisnote      =$got['note'];
$thisclassroom      =$got['classroom'];
$thisdate      =$got['date'];

if ($got['nap'])
{
$thisnap='Yes';
}
else
{
$thisnap='No';
}



if ($got['poop'])
{
$thispoop='Yes';
}
else
{
$thispoop='No';
}




print <<<EOT

                                        <input type="hidden" name="sn[]" value="{$thissn}" >
                                        <tr>
                                            <td class="text-center">
                                                {$thisaccount}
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
                                            <td class="text-center">
                                                {$thisclassroom}
                                            </td>
                                            <td class="text-center">
                                                {$thisdate}
                                            </td>
                                        </tr>

EOT;





}












print <<<EOT
                                    </tbody>
                                </table>
                                $showpagination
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
